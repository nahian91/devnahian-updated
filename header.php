<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dashboard_url = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard/' );
$cart_count    = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
$brand_img_url = 'https://devnahian.com/wp-content/uploads/2024/03/409467863_1380508055885808_9019065517507342387_n.jpg';
$contact_email = 'nahiansylhet@gmail.com';
$contact_phone = '+880 1686-195607';
$contact_wa    = 'https://wa.me/8801686195607';
$wporg_url     = 'https://profiles.wordpress.org/nahian91/';
$fonts_url     = 'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap';

/**
 * Dynamic SEO Variables (Without SEO Plugins)
 */
$site_name       = get_bloginfo( 'name' );
$default_desc    = get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : 'Abdullah Nahian - WordPress Full-Stack Developer specializing in custom WordPress plugins, themes, Gutenberg blocks, WooCommerce stores, and web apps.';
$seo_title       = wp_get_document_title();
$seo_description = $default_desc;
$seo_url         = home_url( '/' );
$seo_image       = $brand_img_url;
$og_type         = 'website';
$robots_meta     = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$is_virtual_plg  = ( '' !== trim( (string) get_query_var( 'dnth_wporg_plugin_slug' ) ) );

if ( is_front_page() ) {
	$seo_url = home_url( '/' );
} elseif ( is_home() ) {
	$blog_page_id = (int) get_option( 'page_for_posts' );
	$paged_num    = max( 1, (int) get_query_var( 'paged' ) );
	$base_blog    = $blog_page_id > 0 ? get_permalink( $blog_page_id ) : home_url( '/' );
	$seo_url      = $paged_num > 1 ? get_pagenum_link( $paged_num ) : $base_blog;
	if ( $blog_page_id > 0 && has_excerpt( $blog_page_id ) ) {
		$seo_description = wp_strip_all_tags( get_the_excerpt( $blog_page_id ) );
	} else {
		$seo_description = 'Practical WordPress guides, custom plugin development tutorials, Gutenberg blocks, and full-stack web tips by Abdullah Nahian.';
	}
} elseif ( is_singular() ) {
	global $post;
	$seo_url = get_permalink( $post->ID );
	$og_type = is_singular( 'post' ) ? 'article' : 'website';

	if ( has_excerpt( $post->ID ) ) {
		$seo_description = wp_strip_all_tags( get_the_excerpt( $post->ID ) );
	} else {
		$seo_description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 28, '...' );
	}

	if ( has_post_thumbnail( $post->ID ) ) {
		$thumb_url = get_the_post_thumbnail_url( $post->ID, 'large' );
		if ( $thumb_url ) {
			$seo_image = $thumb_url;
		}
	}
} elseif ( is_category() || is_tag() || is_tax() ) {
	$term      = get_queried_object();
	$paged_num = max( 1, (int) get_query_var( 'paged' ) );
	$term_link = get_term_link( $term );
	if ( ! is_wp_error( $term_link ) ) {
		$seo_url = $paged_num > 1 ? get_pagenum_link( $paged_num ) : $term_link;
	}
	if ( ! empty( $term->description ) ) {
		$seo_description = wp_trim_words( wp_strip_all_tags( $term->description ), 28, '...' );
	}
} elseif ( is_author() ) {
	$author_obj = get_queried_object();
	if ( $author_obj instanceof WP_User ) {
		$paged_num = max( 1, (int) get_query_var( 'paged' ) );
		$seo_url   = $paged_num > 1 ? get_pagenum_link( $paged_num ) : get_author_posts_url( $author_obj->ID );
		$bio_text  = (string) get_user_meta( $author_obj->ID, 'description', true );
		if ( '' !== trim( $bio_text ) ) {
			$seo_description = wp_trim_words( wp_strip_all_tags( $bio_text ), 28, '...' );
		}
	}
} elseif ( is_search() ) {
	$seo_url     = get_search_link();
	$robots_meta = 'noindex, follow';
} elseif ( is_404() && ! $is_virtual_plg ) {
	$robots_meta = 'noindex, nofollow';
}

