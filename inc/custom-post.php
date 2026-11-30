<?php
/**
 * Devnahian custom post types, taxonomies, metaboxes, and tutorial download flow.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enable post thumbnails for Projects and Tutorials.
 */
function devnahian_enable_thumbnails() {
	add_theme_support( 'post-thumbnails', array( 'projects', 'tutorial' ) );
}
add_action( 'after_setup_theme', 'devnahian_enable_thumbnails' );

/**
 * Register custom post types for Projects and Tutorials.
 */
function devnahian_register_cpts() {
	register_post_type(
		'projects',
		array(
			'labels'       => array(
				'name'               => esc_html__( 'Projects', 'devnahian' ),
				'singular_name'      => esc_html__( 'Project', 'devnahian' ),
				'add_new'            => esc_html__( 'Add New', 'devnahian' ),
				'add_new_item'       => esc_html__( 'Add New Project', 'devnahian' ),
				'edit_item'          => esc_html__( 'Edit Project', 'devnahian' ),
				'new_item'           => esc_html__( 'New Project', 'devnahian' ),
				'view_item'          => esc_html__( 'View Project', 'devnahian' ),
				'search_items'       => esc_html__( 'Search Projects', 'devnahian' ),
				'not_found'          => esc_html__( 'No projects found.', 'devnahian' ),
				'not_found_in_trash' => esc_html__( 'No projects found in Trash.', 'devnahian' ),
				'menu_name'          => esc_html__( 'Projects', 'devnahian' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array( 'title', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'projects' ),
		)
	);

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
}
add_action( 'init', 'devnahian_register_cpts' );

/**
 * Register hierarchical Category taxonomy for Tutorials.
 */
function devnahian_register_tutorial_taxonomy() {
	register_taxonomy(
		'tutorial_category',
		array( 'tutorial' ),
		array(
			'labels'            => array(
				'name'              => esc_html__( 'Tutorial Categories', 'devnahian' ),
				'singular_name'     => esc_html__( 'Tutorial Category', 'devnahian' ),
				'search_items'      => esc_html__( 'Search Categories', 'devnahian' ),
				'all_items'         => esc_html__( 'All Categories', 'devnahian' ),
				'parent_item'       => esc_html__( 'Parent Category', 'devnahian' ),
				'parent_item_colon' => esc_html__( 'Parent Category:', 'devnahian' ),
				'edit_item'         => esc_html__( 'Edit Category', 'devnahian' ),
				'update_item'       => esc_html__( 'Update Category', 'devnahian' ),
				'add_new_item'      => esc_html__( 'Add New Category', 'devnahian' ),
				'new_item_name'     => esc_html__( 'New Category Name', 'devnahian' ),
				'menu_name'         => esc_html__( 'Categories', 'devnahian' ),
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
add_action( 'init', 'devnahian_register_tutorial_taxonomy' );

/**
 * Disable Gutenberg block editor for Projects and Tutorials.
 *
 * @param bool   $use_block_editor Whether to use the block editor.
 * @param string $post_type        Post type slug.
 * @return bool
 */
function devnahian_disable_gutenberg_for_cpts( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, array( 'projects', 'tutorial' ), true ) ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'devnahian_disable_gutenberg_for_cpts', 10, 2 );

/**
 * Add metaboxes for Projects and Tutorials.
 */
function devnahian_add_cpt_metaboxes() {
	add_meta_box(
		'devnahian_project_details_box',
		esc_html__( 'Project Details', 'devnahian' ),
		'devnahian_render_project_details_metabox',
		'projects',
		'normal',
		'high'
	);

	add_meta_box(
		'devnahian_tutorial_details_box',
		esc_html__( 'Tutorial Video & Resource', 'devnahian' ),
		'devnahian_render_tutorial_details_metabox',
		'tutorial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_cpt_metaboxes' );

/**
 * Enqueue inline script for Project repeater fields only on the Projects edit screen.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function devnahian_enqueue_project_repeater_script( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'projects' !== $screen->post_type ) {
		return;
	}

	$remove_label = wp_json_encode( __( 'Remove', 'devnahian' ) );
	$js           = <<<JS
( function () {
	const removeLabel = {$remove_label};

	document.addEventListener( 'click', function ( event ) {
		const addBtn = event.target.closest( '.dnth-add-row' );
		if ( addBtn ) {
			const targetId    = addBtn.getAttribute( 'data-target' );
			const fieldName   = addBtn.getAttribute( 'data-name' );
			const placeholder = addBtn.getAttribute( 'data-placeholder' ) || '';
			const listEl      = targetId ? document.getElementById( targetId ) : null;

			if ( ! listEl || ! fieldName ) {
				return;
			}

			const row = document.createElement( 'div' );
			row.className = 'dnth-repeater-row';

			const input = document.createElement( 'input' );
			input.type = 'text';
			input.name = fieldName;
			input.placeholder = placeholder;

			const removeBtn = document.createElement( 'button' );
			removeBtn.type = 'button';
			removeBtn.className = 'button dnth-remove-row';
			removeBtn.textContent = removeLabel;

			row.appendChild( input );
			row.appendChild( removeBtn );
			listEl.appendChild( row );
			input.focus();
			return;
		}

		const removeBtn = event.target.closest( '.dnth-remove-row' );
		if ( removeBtn ) {
			const listEl = removeBtn.closest( '.dnth-repeater-list' );
			const row    = removeBtn.closest( '.dnth-repeater-row' );
			if ( ! listEl || ! row ) {
				return;
			}

			const rows = listEl.querySelectorAll( '.dnth-repeater-row' );
			if ( rows.length > 1 ) {
				row.remove();
			} else {
				const input = row.querySelector( 'input[type="text"]' );
				if ( input ) {
					input.value = '';
				}
			}
		}
	} );
} )();
JS;

	wp_add_inline_script( 'jquery-core', $js );
}
add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_project_repeater_script' );

/**
 * Render Project Details metabox UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_project_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_project_meta', 'devnahian_project_meta_nonce' );

	$cover_title  = (string) get_post_meta( $post->ID, '_project_cover_title', true );
	$description  = (string) get_post_meta( $post->ID, '_project_description', true );
	$live_url     = (string) get_post_meta( $post->ID, '_project_live_url', true );
	$download_url = (string) get_post_meta( $post->ID, '_project_download_url', true );
	$video_url    = (string) get_post_meta( $post->ID, '_project_video_url', true );
	$version      = (string) get_post_meta( $post->ID, '_project_version', true );

	$tech_stack = get_post_meta( $post->ID, '_project_tech_stack', true );
	if ( ! is_array( $tech_stack ) || empty( $tech_stack ) ) {
		$tech_stack = array( '' );
	}

	$features = get_post_meta( $post->ID, '_project_features', true );
	if ( ! is_array( $features ) || empty( $features ) ) {
		$features = array( '' );
	}
	?>
	<style>
		.dnth-meta-wrap {
			display: flex;
			flex-direction: column;
			gap: 16px;
			padding: 6px 0;
		}
		.dnth-meta-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 16px;
		}
		.dnth-meta-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 12px 14px;
		}
		.dnth-meta-field label {
			font-weight: 600;
			color: #0f172a;
			font-size: 13px;
		}
		.dnth-meta-field input[type="url"],
		.dnth-meta-field input[type="text"],
		.dnth-meta-field textarea {
			width: 100%;
			padding: 7px 10px;
			border-radius: 6px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			box-sizing: border-box;
		}
		.dnth-meta-hint {
			font-size: 12px;
			color: #64748b;
			margin: 0;
		}
		.dnth-repeater-list {
			display: flex;
			flex-direction: column;
			gap: 8px;
			margin-bottom: 10px;
		}
		.dnth-repeater-row {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.dnth-repeater-row input[type="text"] {
			flex: 1;
		}
		@media (max-width: 782px) {
			.dnth-meta-grid {
				grid-template-columns: 1fr;
			}
		}
	</style>

	<div class="dnth-meta-wrap">
		<div class="dnth-meta-field">
			<label for="devnahian_project_cover_title"><?php esc_html_e( 'Cover Title', 'devnahian' ); ?></label>
			<input
				type="text"
				id="devnahian_project_cover_title"
				name="devnahian_project_cover_title"
				value="<?php echo esc_attr( $cover_title ); ?>"
				placeholder="<?php esc_attr_e( 'Optional cover title (defaults to post title)', 'devnahian' ); ?>"
			/>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Shown on the project cover when displayed; falls back to the post title if left blank.', 'devnahian' ); ?></p>
		</div>

		<div class="dnth-meta-field">
			<label for="devnahian_project_description"><?php esc_html_e( 'Description', 'devnahian' ); ?></label>
			<textarea
				id="devnahian_project_description"
				name="devnahian_project_description"
				rows="4"
				placeholder="<?php esc_attr_e( 'Write a short plain-text description for this project…', 'devnahian' ); ?>"
			><?php echo esc_textarea( $description ); ?></textarea>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Plain text description without WYSIWYG editor.', 'devnahian' ); ?></p>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label for="devnahian_project_live_url"><?php esc_html_e( 'Live Demo URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_project_live_url"
					name="devnahian_project_live_url"
					value="<?php echo esc_url( $live_url ); ?>"
					placeholder="https://example.com"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Public live preview or deployed project URL.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_project_download_url"><?php esc_html_e( 'Download / Repo URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_project_download_url"
					name="devnahian_project_download_url"
					value="<?php echo esc_url( $download_url ); ?>"
					placeholder="https://github.com/username/repo"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'ZIP package link or repository URL.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_project_video_url"><?php esc_html_e( 'Video Preview URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_project_video_url"
					name="devnahian_project_video_url"
					value="<?php echo esc_url( $video_url ); ?>"
					placeholder="https://youtube.com/watch?v=... or .mp4 URL"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Demo video or walkthrough link.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_project_version"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_project_version"
					name="devnahian_project_version"
					value="<?php echo esc_attr( $version ); ?>"
					placeholder="v1.0.0 — Live"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Release number or current project state.', 'devnahian' ); ?></p>
			</div>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Tech Stack (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-project-tech-list" class="dnth-repeater-list">
					<?php foreach ( $tech_stack as $tech ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_project_tech_stack[]"
								value="<?php echo esc_attr( (string) $tech ); ?>"
								placeholder="<?php esc_attr_e( 'e.g. WordPress, PHP, React…', 'devnahian' ); ?>"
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
						data-target="dnth-project-tech-list"
						data-name="devnahian_project_tech_stack[]"
						data-placeholder="<?php esc_attr_e( 'e.g. WordPress, PHP, React…', 'devnahian' ); ?>"
					>
						<?php esc_html_e( '+ Add Tech', 'devnahian' ); ?>
					</button>
				</div>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Empty rows are ignored automatically when saving.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Features (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-project-features-list" class="dnth-repeater-list">
					<?php foreach ( $features as $feature ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_project_features[]"
								value="<?php echo esc_attr( (string) $feature ); ?>"
								placeholder="<?php esc_attr_e( 'Enter a key feature…', 'devnahian' ); ?>"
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
						data-target="dnth-project-features-list"
						data-name="devnahian_project_features[]"
						data-placeholder="<?php esc_attr_e( 'Enter a key feature…', 'devnahian' ); ?>"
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
 * Render Tutorial Details metabox UI (Cover Title + YouTube Video URL + Resource Download URL).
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
 * Save Project Details, Cover Title, Video Preview, Tech Stack, and Features metabox data.
 *
 * @param int $post_id Post ID.
 */
function devnahian_save_project_metaboxes( $post_id ) {
	if ( ! isset( $_POST['devnahian_project_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_project_meta_nonce'] ) ), 'devnahian_save_project_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['devnahian_project_cover_title'] ) ) {
		$clean_cover_title = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_project_cover_title'] ) ) );
		if ( '' !== $clean_cover_title ) {
			update_post_meta( $post_id, '_project_cover_title', $clean_cover_title );
		} else {
			delete_post_meta( $post_id, '_project_cover_title' );
		}
	}

	if ( isset( $_POST['devnahian_project_description'] ) ) {
		$clean_desc = sanitize_textarea_field( trim( wp_unslash( $_POST['devnahian_project_description'] ) ) );
		if ( '' !== $clean_desc ) {
			update_post_meta( $post_id, '_project_description', $clean_desc );
		} else {
			delete_post_meta( $post_id, '_project_description' );
		}
	}

	$url_fields = array(
		'devnahian_project_live_url'     => '_project_live_url',
		'devnahian_project_download_url' => '_project_download_url',
		'devnahian_project_video_url'    => '_project_video_url',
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

	if ( isset( $_POST['devnahian_project_version'] ) ) {
		$clean_version = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_project_version'] ) ) );
		if ( '' !== $clean_version ) {
			update_post_meta( $post_id, '_project_version', $clean_version );
		} else {
			delete_post_meta( $post_id, '_project_version' );
		}
	}

	$repeater_fields = array(
		'devnahian_project_tech_stack' => '_project_tech_stack',
		'devnahian_project_features'   => '_project_features',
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
add_action( 'save_post_projects', 'devnahian_save_project_metaboxes' );

/**
 * Save Tutorial Details metabox data (Cover Title, YouTube URL, Resource URL).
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
 * Helper to resolve a post's cover title with fallback to the post title.
 *
 * @param int    $post_id  Post ID.
 * @param string $meta_key Meta key storing custom cover title.
 * @return string
 */
function devnahian_get_cover_title( $post_id, $meta_key ) {
	$custom = (string) get_post_meta( $post_id, $meta_key, true );
	if ( '' !== trim( $custom ) ) {
		return $custom;
	}
	return get_the_title( $post_id );
}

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
 * Build a per-requester key for transient flash messages (works for logged-in and guest users).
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

	$ip        = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash   = '' !== $ip ? md5( $ip . '|' . wp_salt( 'auth' ) ) : 'unknown';
	$rate_key  = 'dnth_tut_rl_' . $post_id . '_' . $ip_hash;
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