<?php
/**
 * Master Custom Post Types loader and shared CPT helpers.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enable post thumbnails for Projects, Tutorials, Themes, and Plugins.
 */
function devnahian_enable_thumbnails() {
	add_theme_support( 'post-thumbnails', array( 'projects', 'tutorial', 'themes', 'plugins' ) );
}
add_action( 'after_setup_theme', 'devnahian_enable_thumbnails' );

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
 * Helper to build consistent hierarchical category taxonomy labels.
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

// Load modular CPT files from inc/cpt/.
$cpt_dir = trailingslashit( __DIR__ ) . 'cpt/';
$cpt_files = array(
	$cpt_dir . 'cpt-projects.php',
	$cpt_dir . 'cpt-tutorial.php',
	$cpt_dir . 'cpt-themes.php',
	$cpt_dir . 'cpt-plugins.php',
);

foreach ( $cpt_files as $cpt_file ) {
	if ( file_exists( $cpt_file ) ) {
		require_once $cpt_file;
	}
}