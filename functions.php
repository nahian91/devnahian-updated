<?php
/**
 * Devnahian functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package devnahian
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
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
	// Google Font (version set to null to avoid WordPress appending ?ver=).
	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'devnahian-google-font', 'https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap', array(), null );

	// Vendor & Theme CSS.
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'elegant-font-icons', get_template_directory_uri() . '/assets/css/elegant-font-icons.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'slicknav', get_template_directory_uri() . '/assets/css/slicknav.min.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'devnahian-theme-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'devnahian-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), _S_VERSION, 'all' );

	// Main stylesheet.
	wp_enqueue_style( 'devnahian-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'devnahian-style', 'rtl', 'replace' );

	// Vendor & Theme JS.
	wp_enqueue_script( 'popper', get_template_directory_uri() . '/assets/js/popper.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'slicknav', get_template_directory_uri() . '/assets/js/slicknav.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'devnahian-main', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_scripts' );

/**
 * Include theme helper and feature files.
 */
require get_template_directory() . '/inc/shortcode/qrcode-generator.php';
require get_template_directory() . '/inc/basic-seo.php';
require get_template_directory() . '/inc/post-views.php';
require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/custom-post.php';

if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Register custom ACF blocks.
 */
function devnahian_register_acf_blocks() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type(
			array(
				'name'            => 'collection',
				'title'           => esc_html__( 'Collection', 'devnahian' ),
				'description'     => esc_html__( 'Image background with text & call to action.', 'devnahian' ),
				'render_callback' => 'devnahian_collection_render_callback',
				'category'        => 'formatting',
				'icon'            => 'format-image',
				'mode'            => 'preview',
				'keywords'        => array( 'collection', 'image' ),
			)
		);

		acf_register_block_type(
			array(
				'name'            => 'theme-collections',
				'title'           => esc_html__( 'Theme Collections', 'devnahian' ),
				'description'     => esc_html__( 'Full width hero banner with title & button.', 'devnahian' ),
				'render_callback' => 'devnahian_theme_collections_render_callback',
				'category'        => 'layout',
				'icon'            => 'cover-image',
				'mode'            => 'preview',
				'keywords'        => array( 'theme', 'collection' ),
			)
		);

		acf_register_block_type(
			array(
				'name'            => 'code-collections',
				'title'           => esc_html__( 'Code Collections', 'devnahian' ),
				'description'     => esc_html__( 'Full width hero banner with title & button.', 'devnahian' ),
				'render_callback' => 'devnahian_code_collections_render_callback',
				'category'        => 'layout',
				'icon'            => 'cover-image',
				'mode'            => 'preview',
				'keywords'        => array( 'code', 'collection' ),
			)
		);

		acf_register_block_type(
			array(
				'name'            => 'internal-collections',
				'title'           => esc_html__( 'Internal Collections', 'devnahian' ),
				'description'     => esc_html__( 'Full width hero banner with title & button.', 'devnahian' ),
				'render_callback' => 'devnahian_internal_collections_render_callback',
				'category'        => 'layout',
				'icon'            => 'cover-image',
				'mode'            => 'preview',
				'keywords'        => array( 'internal', 'collection' ),
			)
		);
	}
}
add_action( 'acf/init', 'devnahian_register_acf_blocks' );

/**
 * ACF block render callbacks.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_collection_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/collection.php' );
}

/**
 * Render callback for Theme Collections block.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_theme_collections_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/theme-collection.php' );
}

/**
 * Render callback for Code Collections block.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_code_collections_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/code-collection.php' );
}

/**
 * Render callback for Internal Collections block.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_internal_collections_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/internal-collection.php' );
}

/**
 * Change ACF JSON save point.
 *
 * @param string $path Default ACF JSON save path.
 * @return string
 */
function devnahian_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'devnahian_acf_json_save_point' );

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
 *
 * Note: Ensure your retake link includes wp_nonce_url( add_query_arg( 'action', 'retake_course' ), 'devnahian_retake_course' ).
 */
