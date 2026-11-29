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
?>
<!doctype html>
<html <?php language_attributes(); ?> data-dnth-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
	<meta name="google-adsense-account" content="ca-pub-5810116187271532">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Non-blocking Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="<?php echo esc_url( $fonts_url ); ?>" media="print" onload="this.media='all'">
	<noscript><link rel="stylesheet" href="<?php echo esc_url( $fonts_url ); ?>"></noscript>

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
					<img src="<?php echo esc_url( $brand_img_url ); ?>" width="44" height="44" decoding="async" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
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
							'container'      => false,
							'items_wrap'     => '%3$s',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/#dnth-home' ) ); ?>" class="dnth-active"><?php esc_html_e( 'Home', 'devnahian' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#dnth-services' ) ); ?>"><?php esc_html_e( 'What I Do', 'devnahian' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#dnth-plugins' ) ); ?>"><?php esc_html_e( 'WP Plugins', 'devnahian' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#dnth-courses' ) ); ?>"><?php esc_html_e( 'Courses', 'devnahian' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#dnth-videos' ) ); ?>"><?php esc_html_e( 'Videos', 'devnahian' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#dnth-faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'devnahian' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#dnth-blog' ) ); ?>"><?php esc_html_e( 'Blog', 'devnahian' ); ?></a>
					<?php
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
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/#dnth-home' ) ); ?>"><?php esc_html_e( 'Home', 'devnahian' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#dnth-services' ) ); ?>"><?php esc_html_e( 'What I Do', 'devnahian' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#dnth-plugins' ) ); ?>"><?php esc_html_e( 'WordPress.org Plugins', 'devnahian' ); ?></a>
				<button type="button" class="dnth-hire-trigger dnth-drawer-hire-btn"><?php esc_html_e( 'Hire Me', 'devnahian' ); ?></button>
				<a href="<?php echo esc_url( home_url( '/#dnth-courses' ) ); ?>"><?php esc_html_e( 'Free Courses', 'devnahian' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#dnth-videos' ) ); ?>"><?php esc_html_e( 'Video Tutorials', 'devnahian' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#dnth-faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'devnahian' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/#dnth-blog' ) ); ?>"><?php esc_html_e( 'Latest Articles', 'devnahian' ); ?></a>
				<?php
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