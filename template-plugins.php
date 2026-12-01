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

if ( ! function_exists( 'devnahian_get_wporg_plugin_thumb_url' ) ) {
	/**
	 * Pick the best thumbnail image URL from WordPress.org icons or banners.
	 *
	 * @param object $plugin_obj WordPress.org plugin object.
	 * @return string
	 */
	function devnahian_get_wporg_plugin_thumb_url( $plugin_obj ) {
		$icons = isset( $plugin_obj->icons ) ? (array) $plugin_obj->icons : array();
		foreach ( array( '2x', '1x', 'default', 'svg' ) as $key ) {
			if ( ! empty( $icons[ $key ] ) ) {
				return esc_url_raw( (string) $icons[ $key ] );
			}
		}

		$banners = isset( $plugin_obj->banners ) ? (array) $plugin_obj->banners : array();
		foreach ( array( 'high', 'low' ) as $b_key ) {
			if ( ! empty( $banners[ $b_key ] ) ) {
				return esc_url_raw( (string) $banners[ $b_key ] );
			}
		}

		return '';
	}
}

if ( ! function_exists( 'devnahian_get_wporg_author_plugins_auto' ) ) {
	/**
	 * Fetch and cache all plugins from the configured WordPress.org author profile.
	 *
	 * @param string $author_slug WordPress.org username/author slug.
	 * @return array<int,array<string,mixed>>
	 */
	function devnahian_get_wporg_author_plugins_auto( $author_slug ) {
		$author_slug = sanitize_key( (string) $author_slug );
		if ( '' === $author_slug ) {
			$author_slug = 'nahian91';
		}

		$cache_key = 'dnth_wporg_author_list_v2_' . md5( $author_slug );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$api = plugins_api(
			'query_plugins',
			array(
				'author'   => $author_slug,
				'per_page' => 50,
				'fields'   => array(
					'short_description' => true,
					'tested'            => true,
					'requires'          => true,
					'requires_php'      => true,
					'rating'            => true,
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

		if ( is_wp_error( $api ) || empty( $api->plugins ) || ! is_array( $api->plugins ) ) {
			set_transient( $cache_key, array(), HOUR_IN_SECONDS );
			return array();
		}

		$raw_list = $api->plugins;
		usort(
			$raw_list,
			function ( $a, $b ) {
				$a_obj = (object) $a;
				$b_obj = (object) $b;
				return ( (int) ( $b_obj->active_installs ?? 0 ) ) <=> ( (int) ( $a_obj->active_installs ?? 0 ) );
			}
		);

		$normalized = array();
		foreach ( $raw_list as $p_raw ) {
			$p_obj  = (object) $p_raw;
			$p_slug = isset( $p_obj->slug ) ? sanitize_title( (string) $p_obj->slug ) : '';
			if ( '' === $p_slug ) {
				continue;
			}

			$p_name = isset( $p_obj->name )
				? html_entity_decode( wp_strip_all_tags( (string) $p_obj->name ), ENT_QUOTES, 'UTF-8' )
				: $p_slug;

			$p_desc = isset( $p_obj->short_description )
				? wp_strip_all_tags( (string) $p_obj->short_description )
				: '';

			$p_ver = ! empty( $p_obj->version )
				? 'v' . ltrim( (string) $p_obj->version, 'vV' )
				: 'v1.0';

			$installs_num  = isset( $p_obj->active_installs ) ? absint( $p_obj->active_installs ) : 0;
			$installs_text = $installs_num >= 10
				? number_format_i18n( $installs_num ) . '+ ' . __( 'Active', 'devnahian' )
				: __( 'Fewer than 10 Active', 'devnahian' );

			$rating_text = '';
			if ( ! empty( $p_obj->rating ) ) {
				$rating_text = '★ ' . number_format_i18n( min( 5, round( ( (float) $p_obj->rating / 100 ) * 5, 1 ) ), 1 );
			}

			$compat_parts = array();
			if ( ! empty( $p_obj->requires ) ) {
				$compat_parts[] = 'WP ' . sanitize_text_field( (string) $p_obj->requires ) . '+';
			}
			if ( ! empty( $p_obj->tested ) ) {
				$compat_parts[] = 'Tested ' . sanitize_text_field( (string) $p_obj->tested );
			}
			$compat_text = implode( ' • ', $compat_parts );

			$stack_items = array();
			if ( ! empty( $p_obj->tags ) && is_array( $p_obj->tags ) ) {
				foreach ( array_slice( array_values( $p_obj->tags ), 0, 3 ) as $tag_val ) {
					$clean_t = sanitize_text_field( (string) $tag_val );
					if ( '' !== $clean_t ) {
						$stack_items[] = $clean_t;
					}
				}
			}

			$thumb_url   = devnahian_get_wporg_plugin_thumb_url( $p_obj );
			$details_url = home_url( '/plugins/' . rawurlencode( $p_slug ) . '/' );

			$normalized[] = array(
				'id'            => 'wporg-' . $p_slug,
				'is_free'       => true,
				'is_premium'    => false,
				'badge_label'   => __( 'Free', 'devnahian' ),
				'title'         => $p_name,
				'cover_title'   => $p_name,
				'description'   => $p_desc,
				'version'       => $p_ver,
				'wp_version'    => $compat_text,
				'installs_text' => $installs_text,
				'rating_text'   => $rating_text,
				'tech_stack'    => $stack_items,
				'features'      => array(),
				'details_url'   => $details_url,
				'thumb_url'     => $thumb_url,
				'thumb_html'    => '',
				'year'          => gmdate( 'Y' ),
			);
		}

		set_transient( $cache_key, $normalized, 6 * HOUR_IN_SECONDS );
		return $normalized;
	}
}

if ( ! function_exists( 'devnahian_get_manual_premium_plugins_auto' ) ) {
	/**
	 * Fetch manual/CPT plugins (primarily Premium plugins) as normalized card items.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	function devnahian_get_manual_premium_plugins_auto() {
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
				$pid   = get_the_ID();
				$terms = get_the_terms( $pid, 'plugin_category' );
				$slugs = array();
				if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
					foreach ( $terms as $t ) {
						$slugs[] = strtolower( (string) $t->slug );
					}
				}

				if ( in_array( 'free', $slugs, true ) ) {
					continue;
				}

				$desc       = (string) get_post_meta( $pid, '_plugin_description', true );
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
							'loading' => 'lazy',
							'alt'     => $cover_tit,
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
					'id'            => 'cpt-' . $pid,
					'is_free'       => false,
					'is_premium'    => true,
					'badge_label'   => __( 'Premium', 'devnahian' ),
					'title'         => get_the_title( $pid ),
					'cover_title'   => $cover_tit,
					'description'   => '' !== trim( $desc ) ? $desc : get_the_excerpt( $pid ),
					'version'       => $ver,
					'wp_version'    => $wp_ver,
					'installs_text' => '',
					'rating_text'   => '',
					'tech_stack'    => $stack_items,
					'features'      => $feat_items,
					'details_url'   => get_permalink( $pid ),
					'thumb_url'     => '',
					'thumb_html'    => $thumb_html,
					'year'          => get_the_date( 'Y', $pid ),
				);
			}
			wp_reset_postdata();
		}

		return $items;
	}
}

if ( ! function_exists( 'devnahian_get_plugin_card_palette' ) ) {
	/**
	 * Resolve a deterministic visual palette matching the Home inner cover design.
	 *
	 * @param string $seed_text Seed string.
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_plugin_card_palette( $seed_text ) {
		$palettes = array(
			'wordpress' => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(56, 189, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'emerald'   => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(52, 211, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
			'amber'     => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(251, 191, 36, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fbbf24 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(251, 191, 36, 0.18)',
				'pill_border' => 'rgba(251, 191, 36, 0.45)',
				'pill_text'   => '#fde047',
			),
			'indigo'    => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(129, 140, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.25), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
		);

		$lower = strtolower( trim( (string) $seed_text ) );
		if ( false !== strpos( $lower, 'premium' ) || false !== strpos( $lower, 'pro' ) ) {
			return $palettes['amber'];
		}
		if ( false !== strpos( $lower, 'free' ) || false !== strpos( $lower, 'woo' ) || false !== strpos( $lower, 'shop' ) ) {
			return $palettes['emerald'];
		}
		if ( false !== strpos( $lower, 'elementor' ) || false !== strpos( $lower, 'api' ) || false !== strpos( $lower, 'php' ) ) {
			return $palettes['indigo'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $lower ? $lower : 'devnahian-plugins-auto' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_plugins_auto_styles' ) ) {
	/**
	 * Enqueue filter bar, WP.org thumb / CSS fallback cover, and View Details button styles.
	 */
	function devnahian_enqueue_plugins_auto_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-plugins-auto';
		if ( 'devnahian-plugins-auto' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-plugin-filter-bar {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
				margin-bottom: 24px;
			}
			.dnth-plugin-filter-link {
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
			.dnth-plugin-filter-link.is-active {
				background: #0f172a;
				color: #ffffff;
				border-color: #0f172a;
			}
			.dnth-projects-section .dnth-project-cover {
				position: relative;
				aspect-ratio: 16 / 10;
				min-height: 215px;
				overflow: hidden;
				background: #0f172a;
			}
			.dnth-projects-section .dnth-project-cover > a {
				display: flex;
				align-items: center;
				justify-content: center;
				width: 100%;
				height: 100%;
			}
			.dnth-plugin-wporg-thumb-box {
				width: 100%;
				height: 100%;
				display: flex;
				align-items: center;
				justify-content: center;
				padding: 20px;
				background: linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%);
			}
			.dnth-plugin-wporg-thumb-box img {
				max-width: 100%;
				max-height: 100%;
				width: auto;
				height: auto;
				object-fit: contain;
				border-radius: 12px;
			}
			.dnth-plugin-home-cover {
				position: relative;
				width: 100%;
				height: 100%;
				min-height: 215px;
				padding: 18px 20px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				background: var(--dnth-pc-bg, linear-gradient(145deg, #071324 0%, #0c2d48 55%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-plugin-home-cover::before {
				content: "";
				position: absolute;
				inset: 0;
				background-image:
					linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
					linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
				background-size: 22px 22px;
				mask-image: linear-gradient(to bottom, #000 25%, transparent 100%);
				-webkit-mask-image: linear-gradient(to bottom, #000 25%, transparent 100%);
				pointer-events: none;
			}
			.dnth-plugin-home-cover::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 3.5px;
				background: var(--dnth-pc-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
				pointer-events: none;
			}
			.dnth-plugin-home-cover-top {
				position: relative;
				z-index: 2;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-plugin-home-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 5px;
			}
			.dnth-plugin-home-cover-dots span {
				width: 7px;
				height: 7px;
				border-radius: 999px;
			}
			.dnth-plugin-home-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.88); }
			.dnth-plugin-home-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.88); }
			.dnth-plugin-home-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.88); }
			.dnth-plugin-home-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				font-weight: 700;
				letter-spacing: 0.4px;
				padding: 3px 9px;
				border-radius: 999px;
				background: var(--dnth-pc-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-pc-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-pc-pill-text, #7dd3fc);
				white-space: nowrap;
				max-width: 175px;
				overflow: hidden;
				text-overflow: ellipsis;
			}
			.dnth-plugin-home-cover-heading {
				position: relative;
				z-index: 2;
				margin: 0;
				font-size: 19px;
				font-weight: 800;
				line-height: 1.3;
				letter-spacing: -0.35px;
				color: #f8fafc;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
			.dnth-plugin-home-cover-foot {
				position: relative;
				z-index: 2;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				padding-top: 9px;
				border-top: 1px solid rgba(255, 255, 255, 0.14);
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				color: #cbd5e1;
			}
			.dnth-plugin-submeta {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
				font-size: 12px;
				color: #475569;
				margin-bottom: 10px;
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
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_plugins_auto_styles', 42 );

get_header();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public category filter query parameter.
$active_tab   = isset( $_GET['plugin_cat'] ) ? sanitize_title( wp_unslash( $_GET['plugin_cat'] ) ) : '';
$page_url     = get_permalink();
$wporg_author = get_theme_mod( 'dnth_wporg_author', 'nahian91' );

$free_items    = devnahian_get_wporg_author_plugins_auto( $wporg_author );
$premium_items = devnahian_get_manual_premium_plugins_auto();

if ( 'free' === $active_tab ) {
	$display_items = $free_items;
} elseif ( 'premium' === $active_tab ) {
	$display_items = $premium_items;
} else {
	$display_items = array_merge( $free_items, $premium_items );
}
?>

<main id="primary" class="site-main">

	<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Plugins page header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php the_title(); ?></span>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Free plugins automatically loaded from your WordPress.org profile and custom Premium plugins with manual details.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-projects-section">
		<div class="dnth-container">
			<div class="dnth-plugin-filter-bar" aria-label="<?php esc_attr_e( 'Filter plugins by category', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( $page_url ); ?>" class="dnth-plugin-filter-link <?php echo '' === $active_tab ? 'is-active' : ''; ?>">
					<?php esc_html_e( 'All Plugins', 'devnahian' ); ?>
				</a>
				<a href="<?php echo esc_url( add_query_arg( 'plugin_cat', 'free', $page_url ) ); ?>" class="dnth-plugin-filter-link <?php echo 'free' === $active_tab ? 'is-active' : ''; ?>">
					<?php esc_html_e( 'Free', 'devnahian' ); ?>
				</a>
				<a href="<?php echo esc_url( add_query_arg( 'plugin_cat', 'premium', $page_url ) ); ?>" class="dnth-plugin-filter-link <?php echo 'premium' === $active_tab ? 'is-active' : ''; ?>">
					<?php esc_html_e( 'Premium', 'devnahian' ); ?>
				</a>
			</div>

			<?php if ( ! empty( $display_items ) ) : ?>
				<div class="dnth-projects-grid">
					<?php foreach ( $display_items as $item ) : ?>
						<?php
						$badge_label   = (string) $item['badge_label'];
						$title         = (string) $item['title'];
						$cover_title   = (string) $item['cover_title'];
						$description   = (string) $item['description'];
						$version       = (string) $item['version'];
						$wp_version    = (string) $item['wp_version'];
						$installs_text = (string) $item['installs_text'];
						$rating_text   = (string) $item['rating_text'];
						$tech_stack    = is_array( $item['tech_stack'] ) ? $item['tech_stack'] : array();
						$features      = is_array( $item['features'] ) ? $item['features'] : array();
						$details_url   = (string) $item['details_url'];
						$thumb_url     = ! empty( $item['thumb_url'] ) ? (string) $item['thumb_url'] : '';
						$thumb_html    = ! empty( $item['thumb_html'] ) ? (string) $item['thumb_html'] : '';
						$primary_tech  = ! empty( $tech_stack ) ? (string) $tech_stack[0] : '';

						$pill_text   = '' !== $primary_tech ? $primary_tech : $badge_label;
						$palette     = devnahian_get_plugin_card_palette( $badge_label . ' ' . $pill_text . ' ' . $cover_title );
						$cover_style = sprintf(
							'--dnth-pc-bg:%1$s;--dnth-pc-accent:%2$s;--dnth-pc-pill-bg:%3$s;--dnth-pc-pill-border:%4$s;--dnth-pc-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
						?>
						<article class="dnth-project-card">
							<div class="dnth-project-cover">
								<a href="<?php echo esc_url( $details_url ); ?>">
									<?php if ( '' !== $thumb_html ) : ?>
										<?php echo wp_kses_post( $thumb_html ); ?>
									<?php elseif ( '' !== $thumb_url ) : ?>
										<div class="dnth-plugin-wporg-thumb-box">
											<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $cover_title ); ?>" loading="lazy">
										</div>
									<?php else : ?>
										<div class="dnth-plugin-home-cover" style="<?php echo esc_attr( $cover_style ); ?>">
											<div class="dnth-plugin-home-cover-top">
												<span class="dnth-plugin-home-cover-dots" aria-hidden="true">
													<span></span><span></span><span></span>
												</span>
												<span class="dnth-plugin-home-cover-pill"><?php echo esc_html( $pill_text ); ?></span>
											</div>
											<h3 class="dnth-plugin-home-cover-heading"><?php echo esc_html( $cover_title ); ?></h3>
											<div class="dnth-plugin-home-cover-foot">
												<span><?php echo esc_html( $badge_label ); ?></span>
												<span><?php echo esc_html( '' !== trim( $version ) ? $version : ( '' !== trim( $wp_version ) ? $wp_version : (string) $item['year'] ) ); ?></span>
											</div>
										</div>
									<?php endif; ?>
								</a>
							</div>

							<div class="dnth-project-body">
								<div class="dnth-project-meta-top">
									<span class="dnth-project-tag"><?php echo esc_html( $badge_label ); ?></span>
									<?php if ( '' !== trim( $version ) ) : ?>
										<span class="dnth-project-version"><?php echo esc_html( $version ); ?></span>
									<?php endif; ?>
								</div>

								<h2 class="dnth-project-title">
									<a href="<?php echo esc_url( $details_url ); ?>">
										<?php echo esc_html( $title ); ?>
									</a>
								</h2>

								<?php if ( '' !== $installs_text || '' !== $rating_text || '' !== trim( $wp_version ) ) : ?>
									<div class="dnth-plugin-submeta">
										<?php if ( '' !== $installs_text ) : ?>
											<span><?php echo esc_html( $installs_text ); ?></span>
										<?php endif; ?>
										<?php if ( '' !== $rating_text ) : ?>
											<span><?php echo esc_html( $rating_text ); ?></span>
										<?php endif; ?>
										<?php if ( '' !== trim( $wp_version ) ) : ?>
											<span><?php echo esc_html( $wp_version ); ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<?php if ( '' !== trim( $description ) ) : ?>
									<p class="dnth-project-excerpt"><?php echo esc_html( wp_trim_words( $description, 20, '...' ) ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $tech_stack ) ) : ?>
									<ul class="dnth-project-tech-list">
										<?php foreach ( array_slice( $tech_stack, 0, 3 ) as $tech_item ) : ?>
											<li class="dnth-project-tech-item"><?php echo esc_html( $tech_item ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<?php if ( ! empty( $features ) ) : ?>
									<ul class="dnth-project-features-preview">
										<?php foreach ( array_slice( $features, 0, 2 ) as $feature_item ) : ?>
											<li><?php echo esc_html( $feature_item ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="dnth-project-foot">
									<a href="<?php echo esc_url( $details_url ); ?>" class="dnth-project-details-btn">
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
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();