function devnahian_handle_course_retake_action() {
	if ( ! isset( $_GET['action'] ) || 'retake_course' !== sanitize_text_field( wp_unslash( $_GET['action'] ) ) ) {
		return;
	}

	if ( ! is_user_logged_in() || ! function_exists( 'tutor_utils' ) ) {
		return;
	}

	// Verify nonce if present, or fall back safely if template hasn't been updated yet.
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
 * Resolve ACF image value (URL string, attachment ID, or array) into URL and ID.
 *
 * @param mixed $raw_image Raw image value from ACF block data.
 * @return array{url:string,id:int}
 */
function dnth_col_btn_resolve_acf_image( $raw_image ) {
	$url = '';
	$id  = 0;

	if ( is_string( $raw_image ) ) {
		$trimmed = trim( $raw_image );
		if ( is_numeric( $trimmed ) ) {
			$id  = (int) $trimmed;
			$src = wp_get_attachment_image_url( $id, 'full' );
			if ( $src ) {
				$url = (string) $src;
			}
		} else {
			$url = $trimmed;
		}
	} elseif ( is_int( $raw_image ) || is_float( $raw_image ) ) {
		$id  = (int) $raw_image;
		$src = wp_get_attachment_image_url( $id, 'full' );
		if ( $src ) {
			$url = (string) $src;
		}
	} elseif ( is_array( $raw_image ) ) {
		if ( ! empty( $raw_image['url'] ) ) {
			$url = (string) $raw_image['url'];
		}
		if ( ! empty( $raw_image['ID'] ) ) {
			$id = (int) $raw_image['ID'];
		} elseif ( ! empty( $raw_image['id'] ) ) {
			$id = (int) $raw_image['id'];
		}
		if ( '' === $url && $id > 0 ) {
			$src = wp_get_attachment_image_url( $id, 'full' );
			if ( $src ) {
				$url = (string) $src;
			}
		}
	}

	return array(
		'url' => $url,
		'id'  => $id,
	);
}

/**
 * Extract repeater rows from ACF block data (array rows or features_N_feature_title keys).
 *
 * @param array $data ACF block data array.
 * @return array<int, array{feature_title:string}>
 */
function dnth_col_btn_extract_features( $data ) {
	$features = array();

	if ( ! is_array( $data ) ) {
		return $features;
	}

	if ( ! empty( $data['features'] ) && is_array( $data['features'] ) ) {
		foreach ( $data['features'] as $row ) {
			if ( is_array( $row ) && ! empty( $row['feature_title'] ) ) {
				$features[] = array(
					'feature_title' => (string) $row['feature_title'],
				);
			} elseif ( is_string( $row ) && '' !== trim( $row ) ) {
				$features[] = array(
					'feature_title' => trim( $row ),
				);
			}
		}
	} elseif ( isset( $data['features'] ) && is_numeric( $data['features'] ) ) {
		$count = (int) $data['features'];
		for ( $i = 0; $i < $count; $i++ ) {
			$key = 'features_' . $i . '_feature_title';
			if ( ! empty( $data[ $key ] ) ) {
				$features[] = array(
					'feature_title' => (string) $data[ $key ],
				);
			}
		}
	}

	return $features;
}

/**
 * Recursively convert acf/theme-collections blocks to dnth/theme-collection.
 *
 * @param array $blocks        Parsed block array.
 * @param int   $converted_num Converted block counter.
 * @return array
 */
function dnth_col_btn_convert_recursive( $blocks, &$converted_num ) {
	foreach ( $blocks as $index => $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		if ( isset( $block['blockName'] ) && 'acf/theme-collections' === $block['blockName'] ) {
			$acf_attrs  = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
			$acf_data   = isset( $acf_attrs['data'] ) && is_array( $acf_attrs['data'] ) ? $acf_attrs['data'] : array();
			$image_info = dnth_col_btn_resolve_acf_image( isset( $acf_data['image'] ) ? $acf_data['image'] : '' );

			$new_attrs = array(
				'imageUrl'          => $image_info['url'],
				'imageId'           => $image_info['id'],
				'title'             => isset( $acf_data['title'] ) ? (string) $acf_data['title'] : '',
				'description'       => isset( $acf_data['description'] ) ? (string) $acf_data['description'] : '',
				'features'          => dnth_col_btn_extract_features( $acf_data ),
				'demoLinkLabel'     => isset( $acf_data['demo_link_label'] ) ? (string) $acf_data['demo_link_label'] : '',
				'demoLink'          => isset( $acf_data['demo_link'] ) ? (string) $acf_data['demo_link'] : '',
				'downloadLinkLabel' => isset( $acf_data['download_link_label'] ) ? (string) $acf_data['download_link_label'] : '',
				'downloadLink'      => isset( $acf_data['download_link'] ) ? (string) $acf_data['download_link'] : '',
			);

			if ( ! empty( $acf_attrs['align'] ) ) {
				$new_attrs['align'] = $acf_attrs['align'];
			}

			$blocks[ $index ] = array(
				'blockName'    => 'dnth/theme-collection',
				'attrs'        => $new_attrs,
				'innerBlocks'  => isset( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ? $block['innerBlocks'] : array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			);

			$converted_num++;
		}

		if ( ! empty( $blocks[ $index ]['innerBlocks'] ) && is_array( $blocks[ $index ]['innerBlocks'] ) ) {
			$blocks[ $index ]['innerBlocks'] = dnth_col_btn_convert_recursive( $blocks[ $index ]['innerBlocks'], $converted_num );
		}
	}

	return $blocks;
}

/**
 * Add custom columns (Featured Image and Collections count) to the All Posts admin list.
 *
 * @param array $columns Existing admin columns.
 * @return array
 */
function devnahian_add_post_admin_columns( $columns ) {
	$columns['devnahian_post_thumb'] = esc_html__( 'Featured Image', 'devnahian' );
	$columns['theme_col_count']      = esc_html__( 'Collections', 'devnahian' );
	return $columns;
}
add_filter( 'manage_posts_columns', 'devnahian_add_post_admin_columns' );
add_filter( 'manage_edit-post_columns', 'devnahian_add_post_admin_columns' );

/**
 * Render custom admin column content for Posts, showing Guten / ACF counts
 * and a one-click convert button when ACF theme collection blocks are present.
 *
 * @param string $column  Column identifier.
 * @param int    $post_id Current post ID.
 */
function devnahian_render_post_admin_columns( $column, $post_id ) {
	if ( 'devnahian_post_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 50, 50 ) );
		} else {
			esc_html_e( 'No Image', 'devnahian' );
		}
	}

	if ( 'theme_col_count' === $column ) {
		$post = get_post( $post_id );

		if ( ! $post || empty( $post->post_content ) ) {
			echo '<span style="color:#999;">0</span>';
			return;
		}

		$blocks      = parse_blocks( $post->post_content );
		$guten_count = 0;
		$acf_count   = 0;

		$count_blocks_recursive = function ( $block_list ) use ( &$guten_count, &$acf_count, &$count_blocks_recursive ) {
			foreach ( $block_list as $block ) {
				if ( isset( $block['blockName'] ) ) {
					if ( 'dnth/theme-collection' === $block['blockName'] ) {
						$guten_count++;
					} elseif ( 'acf/theme-collections' === $block['blockName'] ) {
						$acf_count++;
					}
				}
				if ( ! empty( $block['innerBlocks'] ) ) {
					$count_blocks_recursive( $block['innerBlocks'] );
				}
			}
		};

		$count_blocks_recursive( $blocks );

		if ( $guten_count > 0 || $acf_count > 0 ) {
			echo '<div style="display:flex;flex-direction:column;gap:5px;line-height:1.3;">';
			if ( $guten_count > 0 ) {
				echo '<span style="display:inline-block;width:fit-content;background:#16a34a;color:#fff;padding:2px 8px;border-radius:10px;font-weight:700;font-size:11px;">' . esc_html( sprintf( __( 'Guten: %d', 'devnahian' ), $guten_count ) ) . '</span>';
			}
			if ( $acf_count > 0 ) {
				echo '<span style="display:inline-block;width:fit-content;background:#d97706;color:#fff;padding:2px 8px;border-radius:10px;font-weight:700;font-size:11px;">' . esc_html( sprintf( __( 'ACF: %d', 'devnahian' ), $acf_count ) ) . '</span>';

				if ( current_user_can( 'edit_post', $post_id ) ) {
					$convert_url = wp_nonce_url(
						add_query_arg(
							array(
								'action'  => 'dnth_convert_post_acf_collections',
								'post_id' => $post_id,
							),
							admin_url( 'admin-post.php' )
						),
						'dnth_convert_post_' . $post_id
					);

					printf(
						'<a href="%1$s" class="button button-small dnth-confirm-convert-guten" data-post-title="%2$s" style="width:fit-content;margin-top:2px;">%3$s</a>',
						esc_url( $convert_url ),
						esc_attr( get_the_title( $post_id ) ),
						esc_html__( 'Convert to Guten', 'devnahian' )
					);
				}
			}
			echo '</div>';
		} else {
			echo '<span style="color:#999;">0</span>';
		}
	}
}
add_action( 'manage_posts_custom_column', 'devnahian_render_post_admin_columns', 10, 2 );

/**
 * Handle one-click conversion of a single post's ACF theme collection blocks.
 */
function dnth_handle_single_post_acf_conversion() {
	$post_id = isset( $_GET['post_id'] ) ? absint( wp_unslash( $_GET['post_id'] ) ) : 0;

	if ( $post_id <= 0 ) {
		wp_die( esc_html__( 'Invalid post ID.', 'devnahian' ) );
	}

	check_admin_referer( 'dnth_convert_post_' . $post_id );

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'You do not have permission to edit this post.', 'devnahian' ) );
	}

	$post     = get_post( $post_id );
	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = admin_url( 'edit.php' );
	}

	if ( ! $post || empty( $post->post_content ) ) {
		wp_safe_redirect( add_query_arg( 'dnth_converted', '0', $redirect ) );
		exit;
	}

	$parsed        = parse_blocks( $post->post_content );
	$converted_num = 0;
	$updated_tree  = dnth_col_btn_convert_recursive( $parsed, $converted_num );

	if ( $converted_num > 0 ) {
		$serialized = serialize_blocks( $updated_tree );
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_slash( $serialized ),
			)
		);
	}

	wp_safe_redirect( add_query_arg( 'dnth_converted', absint( $converted_num ), $redirect ) );
	exit;
}
add_action( 'admin_post_dnth_convert_post_acf_collections', 'dnth_handle_single_post_acf_conversion' );

