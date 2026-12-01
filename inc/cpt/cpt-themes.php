<?php
/**
 * Custom Post Type: Themes (themes) & Taxonomy: theme_category (HTML / WordPress).
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register 'themes' post type and 'theme_category' taxonomy.
 */
function devnahian_register_themes_cpt_and_tax() {
	register_post_type(
		'themes',
		array(
			'labels'       => array(
				'name'               => esc_html__( 'Themes', 'devnahian' ),
				'singular_name'      => esc_html__( 'Theme', 'devnahian' ),
				'add_new'            => esc_html__( 'Add New', 'devnahian' ),
				'add_new_item'       => esc_html__( 'Add New Theme', 'devnahian' ),
				'edit_item'          => esc_html__( 'Edit Theme', 'devnahian' ),
				'new_item'           => esc_html__( 'New Theme', 'devnahian' ),
				'view_item'          => esc_html__( 'View Theme', 'devnahian' ),
				'search_items'       => esc_html__( 'Search Themes', 'devnahian' ),
				'not_found'          => esc_html__( 'No themes found.', 'devnahian' ),
				'not_found_in_trash' => esc_html__( 'No themes found in Trash.', 'devnahian' ),
				'menu_name'          => esc_html__( 'Themes', 'devnahian' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-admin-appearance',
			'supports'     => array( 'title', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'themes' ),
		)
	);

	register_taxonomy(
		'theme_category',
		array( 'themes' ),
		array(
			'labels'            => devnahian_get_category_taxonomy_labels(
				esc_html__( 'Theme', 'devnahian' ),
				esc_html__( 'Themes', 'devnahian' )
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => false,
			'rewrite'           => array( 'slug' => 'theme-category' ),
		)
	);
}
add_action( 'init', 'devnahian_register_themes_cpt_and_tax' );

/**
 * Seed default 'html' and 'wordpress' terms under theme_category.
 */
function devnahian_seed_theme_html_wp_terms() {
	if ( ! taxonomy_exists( 'theme_category' ) ) {
		return;
	}

	$defaults = array(
		'html'      => __( 'HTML', 'devnahian' ),
		'wordpress' => __( 'WordPress', 'devnahian' ),
	);

	foreach ( $defaults as $slug => $label ) {
		if ( ! term_exists( $slug, 'theme_category' ) ) {
			wp_insert_term( $label, 'theme_category', array( 'slug' => $slug ) );
		}
	}
}
add_action( 'init', 'devnahian_seed_theme_html_wp_terms', 20 );

/**
 * Add Theme Details metabox.
 */
function devnahian_add_theme_metabox() {
	add_meta_box(
		'devnahian_theme_details_box',
		esc_html__( 'Theme Details', 'devnahian' ),
		'devnahian_render_theme_details_metabox',
		'themes',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_theme_metabox' );

/**
 * Render Theme Details metabox UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_theme_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_theme_meta', 'devnahian_theme_meta_nonce' );

	$cover_title  = (string) get_post_meta( $post->ID, '_theme_cover_title', true );
	$description  = (string) get_post_meta( $post->ID, '_theme_description', true );
	$license_type = (string) get_post_meta( $post->ID, '_theme_license_type', true );
	if ( ! in_array( $license_type, array( 'free', 'premium' ), true ) ) {
		$license_type = 'free';
	}

	$free_link    = (string) get_post_meta( $post->ID, '_theme_free_link', true );
	$price        = (string) get_post_meta( $post->ID, '_theme_price', true );
	$buy_now_url  = (string) get_post_meta( $post->ID, '_theme_buy_now_url', true );
	$demo_url     = (string) get_post_meta( $post->ID, '_theme_demo_url', true );
	$download_url = (string) get_post_meta( $post->ID, '_theme_download_url', true );
	$video_url    = (string) get_post_meta( $post->ID, '_theme_video_url', true );
	$version      = (string) get_post_meta( $post->ID, '_theme_version', true );
	$wp_version   = (string) get_post_meta( $post->ID, '_theme_wp_version', true );

	$tech_stack = get_post_meta( $post->ID, '_theme_tech_stack', true );
	if ( ! is_array( $tech_stack ) || empty( $tech_stack ) ) {
		$tech_stack = array( '' );
	}

	$features = get_post_meta( $post->ID, '_theme_features', true );
	if ( ! is_array( $features ) || empty( $features ) ) {
		$features = array( '' );
	}

	$gallery = get_post_meta( $post->ID, '_theme_gallery', true );
	if ( ! is_array( $gallery ) || empty( $gallery ) ) {
		$gallery = array(
			array(
				'url'     => '',
				'caption' => '',
			),
		);
	}

	devnahian_render_cpt_metabox_styles();
	?>
	<div class="dnth-meta-wrap">
		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label for="devnahian_theme_cover_title"><?php esc_html_e( 'Cover Title', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_theme_cover_title"
					name="devnahian_theme_cover_title"
					value="<?php echo esc_attr( $cover_title ); ?>"
					placeholder="<?php esc_attr_e( 'Optional cover title (defaults to post title)', 'devnahian' ); ?>"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Shown on the theme cover when displayed; falls back to the post title if left blank.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_license_type"><?php esc_html_e( 'Version Type (Free / Premium)', 'devnahian' ); ?></label>
				<select id="devnahian_theme_license_type" name="devnahian_theme_license_type">
					<option value="free" <?php selected( $license_type, 'free' ); ?>><?php esc_html_e( 'Free (Send Link via Name & Email)', 'devnahian' ); ?></option>
					<option value="premium" <?php selected( $license_type, 'premium' ); ?>><?php esc_html_e( 'Premium (Price + Buy Now Button)', 'devnahian' ); ?></option>
				</select>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Choose whether this theme is Free (email delivery) or Premium (price & checkout).', 'devnahian' ); ?></p>
			</div>
		</div>

		<div class="dnth-meta-field">
			<label for="devnahian_theme_description"><?php esc_html_e( 'Description', 'devnahian' ); ?></label>
			<textarea
				id="devnahian_theme_description"
				name="devnahian_theme_description"
				rows="4"
				placeholder="<?php esc_attr_e( 'Write a short plain-text description for this theme…', 'devnahian' ); ?>"
			><?php echo esc_textarea( $description ); ?></textarea>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Plain text description without WYSIWYG editor.', 'devnahian' ); ?></p>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label for="devnahian_theme_free_link"><?php esc_html_e( 'Free Download Link (Sent by Email)', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_theme_free_link"
					name="devnahian_theme_free_link"
					value="<?php echo esc_url( $free_link ); ?>"
					placeholder="https://example.com/free-theme.zip"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Sent to the user email when they submit Name & Email on a Free theme.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_price"><?php esc_html_e( 'Premium Price', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_theme_price"
					name="devnahian_theme_price"
					value="<?php echo esc_attr( $price ); ?>"
					placeholder="$9"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Displayed for Premium themes (e.g. $7, $9, ৳900).', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_buy_now_url"><?php esc_html_e( 'Buy Now URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_theme_buy_now_url"
					name="devnahian_theme_buy_now_url"
					value="<?php echo esc_url( $buy_now_url ); ?>"
					placeholder="https://checkout.example.com/buy-theme"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Target link for the Buy Now button on Premium themes.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_video_url"><?php esc_html_e( 'Video Preview URL (Popup)', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_theme_video_url"
					name="devnahian_theme_video_url"
					value="<?php echo esc_url( $video_url ); ?>"
					placeholder="https://www.youtube.com/watch?v=..."
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'YouTube, Vimeo, or direct MP4 URL opened inside the video popup.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_demo_url"><?php esc_html_e( 'Live Demo URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_theme_demo_url"
					name="devnahian_theme_demo_url"
					value="<?php echo esc_url( $demo_url ); ?>"
					placeholder="https://demo.example.com"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Live preview site URL for this theme.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_download_url"><?php esc_html_e( 'Download / Repo URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_theme_download_url"
					name="devnahian_theme_download_url"
					value="<?php echo esc_url( $download_url ); ?>"
					placeholder="https://github.com/username/theme-repo"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Optional repository or secondary download link.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_version"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_theme_version"
					name="devnahian_theme_version"
					value="<?php echo esc_attr( $version ); ?>"
					placeholder="v1.0.0 — Stable"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Theme release version or current status.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_theme_wp_version"><?php esc_html_e( 'WordPress / Browser Compatibility', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_theme_wp_version"
					name="devnahian_theme_wp_version"
					value="<?php echo esc_attr( $wp_version ); ?>"
					placeholder="WP 6.5+ / PHP 8.1+ or Modern Browsers"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Supported WordPress/PHP versions or browser compatibility.', 'devnahian' ); ?></p>
			</div>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Technology Used (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-theme-tech-list" class="dnth-repeater-list">
					<?php foreach ( $tech_stack as $tech ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_theme_tech_stack[]"
								value="<?php echo esc_attr( (string) $tech ); ?>"
								placeholder="<?php esc_attr_e( 'e.g. HTML5, CSS3, Tailwind, WordPress…', 'devnahian' ); ?>"
							/>
							<button type="button" class="button dnth-remove-row">
								<?php esc_html_e( 'Remove', 'devnahian' ); ?>
							</button>
						</div>
					<?php endforeach; ?>
				</div>
				<div>
					<button
						type="button"
						class="button button-secondary dnth-add-row"
						data-target="dnth-theme-tech-list"
						data-name="devnahian_theme_tech_stack[]"
						data-placeholder="<?php esc_attr_e( 'e.g. HTML5, CSS3, Tailwind, WordPress…', 'devnahian' ); ?>"
					>
						<?php esc_html_e( '+ Add Tech', 'devnahian' ); ?>
					</button>
				</div>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Empty rows are ignored automatically when saving.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Features (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-theme-features-list" class="dnth-repeater-list">
					<?php foreach ( $features as $feature ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_theme_features[]"
								value="<?php echo esc_attr( (string) $feature ); ?>"
								placeholder="<?php esc_attr_e( 'Enter a key theme feature…', 'devnahian' ); ?>"
							/>
							<button type="button" class="button dnth-remove-row">
								<?php esc_html_e( 'Remove', 'devnahian' ); ?>
							</button>
						</div>
					<?php endforeach; ?>
				</div>
				<div>
					<button
						type="button"
						class="button button-secondary dnth-add-row"
						data-target="dnth-theme-features-list"
						data-name="devnahian_theme_features[]"
						data-placeholder="<?php esc_attr_e( 'Enter a key theme feature…', 'devnahian' ); ?>"
					>
						<?php esc_html_e( '+ Add Feature', 'devnahian' ); ?>
					</button>
				</div>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Empty rows are ignored automatically when saving.', 'devnahian' ); ?></p>
			</div>
		</div>

		<div class="dnth-meta-field">
			<label><?php esc_html_e( 'Gallery Repeater (Image URL & Caption for Popup)', 'devnahian' ); ?></label>
			<div id="dnth-theme-gallery-list" class="dnth-repeater-list">
				<?php foreach ( $gallery as $idx => $g_item ) : ?>
					<?php
					$g_url     = is_array( $g_item ) ? (string) ( $g_item['url'] ?? '' ) : (string) $g_item;
					$g_caption = is_array( $g_item ) ? (string) ( $g_item['caption'] ?? '' ) : '';
					?>
					<div class="dnth-repeater-row">
						<input
							type="url"
							name="devnahian_theme_gallery[<?php echo (int) $idx; ?>][url]"
							value="<?php echo esc_url( $g_url ); ?>"
							placeholder="https://example.com/screenshot.png"
						/>
						<input
							type="text"
							name="devnahian_theme_gallery[<?php echo (int) $idx; ?>][caption]"
							value="<?php echo esc_attr( $g_caption ); ?>"
							placeholder="<?php esc_attr_e( 'Optional caption…', 'devnahian' ); ?>"
						/>
						<button type="button" class="button dnth-remove-row">
							<?php esc_html_e( 'Remove', 'devnahian' ); ?>
						</button>
					</div>
				<?php endforeach; ?>
			</div>
			<div>
				<button
					type="button"
					class="button button-secondary"
					id="dnth-add-theme-gallery-row"
				>
					<?php esc_html_e( '+ Add Gallery Image', 'devnahian' ); ?>
				</button>
			</div>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Add screenshot URLs to open in the gallery popup on the frontend.', 'devnahian' ); ?></p>
		</div>
	</div>
	<script>
		( function () {
			var addBtn = document.getElementById( 'dnth-add-theme-gallery-row' );
			var list   = document.getElementById( 'dnth-theme-gallery-list' );
			if ( ! addBtn || ! list ) {
				return;
			}
			addBtn.addEventListener( 'click', function () {
				var idx = list.querySelectorAll( '.dnth-repeater-row' ).length;
				var row = document.createElement( 'div' );
				row.className = 'dnth-repeater-row';
				row.innerHTML =
					'<input type="url" name="devnahian_theme_gallery[' + idx + '][url]" placeholder="https://example.com/screenshot.png" />' +
					'<input type="text" name="devnahian_theme_gallery[' + idx + '][caption]" placeholder="<?php echo esc_js( __( 'Optional caption…', 'devnahian' ) ); ?>" />' +
					'<button type="button" class="button dnth-remove-row"><?php echo esc_js( __( 'Remove', 'devnahian' ) ); ?></button>';
				list.appendChild( row );
			} );
		} )();
	</script>
	<?php
}

/**
 * Save Theme Details metabox data.
 *
 * @param int $post_id Post ID.
 */
function devnahian_save_theme_metaboxes( $post_id ) {
	if ( ! isset( $_POST['devnahian_theme_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_theme_meta_nonce'] ) ), 'devnahian_save_theme_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['devnahian_theme_cover_title'] ) ) {
		$clean_cover_title = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_theme_cover_title'] ) ) );
		if ( '' !== $clean_cover_title ) {
			update_post_meta( $post_id, '_theme_cover_title', $clean_cover_title );
		} else {
			delete_post_meta( $post_id, '_theme_cover_title' );
		}
	}

	if ( isset( $_POST['devnahian_theme_license_type'] ) ) {
		$clean_license = sanitize_key( wp_unslash( $_POST['devnahian_theme_license_type'] ) );
		if ( in_array( $clean_license, array( 'free', 'premium' ), true ) ) {
			update_post_meta( $post_id, '_theme_license_type', $clean_license );
		} else {
			delete_post_meta( $post_id, '_theme_license_type' );
		}
	}

	if ( isset( $_POST['devnahian_theme_description'] ) ) {
		$clean_desc = sanitize_textarea_field( trim( wp_unslash( $_POST['devnahian_theme_description'] ) ) );
		if ( '' !== $clean_desc ) {
			update_post_meta( $post_id, '_theme_description', $clean_desc );
		} else {
			delete_post_meta( $post_id, '_theme_description' );
		}
	}

	if ( isset( $_POST['devnahian_theme_price'] ) ) {
		$clean_price = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_theme_price'] ) ) );
		if ( '' !== $clean_price ) {
			update_post_meta( $post_id, '_theme_price', $clean_price );
		} else {
			delete_post_meta( $post_id, '_theme_price' );
		}
	}

	$url_fields = array(
		'devnahian_theme_free_link'    => '_theme_free_link',
		'devnahian_theme_buy_now_url'  => '_theme_buy_now_url',
		'devnahian_theme_demo_url'     => '_theme_demo_url',
		'devnahian_theme_download_url' => '_theme_download_url',
		'devnahian_theme_video_url'    => '_theme_video_url',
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

	$text_fields = array(
		'devnahian_theme_version'    => '_theme_version',
		'devnahian_theme_wp_version' => '_theme_wp_version',
	);

	foreach ( $text_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			$clean_val = sanitize_text_field( trim( wp_unslash( $_POST[ $input_key ] ) ) );
			if ( '' !== $clean_val ) {
				update_post_meta( $post_id, $meta_key, $clean_val );
			} else {
				delete_post_meta( $post_id, $meta_key );
			}
		}
	}

	$repeater_fields = array(
		'devnahian_theme_tech_stack' => '_theme_tech_stack',
		'devnahian_theme_features'   => '_theme_features',
	);

	foreach ( $repeater_fields as $input_key => $meta_key ) {
		if ( ! isset( $_POST[ $input_key ] ) || ! is_array( $_POST[ $input_key ] ) ) {
			delete_post_meta( $post_id, $meta_key );
			continue;
		}

		$cleaned = array();
		foreach ( wp_unslash( $_POST[ $input_key ] ) as $raw_item ) {
			$item = sanitize_text_field( trim( (string) $raw_item ) );
			if ( '' !== $item ) {
				$cleaned[] = $item;
			}
		}

		if ( ! empty( $cleaned ) ) {
			update_post_meta( $post_id, $meta_key, $cleaned );
		} else {
			delete_post_meta( $post_id, $meta_key );
		}
	}

	if ( isset( $_POST['devnahian_theme_gallery'] ) && is_array( $_POST['devnahian_theme_gallery'] ) ) {
		$clean_gallery = array();
		foreach ( wp_unslash( $_POST['devnahian_theme_gallery'] ) as $g_row ) {
			if ( ! is_array( $g_row ) ) {
				continue;
			}
			$g_url = isset( $g_row['url'] ) ? esc_url_raw( trim( (string) $g_row['url'] ) ) : '';
			$g_cap = isset( $g_row['caption'] ) ? sanitize_text_field( trim( (string) $g_row['caption'] ) ) : '';
			if ( '' !== $g_url ) {
				$clean_gallery[] = array(
					'url'     => $g_url,
					'caption' => $g_cap,
				);
			}
		}

		if ( ! empty( $clean_gallery ) ) {
			update_post_meta( $post_id, '_theme_gallery', $clean_gallery );
		} else {
			delete_post_meta( $post_id, '_theme_gallery' );
		}
	} else {
		delete_post_meta( $post_id, '_theme_gallery' );
	}
}
add_action( 'save_post_themes', 'devnahian_save_theme_metaboxes' );