<?php
/**
 * Custom Post Type: Plugins (plugins) and Plugin Details metabox.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register 'plugins' custom post type.
 */
function devnahian_register_plugins_cpt() {
	register_post_type(
		'plugins',
		array(
			'labels'       => array(
				'name'               => esc_html__( 'Plugins', 'devnahian' ),
				'singular_name'      => esc_html__( 'Plugin', 'devnahian' ),
				'add_new'            => esc_html__( 'Add New', 'devnahian' ),
				'add_new_item'       => esc_html__( 'Add New Plugin', 'devnahian' ),
				'edit_item'          => esc_html__( 'Edit Plugin', 'devnahian' ),
				'new_item'           => esc_html__( 'New Plugin', 'devnahian' ),
				'view_item'          => esc_html__( 'View Plugin', 'devnahian' ),
				'search_items'       => esc_html__( 'Search Plugins', 'devnahian' ),
				'not_found'          => esc_html__( 'No plugins found.', 'devnahian' ),
				'not_found_in_trash' => esc_html__( 'No plugins found in Trash.', 'devnahian' ),
				'menu_name'          => esc_html__( 'Plugins', 'devnahian' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-plugins-checked',
			'supports'     => array( 'title', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'plugins' ),
		)
	);
}
add_action( 'init', 'devnahian_register_plugins_cpt' );

/**
 * Add Plugin Details metabox.
 */
function devnahian_add_plugin_metabox() {
	add_meta_box(
		'devnahian_plugin_details_box',
		esc_html__( 'Plugin Details', 'devnahian' ),
		'devnahian_render_plugin_details_metabox',
		'plugins',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_plugin_metabox' );

/**
 * Render Plugin Details metabox UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_plugin_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_plugin_meta', 'devnahian_plugin_meta_nonce' );

	$cover_title  = (string) get_post_meta( $post->ID, '_plugin_cover_title', true );
	$description  = (string) get_post_meta( $post->ID, '_plugin_description', true );
	$demo_url     = (string) get_post_meta( $post->ID, '_plugin_demo_url', true );
	$download_url = (string) get_post_meta( $post->ID, '_plugin_download_url', true );
	$version      = (string) get_post_meta( $post->ID, '_plugin_version', true );
	$wp_version   = (string) get_post_meta( $post->ID, '_plugin_wp_version', true );

	$tech_stack = get_post_meta( $post->ID, '_plugin_tech_stack', true );
	if ( ! is_array( $tech_stack ) || empty( $tech_stack ) ) {
		$tech_stack = array( '' );
	}

	$features = get_post_meta( $post->ID, '_plugin_features', true );
	if ( ! is_array( $features ) || empty( $features ) ) {
		$features = array( '' );
	}

	devnahian_render_cpt_metabox_styles();
	?>
	<div class="dnth-meta-wrap">
		<div class="dnth-meta-field">
			<label for="devnahian_plugin_cover_title"><?php esc_html_e( 'Cover Title', 'devnahian' ); ?></label>
			<input
				type="text"
				id="devnahian_plugin_cover_title"
				name="devnahian_plugin_cover_title"
				value="<?php echo esc_attr( $cover_title ); ?>"
				placeholder="<?php esc_attr_e( 'Optional cover title (defaults to post title)', 'devnahian' ); ?>"
			/>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Shown on the plugin cover when displayed; falls back to the post title if left blank.', 'devnahian' ); ?></p>
		</div>

		<div class="dnth-meta-field">
			<label for="devnahian_plugin_description"><?php esc_html_e( 'Description', 'devnahian' ); ?></label>
			<textarea
				id="devnahian_plugin_description"
				name="devnahian_plugin_description"
				rows="4"
				placeholder="<?php esc_attr_e( 'Write a short plain-text description for this plugin…', 'devnahian' ); ?>"
			><?php echo esc_textarea( $description ); ?></textarea>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Plain text description without WYSIWYG editor.', 'devnahian' ); ?></p>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label for="devnahian_plugin_demo_url"><?php esc_html_e( 'Live Demo / Sales URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_plugin_demo_url"
					name="devnahian_plugin_demo_url"
					value="<?php echo esc_url( $demo_url ); ?>"
					placeholder="https://example.com/plugin-demo"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Demo or product page URL for this plugin.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_plugin_download_url"><?php esc_html_e( 'Download / Purchase URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_plugin_download_url"
					name="devnahian_plugin_download_url"
					value="<?php echo esc_url( $download_url ); ?>"
					placeholder="https://example.com/checkout"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Purchase or download link for this plugin.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_plugin_version"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_plugin_version"
					name="devnahian_plugin_version"
					value="<?php echo esc_attr( $version ); ?>"
					placeholder="v1.0.0 — Stable"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Release version or current plugin status.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_plugin_wp_version"><?php esc_html_e( 'WordPress & PHP Compatibility', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_plugin_wp_version"
					name="devnahian_plugin_wp_version"
					value="<?php echo esc_attr( $wp_version ); ?>"
					placeholder="WP 6.5+ / PHP 8.1+"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Supported WordPress and PHP versions.', 'devnahian' ); ?></p>
			</div>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Tech Stack (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-plugin-tech-list" class="dnth-repeater-list">
					<?php foreach ( $tech_stack as $tech ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_plugin_tech_stack[]"
								value="<?php echo esc_attr( (string) $tech ); ?>"
								placeholder="<?php esc_attr_e( 'e.g. PHP, REST API, WooCommerce…', 'devnahian' ); ?>"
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
						data-target="dnth-plugin-tech-list"
						data-name="devnahian_plugin_tech_stack[]"
						data-placeholder="<?php esc_attr_e( 'e.g. PHP, REST API, WooCommerce…', 'devnahian' ); ?>"
					>
						<?php esc_html_e( '+ Add Tech', 'devnahian' ); ?>
					</button>
				</div>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Empty rows are ignored automatically when saving.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Features (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-plugin-features-list" class="dnth-repeater-list">
					<?php foreach ( $features as $feature ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_plugin_features[]"
								value="<?php echo esc_attr( (string) $feature ); ?>"
								placeholder="<?php esc_attr_e( 'Enter a key plugin feature…', 'devnahian' ); ?>"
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
						data-target="dnth-plugin-features-list"
						data-name="devnahian_plugin_features[]"
						data-placeholder="<?php esc_attr_e( 'Enter a key plugin feature…', 'devnahian' ); ?>"
					>
						<?php esc_html_e( '+ Add Feature', 'devnahian' ); ?>
					</button>
				</div>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Empty rows are ignored automatically when saving.', 'devnahian' ); ?></p>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Save Plugin Details metabox data.
 *
 * @param int $post_id Post ID.
 */
function devnahian_save_plugin_metaboxes( $post_id ) {
	if ( ! isset( $_POST['devnahian_plugin_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_plugin_meta_nonce'] ) ), 'devnahian_save_plugin_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['devnahian_plugin_cover_title'] ) ) {
		$clean_cover_title = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_plugin_cover_title'] ) ) );
		if ( '' !== $clean_cover_title ) {
			update_post_meta( $post_id, '_plugin_cover_title', $clean_cover_title );
		} else {
			delete_post_meta( $post_id, '_plugin_cover_title' );
		}
	}

	if ( isset( $_POST['devnahian_plugin_description'] ) ) {
		$clean_desc = sanitize_textarea_field( trim( wp_unslash( $_POST['devnahian_plugin_description'] ) ) );
		if ( '' !== $clean_desc ) {
			update_post_meta( $post_id, '_plugin_description', $clean_desc );
		} else {
			delete_post_meta( $post_id, '_plugin_description' );
		}
	}

	$url_fields = array(
		'devnahian_plugin_demo_url'     => '_plugin_demo_url',
		'devnahian_plugin_download_url' => '_plugin_download_url',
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
		'devnahian_plugin_version'    => '_plugin_version',
		'devnahian_plugin_wp_version' => '_plugin_wp_version',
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
		'devnahian_plugin_tech_stack' => '_plugin_tech_stack',
		'devnahian_plugin_features'   => '_plugin_features',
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
}
add_action( 'save_post_plugins', 'devnahian_save_plugin_metaboxes' );