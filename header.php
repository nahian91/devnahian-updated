<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

$dashboard_url = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard/' );
$cart_count    = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$brand_img_url = 'https://devnahian.com/wp-content/uploads/2024/03/409467863_1380508055885808_9019065517507342387_n.jpg';
$contact_email = 'nahiansylhet@gmail.com';
$contact_phone = '+880 1686-195607';
$contact_wa    = 'https://wa.me/8801686195607';
$wporg_url     = 'https://profiles.wordpress.org/nahian91/';
?>
<!doctype html>
<html <?php language_attributes(); ?> data-dnth-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
	<meta name="google-adsense-account" content="ca-pub-5810116187271532">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

	<style>
		/* ==========================================================================
		   1. DNTH DESIGN TOKENS (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
		   ========================================================================== */
		:root,
		[data-dnth-theme="light"] {
			--dnth-bg-page: #f8fafc;
			--dnth-bg-surface: #ffffff;
			--dnth-bg-subtle: #f1f5f9;
			--dnth-bg-elevated: #ffffff;
			--dnth-bg-topbar: #090d16;
			--dnth-bg-header: rgba(255, 255, 255, 0.92);
			--dnth-primary: #0ea5e9;
			--dnth-primary-dark: #0284c7;
			--dnth-primary-soft: #e0f2fe;
			--dnth-primary-border: #bae6fd;
			--dnth-text-heading: #0f172a;
			--dnth-text-body: #475569;
			--dnth-text-muted: #64748b;
			--dnth-border: #e2e8f0;
			--dnth-border-strong: #cbd5e1;
			--dnth-nav-pill-bg: #f1f5f9;
			--dnth-nav-active-bg: #ffffff;
			--dnth-ease: cubic-bezier(0.22, 1, 0.36, 1);
		}

		[data-dnth-theme="dark"] {
			--dnth-bg-page: #050811;
			--dnth-bg-surface: #0b1120;
			--dnth-bg-subtle: #111827;
			--dnth-bg-elevated: #111827;
			--dnth-bg-topbar: #03050a;
			--dnth-bg-header: rgba(11, 17, 32, 0.92);
			--dnth-primary: #38bdf8;
			--dnth-primary-dark: #7dd3fc;
			--dnth-primary-soft: rgba(56, 189, 248, 0.14);
			--dnth-primary-border: rgba(56, 189, 248, 0.3);
			--dnth-text-heading: #f8fafc;
			--dnth-text-body: #cbd5e1;
			--dnth-text-muted: #94a3b8;
			--dnth-border: rgba(255, 255, 255, 0.1);
			--dnth-border-strong: rgba(255, 255, 255, 0.16);
			--dnth-nav-pill-bg: rgba(255, 255, 255, 0.05);
			--dnth-nav-active-bg: rgba(255, 255, 255, 0.12);
		}

		/* ==========================================================================
		   2. BASE RESET & CONTAINER UTILITIES
		   ========================================================================== */
		*,
		*::before,
		*::after {
			box-sizing: border-box;
			box-shadow: none !important;
			text-shadow: none !important;
		}

		html {
			scroll-behavior: smooth;
			scroll-padding-top: 84px;
		}

		body {
			margin: 0;
			font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
			background: var(--dnth-bg-page);
			color: var(--dnth-text-heading);
			line-height: 1.65;
			-webkit-font-smoothing: antialiased;
			-webkit-tap-highlight-color: transparent;
			overflow-x: hidden;
			transition: background-color 0.25s var(--dnth-ease), color 0.25s var(--dnth-ease);
		}

		body.dnth-no-scroll {
			overflow: hidden;
		}

		body.admin-bar .dnth-header {
			top: 32px;
		}

		@media screen and (max-width: 782px) {
			body.admin-bar .dnth-header {
				top: 46px;
			}
		}

		.dnth-container {
			width: 100%;
			max-width: 1240px;
			margin: 0 auto;
			padding: 0 22px;
		}

		/* Top Reading Progress Bar */
		.dnth-scroll-progress {
			position: fixed;
			top: 0;
			left: 0;
			width: 0%;
			height: 2.5px;
			background: linear-gradient(90deg, #0ea5e9, #6366f1);
			z-index: 250;
			pointer-events: none;
		}

		/* ==========================================================================
		   3. UTILITY TOPBAR
		   ========================================================================== */
		.dnth-topbar {
			background: var(--dnth-bg-topbar);
			color: #cbd5e1;
			font-size: 12.5px;
			padding: 8px 0;
			border-bottom: 1px solid rgba(255, 255, 255, 0.08);
		}

		.dnth-topbar-inner {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
		}

		.dnth-topbar-left {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 18px;
		}

		.dnth-topbar-item {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			color: #cbd5e1;
			text-decoration: none;
			min-height: 28px;
			transition: color 0.2s var(--dnth-ease);
		}

		.dnth-topbar-item:hover {
			color: #38bdf8;
		}

		.dnth-topbar-item svg {
			color: #38bdf8;
			flex-shrink: 0;
		}

		.dnth-topbar-right {
			display: flex;
			align-items: center;
			gap: 12px;
		}

		.dnth-live-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 11.5px;
			font-weight: 600;
			color: #34d399;
			background: rgba(16, 185, 129, 0.12);
			border: 1px solid rgba(16, 185, 129, 0.28);
			padding: 2px 10px;
			border-radius: 999px;
		}

		.dnth-live-dot {
			width: 6px;
			height: 6px;
			border-radius: 50%;
			background: #34d399;
			animation: dnthPulse 2s infinite;
		}

		@keyframes dnthPulse {
			0%, 100% { opacity: 1; transform: scale(1); }
			50% { opacity: 0.45; transform: scale(0.85); }
		}

		.dnth-socials {
			display: flex;
			align-items: center;
			gap: 6px;
		}

		.dnth-socials a {
			width: 28px;
			height: 28px;
			border-radius: 7px;
			background: rgba(255, 255, 255, 0.07);
			border: 1px solid rgba(255, 255, 255, 0.1);
			color: #e2e8f0;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 11px;
			font-weight: 700;
			transition: all 0.2s var(--dnth-ease);
		}

		.dnth-socials a:hover {
			background: #0ea5e9;
			border-color: #0ea5e9;
			color: #fff;
		}

		/* ==========================================================================
		   4. STICKY GLASS HEADER & NAVIGATION PILLS
		   ========================================================================== */
		.dnth-header {
			position: sticky;
			top: 0;
			z-index: 100;
			background: var(--dnth-bg-header);
			backdrop-filter: blur(18px);
			-webkit-backdrop-filter: blur(18px);
			border-bottom: 1px solid var(--dnth-border);
		}

		.dnth-header-inner {
			display: flex;
			align-items: center;
			justify-content: space-between;
			height: 76px;
			gap: 14px;
		}

		.dnth-brand {
			display: inline-flex;
			align-items: center;
			gap: 11px;
			color: var(--dnth-text-heading);
			text-decoration: none;
			min-width: 0;
		}

		.dnth-brand-logo {
			width: 40px;
			height: 40px;
			border-radius: 12px;
			overflow: hidden;
			border: 1.5px solid var(--dnth-primary);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			background: var(--dnth-bg-subtle);
			flex-shrink: 0;
		}

		.dnth-brand-logo img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		.dnth-brand-text {
			min-width: 0;
		}

		.dnth-brand-text strong {
			display: block;
			font-size: 17px;
			font-weight: 800;
			letter-spacing: -0.4px;
			line-height: 1.15;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}

		.dnth-brand-text span {
			display: block;
			font-size: 11px;
			font-weight: 600;
			color: var(--dnth-primary-dark);
			white-space: nowrap;
		}

		/* Primary Nav Pills (Supports both wp_nav_menu <li><a> and static <a>) */
		.dnth-nav-pills {
			display: flex;
			align-items: center;
			gap: 4px;
			background: var(--dnth-nav-pill-bg);
			border: 1px solid var(--dnth-border);
			padding: 5px;
			border-radius: 12px;
		}

		.dnth-nav-pills li {
			list-style: none;
			margin: 0;
			padding: 0;
		}

		.dnth-nav-pills a {
			display: inline-block;
			color: var(--dnth-text-body);
			text-decoration: none;
			font-size: 13.5px;
			font-weight: 600;
			padding: 7px 13px;
			border-radius: 8px;
			transition: all 0.2s var(--dnth-ease);
		}

		.dnth-nav-pills a:hover {
			color: var(--dnth-text-heading);
			background: var(--dnth-nav-active-bg);
		}

		.dnth-nav-pills a.dnth-active,
		.dnth-nav-pills li.current-menu-item > a,
		.dnth-nav-pills li.current_page_item > a,
		.dnth-nav-pills li.current-menu-ancestor > a {
			background: var(--dnth-primary);
			color: #ffffff;
		}

		[data-dnth-theme="dark"] .dnth-nav-pills a.dnth-active,
		[data-dnth-theme="dark"] .dnth-nav-pills li.current-menu-item > a,
		[data-dnth-theme="dark"] .dnth-nav-pills li.current_page_item > a,
		[data-dnth-theme="dark"] .dnth-nav-pills li.current-menu-ancestor > a {
			background: var(--dnth-primary);
			color: #050811;
		}

		/* Header Buttons */
		.dnth-header-actions {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-shrink: 0;
		}

		.dnth-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			min-height: 44px;
			padding: 11px 20px;
			border-radius: 12px;
			font-family: inherit;
			font-size: 14px;
			font-weight: 700;
			text-decoration: none;
			border: 1px solid transparent;
			cursor: pointer;
			transition: all 0.22s var(--dnth-ease);
		}

		.dnth-btn:active {
			transform: scale(0.98);
		}

		.dnth-btn-sm {
			min-height: 38px;
			padding: 8px 15px;
			font-size: 13px;
			border-radius: 10px;
		}

		.dnth-btn-dashboard {
			background: var(--dnth-primary-soft);
			color: var(--dnth-primary-dark);
			border-color: var(--dnth-primary-border);
		}

		.dnth-btn-dashboard:hover {
			background: #0ea5e9;
			border-color: #0ea5e9;
			color: #fff;
		}

		.dnth-btn-primary {
			background: linear-gradient(135deg, #0ea5e9, #3b82f6);
			color: #fff;
			border-color: rgba(255, 255, 255, 0.16);
		}

		.dnth-btn-primary:hover {
			background: linear-gradient(135deg, #0284c7, #2563eb);
			color: #fff;
			transform: translateY(-1px);
		}

		.dnth-btn-outline {
			background: var(--dnth-bg-surface);
			color: var(--dnth-text-heading);
			border-color: var(--dnth-border-strong);
		}

		.dnth-btn-outline:hover {
			border-color: var(--dnth-primary);
			color: var(--dnth-primary-dark);
			transform: translateY(-1px);
		}

		.dnth-btn-wa {
			background: #16a34a;
			color: #fff;
		}

		.dnth-btn-wa:hover {
			background: #15803d;
			color: #fff;
			transform: translateY(-1px);
		}

		.dnth-mobile-toggle {
			display: none;
			width: 42px;
			height: 42px;
			border-radius: 10px;
			background: var(--dnth-bg-subtle);
			border: 1px solid var(--dnth-border);
			color: var(--dnth-text-heading);
			align-items: center;
			justify-content: center;
			cursor: pointer;
		}

		/* ==========================================================================
		   5. FULL-HEIGHT MOBILE SLIDE-OVER DRAWER
		   ========================================================================== */
		.dnth-drawer-backdrop {
			position: fixed;
			inset: 0;
			background: rgba(5, 8, 17, 0.65);
			backdrop-filter: blur(4px);
			z-index: 180;
			display: none;
		}

		.dnth-drawer-backdrop.dnth-open {
			display: block;
		}

		.dnth-drawer {
			position: fixed;
			top: 0;
			right: 0;
			bottom: 0;
			width: min(320px, 86vw);
			background: var(--dnth-bg-surface);
			border-left: 1px solid var(--dnth-border);
			z-index: 190;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 16px;
			transform: translateX(100%);
			transition: transform 0.28s var(--dnth-ease);
		}

		.dnth-drawer.dnth-open {
			transform: translateX(0);
		}

		.dnth-drawer-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding-bottom: 14px;
			border-bottom: 1px solid var(--dnth-border);
		}

		.dnth-drawer-links {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}

		.dnth-drawer-links li {
			list-style: none;
			margin: 0;
			padding: 0;
		}

		.dnth-drawer-links a {
			display: flex;
			align-items: center;
			justify-content: space-between;
			min-height: 44px;
			padding: 10px 14px;
			border-radius: 10px;
			font-size: 15px;
			font-weight: 600;
			color: var(--dnth-text-body);
			text-decoration: none;
		}

		.dnth-drawer-links a:hover {
			background: var(--dnth-primary-soft);
			color: var(--dnth-primary-dark);
		}

		.dnth-drawer-links a.dnth-active,
		.dnth-drawer-links li.current-menu-item > a,
		.dnth-drawer-links li.current_page_item > a {
			background: var(--dnth-primary);
			color: #ffffff;
		}

		[data-dnth-theme="dark"] .dnth-drawer-links a.dnth-active,
		[data-dnth-theme="dark"] .dnth-drawer-links li.current-menu-item > a,
		[data-dnth-theme="dark"] .dnth-drawer-links li.current_page_item > a {
			background: var(--dnth-primary);
			color: #050811;
		}

		.dnth-drawer-foot {
			margin-top: auto;
			padding-top: 16px;
			border-top: 1px solid var(--dnth-border);
			display: flex;
			flex-direction: column;
			gap: 10px;
		}

		/* ==========================================================================
		   6. HIRE ME CONTACT POPUP MODAL
		   ========================================================================== */
		.dnth-hire-modal-backdrop {
			position: fixed;
			inset: 0;
			z-index: 230;
			display: none;
			align-items: center;
			justify-content: center;
			padding: 18px;
			background: rgba(5, 8, 17, 0.72);
			backdrop-filter: blur(8px);
			-webkit-backdrop-filter: blur(8px);
		}

		.dnth-hire-modal-backdrop.dnth-open {
			display: flex;
		}

		.dnth-hire-modal-card {
			position: relative;
			width: 100%;
			max-width: 560px;
			border-radius: 22px;
			background: var(--dnth-bg-surface);
			border: 1px solid var(--dnth-border-strong);
			padding: 26px;
			color: var(--dnth-text-heading);
			overflow: hidden;
		}

		.dnth-hire-modal-card::before {
			content: "";
			position: absolute;
			top: 0;
			left: 24px;
			right: 24px;
			height: 3px;
			background: linear-gradient(90deg, #0ea5e9, #6366f1);
		}

		.dnth-hire-modal-head {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 14px;
			padding-bottom: 16px;
			border-bottom: 1px solid var(--dnth-border);
		}

		.dnth-hire-modal-badge {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 4px 11px;
			border-radius: 999px;
			background: rgba(16, 185, 129, 0.12);
			border: 1px solid rgba(16, 185, 129, 0.28);
			color: #059669;
			font-size: 11.5px;
			font-weight: 700;
			margin-bottom: 8px;
		}

		[data-dnth-theme="dark"] .dnth-hire-modal-badge {
			color: #34d399;
		}

		.dnth-hire-modal-title {
			margin: 0;
			font-size: 21px;
			font-weight: 800;
			letter-spacing: -0.4px;
			color: var(--dnth-text-heading);
		}

		.dnth-hire-modal-sub {
			margin: 5px 0 0;
			font-size: 13.5px;
			color: var(--dnth-text-body);
			line-height: 1.55;
		}

		.dnth-hire-modal-close {
			width: 38px;
			height: 38px;
			border-radius: 10px;
			border: 1px solid var(--dnth-border);
			background: var(--dnth-bg-subtle);
			color: var(--dnth-text-heading);
			font-size: 20px;
			line-height: 1;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			transition: all 0.2s var(--dnth-ease);
		}

		.dnth-hire-modal-close:hover {
			border-color: var(--dnth-primary);
			color: var(--dnth-primary-dark);
		}

		.dnth-hire-modal-list {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
			margin: 20px 0;
		}

		.dnth-hire-modal-item {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			padding: 12px 14px;
			border-radius: 14px;
			background: var(--dnth-bg-subtle);
			border: 1px solid var(--dnth-border);
			color: var(--dnth-text-heading);
			text-decoration: none;
			min-width: 0;
			transition: border-color 0.2s var(--dnth-ease), transform 0.2s var(--dnth-ease);
		}

		a.dnth-hire-modal-item:hover {
			border-color: var(--dnth-primary);
			transform: translateY(-2px);
		}

		.dnth-hire-modal-item-left {
			display: flex;
			align-items: center;
			gap: 10px;
			min-width: 0;
			color: inherit;
			text-decoration: none;
			flex: 1;
		}

		.dnth-hire-modal-icon {
			width: 36px;
			height: 36px;
			border-radius: 10px;
			background: var(--dnth-primary-soft);
			border: 1px solid var(--dnth-primary-border);
			color: var(--dnth-primary-dark);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}

		.dnth-hire-modal-meta {
			min-width: 0;
		}

		.dnth-hire-modal-meta small {
			display: block;
			font-family: 'JetBrains Mono', monospace;
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			color: var(--dnth-text-muted);
		}

		.dnth-hire-modal-meta strong {
			display: block;
			font-size: 13px;
			font-weight: 700;
			color: var(--dnth-text-heading);
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}

		.dnth-hire-modal-copy {
			padding: 5px 9px;
			border-radius: 7px;
			border: 1px solid var(--dnth-border-strong);
			background: var(--dnth-bg-surface);
			color: var(--dnth-text-heading);
			font-family: 'JetBrains Mono', monospace;
			font-size: 11px;
			font-weight: 700;
			cursor: pointer;
			flex-shrink: 0;
		}

		.dnth-hire-modal-copy:hover {
			border-color: var(--dnth-primary);
			color: var(--dnth-primary-dark);
		}

		.dnth-hire-modal-actions {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 10px;
		}

		/* ==========================================================================
		   7. HEADER RESPONSIVE BREAKPOINTS
		   ========================================================================== */
		@media (max-width: 1024px) {
			.dnth-nav-pills {
				display: none;
			}
			.dnth-mobile-toggle {
				display: inline-flex;
			}
		}

		@media (max-width: 768px) {
			.dnth-topbar-item-hide-sm,
			.dnth-live-pill {
				display: none;
			}
			.dnth-header-inner {
				height: 66px;
			}
			.dnth-brand-text span,
			.dnth-btn-hire-header {
				display: none;
			}
		}

		@media (max-width: 600px) {
			.dnth-container {
				padding: 0 16px;
			}
			.dnth-hire-modal-card {
				padding: 20px 18px;
			}
			.dnth-hire-modal-list,
			.dnth-hire-modal-actions {
				grid-template-columns: 1fr;
			}
		}
	</style>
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
					<img src="<?php echo esc_url( $brand_img_url ); ?>" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
				</span>
				<span class="dnth-brand-text">
					<strong><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
					<span><?php esc_html_e( 'WordPress & Web Developer', 'devnahian' ); ?></span>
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
				<?php if ( $cart_count > 0 ) : ?>
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm" aria-label="<?php esc_attr_e( 'View shopping cart', 'devnahian' ); ?>">
						<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
						<span><?php echo absint( $cart_count ); ?></span>
					</a>
				<?php endif; ?>

				<?php if ( is_user_logged_in() ) :
					$current_user = wp_get_current_user();
					?>
					<a href="<?php echo esc_url( $dashboard_url ); ?>" class="dnth-btn dnth-btn-dashboard dnth-btn-sm">
						<?php echo get_avatar( $current_user->ID, 22, '', '', array( 'style' => 'border-radius:50%;' ) ); ?>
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
					<img src="<?php echo esc_url( $brand_img_url ); ?>" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
				</span>
				<span class="dnth-brand-text">
					<strong><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
					<span><?php esc_html_e( 'Menu', 'devnahian' ); ?></span>
				</span>
			</div>
			<button type="button" class="dnth-mobile-toggle" style="display:inline-flex;" id="dnth-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'devnahian' ); ?>">&times;</button>
		</div>

		<nav class="dnth-drawer-links">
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
				<button type="button" class="dnth-hire-trigger" style="width:100%;text-align:left;background:none;border:0;font-family:inherit;font-size:15px;font-weight:600;color:var(--dnth-text-body);padding:10px 14px;border-radius:10px;cursor:pointer;"><?php esc_html_e( 'Hire Me', 'devnahian' ); ?></button>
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
				<?php printf( esc_html__( 'WhatsApp %s', 'devnahian' ), esc_html( $contact_phone ) ); ?>
			</a>
		</div>
	</aside>

	<!-- Hire Me Popup Modal -->
	<div class="dnth-hire-modal-backdrop" id="dnth-hire-modal" role="dialog" aria-modal="true" aria-labelledby="dnth-hire-modal-title">
		<div class="dnth-hire-modal-card">
			<div class="dnth-hire-modal-head">
				<div>
					<span class="dnth-hire-modal-badge">
						<span class="dnth-live-dot" style="background:#10b981;animation:none;"></span>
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
					</a>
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

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			// Scroll Progress Bar
			const dnthProgress = document.getElementById('dnth-scroll-progress');
			window.addEventListener('scroll', function () {
				if (!dnthProgress) return;
				const scrollTop = window.scrollY;
				const docHeight = document.documentElement.scrollHeight - window.innerHeight;
				const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
				dnthProgress.style.width = pct + '%';
			}, { passive: true });

			// Mobile Slide-Over Drawer
			const dnthDrawer = document.getElementById('dnth-drawer');
			const dnthBackdrop = document.getElementById('dnth-drawer-backdrop');
			const dnthOpenBtns = [
				document.getElementById('dnth-mobile-toggle'),
				document.getElementById('dnth-dock-menu-btn')
			];
			const dnthCloseDrawerBtn = document.getElementById('dnth-drawer-close');

			function dnthSetDrawer(open) {
				if (!dnthDrawer || !dnthBackdrop) return;
				dnthDrawer.classList.toggle('dnth-open', open);
				dnthBackdrop.classList.toggle('dnth-open', open);
				document.body.classList.toggle('dnth-no-scroll', open);
				dnthOpenBtns.forEach(function (btn) {
					if (btn) btn.setAttribute('aria-expanded', String(open));
				});
			}

			dnthOpenBtns.forEach(function (btn) {
				if (btn) btn.addEventListener('click', function () { dnthSetDrawer(true); });
			});
			if (dnthCloseDrawerBtn) dnthCloseDrawerBtn.addEventListener('click', function () { dnthSetDrawer(false); });
			if (dnthBackdrop) dnthBackdrop.addEventListener('click', function () { dnthSetDrawer(false); });
			if (dnthDrawer) {
				dnthDrawer.querySelectorAll('a').forEach(function (link) {
					link.addEventListener('click', function () { dnthSetDrawer(false); });
				});
			}

			// Hire Me Modal
			const dnthHireModal = document.getElementById('dnth-hire-modal');
			const dnthHireClose = document.getElementById('dnth-hire-modal-close');
			const dnthCopyEmailBtn = document.getElementById('dnth-modal-copy-email');

			function dnthOpenHireModal() {
				if (!dnthHireModal) return;
				dnthSetDrawer(false);
				dnthHireModal.classList.add('dnth-open');
				document.body.classList.add('dnth-no-scroll');
			}

			function dnthCloseHireModal() {
				if (!dnthHireModal) return;
				dnthHireModal.classList.remove('dnth-open');
				if (!dnthDrawer || !dnthDrawer.classList.contains('dnth-open')) {
					document.body.classList.remove('dnth-no-scroll');
				}
			}

			document.querySelectorAll('.dnth-hire-trigger').forEach(function (el) {
				el.addEventListener('click', function (e) {
					e.preventDefault();
					dnthOpenHireModal();
				});
			});

			if (dnthHireClose) dnthHireClose.addEventListener('click', dnthCloseHireModal);
			if (dnthHireModal) {
				dnthHireModal.addEventListener('click', function (e) {
					if (e.target === dnthHireModal) dnthCloseHireModal();
				});
			}

			if (dnthCopyEmailBtn && navigator.clipboard) {
				dnthCopyEmailBtn.addEventListener('click', function () {
					const emailVal = dnthCopyEmailBtn.getAttribute('data-email');
					navigator.clipboard.writeText(emailVal).then(function () {
						dnthCopyEmailBtn.textContent = '<?php echo esc_js( __( 'Copied!', 'devnahian' ) ); ?>';
						setTimeout(function () {
							dnthCopyEmailBtn.textContent = '<?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?>';
						}, 1800);
					});
				});
			}

			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') {
					dnthCloseHireModal();
					dnthSetDrawer(false);
				}
			});
		});
	</script>