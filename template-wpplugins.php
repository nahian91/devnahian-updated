<?php
/**
 * Template Name: WP Plugins
 *
 * Fetches and displays all public plugins by author "nahian91"
 * directly from the official WordPress.org Plugin Directory API,
 * ordered by most active installations first with highlighted install stats.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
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

$wp_author_slug = 'nahian91';
$transient_key  = 'dnth_wporg_plugins_sorted_' . sanitize_key( $wp_author_slug );
$wporg_plugins  = get_transient( $transient_key );

if ( false === $wporg_plugins ) {
	$api_response = plugins_api(
		'query_plugins',
		array(
			'author'   => $wp_author_slug,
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

		// Sort by highest active installations first (tie-breaker: total downloads).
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
	} else {
		$wporg_plugins = array();
	}
}

// Compute portfolio totals for hero highlight strip.
$total_plugins   = count( $wporg_plugins );
$total_installs  = 0;
$total_downloads = 0;

foreach ( $wporg_plugins as $p_item ) {
	$p_obj            = (object) $p_item;
	$total_installs  += isset( $p_obj->active_installs ) ? absint( $p_obj->active_installs ) : 0;
	$total_downloads += isset( $p_obj->downloaded ) ? absint( $p_obj->downloaded ) : 0;
}
?>

<main id="primary" class="site-main">

	<section class="dnth-products-hero" aria-label="<?php esc_attr_e( 'WordPress Plugins Header and Breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-products-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span aria-hidden="true">/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Official free WordPress plugins built and maintained by Abdullah Nahian (@nahian91) on WordPress.org.', 'devnahian' ); ?></p>

			<?php if ( $total_plugins > 0 ) : ?>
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

	<section class="dnth-products-section">
		<div class="dnth-container">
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

						// Format Last Updated Date.
						$last_updated_raw = ! empty( $plugin->last_updated ) ? $plugin->last_updated : '';
						$last_updated_ts  = $last_updated_raw ? strtotime( $last_updated_raw ) : false;
						$last_updated     = $last_updated_ts ? date_i18n( 'F j, Y', $last_updated_ts ) : $last_updated_raw;

						// Select Best Available Banner (high -> low -> fallback icon).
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
										<img src="<?php echo esc_url( $banner_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
									<?php else : ?>
										<div class="dnth-wp-banner-fallback">
											<?php if ( ! empty( $icon_url ) ) : ?>
												<img src="<?php echo esc_url( $icon_url ); ?>" alt="" loading="lazy">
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
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();