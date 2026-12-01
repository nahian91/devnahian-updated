<?php
/**
 * Custom Post Type: Tutorials (tutorial), Taxonomy: tutorial_category,
 * Video Embed & Email Resource Download Flow.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register 'tutorial' post type and 'tutorial_category' taxonomy.
 */
function devnahian_register_tutorial_cpt_and_tax() {
	register_post_type(
		'tutorial',
		array(
			'labels'       => array(
				'name'               => esc_html__( 'Tutorials', 'devnahian' ),
				'singular_name'      => esc_html__( 'Tutorial', 'devnahian' ),
				'add_new'            => esc_html__( 'Add New', 'devnahian' ),
				'add_new_item'       => esc_html__( 'Add New Tutorial', 'devnahian' ),
				'edit_item'          => esc_html__( 'Edit Tutorial', 'devnahian' ),
				'new_item'           => esc_html__( 'New Tutorial', 'devnahian' ),
				'view_item'          => esc_html__( 'View Tutorial', 'devnahian' ),
				'search_items'       => esc_html__( 'Search Tutorials', 'devnahian' ),
				'not_found'          => esc_html__( 'No tutorials found.', 'devnahian' ),
				'not_found_in_trash' => esc_html__( 'No tutorials found in Trash.', 'devnahian' ),
				'menu_name'          => esc_html__( 'Tutorials', 'devnahian' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'tutorial' ),
		)
	);

	register_taxonomy(
		'tutorial_category',
		array( 'tutorial' ),
		array(
			'labels'            => devnahian_get_category_taxonomy_labels(
				esc_html__( 'Tutorial', 'devnahian' ),
				esc_html__( 'Tutorials', 'devnahian' )
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => false,
			'rewrite'           => array( 'slug' => 'tutorial-category' ),
		)
	);
}
add_action( 'init', 'devnahian_register_tutorial_cpt_and_tax' );

/**
 * Add Tutorial Video & Resource metabox.
 */
function devnahian_add_tutorial_metabox() {
	add_meta_box(
		'devnahian_tutorial_details_box',
		esc_html__( 'Tutorial Video & Resource', 'devnahian' ),
		'devnahian_render_tutorial_details_metabox',
		'tutorial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_tutorial_metabox' );

/**
 * Render Tutorial Details metabox UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_tutorial_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_tutorial_meta', 'devnahian_tutorial_meta_nonce' );

	$cover_title  = (string) get_post_meta( $post->ID, '_tutorial_cover_title', true );
	$youtube_url  = (string) get_post_meta( $post->ID, '_tutorial_youtube_url', true );
	$resource_url = (string) get_post_meta( $post->ID, '_tutorial_resource_url', true );
	?>
	<div style="display:flex;flex-direction:column;gap:14px;padding:6px 0;">
		<p style="margin:0;">
			<label for="devnahian_tutorial_cover_title"><strong><?php esc_html_e( 'Cover Title', 'devnahian' ); ?></strong></label><br />
			<input
				type="text"
				id="devnahian_tutorial_cover_title"
				name="devnahian_tutorial_cover_title"
				value="<?php echo esc_attr( $cover_title ); ?>"
				class="large-text"
				placeholder="<?php esc_attr_e( 'Optional cover title (defaults to post title)', 'devnahian' ); ?>"
			/>
			<span class="description"><?php esc_html_e( 'Custom cover title for tutorial cards; falls back to the tutorial title if left blank.', 'devnahian' ); ?></span>
		</p>

		<p style="margin:0;">
			<label for="devnahian_tutorial_youtube_url"><strong><?php esc_html_e( 'YouTube Video URL', 'devnahian' ); ?></strong></label><br />
			<input
				type="url"
				id="devnahian_tutorial_youtube_url"
				name="devnahian_tutorial_youtube_url"
				value="<?php echo esc_url( $youtube_url ); ?>"
				class="large-text"
				placeholder="https://www.youtube.com/watch?v=..."
			/>
			<span class="description"><?php esc_html_e( 'Paste a YouTube watch, short youtu.be, or embed URL.', 'devnahian' ); ?></span>
		</p>

		<p style="margin:0;">
			<label for="devnahian_tutorial_resource_url"><strong><?php esc_html_e( 'Resource Download URL', 'devnahian' ); ?></strong></label><br />
			<input
				type="url"
				id="devnahian_tutorial_resource_url"
				name="devnahian_tutorial_resource_url"
				value="<?php echo esc_url( $resource_url ); ?>"
				class="large-text"
				placeholder="https://example.com/resource.zip"
			/>
			<span class="description"><?php esc_html_e( 'Users can enter their email on the tutorial page to receive a download link for this resource.', 'devnahian' ); ?></span>
		</p>
	</div>
	<?php
}

/**
 * Save Tutorial Details metabox data.
 *
 * @param int $post_id Post ID.
 */
function devnahian_save_tutorial_metaboxes( $post_id ) {
	if ( ! isset( $_POST['devnahian_tutorial_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_tutorial_meta_nonce'] ) ), 'devnahian_save_tutorial_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['devnahian_tutorial_cover_title'] ) ) {
		$clean_cover_title = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_tutorial_cover_title'] ) ) );
		if ( '' !== $clean_cover_title ) {
			update_post_meta( $post_id, '_tutorial_cover_title', $clean_cover_title );
		} else {
			delete_post_meta( $post_id, '_tutorial_cover_title' );
		}
	}

	$url_fields = array(
		'devnahian_tutorial_youtube_url'  => '_tutorial_youtube_url',
		'devnahian_tutorial_resource_url' => '_tutorial_resource_url',
	);

	foreach ( $url_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			$clean_url = esc_url_raw( trim( wp_unslash( $_POST[ $input_key ] ) ) );
			if ( '' !== $clean_url ) {
				update_post_meta( $post_id, $meta_key, $clean_url );
			} else {
				delete_post_meta( $post_id, $meta_key );
			}
		}
	}
}
add_action( 'save_post_tutorial', 'devnahian_save_tutorial_metaboxes' );

/**
 * Convert a YouTube URL into an embeddable URL.
 *
 * @param string $url Raw YouTube URL.
 * @return string
 */
function devnahian_get_youtube_embed_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}

	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) ) {
		return '';
	}

	$host     = strtolower( $parts['host'] );
	$path     = isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';
	$video_id = '';

	if ( false !== strpos( $host, 'youtu.be' ) ) {
		$segments = explode( '/', $path );
		$video_id = isset( $segments[0] ) ? $segments[0] : '';
	} elseif ( false !== strpos( $host, 'youtube.com' ) ) {
		if ( ! empty( $parts['query'] ) ) {
			parse_str( $parts['query'], $query_vars );
			if ( ! empty( $query_vars['v'] ) ) {
				$video_id = (string) $query_vars['v'];
			}
		}
		if ( '' === $video_id && 0 === strpos( $path, 'embed/' ) ) {
			$video_id = substr( $path, strlen( 'embed/' ) );
		} elseif ( '' === $video_id && 0 === strpos( $path, 'shorts/' ) ) {
			$video_id = substr( $path, strlen( 'shorts/' ) );
		}
	}

	$video_id = preg_replace( '/[^A-Za-z0-9_-]/', '', $video_id );
	if ( '' === $video_id ) {
		return '';
	}

	return 'https://www.youtube.com/embed/' . $video_id;
}

