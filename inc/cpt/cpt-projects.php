<?php
/**
 * Custom Post Type: Projects (projects) & Taxonomy: project_category.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register 'projects' post type and 'project_category' taxonomy.
 */
function devnahian_register_projects_cpt_and_tax() {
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

	register_taxonomy(
		'project_category',
		array( 'projects' ),
		array(
			'labels'            => devnahian_get_category_taxonomy_labels(
				esc_html__( 'Project', 'devnahian' ),
				esc_html__( 'Projects', 'devnahian' )
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => false,
			'rewrite'           => array( 'slug' => 'project-category' ),
		)
	);
}
add_action( 'init', 'devnahian_register_projects_cpt_and_tax' );

if ( ! function_exists( 'devnahian_sanitize_project_svg' ) ) {
	/**
	 * Sanitize inline SVG markup while stripping scripts and event handlers.
	 *
	 * @param string $raw_svg Raw SVG string.
	 * @return string
	 */
	function devnahian_sanitize_project_svg( $raw_svg ) {
		$raw_svg = trim( (string) $raw_svg );
		if ( '' === $raw_svg ) {
			return '';
		}

		// Strip script tags and inline event handlers (on*).
		$clean = preg_replace( '#<script\b[^>]*>.*?</script>#is', '', $raw_svg );
		$clean = preg_replace( '/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $clean );

		$allowed = array(
			'svg'            => array(
				'xmlns'               => true,
				'viewbox'             => true,
				'viewBox'             => true,
				'width'               => true,
				'height'              => true,
				'fill'                => true,
				'stroke'              => true,
				'stroke-width'        => true,
				'stroke-linecap'      => true,
				'stroke-linejoin'     => true,
				'class'               => true,
				'role'                => true,
				'aria-hidden'         => true,
				'aria-label'          => true,
				'preserveaspectratio' => true,
				'preserveAspectRatio' => true,
			),
			'g'              => array(
				'fill'      => true,
				'stroke'    => true,
				'transform' => true,
				'class'     => true,
				'opacity'   => true,
			),
			'path'           => array(
				'd'               => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'opacity'         => true,
				'transform'       => true,
			),
			'rect'           => array(
				'x'            => true,
				'y'            => true,
				'width'        => true,
				'height'       => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'opacity'      => true,
				'transform'    => true,
			),
			'circle'         => array(
				'cx'           => true,
				'cy'           => true,
				'r'            => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'opacity'      => true,
			),
			'ellipse'        => array(
				'cx'      => true,
				'cy'      => true,
				'rx'      => true,
				'ry'      => true,
				'fill'    => true,
				'stroke'  => true,
				'opacity' => true,
			),
			'line'           => array(
				'x1'           => true,
				'y1'           => true,
				'x2'           => true,
				'y2'           => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'polygon'        => array(
				'points' => true,
				'fill'   => true,
				'stroke' => true,
			),
			'defs'           => array(),
			'lineargradient' => array(
				'id'                => true,
				'x1'                => true,
				'y1'                => true,
				'x2'                => true,
				'y2'                => true,
				'gradientunits'     => true,
				'gradientTransform' => true,
			),
			'radialgradient' => array(
				'id' => true,
				'cx' => true,
				'cy' => true,
				'r'  => true,
			),
			'stop'           => array(
				'offset'       => true,
				'stop-color'   => true,
				'stop-opacity' => true,
			),
			'text'           => array(
				'x'           => true,
				'y'           => true,
				'fill'        => true,
				'font-size'   => true,
				'font-family' => true,
				'font-weight' => true,
				'text-anchor' => true,
			),
		);

		$sanitized = wp_kses( (string) $clean, $allowed );
		if ( false === stripos( $sanitized, '<svg' ) ) {
			return '';
		}

		return trim( $sanitized );
	}
}

/**
 * Add Project Details metabox.
 */
function devnahian_add_project_metabox() {
	add_meta_box(
		'devnahian_project_details_box',
		esc_html__( 'Project Details', 'devnahian' ),
		'devnahian_render_project_details_metabox',
		'projects',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_project_metabox' );

/**
 * Render Project Details metabox UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_project_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_project_meta', 'devnahian_project_meta_nonce' );

	$cover_title  = (string) get_post_meta( $post->ID, '_project_cover_title', true );
	$description  = (string) get_post_meta( $post->ID, '_project_description', true );
	$svg_code     = (string) get_post_meta( $post->ID, '_project_svg_code', true );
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

		<div class="dnth-meta-field">
			<label for="devnahian_project_svg_code"><?php esc_html_e( 'Featured SVG Code (Replaces Featured Image)', 'devnahian' ); ?></label>
			<textarea
				id="devnahian_project_svg_code"
				name="devnahian_project_svg_code"
				rows="6"
				style="font-family:monospace;font-size:12px;"
				placeholder='&lt;svg viewBox="0 0 1200 630" xmlns="http://www.w3.org/2000/svg"&gt;...&lt;/svg&gt;'
			><?php echo esc_textarea( $svg_code ); ?></textarea>
			<p class="dnth-meta-hint"><?php esc_html_e( 'Paste raw <svg>...</svg> markup here. When present, it renders in place of the featured image.', 'devnahian' ); ?></p>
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

	if ( isset( $_POST['devnahian_project_svg_code'] ) ) {
		$clean_svg = devnahian_sanitize_project_svg( wp_unslash( $_POST['devnahian_project_svg_code'] ) );
		if ( '' !== $clean_svg ) {
			update_post_meta( $post_id, '_project_svg_code', $clean_svg );
		} else {
			delete_post_meta( $post_id, '_project_svg_code' );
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