/**
 * Show an admin notice after converting a post via the Collections column button.
 */
function dnth_display_single_post_conversion_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-post' !== $screen->id || ! isset( $_GET['dnth_converted'] ) ) {
		return;
	}

	$count = absint( wp_unslash( $_GET['dnth_converted'] ) );
	echo '<div class="notice notice-success is-dismissible"><p>';
	echo esc_html(
		sprintf(
			_n(
				'Converted %d ACF Theme Collections block to Guten Theme Block.',
				'Converted %d ACF Theme Collections blocks to Guten Theme Block.',
				$count,
				'devnahian'
			),
			$count
		)
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'dnth_display_single_post_conversion_notice' );

/**
 * Add "Convert to Guten" to the All Posts Bulk actions dropdown.
 *
 * @param array $bulk_actions Existing bulk actions.
 * @return array
 */
function devnahian_register_bulk_convert_guten_action( $bulk_actions ) {
	$bulk_actions['dnth_bulk_convert_guten'] = esc_html__( 'Convert to Guten', 'devnahian' );
	return $bulk_actions;
}
add_filter( 'bulk_actions-edit-post', 'devnahian_register_bulk_convert_guten_action' );

/**
 * Handle bulk conversion of selected posts from acf/theme-collections to dnth/theme-collection.
 *
 * @param string $redirect_to Redirect URL after bulk action.
 * @param string $doaction    Action slug being executed.
 * @param int[]  $post_ids    Selected post IDs.
 * @return string
 */
