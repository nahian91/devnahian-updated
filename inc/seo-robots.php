<?php
/**
 * Meta description fallback and clean robots.txt directives for devnahian.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check if a major SEO plugin is already managing meta descriptions.
 *
 * @return bool
 */
function devnahian_seo_has_active_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' );
}

/**
 * Output a concise <meta name="description"> tag when none is present.
 */
function devnahian_output_fallback_meta_description() {
	if ( is_admin() || is_feed() || devnahian_seo_has_active_plugin() ) {
		return;
	}

	$raw = (string) get_bloginfo( 'description' );

	if ( is_singular() ) {
		$post_obj = get_queried_object();
		if ( $post_obj instanceof WP_Post ) {
			$excerpt = wp_strip_all_tags( strip_shortcodes( get_the_excerpt( $post_obj ) ) );
			$content = wp_strip_all_tags( strip_shortcodes( (string) $post_obj->post_content ) );
			$raw     = '' !== trim( $excerpt ) ? $excerpt : $content;
		}
	}

	$clean = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $raw ) ) );
	if ( '' === $clean ) {
		return;
	}

	if ( mb_strlen( $clean ) > 155 ) {
		$cut = mb_substr( $clean, 0, 155 );
		$pos = mb_strrpos( $cut, ' ' );
		if ( false !== $pos && $pos > 60 ) {
			$cut = mb_substr( $cut, 0, $pos );
		}
		$clean = rtrim( $cut, '.,;:- ' ) . '…';
	}

	echo '<meta name="description" content="' . esc_attr( $clean ) . "\" />\n";
}
add_action( 'wp_head', 'devnahian_output_fallback_meta_description', 6 );

/**
 * Return clean robots.txt rules for crawlers.
 *
 * @param string $output Default robots.txt output.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function devnahian_filter_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return "User-agent: *\nDisallow: /\n";
	}

	$lines = array(
		'User-agent: *',
		'Allow: /',
		'Disallow: /wp-admin/',
		'Allow: /wp-admin/admin-ajax.php',
		'Disallow: /wp-login.php',
		'Disallow: /?s=',
		'Disallow: /search/',
		'',
		'Sitemap: ' . esc_url_raw( home_url( '/wp-sitemap.xml' ) ),
	);

	return implode( "\n", $lines ) . "\n";
}
add_filter( 'robots_txt', 'devnahian_filter_robots_txt', 99, 2 );