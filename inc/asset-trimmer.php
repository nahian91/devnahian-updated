<?php
/**
 * Conditionally trim unused plugin scripts and styles on non-essential views.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether the current request is a WooCommerce page.
 *
 * @return bool
 */
function devnahian_is_wc_view() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return false;
	}

	return ( function_exists( 'is_woocommerce' ) && is_woocommerce() )
		|| ( function_exists( 'is_cart' ) && is_cart() )
		|| ( function_exists( 'is_checkout' ) && is_checkout() )
		|| ( function_exists( 'is_account_page' ) && is_account_page() );
}

/**
 * Determine whether the current request is a Tutor LMS page.
 *
 * @return bool
 */
function devnahian_is_tutor_view() {
	if ( ! function_exists( 'tutor' ) ) {
		return false;
	}

	$tutor_post_types = array( 'courses', 'lesson', 'tutor_quiz', 'tutor_assignments', 'tutor_zoom_meeting' );

	return is_singular( $tutor_post_types )
		|| is_post_type_archive( $tutor_post_types )
		|| is_tax( array( 'course-category', 'course-tag' ) )
		|| ( function_exists( 'tutor_utils' ) && method_exists( tutor_utils(), 'is_tutor_dashboard' ) && tutor_utils()->is_tutor_dashboard() );
}

/**
 * Dequeue unused WooCommerce and Tutor LMS assets on standard pages and posts.
 */
function devnahian_trim_unused_assets() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}

	if ( ! devnahian_is_wc_view() ) {
		$wc_styles = array(
			'woocommerce-general',
			'woocommerce-layout',
			'woocommerce-smallscreen',
			'wc-blocks-style',
		);
		foreach ( $wc_styles as $handle ) {
			wp_dequeue_style( $handle );
		}

		$wc_scripts = array(
			'woocommerce',
			'wc-add-to-cart',
			'wc-cart-fragments',
			'wc-order-attribution',
			'sourcebuster-js',
			'jquery-blockui',
			'js-cookie',
		);
		foreach ( $wc_scripts as $handle ) {
			wp_dequeue_script( $handle );
		}
	}

	if ( ! devnahian_is_tutor_view() ) {
		$tutor_styles = array(
			'tutor',
			'tutor-front',
			'tutor-frontend',
			'tutor-icon',
			'tutor-pro-front',
			'tutor-pro-enroll',
			'tutor-pro-permission',
			'tutor-prism',
			'tutor-cart-button',
		);
		foreach ( $tutor_styles as $handle ) {
			wp_dequeue_style( $handle );
		}

		$tutor_scripts = array(
			'tutor-script',
			'tutor-front',
			'tutor-frontend',
			'tutor-pro-front',
			'tutor-pro-registrar',
			'tutor-social-share',
			'tutor-prism',
			'tutor-prism-script',
			'tutor-common',
			'jquery-ui-sortable',
			'jquery-ui-mouse',
			'jquery-ui-core',
			'jquery-touch-punch',
			'wp-date',
			'moment',
			'react',
			'react-dom',
			'wp-element',
		);
		foreach ( $tutor_scripts as $handle ) {
			wp_dequeue_script( $handle );
		}

		wp_scripts()->add_data( 'jquery', 'group', 1 );
		wp_scripts()->add_data( 'jquery-core', 'group', 1 );
		wp_scripts()->add_data( 'jquery-migrate', 'group', 1 );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_trim_unused_assets', 999 );

/**
 * Defer front-end jQuery and theme scripts so HTML parsing is not blocked.
 *
 * @param string $tag    Script HTML tag.
 * @param string $handle Script handle.
 * @return string
 */
function devnahian_defer_non_critical_scripts( $tag, $handle ) {
	if ( is_admin() || is_customize_preview() ) {
		return $tag;
	}

	$defer_handles = array(
		'jquery-core',
		'jquery-migrate',
		'devnahian-main',
		'devnahian-script',
		'devnahian-scripts',
	);

	if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, ' defer' ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'devnahian_defer_non_critical_scripts', 10, 2 );