function devnahian_handle_bulk_convert_guten_action( $redirect_to, $doaction, $post_ids ) {
	if ( 'dnth_bulk_convert_guten' !== $doaction ) {
		return $redirect_to;
	}

	if ( empty( $post_ids ) || ! is_array( $post_ids ) ) {
		return add_query_arg(
			array(
				'dnth_bulk_converted_posts'  => 0,
				'dnth_bulk_converted_blocks' => 0,
			),
			$redirect_to
		);
	}

	$converted_posts  = 0;
	$converted_blocks = 0;

	foreach ( $post_ids as $post_id ) {
		$post_id = absint( $post_id );
		if ( $post_id <= 0 || ! current_user_can( 'edit_post', $post_id ) ) {
			continue;
		}

		$post = get_post( $post_id );
		if ( ! $post || empty( $post->post_content ) || false === strpos( $post->post_content, 'acf/theme-collections' ) ) {
			continue;
		}

		$parsed       = parse_blocks( $post->post_content );
		$post_blocks  = 0;
		$updated_tree = dnth_col_btn_convert_recursive( $parsed, $post_blocks );

		if ( $post_blocks > 0 ) {
			$serialized = serialize_blocks( $updated_tree );
			$updated    = wp_update_post(
				array(
					'ID'           => $post_id,
					'post_content' => wp_slash( $serialized ),
				),
				true
			);

			if ( ! is_wp_error( $updated ) && (int) $updated > 0 ) {
				$converted_posts++;
				$converted_blocks += $post_blocks;
			}
		}
	}

	return add_query_arg(
		array(
			'dnth_bulk_converted_posts'  => absint( $converted_posts ),
			'dnth_bulk_converted_blocks' => absint( $converted_blocks ),
		),
		$redirect_to
	);
}
add_filter( 'handle_bulk_actions-edit-post', 'devnahian_handle_bulk_convert_guten_action', 10, 3 );

/**
 * Display an admin notice after running bulk Convert to Guten on All Posts.
 */
function devnahian_display_bulk_convert_guten_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-post' !== $screen->id ) {
		return;
	}

	if ( ! isset( $_GET['dnth_bulk_converted_posts'], $_GET['dnth_bulk_converted_blocks'] ) ) {
		return;
	}

	$posts_count  = absint( wp_unslash( $_GET['dnth_bulk_converted_posts'] ) );
	$blocks_count = absint( wp_unslash( $_GET['dnth_bulk_converted_blocks'] ) );

	echo '<div class="notice notice-success is-dismissible"><p>';
	echo esc_html(
		sprintf(
			/* translators: 1: number of posts updated, 2: number of blocks converted */
			_n(
				'Bulk converted %2$d ACF block across %1$d post to Guten Theme Block.',
				'Bulk converted %2$d ACF blocks across %1$d posts to Guten Theme Block.',
				$posts_count,
				'devnahian'
			),
			$posts_count,
			$blocks_count
		)
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'devnahian_display_bulk_convert_guten_notice' );

/**
 * Enqueue confirmation prompt script on the All Posts screen.
 *
 * @param string $hook Current admin page hook suffix.
 */
function dnth_enqueue_convert_guten_confirm_script( $hook ) {
	if ( 'edit.php' !== $hook ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-post' !== $screen->id ) {
		return;
	}

	$handle = 'dnth-convert-guten-confirm';
	wp_register_script( $handle, false, array(), '1.0.0', true );

	$inline_js = <<<'JS'
document.addEventListener( 'click', function ( event ) {
	var link = event.target.closest( '.dnth-confirm-convert-guten' );
	if ( ! link ) {
		return;
	}

	var title = link.getAttribute( 'data-post-title' ) || 'this post';
	var message = 'Convert ACF Theme Collections blocks to Guten Theme Block in "' + title + '"?';

	if ( ! window.confirm( message ) ) {
		event.preventDefault();
	}
} );
JS;

	wp_add_inline_script( $handle, $inline_js );
	wp_enqueue_script( $handle );
}
add_action( 'admin_enqueue_scripts', 'dnth_enqueue_convert_guten_confirm_script' );

/**
 * Add a filter dropdown for Guten / ACF collection blocks on the All Posts screen.
 *
 * @param string $post_type Current post type slug.
 */