/**
 * Build a per-requester key for transient flash messages.
 *
 * @param int $post_id Tutorial post ID.
 * @return string
 */
function devnahian_get_tutorial_requester_key( $post_id ) {
	$uid = (int) get_current_user_id();
	if ( $uid > 0 ) {
		return 'dnth_tut_msg_' . $post_id . '_u' . $uid;
	}

	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash = '' !== $ip ? md5( $ip . '|' . wp_salt( 'auth' ) ) : 'guest';
	return 'dnth_tut_msg_' . $post_id . '_g' . $ip_hash;
}

/**
 * Register custom query var and rewrite rule for one-time tutorial resource downloads.
 */
function devnahian_register_tutorial_download_route() {
	add_rewrite_tag( '%dnth_dl_token%', '([A-Za-z0-9]+)' );
	add_rewrite_rule(
		'^tutorial-download/([A-Za-z0-9]+)/?$',
		'index.php?dnth_dl_token=$matches[1]',
		'top'
	);
}
add_action( 'init', 'devnahian_register_tutorial_download_route' );

/**
 * Handle download token requests sent via email.
 */
function devnahian_handle_tutorial_download_token() {
	$token = get_query_var( 'dnth_dl_token' );
	if ( ! $token ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$token = isset( $_GET['dnth_dl_token'] ) ? sanitize_text_field( wp_unslash( $_GET['dnth_dl_token'] ) ) : '';
	}

	$token = preg_replace( '/[^A-Za-z0-9]/', '', (string) $token );
	if ( '' === $token ) {
		return;
	}

	$transient_key = 'dnth_tut_dl_' . $token;
	$payload       = get_transient( $transient_key );

	if ( ! is_array( $payload ) || empty( $payload['url'] ) ) {
		wp_die(
			esc_html__( 'This download link has expired or is invalid.', 'devnahian' ),
			esc_html__( 'Download Link Invalid', 'devnahian' ),
			array( 'response' => 403 )
		);
	}

	$target_url = esc_url_raw( (string) $payload['url'] );
	$scheme     = strtolower( (string) wp_parse_url( $target_url, PHP_URL_SCHEME ) );

	if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
		wp_die(
			esc_html__( 'Invalid download URL.', 'devnahian' ),
			esc_html__( 'Download Link Invalid', 'devnahian' ),
			array( 'response' => 400 )
		);
	}

	delete_transient( $transient_key );
	add_filter(
		'allowed_redirect_hosts',
		function ( $hosts ) use ( $target_url ) {
			$host = wp_parse_url( $target_url, PHP_URL_HOST );
			if ( is_string( $host ) && '' !== $host ) {
				$hosts[] = $host;
			}
			return $hosts;
		}
	);
	wp_safe_redirect( $target_url );
	exit;
}
add_action( 'template_redirect', 'devnahian_handle_tutorial_download_token', 5 );

