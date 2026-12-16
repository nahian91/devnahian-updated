<?php
/**
 * Devnahian functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'DEVNAHIAN_VERSION' ) ) {
	define( 'DEVNAHIAN_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function devnahian_setup() {
	load_theme_textdomain( 'devnahian', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails', array( 'post', 'tutorial', 'themes', 'plugins', 'projects' ) );

	register_nav_menus(
		array(
			'menu-1'   => esc_html__( 'Primary', 'devnahian' ),
			'footer-1' => esc_html__( 'Footer 1', 'devnahian' ),
			'footer-2' => esc_html__( 'Footer 2', 'devnahian' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'devnahian_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'devnahian_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * @global int $content_width
 */
function devnahian_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'devnahian_content_width', 640 );
}
add_action( 'after_setup_theme', 'devnahian_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function devnahian_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'devnahian' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'devnahian' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'devnahian_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function devnahian_scripts() {
	wp_enqueue_style(
		'devnahian-theme-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array(),
		DEVNAHIAN_VERSION,
		'all'
	);

	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style(
		'devnahian-google-font',
		'https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap',
		array(),
		null,
		'all'
	);

	wp_enqueue_script(
		'devnahian-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array( 'jquery' ),
		DEVNAHIAN_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_scripts' );

// Modular theme includes.
require get_template_directory() . '/inc/custom-post.php';
require get_template_directory() . '/inc/theme-collection-block.php';
require get_template_directory() . '/inc/php-code-highlighter.php';
require get_template_directory() . '/inc/asset-trimmer.php';
require get_template_directory() . '/inc/analytics.php';

/**
 * Block obvious bad scraper/CLI User-Agents on front-end requests.
 */
function devnahian_block_obvious_bad_bots() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_robots() ) {
		return;
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === trim( $ua ) ) {
		wp_die(
			esc_html__( 'Forbidden', 'devnahian' ),
			esc_html__( 'Forbidden', 'devnahian' ),
			array( 'response' => 403 )
		);
	}

	if ( preg_match( '/(Googlebot|bingbot|DuckDuckBot|Slurp)/i', $ua ) ) {
		return;
	}

	$blocked_patterns = array(
		'Bytespider',
		'GPTBot',
		'ClaudeBot',
		'CCBot',
		'AhrefsBot',
		'SemrushBot',
		'MJ12bot',
		'DotBot',
		'python-requests',
		'Go-http-client',
		'curl/',
		'Wget/',
	);

	foreach ( $blocked_patterns as $pattern ) {
		if ( false !== stripos( $ua, $pattern ) ) {
			wp_die(
				esc_html__( 'Forbidden', 'devnahian' ),
				esc_html__( 'Forbidden', 'devnahian' ),
				array( 'response' => 403 )
			);
		}
	}
}
add_action( 'template_redirect', 'devnahian_block_obvious_bad_bots', 1 );

/**
 * Restrict username registration containing "blogspot".
 *
 * @param string $user_login Username being registered.
 * @return string
 */
function devnahian_restrict_username_registration( $user_login ) {
	if ( preg_match( '/blogspot/i', (string) $user_login ) ) {
		wp_die(
			esc_html__( 'Registration failed: Usernames containing "blogspot" are not allowed.', 'devnahian' ),
			esc_html__( 'Username Restriction Error', 'devnahian' ),
			array( 'back_link' => true )
		);
	}
	return $user_login;
}
add_filter( 'pre_user_login', 'devnahian_restrict_username_registration' );

/**
 * Allow WebP uploads.
 *
 * @param array<string,string> $mime_types Allowed mime types.
 * @return array<string,string>
 */
function devnahian_allow_webp_uploads( $mime_types ) {
	$mime_types['webp'] = 'image/webp';
	return $mime_types;
}
add_filter( 'upload_mimes', 'devnahian_allow_webp_uploads' );

/**
 * Calculate estimated post reading time in minutes.
 *
 * @param int|null $post_id Optional. Post ID. Defaults to current post.
 * @return int
 */
function devnahian_get_post_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$content      = (string) get_post_field( 'post_content', $post_id );
	$word_count   = str_word_count( wp_strip_all_tags( $content ) );
	$reading_time = max( 1, (int) ceil( $word_count / 200 ) );

	return $reading_time;
}

