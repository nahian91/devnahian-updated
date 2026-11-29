<?php
/**
 * Devnahian functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function devnahian_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'devnahian', get_template_directory() . '/languages' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and custom post types.
	add_theme_support( 'post-thumbnails', array( 'post', 'tutorial', 'themes' ) );

	// Register navigation menus.
	register_nav_menus(
		array(
			'menu-1'   => esc_html__( 'Primary', 'devnahian' ),
			'footer-1' => esc_html__( 'Footer 1', 'devnahian' ),
			'footer-2' => esc_html__( 'Footer 2', 'devnahian' ),
		)
	);

	// Switch default core markup for search form, comment form, and comments to output valid HTML5.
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

	// Set up the WordPress core custom background feature.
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

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Add support for core custom logo.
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
 * Priority 0 to make it available to lower priority callbacks.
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
	// Main theme stylesheet (loaded asynchronously in devnahian_style_loader_tag if desired).
	wp_enqueue_style(
		'devnahian-theme-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array(),
		_S_VERSION,
		'all'
	);

	// Google Font stylesheet (version set to null to avoid WordPress appending ?ver=).
	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style(
		'devnahian-google-font',
		'https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap',
		array(),
		null,
		'print'
	);

	wp_enqueue_script(
		'devnahian-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array( 'jquery' ),
		_S_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_scripts' );

/**
 * Swap print media to all on load for the Google Font stylesheet so it does not block render.
 *
 * @param string $html   Link tag HTML.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @param string $media  Media attribute.
 * @return string
 */
function devnahian_non_blocking_font_tag( $html, $handle, $href, $media ) {
	if ( is_admin() || 'devnahian-google-font' !== $handle ) {
		return $html;
	}

	return sprintf(
		"<link rel='stylesheet' id='%s-css' href='%s' media='print' onload=\"this.media='all'\" />\n<noscript><link rel='stylesheet' href='%s' /></noscript>\n",
		esc_attr( $handle ),
		esc_url( $href ),
		esc_url( $href )
	);
}
add_filter( 'style_loader_tag', 'devnahian_non_blocking_font_tag', 10, 4 );

// Modular theme includes.
require get_template_directory() . '/inc/custom-post.php';
require get_template_directory() . '/inc/theme-collection-block.php';
require get_template_directory() . '/inc/post-analytics.php';
require get_template_directory() . '/inc/php-code-highlighter.php';
require get_template_directory() . '/inc/asset-trimmer.php';
require get_template_directory() . '/inc/seo-robots.php';

/**
 * Block obvious bad scraper/CLI User-Agents on front-end requests.
 */
function devnahian_block_obvious_bad_bots() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_robots() ) {
		return;
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === trim( $ua ) ) {
		status_header( 403 );
		nocache_headers();
		exit( 'Forbidden' );
	}

	// Allow major search crawlers.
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
			status_header( 403 );
			nocache_headers();
			exit( 'Forbidden' );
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
	if ( preg_match( '/blogspot/i', $user_login ) ) {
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
 * @param array $mime_types Allowed mime types.
 * @return array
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
	$content      = get_post_field( 'post_content', $post_id );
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

	$text = preg_replace( '/\s+/', ' ', $text );
	if ( '' === $text ) {
		return '';
	}

	return wp_trim_words( $text, (int) $length, '...' );
}

/**
 * Check if a post with a matching title or slug already exists.
 *
 * @param string $topic Proposed topic or title.
 * @return bool
 */
function devnahian_post_topic_exists( $topic ) {
	$clean_topic = trim( wp_strip_all_tags( (string) $topic ) );
	if ( '' === $clean_topic ) {
		return false;
	}

	$slug = sanitize_title( $clean_topic );
	if ( '' !== $slug ) {
		$by_slug = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $by_slug instanceof WP_Post ) {
			return true;
		}
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'post',
			'post_status'            => array( 'publish', 'draft', 'pending', 'future' ),
			'title'                  => $clean_topic,
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return ! empty( $query->posts );
}

/**
 * Remove unnecessary fields from WooCommerce checkout.
 *
 * @param array $fields Checkout fields.
 * @return array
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
	if ( ! isset( $_GET['action'] ) || 'retake_course' !== sanitize_text_field( wp_unslash( $_GET['action'] ) ) ) {
		return;
	}

	if ( ! is_user_logged_in() || ! function_exists( 'tutor_utils' ) ) {
		return;
	}

	if ( isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'devnahian_retake_course' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'devnahian' ) );
	}

	$course_id = get_queried_object_id();
	$user_id   = get_current_user_id();

	if ( $course_id ) {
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
 * @param array $comments Existing comments.
 * @return array
 */
function devnahian_disable_comments_hide_existing( $comments ) {
	return array();
}
add_filter( 'comments_array', 'devnahian_disable_comments_hide_existing', 10, 2 );

/**
 * Add Featured Image and SEO columns to the All Posts admin list.
 *
 * @param array  $columns   Existing admin columns.
 * @param string $post_type Current post type slug.
 * @return array
 */
function devnahian_add_post_admin_columns( $columns, $post_type = 'post' ) {
	if ( 'post' !== $post_type ) {
		return $columns;
	}

	$columns['devnahian_post_thumb'] = esc_html__( 'Featured Image', 'devnahian' );
	$columns['devnahian_seo_status']   = esc_html__( 'SEO', 'devnahian' );
	return $columns;
}
add_filter( 'manage_posts_columns', 'devnahian_add_post_admin_columns', 20, 2 );
add_filter( 'manage_edit-post_columns', 'devnahian_add_post_admin_columns', 20, 1 );

