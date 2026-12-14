<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$footer_avatar_url = 'https://devnahian.com/wp-content/uploads/2024/03/409467863_1380508055885808_9019065517507342387_n.jpg';
?>

	<!-- Footer -->
	<footer class="dnth-footer" role="contentinfo" itemscope itemtype="https://schema.org/WPFooter">
		<div class="dnth-container dnth-footer-grid">
			<!-- Column 1: About -->
			<div class="dnth-footer-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dnth-footer-brand" rel="home">
					<span class="dnth-footer-avatar-wrap">
						<img class="dnth-footer-avatar" src="<?php echo esc_url( $footer_avatar_url ); ?>" width="48" height="48" alt="<?php esc_attr_e( 'Abdullah Nahian - WordPress Full-Stack Developer', 'devnahian' ); ?>" loading="lazy" decoding="async">
					</span>
					<span class="dnth-footer-brand-text">
						<strong><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
						<span><?php esc_html_e( 'WordPress Full-Stack Developer', 'devnahian' ); ?></span>
					</span>
				</a>
				<p style="font-size:14px;line-height:1.75;max-width:340px;margin:0;">
					<?php esc_html_e( 'I am a web developer and freelancer with a passion for teaching, creating video tutorials, and blogging about web development to help others learn and understand the subject more effectively.', 'devnahian' ); ?>
				</p>
			</div>

			<!-- Column 2: Popular Courses (WordPress Menu: footer-1) -->
			<nav class="dnth-footer-col" aria-label="<?php esc_attr_e( 'Popular Courses', 'devnahian' ); ?>">
				<p class="dnth-footer-title" style="font-weight:700;margin-top:0;"><?php esc_html_e( 'Popular Courses', 'devnahian' ); ?></p>
				<?php
				if ( has_nav_menu( 'footer-1' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-1',
							'menu_class'     => 'dnth-footer-menu',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				}
				?>
			</nav>

			<!-- Column 3: Quick Links (WordPress Menu: footer-2) -->
			<nav class="dnth-footer-col" aria-label="<?php esc_attr_e( 'Quick Links', 'devnahian' ); ?>">
				<p class="dnth-footer-title" style="font-weight:700;margin-top:0;"><?php esc_html_e( 'Quick Links', 'devnahian' ); ?></p>
				<?php
				if ( has_nav_menu( 'footer-2' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-2',
							'menu_class'     => 'dnth-footer-menu',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				}
				?>
			</nav>

			<!-- Column 4: Contact Me with Equal Rows & SVG Icons -->
			<div class="dnth-footer-col">
				<p class="dnth-footer-title" style="font-weight:700;margin-top:0;"><?php esc_html_e( 'Contact Me', 'devnahian' ); ?></p>
				<address style="font-style:normal;">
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
							<a href="https://www.facebook.com/nahian01/" target="_blank" rel="noopener noreferrer me" class="dnth-footer-contact-row">
								<span class="dnth-footer-contact-icon" aria-hidden="true">
									<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
										<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
									</svg>
								</span>
								<span class="dnth-footer-contact-label"><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></span>
							</a>
						</li>
						<li>
							<a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer me" class="dnth-footer-contact-row">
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
				</address>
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

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>