/**
 * Get a clean post excerpt, falling back to post content when empty.
 *
 * @param int|WP_Post|null $post   Post ID or object.
 * @param int              $length Word limit fallback.
 * @return string
 */
function devnahian_get_clean_excerpt( $post = null, $length = 28 ) {
	$post_obj = get_post( $post );
	if ( ! $post_obj ) {
		return '';
	}

	$raw_excerpt = trim( (string) $post_obj->post_excerpt );
	if ( '' !== $raw_excerpt ) {
		$text = wp_strip_all_tags( strip_shortcodes( $raw_excerpt ) );
	} else {
		$text = wp_strip_all_tags( strip_shortcodes( (string) $post_obj->post_content ) );
	}

	$text = (string) preg_replace( '/\s+/', ' ', $text );
	if ( '' === $text ) {
		return '';
	}

	return wp_trim_words( $text, max( 1, (int) $length ), '...' );
}

/**
 * Check if a post with a matching title or slug already exists.
 *
 * @param string $topic Proposed topic or title.
 * @return bool
 */
function devnahian_post_topic_exists( $topic ) {
	global $wpdb;

	$clean_topic = trim( wp_strip_all_tags( (string) $topic ) );
	if ( '' === $clean_topic ) {
		return false;
	}

	$slug = sanitize_title( $clean_topic );
	if ( '' !== $slug ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$slug_exists = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_name = %s LIMIT 1",
				$slug
			)
		);
		if ( $slug_exists ) {
			return true;
		}
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$title_exists = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','draft','pending','future') AND post_title = %s LIMIT 1",
			$clean_topic
		)
	);

	return (bool) $title_exists;
}

/**
 * Remove unnecessary fields from WooCommerce checkout.
 *
 * @param array<string,mixed> $fields Checkout fields.
 * @return array<string,mixed>
 */
function devnahian_remove_checkout_fields( $fields ) {
	unset( $fields['billing']['billing_company'] );
	unset( $fields['billing']['billing_country'] );
	unset( $fields['billing']['billing_address_1'] );
	unset( $fields['billing']['billing_address_2'] );
	unset( $fields['billing']['billing_city'] );
	unset( $fields['billing']['billing_district'] );
	unset( $fields['billing']['billing_postcode'] );
	unset( $fields['order']['order_comments'] );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'devnahian_remove_checkout_fields' );

/**
 * Handle course retake action safely on template_redirect.
 */
function devnahian_handle_course_retake_action() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce verified below when _wpnonce is present.
	if ( ! isset( $_GET['action'] ) || 'retake_course' !== sanitize_text_field( wp_unslash( $_GET['action'] ) ) ) {
		return;
	}

	if ( ! is_user_logged_in() || ! function_exists( 'tutor_utils' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'devnahian_retake_course' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'devnahian' ) );
	}

	$course_id = (int) get_queried_object_id();
	$user_id   = (int) get_current_user_id();

	if ( $course_id > 0 && $user_id > 0 ) {
		tutor_utils()->delete_course_progress( $user_id, $course_id );
		wp_safe_redirect( get_permalink( $course_id ) );
		exit;
	}
}
add_action( 'template_redirect', 'devnahian_handle_course_retake_action' );

/**
 * Disable support for comments and trackbacks in post types.
 */
function devnahian_disable_all_comments() {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}
add_action( 'init', 'devnahian_disable_all_comments', 100 );

/**
 * Close comments and pings on the front-end.
 *
 * @return bool
 */
