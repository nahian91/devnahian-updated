<?php
/**
 * Template Name: Products
 *
 * Fetches and displays all public plugins by author "nahian91"
 * directly from the official WordPress.org Plugin Directory API,
 * ordered by most active installations first with highlighted install stats.
 *
 * @package devnahian
 */

get_header();

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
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

<style>
	/* ==========================================================================
	   DNTH PRODUCTS / WORDPRESS.ORG PLUGINS TEMPLATE STYLES
	   ========================================================================== */
	.dnth-products-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 60px 0 52px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-products-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-products-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-products-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-products-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
		pointer-events: none;
	}

	.dnth-products-hero-inner {
		position: relative;
		z-index: 2;
		max-width: 800px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		gap: 16px;
	}

	.dnth-breadcrumb {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 8px;
		padding: 6px 14px;
		border-radius: 999px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
	}

	[data-dnth-theme="dark"] .dnth-breadcrumb {
		background: rgba(17, 24, 39, 0.85);
		border-color: rgba(255, 255, 255, 0.12);
	}

	.dnth-breadcrumb a {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-breadcrumb a:hover {
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-products-hero h1 {
		font-size: clamp(30px, 4.4vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-products-hero p {
		margin: 0;
		max-width: 610px;
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
	}

	/* Hero Summary Stats Strip */
	.dnth-wp-summary-strip {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 10px 22px;
		margin-top: 6px;
		padding: 10px 20px;
		border-radius: 14px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 13px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
	}

	[data-dnth-theme="dark"] .dnth-wp-summary-strip {
		background: rgba(17, 24, 39, 0.9);
		border-color: rgba(255, 255, 255, 0.12);
	}

	.dnth-wp-summary-strip strong {
		font-family: 'JetBrains Mono', monospace;
		font-size: 14px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-wp-summary-highlight strong {
		color: #059669;
	}

	[data-dnth-theme="dark"] .dnth-wp-summary-highlight strong {
		color: #34d399;
	}

	/* Products Grid */
	.dnth-products-section {
		padding: 64px 0 88px;
	}

	.dnth-products-grid {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 30px;
	}

	.dnth-wp-plugin-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-wp-plugin-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	/* Banner Area (Matches WordPress.org 772x250 Ratio) */
	.dnth-wp-banner {
		position: relative;
		aspect-ratio: 772 / 250;
		background: linear-gradient(135deg, #0b1120 0%, #0284c7 65%, #4f46e5 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-wp-banner a {
		display: block;
		width: 100%;
		height: 100%;
	}

	.dnth-wp-banner img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-wp-plugin-card:hover .dnth-wp-banner img {
		transform: scale(1.02);
	}

	/* Top-Right Active Installs Floating Badge on Banner */
	.dnth-wp-banner-installs {
		position: absolute;
		top: 12px;
		right: 12px;
		z-index: 2;
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 5px 11px;
		border-radius: 999px;
		background: rgba(5, 8, 17, 0.84);
		backdrop-filter: blur(8px);
		-webkit-backdrop-filter: blur(8px);
		border: 1px solid rgba(52, 211, 153, 0.45);
		color: #34d399;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		font-weight: 700;
		pointer-events: none;
	}

	.dnth-wp-banner-dot {
		width: 6px;
		height: 6px;
		border-radius: 50%;
		background: #34d399;
	}

	.dnth-wp-banner-fallback {
		width: 100%;
		height: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 14px;
		padding: 20px;
		color: #ffffff;
	}

	.dnth-wp-banner-fallback img {
		width: 56px;
		height: 56px;
		border-radius: 12px;
		object-fit: contain;
		background: #ffffff;
		padding: 4px;
	}

	.dnth-wp-banner-fallback span {
		font-size: 18px;
		font-weight: 800;
		letter-spacing: -0.3px;
	}

	/* Card Body & Spec Table */
	.dnth-wp-body {
		padding: 26px 28px 28px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-wp-title {
		font-size: 21px;
		font-weight: 800;
		line-height: 1.32;
		letter-spacing: -0.4px;
		margin: 0 0 10px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-wp-title a {
		color: inherit;
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-wp-plugin-card:hover .dnth-wp-title a {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-wp-desc {
		font-size: 14px;
		line-height: 1.65;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 18px;
	}

	/* Key-Value Specs List */
	.dnth-wp-specs {
		list-style: none;
		margin: 0 0 22px;
		padding: 0;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-wp-specs li {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 16px;
		padding: 11px 0;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 14px;
	}

	.dnth-wp-spec-label {
		color: var(--dnth-text-muted, #64748b);
		font-weight: 500;
	}

	.dnth-wp-spec-val {
		color: var(--dnth-text-heading, #0f172a);
		font-weight: 700;
		text-align: right;
	}

	.dnth-wp-spec-mono {
		font-family: 'JetBrains Mono', monospace;
		font-size: 13px;
	}

	/* Highlighted Active Installations Row */
	.dnth-wp-specs li.dnth-wp-spec-highlight {
		margin: 6px -12px;
		padding: 11px 12px;
		border-radius: 10px;
		background: rgba(16, 185, 129, 0.08);
		border: 1px solid rgba(16, 185, 129, 0.26);
	}

	[data-dnth-theme="dark"] .dnth-wp-specs li.dnth-wp-spec-highlight {
		background: rgba(16, 185, 129, 0.12);
		border-color: rgba(52, 211, 153, 0.3);
	}

	.dnth-wp-spec-highlight .dnth-wp-spec-label {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		color: #047857;
		font-weight: 700;
	}

	[data-dnth-theme="dark"] .dnth-wp-spec-highlight .dnth-wp-spec-label {
		color: #6ee7b7;
	}

	.dnth-wp-install-pill {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 3px 10px;
		border-radius: 999px;
		background: #10b981;
		color: #ffffff;
		font-family: 'JetBrains Mono', monospace;
		font-size: 12.5px;
		font-weight: 700;
	}

	/* Card Actions */
	.dnth-wp-actions {
		margin-top: auto;
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
	}

	.dnth-wp-btn-download {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		min-height: 44px;
		padding: 10px 20px;
		border-radius: 11px;
		background: linear-gradient(135deg, #0ea5e9, #2563eb);
		color: #ffffff;
		font-size: 14px;
		font-weight: 700;
		text-decoration: none;
		border: 1px solid transparent;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-wp-btn-download:hover {
		background: linear-gradient(135deg, #0284c7, #1d4ed8);
		color: #ffffff;
		transform: translateY(-1px);
	}

	.dnth-wp-btn-org {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 6px;
		min-height: 44px;
		padding: 10px 16px;
		border-radius: 11px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
		font-size: 13.5px;
		font-weight: 700;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-wp-btn-org:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-wp-empty {
		text-align: center;
		padding: 48px 24px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		color: var(--dnth-text-body, #475569);
	}

	@media (max-width: 900px) {
		.dnth-products-grid {
			grid-template-columns: 1fr;
			gap: 24px;
		}
	}

	@media (max-width: 768px) {
		.dnth-products-hero {
			padding: 44px 0 38px;
		}
		.dnth-products-section {
			padding: 44px 0 68px;
		}
		.dnth-wp-body {
			padding: 20px;
		}
	}
</style>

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

						$slug          = isset( $plugin->slug ) ? $plugin->slug : '';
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

						// Format Last Updated Date (e.g., November 25, 2026)
						$last_updated_raw = ! empty( $plugin->last_updated ) ? $plugin->last_updated : '';
						$last_updated_ts  = $last_updated_raw ? strtotime( $last_updated_raw ) : false;
						$last_updated     = $last_updated_ts ? date_i18n( 'F j, Y', $last_updated_ts ) : $last_updated_raw;

						// Select Best Available Banner (high -> low -> fallback icon)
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