function devnahian_add_collection_block_filter_dropdown( $post_type ) {
	if ( 'post' !== $post_type ) {
		return;
	}

	$dnth_selected = isset( $_GET['dnth_col_filter'] ) ? sanitize_key( wp_unslash( $_GET['dnth_col_filter'] ) ) : '';
	?>
	<select name="dnth_col_filter" id="dnth-col-filter">
		<option value=""><?php esc_html_e( 'All Collection Statuses', 'devnahian' ); ?></option>
		<option value="guten" <?php selected( $dnth_selected, 'guten' ); ?>><?php esc_html_e( 'Has Guten Block', 'devnahian' ); ?></option>
		<option value="acf" <?php selected( $dnth_selected, 'acf' ); ?>><?php esc_html_e( 'Has ACF Block', 'devnahian' ); ?></option>
		<option value="any" <?php selected( $dnth_selected, 'any' ); ?>><?php esc_html_e( 'Has Any Collection Block', 'devnahian' ); ?></option>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'devnahian_add_collection_block_filter_dropdown' );

/**
 * Filter the All Posts admin query by Guten or ACF collection block presence.
 *
 * @param WP_Query $query Current WordPress query object.
 */
function devnahian_filter_posts_by_collection_block( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$dnth_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $dnth_screen || 'edit-post' !== $dnth_screen->id ) {
		return;
	}

	$dnth_filter = isset( $_GET['dnth_col_filter'] ) ? sanitize_key( wp_unslash( $_GET['dnth_col_filter'] ) ) : '';
	if ( '' === $dnth_filter ) {
		return;
	}

	$dnth_search_terms = array();
	if ( 'guten' === $dnth_filter ) {
		$dnth_search_terms[] = 'wp:dnth/theme-collection';
	} elseif ( 'acf' === $dnth_filter ) {
		$dnth_search_terms[] = 'wp:acf/theme-collections';
	} elseif ( 'any' === $dnth_filter ) {
		$dnth_search_terms[] = 'wp:dnth/theme-collection';
		$dnth_search_terms[] = 'wp:acf/theme-collections';
	} else {
		return;
	}

	add_filter(
		'posts_where',
		function ( $where ) use ( $dnth_search_terms ) {
			global $wpdb;
			if ( empty( $dnth_search_terms ) ) {
				return $where;
			}

			$clauses = array();
			foreach ( $dnth_search_terms as $term ) {
				$clauses[] = $wpdb->prepare( "{$wpdb->posts}.post_content LIKE %s", '%' . $wpdb->esc_like( $term ) . '%' );
			}

			$where .= ' AND (' . implode( ' OR ', $clauses ) . ')';
			return $where;
		}
	);
}
add_action( 'pre_get_posts', 'devnahian_filter_posts_by_collection_block' );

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
		.column-theme_col_count {
			width: 155px;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'devnahian_admin_column_css' );

