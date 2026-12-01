<?php
/**
 * Devnahian custom post types, taxonomies, metaboxes, tutorial download flow,
 * and Free/Premium WordPress.org plugin sync.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
}

/**
 * Enable post thumbnails for Projects, Tutorials, Themes, and Plugins.
 */
function devnahian_enable_thumbnails() {
	add_theme_support( 'post-thumbnails', array( 'projects', 'tutorial', 'themes', 'plugins' ) );
}
add_action( 'after_setup_theme', 'devnahian_enable_thumbnails' );

/**
 * Register custom post types for Projects, Tutorials, Themes, and Plugins.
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
add_action( 'init', 'devnahian_register_cpts' );

/**
 * Helper to build consistent taxonomy labels.
 *
 * @param string $singular Singular label.
 * @param string $plural   Plural label.
 * @return array<string,string>
 */
function devnahian_get_category_taxonomy_labels( $singular, $plural ) {
	return array(
		'name'              => sprintf(
			/* translators: %s: singular post type name */
			esc_html__( '%s Categories', 'devnahian' ),
			$singular
		),
		'singular_name'     => sprintf(
			/* translators: %s: singular post type name */
			esc_html__( '%s Category', 'devnahian' ),
			$singular
		),
		'search_items'      => esc_html__( 'Search Categories', 'devnahian' ),
		'all_items'         => esc_html__( 'All Categories', 'devnahian' ),
		'parent_item'       => esc_html__( 'Parent Category', 'devnahian' ),
		'parent_item_colon' => esc_html__( 'Parent Category:', 'devnahian' ),
		'edit_item'         => esc_html__( 'Edit Category', 'devnahian' ),
		'update_item'       => esc_html__( 'Update Category', 'devnahian' ),
		'add_new_item'      => esc_html__( 'Add New Category', 'devnahian' ),
		'new_item_name'     => esc_html__( 'New Category Name', 'devnahian' ),
		'menu_name'         => esc_html__( 'Categories', 'devnahian' ),
		'not_found'         => sprintf(
			/* translators: %s: plural post type name */
			esc_html__( 'No %s categories found.', 'devnahian' ),
			strtolower( $plural )
		),
	);
}

/**
 * Register hierarchical Categories taxonomies for Projects, Tutorials, Themes, and Plugins.
 */
function devnahian_register_cpt_taxonomies() {
	$taxonomies = array(
		'project_category'  => array(
			'post_type' => 'projects',
			'singular'  => esc_html__( 'Project', 'devnahian' ),
			'plural'    => esc_html__( 'Projects', 'devnahian' ),
			'slug'      => 'project-category',
		),
		'tutorial_category' => array(
			'post_type' => 'tutorial',
			'singular'  => esc_html__( 'Tutorial', 'devnahian' ),
			'plural'    => esc_html__( 'Tutorials', 'devnahian' ),
			'slug'      => 'tutorial-category',
		),
		'theme_category'    => array(
			'post_type' => 'themes',
			'singular'  => esc_html__( 'Theme', 'devnahian' ),
			'plural'    => esc_html__( 'Themes', 'devnahian' ),
			'slug'      => 'theme-category',
		),
		'plugin_category'   => array(
			'post_type' => 'plugins',
			'singular'  => esc_html__( 'Plugin', 'devnahian' ),
			'plural'    => esc_html__( 'Plugins', 'devnahian' ),
			'slug'      => 'plugin-category',
		),
	);

	foreach ( $taxonomies as $taxonomy => $config ) {
		register_taxonomy(
			$taxonomy,
			array( $config['post_type'] ),
			array(
				'labels'            => devnahian_get_category_taxonomy_labels( $config['singular'], $config['plural'] ),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => false,
				'rewrite'           => array( 'slug' => $config['slug'] ),
			)
		);
	}
}
add_action( 'init', 'devnahian_register_cpt_taxonomies' );

/**
 * Seed default 'free' and 'premium' terms under plugin_category.
 */