/**
 * Evaluate basic on-page SEO checks for a post.
 *
 * @param int $post_id Post ID.
 * @return array{passed:int,total:int,missing:string[]}
 */
function devnahian_evaluate_post_seo_checks( $post_id ) {
	$post    = get_post( $post_id );
	$missing = array();
	$total   = 4;

	$title_len = mb_strlen( trim( wp_strip_all_tags( get_the_title( $post_id ) ) ) );
	if ( $title_len < 15 || $title_len > 70 ) {
		$missing[] = __( 'Title length', 'devnahian' );
	}

	$excerpt_text = $post ? trim( (string) $post->post_excerpt ) : '';
	if ( '' === $excerpt_text ) {
		$missing[] = __( 'Meta/Excerpt', 'devnahian' );
	}

	if ( ! has_post_thumbnail( $post_id ) ) {
		$missing[] = __( 'Featured image', 'devnahian' );
	}

	$plain_content = $post ? trim( wp_strip_all_tags( (string) $post->post_content ) ) : '';
	$word_count    = '' === $plain_content ? 0 : str_word_count( $plain_content );
	if ( $word_count < 300 ) {
		$missing[] = __( 'Content depth', 'devnahian' );
	}

	$passed = max( 0, $total - count( $missing ) );

	return array(
		'passed'  => $passed,
		'total'   => $total,
		'missing' => $missing,
	);
}

/**
 * Render Featured Image and SEO column content for Posts.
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
		return;
	}

	if ( 'devnahian_seo_status' === $column ) {
		$result = devnahian_evaluate_post_seo_checks( $post_id );
		$is_ok  = ( $result['passed'] === $result['total'] );
		$bg     = $is_ok ? '#16a34a' : ( $result['passed'] >= 2 ? '#d97706' : '#dc2626' );

		echo '<div style="display:flex;flex-direction:column;gap:4px;line-height:1.3;">';
		echo '<span style="display:inline-block;width:fit-content;background:' . esc_attr( $bg ) . ';color:#fff;padding:2px 8px;border-radius:10px;font-weight:700;font-size:11px;">'
			. esc_html( sprintf( __( 'SEO: %1$d/%2$d', 'devnahian' ), $result['passed'], $result['total'] ) )
			. '</span>';

		if ( ! empty( $result['missing'] ) ) {
			echo '<span style="color:#475569;font-size:11px;">'
				. esc_html( implode( ', ', $result['missing'] ) )
				. '</span>';
		} else {
			echo '<span style="color:#15803d;font-size:11px;font-weight:600;">'
				. esc_html__( 'All basic checks passed', 'devnahian' )
				. '</span>';
		}
		echo '</div>';
	}
}
add_action( 'manage_posts_custom_column', 'devnahian_render_post_admin_columns', 20, 2 );

/**
 * Output inline CSS for custom admin columns on the Posts list screen.
 */
function devnahian_admin_column_css() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-post' !== $screen->id ) {
		return;
	}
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
		.column-devnahian_seo_status {
			width: 155px;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'devnahian_admin_column_css' );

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
	$post_id  = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$reaction = isset( $_POST['reaction'] ) ? sanitize_key( wp_unslash( $_POST['reaction'] ) ) : '';
	$previous = isset( $_POST['previous'] ) ? sanitize_key( wp_unslash( $_POST['previous'] ) ) : '';
	$nonce    = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

	if ( ! $post_id || ! wp_verify_nonce( $nonce, 'dnth_rate_post_' . $post_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid request.', 'devnahian' ) ), 403 );
	}

	$allowed = array( 'love', 'fire', 'clap', 'bulb', 'meh' );
	if ( ! in_array( $reaction, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid reaction.', 'devnahian' ) ), 400 );
	}

	$ip        = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash   = '' !== $ip ? md5( $ip . '|' . wp_salt( 'auth' ) ) : 'unknown';
	$limit_key = 'dnth_rate_lim_' . $post_id . '_' . $ip_hash;

	if ( false !== get_transient( $limit_key ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please wait a moment before rating again.', 'devnahian' ) ), 429 );
	}
	set_transient( $limit_key, 1, 60 );

	if ( $previous && in_array( $previous, $allowed, true ) && $previous !== $reaction ) {
		$prev_meta  = '_dnth_emoji_' . $previous;
		$prev_count = max( 0, (int) get_post_meta( $post_id, $prev_meta, true ) - 1 );
		update_post_meta( $post_id, $prev_meta, $prev_count );
	}

	$meta_key  = '_dnth_emoji_' . $reaction;
	$new_count = (int) get_post_meta( $post_id, $meta_key, true ) + 1;
	update_post_meta( $post_id, $meta_key, $new_count );

	$counts = array();
	foreach ( $allowed as $key ) {
		$counts[ $key ] = (int) get_post_meta( $post_id, '_dnth_emoji_' . $key, true );
	}

	wp_send_json_success(
		array(
			'counts' => $counts,
		)
	);
}
add_action( 'wp_ajax_dnth_rate_post', 'devnahian_handle_emoji_rating' );
add_action( 'wp_ajax_nopriv_dnth_rate_post', 'devnahian_handle_emoji_rating' );