// Fallback if description is still empty
if ( empty( trim( $seo_description ) ) ) {
	$seo_description = $default_desc;
}
?>
<!doctype html>
<html <?php language_attributes(); ?> data-dnth-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php if ( ! $is_virtual_plg ) : ?>
		<!-- Primary SEO Meta Tags -->
		<meta name="description" content="<?php echo esc_attr( $seo_description ); ?>">
		<meta name="author" content="Abdullah Nahian">
		<meta name="robots" content="<?php echo esc_attr( $robots_meta ); ?>">
		<meta name="theme-color" content="#0f172a">
		<?php if ( ! is_404() && ! is_wp_error( $seo_url ) ) : ?>
			<link rel="canonical" href="<?php echo esc_url( $seo_url ); ?>">
		<?php endif; ?>

		<!-- Open Graph / Facebook / LinkedIn -->
		<meta property="og:locale" content="<?php echo esc_attr( get_locale() ); ?>">
		<meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>">
		<meta property="og:title" content="<?php echo esc_attr( $seo_title ); ?>">
		<meta property="og:description" content="<?php echo esc_attr( $seo_description ); ?>">
		<?php if ( ! is_404() && ! is_wp_error( $seo_url ) ) : ?>
			<meta property="og:url" content="<?php echo esc_url( $seo_url ); ?>">
		<?php endif; ?>
		<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
		<meta property="og:image" content="<?php echo esc_url( $seo_image ); ?>">
		<meta property="og:image:alt" content="<?php echo esc_attr( $seo_title ); ?>">
		<?php if ( is_singular( 'post' ) ) : ?>
			<meta property="article:published_time" content="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
			<meta property="article:modified_time" content="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
			<meta property="article:author" content="https://www.facebook.com/nahian01/">
		<?php endif; ?>

		<!-- Twitter Card -->
		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:title" content="<?php echo esc_attr( $seo_title ); ?>">
		<meta name="twitter:description" content="<?php echo esc_attr( $seo_description ); ?>">
		<meta name="twitter:image" content="<?php echo esc_url( $seo_image ); ?>">
	<?php endif; ?>

	<!-- Sitewide Person & WebSite Structured Data (Front Page Only; Individual Templates Output Their Own Specific Schemas) -->
	<?php if ( is_front_page() ) : ?>
		<script type="application/ld+json">
		{
			"@context": "https://schema.org",
			"@graph": [
				{
					"@type": "WebSite",
					"@id": "<?php echo esc_url( home_url( '/#website' ) ); ?>",
					"url": "<?php echo esc_url( home_url( '/' ) ); ?>",
					"name": <?php echo wp_json_encode( $site_name ); ?>,
					"description": <?php echo wp_json_encode( $default_desc ); ?>,
					"publisher": {
						"@id": "<?php echo esc_url( home_url( '/#person' ) ); ?>"
					},
					"potentialAction": {
						"@type": "SearchAction",
						"target": {
							"@type": "EntryPoint",
							"urlTemplate": "<?php echo esc_url( home_url( '/?s={search_term_string}' ) ); ?>"
						},
						"query-input": "required name=search_term_string"
					}
				},
				{
					"@type": "Person",
					"@id": "<?php echo esc_url( home_url( '/#person' ) ); ?>",
					"name": "Abdullah Nahian",
					"jobTitle": "WordPress Full-Stack Developer",
					"url": "<?php echo esc_url( home_url( '/' ) ); ?>",
					"image": "<?php echo esc_url( $brand_img_url ); ?>",
					"email": "mailto:<?php echo esc_attr( $contact_email ); ?>",
					"telephone": "<?php echo esc_attr( $contact_phone ); ?>",
					"address": {
						"@type": "PostalAddress",
						"addressLocality": "Sylhet",
						"addressCountry": "BD"
					},
					"sameAs": [
						"https://www.facebook.com/nahian01/",
						"https://www.linkedin.com/in/nahian91/",
						"https://www.youtube.com/@CodewithAbdullahNahian",
						"<?php echo esc_url( $wporg_url ); ?>"
					]
				}
			]
		}
		</script>
	<?php endif; ?>

	<meta name="google-adsense-account" content="ca-pub-5810116187271532">

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="<?php echo esc_url( $fonts_url ); ?>">

	<!-- Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-F2ER1G9M45"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-F2ER1G9M45');
	</script>

	<?php if ( is_single() || is_home() || is_category() || is_tag() ) : ?>
		<!-- Google AdSense Code -->
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5810116187271532" crossorigin="anonymous"></script>
	<?php endif; ?>

	<style>
		/* Keep desktop & mobile nav layout intact with valid semantic <ul> wrapper */
		.dnth-nav-pills > ul,
		.dnth-drawer-links > ul {
			list-style: none;
			margin: 0;
			padding: 0;
			display: flex;
			align-items: inherit;
			justify-content: inherit;
			flex-direction: inherit;
			flex-wrap: inherit;
			gap: inherit;
			width: 100%;
		}
	</style>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'devnahian' ); ?></a>

	<!-- Scroll Progress Indicator -->
	<div class="dnth-scroll-progress" id="dnth-scroll-progress" aria-hidden="true"></div>

	<!-- Utility Topbar -->
	<div class="dnth-topbar">
		<div class="dnth-container dnth-topbar-inner">
			<div class="dnth-topbar-left">
				<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-topbar-item">
					<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
					<span><?php echo esc_html( $contact_email ); ?></span>
				</a>
				<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-topbar-item dnth-topbar-item-hide-sm">
					<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					<span><?php echo esc_html( $contact_phone ); ?></span>
				</a>
				<span class="dnth-topbar-item dnth-topbar-item-hide-sm">
					<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
					<span><?php esc_html_e( 'Sylhet, Bangladesh', 'devnahian' ); ?></span>
				</span>
			</div>

			<div class="dnth-topbar-right">
				<span class="dnth-live-pill">
					<span class="dnth-live-dot"></span>
					<?php esc_html_e( 'Open for Freelance & Projects', 'devnahian' ); ?>
				</span>
				<div class="dnth-socials">
					<a href="https://www.facebook.com/nahian01/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'devnahian' ); ?>">f</a>
					<a href="https://www.linkedin.com/in/nahian91/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'devnahian' ); ?>">in</a>
					<a href="https://www.youtube.com/@CodewithAbdullahNahian" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'YouTube', 'devnahian' ); ?>">yt</a>
					<a href="<?php echo esc_url( $wporg_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'WordPress.org', 'devnahian' ); ?>">wp</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Sticky Header -->
	<header class="dnth-header">
		<div class="dnth-container dnth-header-inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dnth-brand" rel="home">
				<span class="dnth-brand-logo">
					<img src="<?php echo esc_url( $brand_img_url ); ?>" width="44" height="44" fetchpriority="high" decoding="async" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
				</span>
				<span class="dnth-brand-text">
					<strong><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
					<span><?php esc_html_e( 'WordPress Full-Stack Developer', 'devnahian' ); ?></span>
				</span>
			</a>

			<nav class="dnth-nav-pills" aria-label="<?php esc_attr_e( 'Primary Navigation', 'devnahian' ); ?>">
				<?php
				if ( has_nav_menu( 'menu-1' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'mainmenu',
							'menu_class'     => 'dnth-nav-menu-list',
							'container'      => false,
							'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'depth'          => 1,
						)
					);
				}
				?>
			</nav>

			<div class="dnth-header-actions">
				<?php if ( $cart_count > 0 && function_exists( 'wc_get_cart_url' ) ) : ?>
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm" aria-label="<?php esc_attr_e( 'View shopping cart', 'devnahian' ); ?>">
						<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
						<span><?php echo esc_html( (string) $cart_count ); ?></span>
					</a>
				<?php endif; ?>

				<?php
				if ( is_user_logged_in() ) :
					$current_user = wp_get_current_user();
					?>
					<a href="<?php echo esc_url( $dashboard_url ); ?>" class="dnth-btn dnth-btn-dashboard dnth-btn-sm">
						<?php
						echo wp_kses_post(
							get_avatar(
								$current_user->ID,
								22,
								'',
								'',
								array(
									'class'    => 'dnth-user-avatar',
									'decoding' => 'async',
								)
							)
						);
						?>
						<span>
							<?php
							printf(
								/* translators: %s: Current user's display name. */
								esc_html__( 'Hi, %s', 'devnahian' ),
								esc_html( $current_user->display_name )
							);
							?>
						</span>
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url( $dashboard_url ); ?>" class="dnth-btn dnth-btn-dashboard dnth-btn-sm">
						<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
						<span><?php esc_html_e( 'Dashboard', 'devnahian' ); ?></span>
					</a>
				<?php endif; ?>

				<button type="button" class="dnth-btn dnth-btn-primary dnth-btn-sm dnth-btn-hire-header dnth-hire-trigger" aria-haspopup="dialog" aria-controls="dnth-hire-modal">
					<?php esc_html_e( 'Hire Me', 'devnahian' ); ?> &rarr;
				</button>

				<button type="button" class="dnth-mobile-toggle" id="dnth-mobile-toggle" aria-expanded="false" aria-controls="dnth-drawer" aria-label="<?php esc_attr_e( 'Open menu', 'devnahian' ); ?>">
					<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</button>
			</div>
		</div>
	</header>

	<!-- Mobile Slide-Over Drawer -->
	<div class="dnth-drawer-backdrop" id="dnth-drawer-backdrop"></div>
	<aside class="dnth-drawer" id="dnth-drawer" aria-label="<?php esc_attr_e( 'Mobile Navigation Drawer', 'devnahian' ); ?>">
		<div class="dnth-drawer-head">
			<div class="dnth-brand">
				<span class="dnth-brand-logo">
					<img src="<?php echo esc_url( $brand_img_url ); ?>" width="44" height="44" loading="lazy" decoding="async" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
				</span>
				<span class="dnth-brand-text">
					<strong><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
					<span><?php esc_html_e( 'Menu', 'devnahian' ); ?></span>
				</span>
			</div>
			<button type="button" class="dnth-mobile-toggle dnth-drawer-close-btn" id="dnth-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'devnahian' ); ?>">&times;</button>
		</div>

		<nav class="dnth-drawer-links" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'devnahian' ); ?>">
			<?php
			if ( has_nav_menu( 'menu-1' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'mobilemenu',
						'menu_class'     => 'dnth-drawer-menu-list',
						'container'      => false,
						'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'depth'          => 1,
					)
				);
			}
			?>
		</nav>

		<div class="dnth-drawer-foot">
			<a href="<?php echo esc_url( $dashboard_url ); ?>" class="dnth-btn dnth-btn-dashboard">
				<?php echo is_user_logged_in() ? esc_html__( 'My Dashboard', 'devnahian' ) : esc_html__( 'Dashboard', 'devnahian' ); ?>
			</a>
			<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
				<?php
				printf(
					/* translators: %s: Contact phone number. */
					esc_html__( 'WhatsApp %s', 'devnahian' ),
					esc_html( $contact_phone )
				);
				?>
			</a>
		</div>
	</aside>

	<!-- Hire Me Popup Modal -->
	<div class="dnth-hire-modal-backdrop" id="dnth-hire-modal" role="dialog" aria-modal="true" aria-labelledby="dnth-hire-modal-title">
		<div class="dnth-hire-modal-card">
			<div class="dnth-hire-modal-head">
				<div>
					<span class="dnth-hire-modal-badge">
						<span class="dnth-live-dot dnth-live-dot--static"></span>
						<?php esc_html_e( 'Available for Freelance & Projects', 'devnahian' ); ?>
					</span>
					<h2 class="dnth-hire-modal-title" id="dnth-hire-modal-title"><?php esc_html_e( 'Hire Abdullah Nahian', 'devnahian' ); ?></h2>
					<p class="dnth-hire-modal-sub"><?php esc_html_e( 'Custom WordPress plugins, themes, Gutenberg blocks, WooCommerce stores, and web apps.', 'devnahian' ); ?></p>
				</div>
				<button type="button" class="dnth-hire-modal-close" id="dnth-hire-modal-close" aria-label="<?php esc_attr_e( 'Close Hire Me modal', 'devnahian' ); ?>">&times;</button>
			</div>

			<div class="dnth-hire-modal-list">
				<div class="dnth-hire-modal-item">
					<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-hire-modal-item-left">
						<span class="dnth-hire-modal-icon" aria-hidden="true">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
						</span>
						<span class="dnth-hire-modal-meta">
							<small><?php esc_html_e( 'Email', 'devnahian' ); ?></small>
							<strong><?php echo esc_html( $contact_email ); ?></strong>
						</span>
					</a>
					<button type="button" class="dnth-hire-modal-copy" id="dnth-modal-copy-email" data-email="<?php echo esc_attr( $contact_email ); ?>">
						<?php esc_html_e( 'Copy', 'devnahian' ); ?>
					</button>
				</div>

				<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-hire-modal-item">
					<span class="dnth-hire-modal-item-left">
						<span class="dnth-hire-modal-icon" aria-hidden="true">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						</span>
						<span class="dnth-hire-modal-meta">
							<small><?php esc_html_e( 'WhatsApp / Phone', 'devnahian' ); ?></small>
							<strong><?php echo esc_html( $contact_phone ); ?></strong>
						</span>
					</span>
				</a>

				<div class="dnth-hire-modal-item">
					<span class="dnth-hire-modal-item-left">
						<span class="dnth-hire-modal-icon" aria-hidden="true">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
						<span class="dnth-hire-modal-meta">
							<small><?php esc_html_e( 'Location', 'devnahian' ); ?></small>
							<strong><?php esc_html_e( 'Sylhet, Bangladesh', 'devnahian' ); ?></strong>
						</span>
					</span>
				</div>

				<a href="<?php echo esc_url( $wporg_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-hire-modal-item">
					<span class="dnth-hire-modal-item-left">
						<span class="dnth-hire-modal-icon" aria-hidden="true">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
						</span>
						<span class="dnth-hire-modal-meta">
							<small><?php esc_html_e( 'WordPress.org', 'devnahian' ); ?></small>
							<strong>@nahian91 &nearr;</strong>
						</span>
					</span>
				</a>
			</div>

			<div class="dnth-hire-modal-actions">
				<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa dnth-btn-sm">
					<?php esc_html_e( 'Chat on WhatsApp', 'devnahian' ); ?>
				</a>
				<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-primary dnth-btn-sm">
					<?php esc_html_e( 'Send Email', 'devnahian' ); ?>
				</a>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm">
					<?php esc_html_e( 'Call Now', 'devnahian' ); ?>
				</a>
			</div>
		</div>
	</div>