function devnahian_seed_plugin_free_premium_terms() {
	if ( ! taxonomy_exists( 'plugin_category' ) ) {
		return;
	}

	$defaults = array(
		'free'    => __( 'Free', 'devnahian' ),
		'premium' => __( 'Premium', 'devnahian' ),
	);

	foreach ( $defaults as $slug => $label ) {
		if ( ! term_exists( $slug, 'plugin_category' ) ) {
			wp_insert_term( $label, 'plugin_category', array( 'slug' => $slug ) );
		}
	}
}
add_action( 'init', 'devnahian_seed_plugin_free_premium_terms', 20 );

/**
 * Disable Gutenberg block editor for custom post types.
 *
 * @param bool   $use_block_editor Whether to use the block editor.
 * @param string $post_type        Post type slug.
 * @return bool
 */
function devnahian_disable_gutenberg_for_cpts( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, array( 'projects', 'tutorial', 'themes', 'plugins' ), true ) ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'devnahian_disable_gutenberg_for_cpts', 10, 2 );

/**
 * Add metaboxes for Projects, Tutorials, Themes, and Plugins.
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

	add_meta_box(
		'devnahian_theme_details_box',
		esc_html__( 'Theme Details', 'devnahian' ),
		'devnahian_render_theme_details_metabox',
		'themes',
		'normal',
		'high'
	);

	add_meta_box(
		'devnahian_plugin_details_box',
		esc_html__( 'Plugin Details', 'devnahian' ),
		'devnahian_render_plugin_details_metabox',
		'plugins',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_cpt_metaboxes' );

/**
 * Enqueue inline script for repeater fields on Projects, Themes, and Plugins edit screens.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function devnahian_enqueue_project_repeater_script( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'projects', 'themes', 'plugins' ), true ) ) {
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
 * Shared styles for custom CPT metaboxes.
 */
function devnahian_render_cpt_metabox_styles() {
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
	<?php
}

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

	devnahian_render_cpt_metabox_styles();
	?>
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
 * Render Theme Details metabox UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_theme_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_theme_meta', 'devnahian_theme_meta_nonce' );

	$cover_title  = (string) get_post_meta( $post->ID, '_theme_cover_title', true );
	$description  = (string) get_post_meta( $post->ID, '_theme_description', true );
	$demo_url     = (string) get_post_meta( $post->ID, '_theme_demo_url', true );
	$download_url = (string) get_post_meta( $post->ID, '_theme_download_url', true );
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

	devnahian_render_cpt_metabox_styles();
	?>
	<div class="dnth-meta-wrap">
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
				<p class="dnth-meta-hint"><?php esc_html_e( 'Theme ZIP download link or repository URL.', 'devnahian' ); ?></p>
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
				<label for="devnahian_theme_wp_version"><?php esc_html_e( 'WordPress Compatibility', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_theme_wp_version"
					name="devnahian_theme_wp_version"
					value="<?php echo esc_attr( $wp_version ); ?>"
					placeholder="WP 6.5+ / PHP 8.1+"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Supported WordPress or PHP versions.', 'devnahian' ); ?></p>
			</div>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label><?php esc_html_e( 'Tech Stack (Repeater)', 'devnahian' ); ?></label>
				<div id="dnth-theme-tech-list" class="dnth-repeater-list">
					<?php foreach ( $tech_stack as $tech ) : ?>
						<div class="dnth-repeater-row">
							<input
								type="text"
								name="devnahian_theme_tech_stack[]"
								value="<?php echo esc_attr( (string) $tech ); ?>"
								placeholder="<?php esc_attr_e( 'e.g. WordPress, Tailwind, WooCommerce…', 'devnahian' ); ?>"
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
						data-placeholder="<?php esc_attr_e( 'e.g. WordPress, Tailwind, WooCommerce…', 'devnahian' ); ?>"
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
	</div>
	<?php
}

