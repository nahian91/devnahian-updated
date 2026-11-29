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
 * Register the top-level Analytics admin menu for all post-wise views.
 */
function devnahian_register_analytics_menu() {
	add_menu_page(
		esc_html__( 'Analytics — All Post Wise Views', 'devnahian' ),
		esc_html__( 'Analytics', 'devnahian' ),
		'edit_posts',
		'devnahian-analytics',
		'devnahian_render_analytics_page',
		'dashicons-chart-bar',
		26
	);
}
add_action( 'admin_menu', 'devnahian_register_analytics_menu' );

/**
 * Get view count for a post across common post-view meta keys.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function devnahian_get_post_views_count( $post_id ) {
	$meta_keys = array(
		'post_views_count',
		'views',
		'_post_views',
		'dn_post_views',
	);

	foreach ( $meta_keys as $key ) {
		$val = get_post_meta( $post_id, $key, true );
		if ( '' !== $val && is_numeric( $val ) ) {
			return max( 0, (int) $val );
		}
	}

	return 0;
}

/**
 * Render the Analytics admin page showing all post-wise views.
 */
function devnahian_render_analytics_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'devnahian' ) );
	}

	$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

	$args = array(
		'post_type'      => array( 'post', 'tutorial', 'themes' ),
		'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
		'posts_per_page' => 200,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( '' !== $search_query ) {
		$args['s'] = $search_query;
	}

	$posts_query = new WP_Query( $args );
	$rows        = array();
	$total_views = 0;

	if ( $posts_query->have_posts() ) {
		foreach ( $posts_query->posts as $item ) {
			$views        = devnahian_get_post_views_count( $item->ID );
			$total_views += $views;
			$rows[]       = array(
				'ID'     => $item->ID,
				'title'  => get_the_title( $item->ID ),
				'type'   => $item->post_type,
				'status' => $item->post_status,
				'date'   => get_the_date( '', $item->ID ),
				'views'  => $views,
			);
		}
	}

	usort(
		$rows,
		function ( $a, $b ) {
			if ( $a['views'] === $b['views'] ) {
				return $b['ID'] <=> $a['ID'];
			}
			return $b['views'] <=> $a['views'];
		}
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Analytics — All Post Wise Views', 'devnahian' ); ?></h1>
		<p class="description">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: number of posts listed, 2: total views across listed posts */
					__( 'Showing %1$d posts | Total Views: %2$s', 'devnahian' ),
					count( $rows ),
					number_format_i18n( $total_views )
				)
			);
			?>
		</p>

		<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" style="margin:14px 0 18px;">
			<input type="hidden" name="page" value="devnahian-analytics" />
			<input
				type="search"
				name="s"
				value="<?php echo esc_attr( $search_query ); ?>"
				placeholder="<?php esc_attr_e( 'Search posts…', 'devnahian' ); ?>"
				class="regular-text"
			/>
			<?php submit_button( __( 'Filter', 'devnahian' ), 'secondary', '', false ); ?>
		</form>

		<table class="widefat fixed striped">
			<thead>
				<tr>
					<th scope="col" style="width:70px;"><?php esc_html_e( 'ID', 'devnahian' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Post Title', 'devnahian' ); ?></th>
					<th scope="col" style="width:120px;"><?php esc_html_e( 'Type', 'devnahian' ); ?></th>
					<th scope="col" style="width:110px;"><?php esc_html_e( 'Status', 'devnahian' ); ?></th>
					<th scope="col" style="width:130px;"><?php esc_html_e( 'Date', 'devnahian' ); ?></th>
					<th scope="col" style="width:120px;text-align:right;"><?php esc_html_e( 'Total Views', 'devnahian' ); ?></th>
					<th scope="col" style="width:140px;"><?php esc_html_e( 'Actions', 'devnahian' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! empty( $rows ) ) : ?>
					<?php foreach ( $rows as $row ) : ?>
						<?php
						$edit_link = get_edit_post_link( $row['ID'] );
						$view_link = get_permalink( $row['ID'] );
						?>
						<tr>
							<td><?php echo (int) $row['ID']; ?></td>
							<td>
								<?php if ( $edit_link ) : ?>
									<a href="<?php echo esc_url( $edit_link ); ?>">
										<strong><?php echo esc_html( $row['title'] ? $row['title'] : __( '(no title)', 'devnahian' ) ); ?></strong>
									</a>
								<?php else : ?>
									<strong><?php echo esc_html( $row['title'] ? $row['title'] : __( '(no title)', 'devnahian' ) ); ?></strong>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( $row['type'] ); ?></td>
							<td><?php echo esc_html( $row['status'] ); ?></td>
							<td><?php echo esc_html( $row['date'] ); ?></td>
							<td style="text-align:right;font-weight:700;">
								<?php echo esc_html( number_format_i18n( $row['views'] ) ); ?>
							</td>
							<td>
								<?php if ( $edit_link ) : ?>
									<a href="<?php echo esc_url( $edit_link ); ?>"><?php esc_html_e( 'Edit', 'devnahian' ); ?></a>
								<?php endif; ?>
								<?php if ( $edit_link && $view_link ) : ?>
									<?php echo ' | '; ?>
								<?php endif; ?>
								<?php if ( $view_link ) : ?>
									<a href="<?php echo esc_url( $view_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View', 'devnahian' ); ?></a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr>
						<td colspan="7"><?php esc_html_e( 'No posts found.', 'devnahian' ); ?></td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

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
			echo get_the_post_thumbnail( $post_id, array( 50, 50 ) );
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