function devnahian_disable_comments_status() {
	return false;
}
add_filter( 'comments_open', 'devnahian_disable_comments_status', 20, 2 );
add_filter( 'pings_open', 'devnahian_disable_comments_status', 20, 2 );

/**
 * Hide existing comments.
 *
 * @param array<int,mixed> $comments Existing comments.
 * @return array<int,mixed>
 */
function devnahian_disable_comments_hide_existing( $comments ) {
	return array();
}
add_filter( 'comments_array', 'devnahian_disable_comments_hide_existing', 10, 2 );

/**
 * Add Featured Image column to the All Posts admin list.
 *
 * @param array<string,string> $columns   Existing admin columns.
 * @param string               $post_type Current post type slug.
 * @return array<string,string>
 */
function devnahian_add_post_admin_columns( $columns, $post_type = 'post' ) {
	if ( 'post' !== $post_type ) {
		return $columns;
	}

	$columns['devnahian_post_thumb'] = esc_html__( 'Featured Image', 'devnahian' );
	return $columns;
}
add_filter( 'manage_posts_columns', 'devnahian_add_post_admin_columns', 20, 2 );
add_filter( 'manage_edit-post_columns', 'devnahian_add_post_admin_columns', 20, 1 );

/**
 * Render Featured Image column content for Posts.
 *
 * @param string $column  Column identifier.
 * @param int    $post_id Current post ID.
 */
function devnahian_render_post_admin_columns( $column, $post_id ) {
	if ( 'devnahian_post_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo wp_kses_post( get_the_post_thumbnail( $post_id, array( 50, 50 ) ) );
		} else {
			esc_html_e( 'No Image', 'devnahian' );
		}
	}
}
add_action( 'manage_posts_custom_column', 'devnahian_render_post_admin_columns', 20, 2 );

/**
 * Output inline CSS for custom admin column on the Posts list screen.
 */
function devnahian_admin_column_css() {
	?>
	<style>
		.column-devnahian_post_thumb img {
			border-radius: 4px;
			border: 1px solid #ddd;
			max-width: 50px;
			height: auto;
		}
		.column-devnahian_post_thumb {
			width: 60px;
		}
	</style>
	<?php
}
add_action( 'admin_print_styles-edit.php', 'devnahian_admin_column_css' );

/**
 * Localize AJAX settings for single post emoji ratings.
 */