/**
 * Render Plugin Details metabox UI (supports Free WP.org slug auto-sync and Premium manual fields).
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_plugin_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_plugin_meta', 'devnahian_plugin_meta_nonce' );

	$wporg_slug   = (string) get_post_meta( $post->ID, '_plugin_wporg_slug', true );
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
			<label for="devnahian_plugin_wporg_slug"><?php esc_html_e( 'WordPress.org Slug (For "Free" Category)', 'devnahian' ); ?></label>
			<input
				type="text"
				id="devnahian_plugin_wporg_slug"
				name="devnahian_plugin_wporg_slug"
				value="<?php echo esc_attr( $wporg_slug ); ?>"
				placeholder="e.g. your-wporg-plugin-slug"
			/>
			<p class="dnth-meta-hint"><?php esc_html_e( 'If assigned to "Free", entering a WordPress.org slug fetches plugin details automatically. For "Premium", fill manual fields below.', 'devnahian' ); ?></p>
		</div>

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
			<p class="dnth-meta-hint"><?php esc_html_e( 'Manual description (used automatically for Premium plugins, or overrides Free WP.org short description if entered).', 'devnahian' ); ?></p>
		</div>

		<div class="dnth-meta-grid">
			<div class="dnth-meta-field">
				<label for="devnahian_plugin_demo_url"><?php esc_html_e( 'Live Demo / WP.org URL', 'devnahian' ); ?></label>
				<input
					type="url"
					id="devnahian_plugin_demo_url"
					name="devnahian_plugin_demo_url"
					value="<?php echo esc_url( $demo_url ); ?>"
					placeholder="https://example.com/plugin-demo"
				/>
				<p class="dnth-meta-hint"><?php esc_html_e( 'Sales/demo URL for Premium plugins, or override for Free plugins.', 'devnahian' ); ?></p>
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
				<p class="dnth-meta-hint"><?php esc_html_e( 'Purchase/download link for Premium plugins, or override for Free plugins.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-meta-field">
				<label for="devnahian_plugin_version"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></label>
				<input
					type="text"
					id="devnahian_plugin_version"
					name="devnahian_plugin_version"
					value="<?php echo esc_attr( $version ); ?>"
					placeholder="v1.0.0 — Pro"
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
 * Save Project Details metabox data.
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

	if ( isset( $_POST['devnahian_theme_description'] ) ) {
		$clean_desc = sanitize_textarea_field( trim( wp_unslash( $_POST['devnahian_theme_description'] ) ) );
		if ( '' !== $clean_desc ) {
			update_post_meta( $post_id, '_theme_description', $clean_desc );
		} else {
			delete_post_meta( $post_id, '_theme_description' );
		}
	}

	$url_fields = array(
		'devnahian_theme_demo_url'     => '_theme_demo_url',
		'devnahian_theme_download_url' => '_theme_download_url',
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
}
add_action( 'save_post_themes', 'devnahian_save_theme_metaboxes' );

/**
 * Save Plugin Details metabox data and clear WP.org transient when slug updates.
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

	if ( isset( $_POST['devnahian_plugin_wporg_slug'] ) ) {
		$clean_slug = sanitize_title( wp_unslash( $_POST['devnahian_plugin_wporg_slug'] ) );
		if ( '' !== $clean_slug ) {
			update_post_meta( $post_id, '_plugin_wporg_slug', $clean_slug );
			delete_transient( 'dnth_wporg_plug_' . md5( $clean_slug ) );
		} else {
			delete_post_meta( $post_id, '_plugin_wporg_slug' );
		}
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
 * Fetch cached WordPress.org plugin metadata by slug.
 *
 * @param string $slug WordPress.org plugin slug.
 * @return array<string,mixed>
 */