/**
 * Full single-file native Guten Theme Block (dnth/theme-collection)
 * with ACF block transform support, uncropped responsive images,
 * feature separators, and editor/frontend styling.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

function dnth_register_theme_collection_block_single_file() {
	register_block_type(
		'dnth/theme-collection',
		array(
			'api_version'     => 3,
			'title'           => __( 'Guten Theme Block', 'devnahian' ),
			'category'        => 'widgets',
			'icon'            => 'layout',
			'description'     => __( 'Display a theme collection card with image, description, features list, and demo/download links.', 'devnahian' ),
			'textdomain'      => 'devnahian',
			'supports'        => array(
				'html'  => false,
				'align' => array( 'wide', 'full' ),
			),
			'attributes'      => array(
				'imageUrl'          => array(
					'type'    => 'string',
					'default' => '',
				),
				'imageId'           => array(
					'type'    => 'number',
					'default' => 0,
				),
				'title'             => array(
					'type'    => 'string',
					'default' => '',
				),
				'description'       => array(
					'type'    => 'string',
					'default' => '',
				),
				'features'          => array(
					'type'    => 'array',
					'default' => array(),
				),
				'demoLinkLabel'     => array(
					'type'    => 'string',
					'default' => '',
				),
				'demoLink'          => array(
					'type'    => 'string',
					'default' => '',
				),
				'downloadLinkLabel' => array(
					'type'    => 'string',
					'default' => '',
				),
				'downloadLink'      => array(
					'type'    => 'string',
					'default' => '',
				),
			),
			'render_callback' => 'dnth_render_theme_collection_block',
		)
	);
}
add_action( 'init', 'dnth_register_theme_collection_block_single_file' );

function dnth_enqueue_theme_collection_editor_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook && 'site-editor.php' !== $hook ) {
		return;
	}

	$dnth_script_handle = 'dnth-theme-collection-editor';
	$dnth_style_handle  = 'dnth-theme-collection-editor-css';

	wp_register_script(
		$dnth_script_handle,
		false,
		array(
			'wp-blocks',
			'wp-element',
			'wp-block-editor',
			'wp-components',
			'wp-i18n',
		),
		'1.0.0',
		true
	);

	$dnth_inline_js = <<<'JS'
( function ( blocks, element, blockEditor, components, i18n ) {
	const el = element.createElement;
	const Fragment = element.Fragment;
	const useBlockProps = blockEditor.useBlockProps;
	const MediaUpload = blockEditor.MediaUpload;
	const MediaUploadCheck = blockEditor.MediaUploadCheck;
	const RichText = blockEditor.RichText;
	const InspectorControls = blockEditor.InspectorControls;
	const Button = components.Button;
	const TextControl = components.TextControl;
	const TextareaControl = components.TextareaControl;
	const PanelBody = components.PanelBody;
	const __ = i18n.__;

	blocks.registerBlockType( 'dnth/theme-collection', {
		transforms: {
			from: [
				{
					type: 'block',
					blocks: [ 'acf/theme-collections' ],
					transform: function ( acfAttributes ) {
						const data = acfAttributes && acfAttributes.data ? acfAttributes.data : {};
						const parsedFeatures = [];

						if ( Array.isArray( data.features ) ) {
							data.features.forEach( function ( row ) {
								if ( row && row.feature_title ) {
									parsedFeatures.push( { feature_title: String( row.feature_title ) } );
								}
							} );
						} else if ( data.features && ! isNaN( Number( data.features ) ) ) {
							const count = Number( data.features );
							for ( let i = 0; i < count; i++ ) {
								const key = 'features_' + i + '_feature_title';
								if ( data[ key ] ) {
									parsedFeatures.push( { feature_title: String( data[ key ] ) } );
								}
							}
						}

						return blocks.createBlock( 'dnth/theme-collection', {
							imageUrl: typeof data.image === 'string' ? data.image : '',
							imageId: typeof data.image === 'number' ? data.image : 0,
							title: data.title || '',
							description: data.description || '',
							features: parsedFeatures,
							demoLinkLabel: data.demo_link_label || '',
							demoLink: data.demo_link || '',
							downloadLinkLabel: data.download_link_label || '',
							downloadLink: data.download_link || '',
						} );
					},
				},
			],
		},
		edit: function ( props ) {
			const attributes = props.attributes;
			const setAttributes = props.setAttributes;
			const features = Array.isArray( attributes.features ) ? attributes.features : [];
			const blockProps = useBlockProps( { className: 'dnth-guten-theme-editor' } );

			function addFeature() {
				setAttributes( {
					features: features.concat( [ { feature_title: '' } ] ),
				} );
			}

			function updateFeature( index, value ) {
				const updated = features.map( function ( item, idx ) {
					if ( idx !== index ) {
						return item;
					}
					return Object.assign( {}, item, { feature_title: value } );
				} );
				setAttributes( { features: updated } );
			}

			function removeFeature( index ) {
				const updated = features.filter( function ( _, idx ) {
					return idx !== index;
				} );
				setAttributes( { features: updated } );
			}

			const featureRows = features.map( function ( item, index ) {
				return el(
					'div',
					{ key: index, className: 'dnth-guten-theme-feature-row' },
					el( TextControl, {
						placeholder: __( 'Feature Title…', 'devnahian' ),
						value: item && item.feature_title ? item.feature_title : '',
						onChange: function ( val ) {
							updateFeature( index, val );
						},
					} ),
					el(
						Button,
						{
							variant: 'tertiary',
							isDestructive: true,
							onClick: function () {
								removeFeature( index );
							},
						},
						__( 'Remove', 'devnahian' )
					)
				);
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Action Links', 'devnahian' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Demo Link Label', 'devnahian' ),
							value: attributes.demoLinkLabel || '',
							onChange: function ( val ) {
								setAttributes( { demoLinkLabel: val } );
							},
						} ),
						el( TextControl, {
							label: __( 'Demo Link URL', 'devnahian' ),
							type: 'url',
							value: attributes.demoLink || '',
							onChange: function ( val ) {
								setAttributes( { demoLink: val } );
							},
						} ),
						el( TextControl, {
							label: __( 'Download Link Label', 'devnahian' ),
							value: attributes.downloadLinkLabel || '',
							onChange: function ( val ) {
								setAttributes( { downloadLinkLabel: val } );
							},
						} ),
						el( TextControl, {
							label: __( 'Download Link URL', 'devnahian' ),
							type: 'url',
							value: attributes.downloadLink || '',
							onChange: function ( val ) {
								setAttributes( { downloadLink: val } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						MediaUploadCheck,
						null,
						el( MediaUpload, {
							onSelect: function ( media ) {
								setAttributes( {
									imageUrl: media && media.url ? media.url : '',
									imageId: media && media.id ? media.id : 0,
								} );
							},
							allowedTypes: [ 'image' ],
							value: attributes.imageId || 0,
							render: function ( mediaProps ) {
								return el(
									'div',
									{ className: 'dnth-guten-theme-media' },
									attributes.imageUrl
										? el( 'img', {
											src: attributes.imageUrl,
											alt: attributes.title || '',
										} )
										: null,
									el(
										Button,
										{ variant: 'secondary', onClick: mediaProps.open },
										attributes.imageUrl
											? __( 'Replace Image', 'devnahian' )
											: __( 'Select Image', 'devnahian' )
									),
									attributes.imageUrl
										? el(
											Button,
											{
												variant: 'link',
												isDestructive: true,
												style: { marginLeft: '8px' },
												onClick: function () {
													setAttributes( { imageUrl: '', imageId: 0 } );
												},
											},
											__( 'Remove', 'devnahian' )
										)
										: null
								);
							},
						} )
					),
					el( RichText, {
						tagName: 'h3',
						placeholder: __( 'Theme Title…', 'devnahian' ),
						value: attributes.title || '',
						onChange: function ( val ) {
							setAttributes( { title: val } );
						},
					} ),
					el( TextareaControl, {
						label: __( 'Description', 'devnahian' ),
						value: attributes.description || '',
						onChange: function ( val ) {
							setAttributes( { description: val } );
						},
					} ),
					el(
						'div',
						{ className: 'dnth-guten-theme-features', style: { marginTop: '12px' } },
						el( 'strong', { style: { display: 'block', marginBottom: '8px' } }, __( 'Features', 'devnahian' ) ),
						featureRows,
						el( Button, { variant: 'secondary', onClick: addFeature }, __( '+ Add Feature', 'devnahian' ) )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n
);
JS;

	wp_add_inline_script( $dnth_script_handle, $dnth_inline_js );
	wp_enqueue_script( $dnth_script_handle );

	wp_register_style( $dnth_style_handle, false, array(), '1.0.0' );

	$dnth_editor_css = '
		.dnth-guten-theme-editor {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 12px;
			padding: 20px;
			box-sizing: border-box;
		}
		.dnth-guten-theme-editor a {
			text-decoration: none;
		}
		.dnth-guten-theme-media {
			margin-bottom: 16px;
			width: 100%;
		}
		.dnth-guten-theme-media img {
			width: 100%;
			max-width: 100%;
			height: auto;
			border-radius: 8px;
			margin-bottom: 10px;
			display: block;
		}
		.dnth-guten-theme-feature-row {
			display: flex;
			align-items: center;
			gap: 8px;
			padding-bottom: 8px;
			margin-bottom: 8px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-guten-theme-feature-row:last-of-type {
			border-bottom: 0;
		}
		.dnth-guten-theme-feature-row .components-base-control {
			flex: 1;
			margin-bottom: 0;
		}
	';

	wp_add_inline_style( $dnth_style_handle, $dnth_editor_css );
	wp_enqueue_style( $dnth_style_handle );
}
add_action( 'admin_enqueue_scripts', 'dnth_enqueue_theme_collection_editor_assets' );

function dnth_enqueue_theme_collection_frontend_styles() {
	if ( is_admin() ) {
		return;
	}

	$dnth_front_handle = 'dnth-theme-collection-frontend-css';

	wp_register_style( $dnth_front_handle, false, array(), '1.0.0' );

	$dnth_front_css = '
		.dnth-theme-collection-card,
		.dnth-theme-collection-card a,
		.dnth-theme-collection-card a:hover,
		.dnth-theme-collection-card a:focus,
		.dnth-theme-collection-card a:active {
			text-decoration: none;
		}
		.dnth-theme-collection-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			overflow: hidden;
			box-shadow: 0 12px 28px -16px rgba(15, 23, 42, 0.18);
			margin-bottom: 28px;
			transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
		}
		.dnth-theme-collection-card:hover {
			transform: translateY(-3px);
			border-color: #cbd5e1;
			box-shadow: 0 20px 36px -18px rgba(15, 23, 42, 0.24);
		}
		.dnth-theme-collection-media {
			width: 100%;
			overflow: hidden;
			background: #0f172a;
		}
		.dnth-theme-collection-media img {
			width: 100%;
			max-width: 100%;
			height: auto;
			display: block;
		}
		.dnth-theme-collection-body {
			padding: 26px;
		}
		.dnth-theme-collection-title {
			margin: 0 0 10px;
			font-size: 1.3rem;
			font-weight: 700;
			line-height: 1.35;
			color: #0f172a;
		}
		.dnth-theme-collection-desc {
			margin: 0 0 20px;
			color: #475569;
			font-size: 0.96rem;
			line-height: 1.65;
		}
		.dnth-theme-collection-features {
			list-style: none;
			margin: 0 0 24px;
			padding: 6px 18px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
		}
		.dnth-theme-collection-feature {
			display: flex;
			align-items: flex-start;
			gap: 10px;
			padding: 11px 0;
			border-bottom: 1px solid #e2e8f0;
			color: #1e293b;
			font-size: 0.92rem;
			font-weight: 500;
			line-height: 1.45;
		}
		.dnth-theme-collection-feature:last-child {
			border-bottom: 0;
		}
		.dnth-theme-feature-icon {
			flex: 0 0 18px;
			width: 18px;
			height: 18px;
			margin-top: 2px;
			color: #16a34a;
		}
		.dnth-theme-collection-actions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 12px;
		}
		.dnth-theme-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 11px 20px;
			border-radius: 10px;
			font-weight: 600;
			font-size: 0.92rem;
			line-height: 1.2;
			text-decoration: none;
			cursor: pointer;
			transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
		}
		.dnth-theme-btn svg {
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			transition: transform 0.2s ease;
		}
		.dnth-theme-btn-demo {
			background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
			color: #ffffff;
			border: 1px solid #1d4ed8;
			box-shadow: 0 6px 14px -6px rgba(37, 99, 235, 0.55);
		}
		.dnth-theme-btn-demo:hover {
			background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
			color: #ffffff;
			transform: translateY(-1px);
			box-shadow: 0 10px 18px -6px rgba(37, 99, 235, 0.65);
		}
		.dnth-theme-btn-demo:hover svg {
			transform: translate(1px, -1px);
		}
		.dnth-theme-btn-download {
			background-color: #ffffff;
			color: #0f172a;
			border: 1px solid #cbd5e1;
			box-shadow: 0 4px 10px -6px rgba(15, 23, 42, 0.18);
		}
		.dnth-theme-btn-download:hover {
			background-color: #f8fafc;
			border-color: #94a3b8;
			color: #0f172a;
			transform: translateY(-1px);
		}
		.dnth-theme-btn-download:hover svg {
			transform: translateY(1px);
		}
		.dnth-theme-btn:active {
			transform: translateY(0);
		}
		@media (max-width: 575.98px) {
			.dnth-theme-collection-body {
				padding: 20px;
			}
			.dnth-theme-collection-actions .dnth-theme-btn {
				width: 100%;
			}
		}
	';

	wp_add_inline_style( $dnth_front_handle, $dnth_front_css );
	wp_enqueue_style( $dnth_front_handle );
}
add_action( 'wp_enqueue_scripts', 'dnth_enqueue_theme_collection_frontend_styles' );

function dnth_render_theme_collection_block( $attributes ) {
	$dnth_image_url           = isset( $attributes['imageUrl'] ) ? trim( (string) $attributes['imageUrl'] ) : '';
	$dnth_title               = isset( $attributes['title'] ) ? wp_kses_post( $attributes['title'] ) : '';
	$dnth_description         = isset( $attributes['description'] ) ? trim( (string) $attributes['description'] ) : '';
	$dnth_features            = isset( $attributes['features'] ) && is_array( $attributes['features'] ) ? $attributes['features'] : array();
	$dnth_demo_link_label     = isset( $attributes['demoLinkLabel'] ) ? trim( (string) $attributes['demoLinkLabel'] ) : '';
	$dnth_demo_link           = isset( $attributes['demoLink'] ) ? trim( (string) $attributes['demoLink'] ) : '';
	$dnth_download_link_label = isset( $attributes['downloadLinkLabel'] ) ? trim( (string) $attributes['downloadLinkLabel'] ) : '';
	$dnth_download_link       = isset( $attributes['downloadLink'] ) ? trim( (string) $attributes['downloadLink'] ) : '';

	$dnth_wrapper_attributes = get_block_wrapper_attributes(
		array(
			'class' => 'dnth-theme-collection-card',
		)
	);

	ob_start();
	?>
	<div <?php echo $dnth_wrapper_attributes; ?>>
		<?php if ( '' !== $dnth_image_url && filter_var( $dnth_image_url, FILTER_VALIDATE_URL ) ) : ?>
			<div class="dnth-theme-collection-media">
				<img
					src="<?php echo esc_url( $dnth_image_url ); ?>"
					alt="<?php echo esc_attr( wp_strip_all_tags( $dnth_title ) ); ?>"
					loading="lazy"
				/>
			</div>
		<?php endif; ?>

		<div class="dnth-theme-collection-body">
			<?php if ( '' !== wp_strip_all_tags( $dnth_title ) ) : ?>
				<h3 class="dnth-theme-collection-title"><?php echo $dnth_title; ?></h3>
			<?php endif; ?>

			<?php if ( '' !== $dnth_description ) : ?>
				<p class="dnth-theme-collection-desc"><?php echo nl2br( esc_html( $dnth_description ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $dnth_features ) ) : ?>
				<ul class="dnth-theme-collection-features">
					<?php
					foreach ( $dnth_features as $dnth_feature ) :
						$dnth_feature_title = isset( $dnth_feature['feature_title'] ) ? trim( (string) $dnth_feature['feature_title'] ) : '';
						if ( '' !== $dnth_feature_title ) :
							?>
							<li class="dnth-theme-collection-feature">
								<svg class="dnth-theme-feature-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
								</svg>
								<span><?php echo esc_html( $dnth_feature_title ); ?></span>
							</li>
							<?php
						endif;
					endforeach;
					?>
				</ul>
			<?php endif; ?>

			<?php
			$dnth_has_demo     = ( '' !== $dnth_demo_link && '' !== $dnth_demo_link_label );
			$dnth_has_download = ( '' !== $dnth_download_link && '' !== $dnth_download_link_label );
			if ( $dnth_has_demo || $dnth_has_download ) :
				?>
				<div class="dnth-theme-collection-actions">
					<?php if ( $dnth_has_demo ) : ?>
						<a
							href="<?php echo esc_url( $dnth_demo_link ); ?>"
							class="dnth-theme-btn dnth-theme-btn-demo"
							target="_blank"
							rel="noopener noreferrer"
						>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
								<polyline points="15 3 21 3 21 9" />
								<line x1="10" y1="14" x2="21" y2="3" />
							</svg>
							<span><?php echo esc_html( $dnth_demo_link_label ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( $dnth_has_download ) : ?>
						<a
							href="<?php echo esc_url( $dnth_download_link ); ?>"
							class="dnth-theme-btn dnth-theme-btn-download"
							target="_blank"
							rel="noopener noreferrer"
						>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
								<polyline points="7 10 12 15 17 10" />
								<line x1="12" y1="15" x2="12" y2="3" />
							</svg>
							<span><?php echo esc_html( $dnth_download_link_label ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}