/**
 * Handle email submission form for tutorial resource downloads.
 */
function devnahian_process_tutorial_email_request() {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
	if ( 'POST' !== $method || empty( $_POST['dnth_tutorial_download_submit'] ) ) {
		return;
	}

	$post_id = isset( $_POST['dnth_tutorial_post_id'] ) ? absint( wp_unslash( $_POST['dnth_tutorial_post_id'] ) ) : 0;
	if ( $post_id <= 0 || 'tutorial' !== get_post_type( $post_id ) ) {
		return;
	}

	if (
		! isset( $_POST['dnth_tutorial_dl_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dnth_tutorial_dl_nonce'] ) ), 'dnth_tutorial_dl_' . $post_id )
	) {
		return;
	}

	$msg_key = devnahian_get_tutorial_requester_key( $post_id );
	$email   = isset( $_POST['dnth_subscriber_email'] ) ? sanitize_email( wp_unslash( $_POST['dnth_subscriber_email'] ) ) : '';

	if ( ! is_email( $email ) ) {
		set_transient(
			$msg_key,
			array(
				'type' => 'error',
				'text' => __( 'Please enter a valid email address.', 'devnahian' ),
			),
			60
		);
		wp_safe_redirect( get_permalink( $post_id ) );
		exit;
	}

	$ip         = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash    = '' !== $ip ? md5( $ip . '|' . wp_salt( 'auth' ) ) : 'unknown';
	$rate_key   = 'dnth_tut_rl_' . $post_id . '_' . $ip_hash;
	$is_limited = wp_using_ext_object_cache()
		? ( false !== wp_cache_get( $rate_key, 'devnahian_tut_dl' ) )
		: ( false !== get_transient( $rate_key ) );

	if ( $is_limited ) {
		set_transient(
			$msg_key,
			array(
				'type' => 'error',
				'text' => __( 'Please wait a moment before requesting another download link.', 'devnahian' ),
			),
			60
		);
		wp_safe_redirect( get_permalink( $post_id ) );
		exit;
	}

	if ( wp_using_ext_object_cache() ) {
		wp_cache_set( $rate_key, 1, 'devnahian_tut_dl', 60 );
	} else {
		set_transient( $rate_key, 1, 60 );
	}

	$resource_url = (string) get_post_meta( $post_id, '_tutorial_resource_url', true );
	if ( '' === $resource_url ) {
		return;
	}

	$token         = wp_generate_password( 32, false, false );
	$transient_key = 'dnth_tut_dl_' . $token;

	set_transient(
		$transient_key,
		array(
			'url'     => $resource_url,
			'email'   => $email,
			'post_id' => $post_id,
		),
		24 * HOUR_IN_SECONDS
	);

	$download_link = home_url( '/tutorial-download/' . $token . '/' );
	$title         = get_the_title( $post_id );
	$subject       = sprintf( __( 'Your download link: %s', 'devnahian' ), $title );
	$message       = sprintf(
		/* translators: 1: tutorial title, 2: download link URL */
		__( "Here is your download link for \"%1\$s\" (valid for 24 hours):\n\n%2\$s", 'devnahian' ),
		$title,
		$download_link
	);

	$sent = wp_mail( $email, $subject, $message );

	set_transient(
		$msg_key,
		array(
			'type' => $sent ? 'success' : 'error',
			'text' => $sent
				? __( 'Download link sent to your email. Check your inbox or spam folder.', 'devnahian' )
				: __( 'Could not send the email. Please check your site mail configuration.', 'devnahian' ),
		),
		60
	);

	wp_safe_redirect( get_permalink( $post_id ) );
	exit;
}
add_action( 'template_redirect', 'devnahian_process_tutorial_email_request', 10 );