function devnahian_fetch_wporg_plugin_by_slug( $slug ) {
	$slug = sanitize_title( (string) $slug );
	if ( '' === $slug ) {
		return array();
	}

	$cache_key = 'dnth_wporg_plug_' . md5( $slug );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$api = plugins_api(
		'plugin_information',
		array(
			'slug'   => $slug,
			'fields' => array(
				'short_description' => true,
				'tested'            => true,
				'requires'          => true,
				'requires_php'      => true,
				'rating'            => true,
				'downloaded'        => true,
				'downloadlink'      => true,
				'last_updated'      => true,
				'tags'              => true,
				'homepage'          => true,
				'icons'             => true,
				'active_installs'   => true,
			),
		)
	);

	if ( is_wp_error( $api ) || ! is_object( $api ) || empty( $api->name ) ) {
		set_transient( $cache_key, array(), HOUR_IN_SECONDS );
		return array();
	}

	$icons = isset( $api->icons ) ? (array) $api->icons : array();
	$icon  = ! empty( $icons['2x'] ) ? (string) $icons['2x'] : ( ! empty( $icons['1x'] ) ? (string) $icons['1x'] : '' );

	$tags = array();
	if ( ! empty( $api->tags ) && is_array( $api->tags ) ) {
		foreach ( array_slice( array_values( $api->tags ), 0, 5 ) as $tag_val ) {
			$clean_tag = sanitize_text_field( (string) $tag_val );
			if ( '' !== $clean_tag ) {
				$tags[] = $clean_tag;
			}
		}
	}

	$data = array(
		'matched'           => true,
		'slug'              => isset( $api->slug ) ? (string) $api->slug : $slug,
		'name'              => html_entity_decode( wp_strip_all_tags( (string) $api->name ), ENT_QUOTES, 'UTF-8' ),
		'version'           => ! empty( $api->version ) ? 'v' . ltrim( (string) $api->version, 'vV' ) : '',
		'short_description' => ! empty( $api->short_description ) ? wp_strip_all_tags( (string) $api->short_description ) : '',
		'tested'            => ! empty( $api->tested ) ? (string) $api->tested : '',
		'requires'          => ! empty( $api->requires ) ? (string) $api->requires : '',
		'requires_php'      => ! empty( $api->requires_php ) ? (string) $api->requires_php : '',
		'active_installs'   => isset( $api->active_installs ) ? absint( $api->active_installs ) : 0,
		'downloaded'        => isset( $api->downloaded ) ? absint( $api->downloaded ) : 0,
		'rating'            => isset( $api->rating ) ? (float) $api->rating : 0,
		'last_updated'      => ! empty( $api->last_updated ) ? (string) $api->last_updated : '',
		'homepage'          => ! empty( $api->homepage ) ? esc_url_raw( (string) $api->homepage ) : 'https://wordpress.org/plugins/' . rawurlencode( $slug ) . '/',
		'download_link'     => ! empty( $api->download_link ) ? esc_url_raw( (string) $api->download_link ) : '',
		'icon'              => esc_url_raw( $icon ),
		'tags'              => $tags,
	);

	set_transient( $cache_key, $data, 6 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Resolve plugin data: Free plugins auto-sync from WordPress.org by slug; Premium uses manual meta.
 *
 * @param int $post_id Plugin post ID.
 * @return array<string,mixed>
 */
function devnahian_get_plugin_view_data( $post_id ) {
	$post_id = (int) $post_id;
	$terms   = get_the_terms( $post_id, 'plugin_category' );
	$slugs   = array();
	$cat_str = '';

	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$slugs[] = strtolower( (string) $term->slug );
		}
		$cat_str = strtolower( implode( ' ', wp_list_pluck( $terms, 'name' ) ) . ' ' . implode( ' ', $slugs ) );
	}

	$is_premium = in_array( 'premium', $slugs, true ) || false !== strpos( $cat_str, 'premium' ) || false !== strpos( $cat_str, 'pro' );
	$is_free    = ! $is_premium && ( in_array( 'free', $slugs, true ) || false !== strpos( $cat_str, 'free' ) );

	$wporg_slug = sanitize_title( (string) get_post_meta( $post_id, '_plugin_wporg_slug', true ) );
	$wporg_info = ( $is_free && '' !== $wporg_slug ) ? devnahian_fetch_wporg_plugin_by_slug( $wporg_slug ) : array();
	$is_matched = $is_free && ! empty( $wporg_info['matched'] );

	$manual_desc  = (string) get_post_meta( $post_id, '_plugin_description', true );
	$manual_demo  = (string) get_post_meta( $post_id, '_plugin_demo_url', true );
	$manual_dl    = (string) get_post_meta( $post_id, '_plugin_download_url', true );
	$manual_ver   = (string) get_post_meta( $post_id, '_plugin_version', true );
	$manual_wpver = (string) get_post_meta( $post_id, '_plugin_wp_version', true );
	$manual_stack = get_post_meta( $post_id, '_plugin_tech_stack', true );
	$manual_feats = get_post_meta( $post_id, '_plugin_features', true );

	$auto_compat = '';
	if ( $is_matched ) {
		$compat_parts = array();
		if ( ! empty( $wporg_info['requires'] ) ) {
			$compat_parts[] = 'WP ' . $wporg_info['requires'] . '+';
		}
		if ( ! empty( $wporg_info['tested'] ) ) {
			$compat_parts[] = 'Tested ' . $wporg_info['tested'];
		}
		if ( ! empty( $wporg_info['requires_php'] ) ) {
			$compat_parts[] = 'PHP ' . $wporg_info['requires_php'] . '+';
		}
		$auto_compat = implode( ' / ', $compat_parts );
	}

	$stack_items = array();
	if ( is_array( $manual_stack ) && ! empty( $manual_stack ) ) {
		foreach ( $manual_stack as $item ) {
			if ( '' !== trim( (string) $item ) ) {
				$stack_items[] = trim( (string) $item );
			}
		}
	} elseif ( $is_matched && ! empty( $wporg_info['tags'] ) ) {
		$stack_items = $wporg_info['tags'];
	}

	$feature_items = array();
	if ( is_array( $manual_feats ) ) {
		foreach ( $manual_feats as $feat ) {
			if ( '' !== trim( (string) $feat ) ) {
				$feature_items[] = trim( (string) $feat );
			}
		}
	}

	$stars = $is_matched && ! empty( $wporg_info['rating'] )
		? number_format_i18n( min( 5, round( ( (float) $wporg_info['rating'] / 100 ) * 5, 1 ) ), 1 )
		: '';

	$badge_label = $is_premium ? __( 'Premium', 'devnahian' ) : ( $is_free ? __( 'Free', 'devnahian' ) : __( 'WP Plugin', 'devnahian' ) );

	return array(
		'is_free'         => $is_free,
		'is_premium'      => $is_premium,
		'badge_label'     => $badge_label,
		'wporg_matched'   => $is_matched,
		'wporg_slug'      => $wporg_slug,
		'description'     => '' !== trim( $manual_desc ) ? $manual_desc : ( $is_matched ? (string) $wporg_info['short_description'] : '' ),
		'demo_url'        => '' !== trim( $manual_demo ) ? $manual_demo : ( $is_matched ? (string) $wporg_info['homepage'] : '' ),
		'download_url'    => '' !== trim( $manual_dl ) ? $manual_dl : ( $is_matched ? (string) $wporg_info['download_link'] : '' ),
		'version'         => '' !== trim( $manual_ver ) ? $manual_ver : ( $is_matched ? (string) $wporg_info['version'] : '' ),
		'wp_version'      => '' !== trim( $manual_wpver ) ? $manual_wpver : $auto_compat,
		'tech_stack'      => $stack_items,
		'features'        => $feature_items,
		'active_installs' => $is_matched ? (int) $wporg_info['active_installs'] : 0,
		'downloaded'      => $is_matched ? (int) $wporg_info['downloaded'] : 0,
		'rating_stars'    => $stars,
		'last_updated'    => $is_matched ? (string) $wporg_info['last_updated'] : '',
		'icon'            => $is_matched ? (string) $wporg_info['icon'] : '',
	);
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