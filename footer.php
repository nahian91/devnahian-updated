<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

$footer_avatar_url = 'https://devnahian.com/wp-content/uploads/2024/03/409467863_1380508055885808_9019065517507342387_n.jpg';
?>

	<style>
		/* ==========================================================================
		   DNTH FOOTER, CENTERED DARK MODE SWITCHER & MOBILE DOCK STYLES
		   ========================================================================== */
		.dnth-footer {
			background: #050811;
			color: #94a3b8;
			padding-top: 64px;
			border-top: 1px solid rgba(255, 255, 255, 0.08);
		}

		.dnth-footer-grid {
			display: grid;
			grid-template-columns: 1.45fr 1fr 1fr 1.25fr;
			gap: 36px;
			padding-bottom: 48px;
		}

		.dnth-footer-brand {
			display: inline-flex;
			align-items: center;
			gap: 11px;
			margin-bottom: 14px;
			color: #ffffff;
			text-decoration: none;
		}

		.dnth-footer-avatar-wrap {
			width: 42px;
			height: 42px;
			border-radius: 12px;
			overflow: hidden;
			border: 1.5px solid #38bdf8;
			background: #0f172a;
			flex-shrink: 0;
		}

		.dnth-footer-avatar {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		.dnth-footer-brand-text strong {
			display: block;
			color: #ffffff;
			font-size: 17px;
			font-weight: 800;
			letter-spacing: -0.4px;
			line-height: 1.15;
		}

		.dnth-footer-brand-text span {
			display: block;
			color: #38bdf8;
			font-size: 11px;
			font-weight: 600;
			margin-top: 2px;
		}

		.dnth-footer-col h4 {
			color: #ffffff;
			font-size: 15px;
			font-weight: 700;
			margin: 0 0 14px;
		}

		.dnth-footer-col ul,
		.dnth-footer-menu {
			list-style: none;
			margin: 0;
			padding: 0;
			display: flex;
			flex-direction: column;
			gap: 10px;
			font-size: 14px;
		}

		.dnth-footer-col li,
		.dnth-footer-menu li {
			margin: 0;
			padding: 0;
		}

		.dnth-footer-col a,
		.dnth-footer-menu a {
			display: inline-flex;
			align-items: center;
			gap: 9px;
			color: #94a3b8;
			text-decoration: none;
			padding: 2px 0;
			transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
		}

		.dnth-footer-col a:hover,
		.dnth-footer-menu a:hover {
			color: #38bdf8;
		}

		.dnth-footer-contact {
			gap: 8px !important;
		}

		.dnth-footer-contact li {
			display: block;
		}

		.dnth-footer-contact-row {
			display: flex !important;
			align-items: center;
			gap: 10px;
			width: 100%;
			min-height: 44px;
			padding: 7px 11px !important;
			border-radius: 11px;
			background: rgba(255, 255, 255, 0.035);
			border: 1px solid rgba(255, 255, 255, 0.08);
			color: #e2e8f0 !important;
			text-decoration: none;
			font-size: 13px;
			font-weight: 500;
		}

		a.dnth-footer-contact-row:hover {
			background: rgba(14, 165, 233, 0.14);
			border-color: rgba(56, 189, 248, 0.38);
			color: #7dd3fc !important;
		}

		.dnth-footer-contact-icon {
			width: 30px;
			height: 30px;
			border-radius: 8px;
			background: rgba(56, 189, 248, 0.12);
			border: 1px solid rgba(56, 189, 248, 0.24);
			color: #38bdf8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}

		.dnth-footer-contact-label {
			flex: 1;
			min-width: 0;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}

		.dnth-footer-bottom {
			border-top: 1px solid rgba(255, 255, 255, 0.08);
			padding: 20px 0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 12px;
			font-size: 13px;
			color: #64748b;
		}

		.dnth-back-top {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			color: #94a3b8;
			text-decoration: none;
			font-weight: 600;
			padding: 6px 12px;
			border-radius: 8px;
			background: rgba(255, 255, 255, 0.05);
			border: 1px solid rgba(255, 255, 255, 0.1);
			transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
		}

		.dnth-back-top:hover {
			color: #ffffff;
			border-color: #38bdf8;
		}

		/* Fixed Bottom-Center Dark Mode Switcher (Default: Light) */
		.dnth-theme-toggle {
			position: fixed;
			left: 50%;
			bottom: 16px;
			transform: translateX(-50%);
			z-index: 150;
			display: inline-flex;
			align-items: center;
			gap: 8px;
			min-height: 42px;
			padding: 8px 16px;
			border-radius: 999px;
			background: var(--dnth-bg-surface, #ffffff);
			color: var(--dnth-text-heading, #0f172a);
			border: 1px solid var(--dnth-border, #e2e8f0);
			font-family: inherit;
			font-size: 12.5px;
			font-weight: 700;
			white-space: nowrap;
			cursor: pointer;
			transition: border-color 0.22s cubic-bezier(0.22, 1, 0.36, 1), transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
		}

		.dnth-theme-toggle:hover {
			border-color: var(--dnth-primary, #0ea5e9);
			transform: translate(-50%, -2px);
		}

		.dnth-theme-icon {
			width: 24px;
			height: 24px;
			border-radius: 50%;
			background: var(--dnth-primary-soft, #e0f2fe);
			color: var(--dnth-primary-dark, #0284c7);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}

		/* Mobile Thumb Bottom Dock */
		.dnth-mobile-dock {
			display: none;
			position: fixed;
			left: 0;
			right: 0;
			bottom: 0;
			z-index: 140;
			background: var(--dnth-bg-header, rgba(255, 255, 255, 0.92));
			backdrop-filter: blur(16px);
			-webkit-backdrop-filter: blur(16px);
			border-top: 1px solid var(--dnth-border, #e2e8f0);
			padding: 6px 8px calc(6px + env(safe-area-inset-bottom));
		}

		.dnth-mobile-dock-grid {
			display: grid;
			grid-template-columns: repeat(5, 1fr);
			gap: 4px;
		}

		.dnth-dock-item {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			min-height: 48px;
			border-radius: 10px;
			background: transparent;
			border: none;
			color: var(--dnth-text-muted, #64748b);
			text-decoration: none;
			font-family: inherit;
			font-size: 10.5px;
			font-weight: 700;
			gap: 3px;
			cursor: pointer;
		}

		.dnth-dock-item.dnth-active,
		.dnth-dock-item:hover {
			color: var(--dnth-primary-dark, #0284c7);
			background: var(--dnth-primary-soft, #e0f2fe);
		}

		@media (max-width: 1024px) {
			.dnth-footer-grid {
				grid-template-columns: repeat(2, 1fr);
			}
		}

		@media (max-width: 768px) {
			body {
				padding-bottom: calc(64px + env(safe-area-inset-bottom));
			}
			.dnth-mobile-dock {
				display: block;
			}
			.dnth-theme-toggle {
				left: 50%;
				bottom: calc(74px + env(safe-area-inset-bottom));
				transform: translateX(-50%);
				padding: 7px 14px;
				min-height: 38px;
				font-size: 12px;
			}
			.dnth-theme-toggle:hover {
				transform: translate(-50%, -2px);
			}
		}

		@media (max-width: 600px) {
			.dnth-footer-grid {
				grid-template-columns: 1fr;
			}
		}
	</style>

	<!-- Footer -->
	<footer class="dnth-footer">
		<div class="dnth-container dnth-footer-grid">
			<!-- Column 1: About -->
			<div class="dnth-footer-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dnth-footer-brand">
					<span class="dnth-footer-avatar-wrap">
						<img class="dnth-footer-avatar" src="<?php echo esc_url( $footer_avatar_url ); ?>" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>" loading="lazy">
					</span>
					<span class="dnth-footer-brand-text">
						<strong><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
						<span><?php esc_html_e( 'WordPress & Web Developer', 'devnahian' ); ?></span>
					</span>
				</a>
				<p style="font-size:14px;line-height:1.75;max-width:340px;margin:0;">
					<?php esc_html_e( 'I am a web developer and freelancer with a passion for teaching, creating video tutorials, and blogging about web development to help others learn and understand the subject more effectively.', 'devnahian' ); ?>
				</p>
			</div>

			<!-- Column 2: Popular Courses (WordPress Menu: footer-1) -->
			<div class="dnth-footer-col">
				<h4><?php esc_html_e( 'Popular Courses', 'devnahian' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-1',
						'menu_class'     => 'dnth-footer-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<!-- Column 3: Quick Links (WordPress Menu: footer-2) -->
			<div class="dnth-footer-col">
				<h4><?php esc_html_e( 'Quick Links', 'devnahian' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-2',
						'menu_class'     => 'dnth-footer-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<!-- Column 4: Contact Me with Equal Rows & SVG Icons -->
			<div class="dnth-footer-col">
				<h4><?php esc_html_e( 'Contact Me', 'devnahian' ); ?></h4>
				<ul class="dnth-footer-contact">
					<li>
						<span class="dnth-footer-contact-row">
							<span class="dnth-footer-contact-icon" aria-hidden="true">
								<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
									<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
									<circle cx="12" cy="10" r="3"/>
								</svg>
							</span>
							<span class="dnth-footer-contact-label"><?php esc_html_e( 'Sylhet, Bangladesh', 'devnahian' ); ?></span>
						</span>
					</li>
					<li>
						<a href="mailto:<?php echo esc_attr( antispambot( 'nahiansylhet@gmail.com' ) ); ?>" class="dnth-footer-contact-row">
							<span class="dnth-footer-contact-icon" aria-hidden="true">
								<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
									<rect x="2" y="4" width="20" height="16" rx="2"/>
									<path d="m22 7-10 6L2 7"/>
								</svg>
							</span>
							<span class="dnth-footer-contact-label"><?php echo esc_html( 'nahiansylhet@gmail.com' ); ?></span>
						</a>
					</li>
					<li>
						<a href="https://wa.me/8801686195607" target="_blank" rel="noopener noreferrer" class="dnth-footer-contact-row">
							<span class="dnth-footer-contact-icon" aria-hidden="true">
								<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
									<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
								</svg>
							</span>
							<span class="dnth-footer-contact-label"><?php echo esc_html( '+880 1686-195607' ); ?></span>
						</a>
					</li>
					<li>
						<a href="https://www.facebook.com/nahian01/" target="_blank" rel="noopener noreferrer" class="dnth-footer-contact-row">
							<span class="dnth-footer-contact-icon" aria-hidden="true">
								<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
									<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
								</svg>
							</span>
							<span class="dnth-footer-contact-label"><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></span>
						</a>
					</li>
					<li>
						<a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer" class="dnth-footer-contact-row">
							<span class="dnth-footer-contact-icon" aria-hidden="true">
								<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
									<circle cx="12" cy="12" r="10"/>
									<path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
								</svg>
							</span>
							<span class="dnth-footer-contact-label"><?php esc_html_e( '@nahian91 on WP.org', 'devnahian' ); ?></span>
						</a>
					</li>
				</ul>
			</div>
		</div>

		<div class="dnth-container dnth-footer-bottom">
			<span>
				<?php
				printf(
					/* translators: %s: Current year. */
					esc_html__( '© %s Abdullah Nahian. All Rights Reserved.', 'devnahian' ),
					esc_html( gmdate( 'Y' ) )
				);
				?>
			</span>
			<a href="#page" class="dnth-back-top" aria-label="<?php esc_attr_e( 'Back to top', 'devnahian' ); ?>">
				<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M12 19V5M5 12l7-7 7 7"/>
				</svg>
				<span><?php esc_html_e( 'Back to Top', 'devnahian' ); ?></span>
			</a>
		</div>
	</footer>

	<!-- Fixed Bottom-Center Dark Mode Switcher (Default: Light) -->
	<button type="button" class="dnth-theme-toggle" id="dnth-theme-toggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'devnahian' ); ?>">
		<span class="dnth-theme-icon" id="dnth-theme-icon" aria-hidden="true">&#9790;</span>
		<span id="dnth-theme-label"><?php esc_html_e( 'Dark Mode', 'devnahian' ); ?></span>
	</button>

	<!-- Thumb-Friendly Mobile Bottom Navigation Bar -->
	<nav class="dnth-mobile-dock" aria-label="<?php esc_attr_e( 'Mobile Quick Navigation', 'devnahian' ); ?>">
		<div class="dnth-mobile-dock-grid">
			<a href="<?php echo esc_url( home_url( '/#dnth-home' ) ); ?>" class="dnth-dock-item dnth-active">
				<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
				<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
			</a>
			<a href="<?php echo esc_url( home_url( '/#dnth-services' ) ); ?>" class="dnth-dock-item">
				<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
				<span><?php esc_html_e( 'Services', 'devnahian' ); ?></span>
			</a>
			<a href="<?php echo esc_url( home_url( '/#dnth-plugins' ) ); ?>" class="dnth-dock-item">
				<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v6m0 0 3-3m-3 3-3-3M4 12h16v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8z"/></svg>
				<span><?php esc_html_e( 'Plugins', 'devnahian' ); ?></span>
			</a>
			<a href="<?php echo esc_url( home_url( '/#dnth-courses' ) ); ?>" class="dnth-dock-item">
				<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
				<span><?php esc_html_e( 'Courses', 'devnahian' ); ?></span>
			</a>
			<button type="button" class="dnth-dock-item" id="dnth-dock-menu-btn" aria-label="<?php esc_attr_e( 'Open menu', 'devnahian' ); ?>">
				<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				<span><?php esc_html_e( 'Menu', 'devnahian' ); ?></span>
			</button>
		</div>
	</nav>

</div><!-- #page -->

<script>
	document.addEventListener('DOMContentLoaded', function () {
		// Light/Dark Theme Switcher (Default: Light)
		const dnthRoot = document.documentElement;
		const dnthThemeBtn = document.getElementById('dnth-theme-toggle');
		const dnthThemeIcon = document.getElementById('dnth-theme-icon');
		const dnthThemeLabel = document.getElementById('dnth-theme-label');

		function dnthApplyTheme(theme) {
			dnthRoot.setAttribute('data-dnth-theme', theme);
			if (theme === 'dark') {
				dnthThemeIcon.innerHTML = '&#9728;';
				dnthThemeLabel.textContent = '<?php echo esc_js( __( 'Light Mode', 'devnahian' ) ); ?>';
			} else {
				dnthThemeIcon.innerHTML = '&#9790;';
				dnthThemeLabel.textContent = '<?php echo esc_js( __( 'Dark Mode', 'devnahian' ) ); ?>';
			}
		}

		const dnthSavedTheme = localStorage.getItem('dnth_theme_preference') || 'light';
		dnthApplyTheme(dnthSavedTheme);

		if (dnthThemeBtn) {
			dnthThemeBtn.addEventListener('click', function () {
				const current = dnthRoot.getAttribute('data-dnth-theme');
				const next = current === 'dark' ? 'light' : 'dark';
				dnthApplyTheme(next);
				localStorage.setItem('dnth_theme_preference', next);
			});
		}

		// Active Section Highlighting for Nav & Mobile Dock
		const dnthSections = document.querySelectorAll('section[id]');
		const dnthNavLinks = document.querySelectorAll('.dnth-nav-pills a, .dnth-dock-item[href]');
		if ('IntersectionObserver' in window && dnthSections.length) {
			const dnthObserver = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						const hash = '#' + entry.target.id;
						dnthNavLinks.forEach(function (a) {
							const href = a.getAttribute('href') || '';
							a.classList.toggle('dnth-active', href === hash || href.endsWith('/' + hash));
						});
					}
				});
			}, { rootMargin: '-35% 0px -55% 0px' });

			dnthSections.forEach(function (sec) { dnthObserver.observe(sec); });
		}
	});
</script>

<?php wp_footer(); ?>

</body>
</html>