function devnahian_localize_post_rating_script() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	wp_localize_script(
		'devnahian-main',
		'dnthRatingAjax',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'thanks'  => esc_html__( 'Thanks for rating!', 'devnahian' ),
			'updated' => esc_html__( 'Rating updated!', 'devnahian' ),
			'copied'  => esc_html__( 'Link copied!', 'devnahian' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'devnahian_localize_post_rating_script', 20 );

/**
 * Handle AJAX emoji rating submissions on single posts with rate limiting.
 */
function devnahian_handle_emoji_rating() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified below.
	$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$reaction = isset( $_POST['reaction'] ) ? sanitize_key( wp_unslash( $_POST['reaction'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$previous = isset( $_POST['previous'] ) ? sanitize_key( wp_unslash( $_POST['previous'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

	if ( ! $post_id || ! wp_verify_nonce( $nonce, 'dnth_rate_post_' . $post_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid request.', 'devnahian' ) ), 403 );
	}

	if ( 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid post.', 'devnahian' ) ), 400 );
	}

	$allowed = array( 'love', 'fire', 'clap', 'bulb', 'meh' );
	if ( ! in_array( $reaction, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid reaction.', 'devnahian' ) ), 400 );
	}

	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash = '' !== $ip ? md5( $ip . '|' . wp_salt( 'auth' ) ) : 'unknown';

	$limit_key   = 'dnth_rl_' . $post_id . '_' . $ip_hash;
	$use_obj_ext = wp_using_ext_object_cache();

	if ( $use_obj_ext ) {
		if ( false !== wp_cache_get( $limit_key, 'devnahian_rate' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Please wait a moment before rating again.', 'devnahian' ) ), 429 );
		}
		wp_cache_set( $limit_key, 1, 'devnahian_rate', 60 );
	} elseif ( false !== get_transient( $limit_key ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please wait a moment before rating again.', 'devnahian' ) ), 429 );
	} else {
		set_transient( $limit_key, 1, 60 );
	}

	if ( $previous && in_array( $previous, $allowed, true ) && $previous !== $reaction ) {
		$prev_meta  = '_dnth_emoji_' . $previous;
		$prev_count = max( 0, absint( get_post_meta( $post_id, $prev_meta, true ) ) - 1 );
		update_post_meta( $post_id, $prev_meta, $prev_count );
	}

	$meta_key  = '_dnth_emoji_' . $reaction;
	$new_count = absint( get_post_meta( $post_id, $meta_key, true ) ) + 1;
	update_post_meta( $post_id, $meta_key, $new_count );

	$counts = array();
	foreach ( $allowed as $key ) {
		$counts[ $key ] = absint( get_post_meta( $post_id, '_dnth_emoji_' . $key, true ) );
	}

	wp_send_json_success(
		array(
			'counts' => $counts,
		)
	);
}
add_action( 'wp_ajax_dnth_rate_post', 'devnahian_handle_emoji_rating' );
add_action( 'wp_ajax_nopriv_dnth_rate_post', 'devnahian_handle_emoji_rating' );

/**
 * Register rewrite tag and rule for /plugins/<slug>/.
 */
function devnahian_register_wporg_plugin_single_route() {
	add_rewrite_tag( '%dnth_wporg_plugin_slug%', '([a-z0-9-]+)' );
	add_rewrite_rule(
		'^plugins/([a-z0-9-]+)/?$',
		'index.php?dnth_wporg_plugin_slug=$matches[1]',
		'top'
	);
}
add_action( 'init', 'devnahian_register_wporg_plugin_single_route', 20 );

/**
 * Allow dnth_wporg_plugin_slug in public query vars.
 *
 * @param array<int,string> $vars Public query vars.
 * @return array<int,string>
 */
function devnahian_add_wporg_plugin_query_var( $vars ) {
	$vars[] = 'dnth_wporg_plugin_slug';
	return $vars;
}
add_filter( 'query_vars', 'devnahian_add_wporg_plugin_query_var' );

/**
 * Override 404 and serve single-plugins.php when a matching WP.org plugin slug is requested.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function devnahian_serve_wporg_plugin_single_template( $template ) {
	global $wp_query;

	$slug = (string) get_query_var( 'dnth_wporg_plugin_slug' );
	if ( '' === $slug && isset( $_SERVER['REQUEST_URI'] ) ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$req_path  = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$rel_path  = trim( substr( $req_path, strlen( rtrim( $home_path, '/' ) ) ), '/' );

		if ( preg_match( '#^plugins/([a-z0-9-]+)/?$#i', $rel_path, $matches ) ) {
			$slug = $matches[1];
		}
	}

	$slug = sanitize_title( $slug );
	if ( '' === $slug ) {
		return $template;
	}

	$existing = get_page_by_path( $slug, OBJECT, 'plugins' );
	if ( $existing instanceof WP_Post ) {
		return $template;
	}

	$single_tpl = locate_template( 'single-plugins.php' );
	if ( '' === $single_tpl ) {
		return $template;
	}

	status_header( 200 );
	if ( $wp_query instanceof WP_Query ) {
		$wp_query->is_404     = false;
		$wp_query->is_singular = true;
		$wp_query->is_page     = false;
		$wp_query->is_archive  = false;
		$wp_query->is_home     = false;
	}

	return $single_tpl;
}
add_filter( 'template_include', 'devnahian_serve_wporg_plugin_single_template', 99 );

// ১. WordPress-এর নতুন ইউজার রেজিস্ট্রেশন অপশন নিষ্ক্রিয় রাখা
add_filter( 'pre_option_users_can_register', '__return_zero' );

// ২. স্টুডেন্ট রেজিস্ট্রেশন পেজে কেউ গেলে হোমপেজে রিডাইরেক্ট করা
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}

	$req_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	if ( false !== stripos( $req_uri, 'student-registration' ) || ( function_exists( 'tutor_utils' ) && is_page( tutor_utils()->get_option( 'student_register_page' ) ) ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
}, 1 );

// ৩. নতুন ইউজার তৈরি হওয়ার চেষ্টা আটকে দেওয়া (Tutor LMS / wp-login / REST সহ)
add_filter( 'registration_errors', function ( $errors ) {
	$errors->add( 'registration_disabled', __( 'Student registration is disabled on this site.', 'devnahian' ) );
	return $errors;
}, 999 );

add_filter( 'tutor_student_register_validation', function ( $validation ) {
	return new WP_Error( 'registration_disabled', __( 'Student registration is disabled.', 'devnahian' ) );
}, 999 );

/**
 * Add "Courses" column to WordPress Users table for Tutor LMS enrollments.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Count unique enrolled courses for a user in Tutor LMS.
 *
 * @param int $user_id WordPress User ID.
 * @return int Number of enrolled courses.
 */
function devnahian_get_user_course_count( $user_id ) {
	$user_id = absint( $user_id );
	if ( $user_id <= 0 ) {
		return 0;
	}

	$course_ids = array();

	// 1. Primary Tutor LMS query: tutor_enrolled posts have post_author = user_id and post_parent = course_id.
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$enrolled_rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_parent, post_status
			FROM {$wpdb->posts}
			WHERE post_type = %s
				AND post_author = %d
				AND post_status NOT IN ( 'trash', 'auto-draft', 'draft' )",
			'tutor_enrolled',
			$user_id
		)
	);

	if ( is_array( $enrolled_rows ) && ! empty( $enrolled_rows ) ) {
		foreach ( $enrolled_rows as $row ) {
			$cid = absint( $row->post_parent );
			if ( $cid > 0 ) {
				$course_ids[ $cid ] = $cid;
			} elseif ( absint( $row->ID ) > 0 ) {
				$course_ids[ absint( $row->ID ) ] = absint( $row->ID );
			}
		}
	}

	// 2. Fallback to Tutor LMS helper if available and no rows found above.
	if ( empty( $course_ids ) && function_exists( 'tutor_utils' ) ) {
		$enrolled_courses = tutor_utils()->get_enrolled_courses_by_user( $user_id );
		if ( is_object( $enrolled_courses ) && ! empty( $enrolled_courses->posts ) && is_array( $enrolled_courses->posts ) ) {
			foreach ( $enrolled_courses->posts as $c_post ) {
				$cid = is_object( $c_post ) ? absint( $c_post->ID ) : absint( $c_post );
				if ( $cid > 0 ) {
					$course_ids[ $cid ] = $cid;
				}
			}
		} elseif ( is_array( $enrolled_courses ) && ! empty( $enrolled_courses ) ) {
			foreach ( $enrolled_courses as $c_post ) {
				$cid = is_object( $c_post ) ? absint( $c_post->ID ) : absint( $c_post );
				if ( $cid > 0 ) {
					$course_ids[ $cid ] = $cid;
				}
			}
		}
	}

	return count( $course_ids );
}

/**
 * Add "Courses" column to Users list table.
 *
 * @param array<string,string> $columns Existing columns.
 * @return array<string,string>
 */
function devnahian_add_users_courses_column( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'email' === $key ) {
			$new_columns['dnth_courses'] = esc_html__( 'Courses', 'devnahian' );
		}
	}

	if ( ! isset( $new_columns['dnth_courses'] ) ) {
		$new_columns['dnth_courses'] = esc_html__( 'Courses', 'devnahian' );
	}

	return $new_columns;
}
add_filter( 'manage_users_columns', 'devnahian_add_users_courses_column' );

/**
 * Render clean number badge in the Users "Courses" column.
 *
 * @param string $output      Custom column output.
 * @param string $column_name Column slug.
 * @param int    $user_id     Current row user ID.
 * @return string
 */
function devnahian_render_users_courses_column( $output, $column_name, $user_id ) {
	if ( 'dnth_courses' !== $column_name ) {
		return $output;
	}

	$count = devnahian_get_user_course_count( $user_id );
	$cls   = $count > 0 ? 'dnth-course-pill has-courses' : 'dnth-course-pill is-zero';

	return sprintf(
		'<span class="%1$s">%2$s</span>',
		esc_attr( $cls ),
		esc_html( number_format_i18n( $count ) )
	);
}
add_filter( 'manage_users_custom_column', 'devnahian_render_users_courses_column', 10, 3 );

/**
 * Style the number badge cleanly on the Users admin screen.
 */
function devnahian_users_courses_column_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'users' !== $screen->id ) {
		return;
	}
	?>
	<style>
		.column-dnth_courses {
			width: 95px;
			text-align: left;
		}
		.dnth-course-pill {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-width: 28px;
			height: 24px;
			padding: 0 9px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			line-height: 1;
		}
		.dnth-course-pill.has-courses {
			background: #dcfce7;
			color: #15803d;
			border: 1px solid #86efac;
		}
		.dnth-course-pill.is-zero {
			background: #f1f5f9;
			color: #64748b;
			border: 1px solid #cbd5e1;
		}
	</style>
	<?php
}
add_action( 'admin_head-users.php', 'devnahian_users_courses_column_styles' );

/**
 * Universal Live Tool Usage Counter (Cache-Proof GET + POST REST API)
 */
if ( ! function_exists( 'devnahian_get_tool_usage_count' ) ) {
	function devnahian_get_tool_usage_count( $post_id ) {
		return absint( get_post_meta( absint( $post_id ), '_dnth_tool_usage_count', true ) );
	}
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dnth/v1',
			'/tool-use',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => function ( WP_REST_Request $request ) {
						$post_id = absint( $request->get_param( 'post_id' ) );
						if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
							return new WP_REST_Response( array( 'ok' => false ), 200 );
						}
						return new WP_REST_Response(
							array(
								'ok'    => true,
								'count' => devnahian_get_tool_usage_count( $post_id ),
							),
							200
						);
					},
					'permission_callback' => '__return_true',
				),
				array(
					'methods'             => 'POST',
					'callback'            => function ( WP_REST_Request $request ) {
						$params  = $request->get_json_params();
						$post_id = isset( $params['post_id'] ) ? absint( $params['post_id'] ) : 0;

						if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
							return new WP_REST_Response( array( 'ok' => false ), 200 );
						}

						$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
						if ( '' === trim( $ua ) || preg_match( '/(bot|crawl|spider|slurp|curl|wget|python|headless|lighthouse)/i', $ua ) ) {
							return new WP_REST_Response( array( 'ok' => false ), 200 );
						}

						$ip_raw  = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
							? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) )
							: ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
						$dedup   = 'dnth_tu_' . md5( $post_id . '|' . $ip_raw . '|' . $ua );
						$current = absint( get_post_meta( $post_id, '_dnth_tool_usage_count', true ) );

						if ( false === get_transient( $dedup ) ) {
							set_transient( $dedup, 1, 10 * MINUTE_IN_SECONDS );
							++$current;
							update_post_meta( $post_id, '_dnth_tool_usage_count', $current );
						}

						return new WP_REST_Response(
							array(
								'ok'    => true,
								'count' => $current,
							),
							200
						);
					},
					'permission_callback' => '__return_true',
				),
			)
		);
	}
);