/**
 * Render YouTube video player, categories, and email download form on single Tutorial posts.
 *
 * @param string $content Post content.
 * @return string
 */
function devnahian_render_tutorial_frontend_block( $content ) {
	if ( ! is_singular( 'tutorial' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$post_id      = get_the_ID();
	$youtube_raw  = (string) get_post_meta( $post_id, '_tutorial_youtube_url', true );
	$embed_url    = devnahian_get_youtube_embed_url( $youtube_raw );
	$resource_url = (string) get_post_meta( $post_id, '_tutorial_resource_url', true );
	$terms        = get_the_terms( $post_id, 'tutorial_category' );
	$msg_key      = devnahian_get_tutorial_requester_key( $post_id );
	$flash_msg    = get_transient( $msg_key );

	if ( false !== $flash_msg ) {
		delete_transient( $msg_key );
	}

	ob_start();
	?>
	<div class="dnth-tutorial-wrap">
		<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
			<div class="dnth-tutorial-cats">
				<?php foreach ( $terms as $term ) : ?>
					<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $embed_url ) : ?>
			<div class="dnth-tutorial-video" style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:10px;margin-bottom:20px;">
				<iframe
					src="<?php echo esc_url( $embed_url ); ?>"
					title="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"
					style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
					allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
					allowfullscreen
				></iframe>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $resource_url ) : ?>
			<div class="dnth-tutorial-download-box" style="border:1px solid #cbd5e1;border-radius:10px;padding:18px;background:#f8fafc;">
				<h3><?php esc_html_e( 'Download Resource via Email', 'devnahian' ); ?></h3>
				<?php if ( is_array( $flash_msg ) && ! empty( $flash_msg['text'] ) ) : ?>
					<p style="font-weight:600;color:<?php echo 'success' === $flash_msg['type'] ? '#15803d' : '#b91c1c'; ?>;">
						<?php echo esc_html( $flash_msg['text'] ); ?>
					</p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( get_permalink( $post_id ) ); ?>" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
					<?php wp_nonce_field( 'dnth_tutorial_dl_' . $post_id, 'dnth_tutorial_dl_nonce' ); ?>
					<input type="hidden" name="dnth_tutorial_post_id" value="<?php echo (int) $post_id; ?>" />
					<input
						type="email"
						name="dnth_subscriber_email"
						required
						placeholder="<?php esc_attr_e( 'Enter your email address', 'devnahian' ); ?>"
						style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px;min-width:240px;"
					/>
					<button type="submit" name="dnth_tutorial_download_submit" value="1" class="button">
						<?php esc_html_e( 'Send Download Link', 'devnahian' ); ?>
					</button>
				</form>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return $content . ob_get_clean();
}
add_filter( 'the_content', 'devnahian_render_tutorial_frontend_block' );