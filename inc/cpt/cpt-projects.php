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
			'labels'            => function_exists( 'devnahian_get_category_taxonomy_labels' )
				? devnahian_get_category_taxonomy_labels( esc_html__( 'Project', 'devnahian' ), esc_html__( 'Projects', 'devnahian' ) )
				: array(
					'name'          => esc_html__( 'Project Categories', 'devnahian' ),
					'singular_name' => esc_html__( 'Project Category', 'devnahian' ),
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

/**
 * Enqueue WordPress Media Library assets on the Projects edit screen.
 *
 * @param string $hook Current admin page hook.
 */
function devnahian_enqueue_project_media_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'projects' === $screen->post_type ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_project_media_assets' );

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
		esc_html__( 'Project Case Study & Details', 'devnahian' ),
		'devnahian_render_project_details_metabox',
		'projects',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'devnahian_add_project_metabox' );

/**
 * Render Project Details metabox UI with Media Library Gallery & modern repeaters.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_project_details_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_project_meta', 'devnahian_project_meta_nonce' );

	$badge      = (string) get_post_meta( $post->ID, '_project_badge', true );
	$short_desc = (string) get_post_meta( $post->ID, '_project_short_description', true );
	$long_desc  = (string) get_post_meta( $post->ID, '_project_long_description', true );
	if ( '' === $long_desc ) {
		$long_desc = (string) get_post_meta( $post->ID, '_project_description', true );
	}
	$svg_code     = (string) get_post_meta( $post->ID, '_project_svg_code', true );
	$live_url     = (string) get_post_meta( $post->ID, '_project_live_url', true );
	$download_url = (string) get_post_meta( $post->ID, '_project_download_url', true );
	$video_url    = (string) get_post_meta( $post->ID, '_project_video_url', true );
	$version      = (string) get_post_meta( $post->ID, '_project_version', true );

	$gallery_raw = get_post_meta( $post->ID, '_project_gallery', true );
	$gallery_ids = array();
	if ( is_array( $gallery_raw ) ) {
		foreach ( $gallery_raw as $item ) {
			if ( is_numeric( $item ) && absint( $item ) > 0 ) {
				$gallery_ids[] = absint( $item );
			} elseif ( is_string( $item ) && '' !== trim( $item ) ) {
				$found_id = attachment_url_to_postid( trim( $item ) );
				if ( $found_id > 0 ) {
					$gallery_ids[] = $found_id;
				}
			}
		}
	}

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
		#devnahian_project_details_box .inside {
			padding: 0;
			margin: 0;
			background: #f8fafc;
		}
		.dnth-ui-wrapper {
			padding: 24px;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			color: #1e293b;
		}
		.dnth-ui-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 20px 24px;
			margin-bottom: 20px;
			box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
		}
		.dnth-ui-card:last-child {
			margin-bottom: 0;
		}
		.dnth-ui-section-title {
			font-size: 14px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.6px;
			color: #0f172a;
			margin: 0 0 18px 0;
			padding-bottom: 10px;
			border-bottom: 1px solid #f1f5f9;
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.dnth-ui-section-title span.dashicons {
			color: #0284c7;
			font-size: 18px;
			width: 18px;
			height: 18px;
		}
		.dnth-ui-grid-2 {
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			gap: 20px;
		}
		.dnth-ui-grid-3 {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 18px;
		}
		@media (max-width: 960px) {
			.dnth-ui-grid-2, .dnth-ui-grid-3 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-ui-field {
			margin-bottom: 18px;
		}
		.dnth-ui-field:last-child {
			margin-bottom: 0;
		}
		.dnth-ui-label {
			display: block;
			font-size: 13px;
			font-weight: 600;
			color: #334155;
			margin-bottom: 6px;
		}
		.dnth-ui-input,
		.dnth-ui-textarea {
			width: 100%;
			padding: 10px 14px;
			font-size: 13.5px;
			color: #0f172a;
			background-color: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
			transition: all 0.2s ease;
			box-sizing: border-box;
		}
		.dnth-ui-input:focus,
		.dnth-ui-textarea:focus {
			border-color: #0284c7;
			outline: none;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-ui-textarea.is-code {
			font-family: "JetBrains Mono", Consolas, Monaco, monospace;
			font-size: 12.5px;
			background: #0f172a;
			color: #38bdf8;
			border-color: #1e293b;
			line-height: 1.5;
		}
		.dnth-ui-textarea.is-code:focus {
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}
		.dnth-ui-hint {
			margin: 6px 0 0;
			font-size: 12px;
			color: #64748b;
		}

		/* Media Library Gallery Grid */
		.dnth-media-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
			gap: 14px;
			margin-bottom: 14px;
		}
		.dnth-media-grid:empty {
			display: none;
		}
		.dnth-media-card {
			position: relative;
			background: #f8fafc;
			border: 1px solid #cbd5e1;
			border-radius: 10px;
			overflow: hidden;
			aspect-ratio: 16 / 11;
			box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
			transition: transform 0.18s ease, border-color 0.18s ease;
		}
		.dnth-media-card:hover {
			border-color: #0284c7;
			transform: translateY(-2px);
		}
		.dnth-media-card img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.dnth-media-remove {
			position: absolute;
			top: 6px;
			right: 6px;
			width: 26px;
			height: 26px;
			border-radius: 999px;
			border: none;
			background: rgba(15, 23, 42, 0.82);
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-media-remove:hover {
			background: #dc2626;
			transform: scale(1.08);
		}
		.dnth-media-remove svg {
			width: 14px;
			height: 14px;
		}
		.dnth-media-actions {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-btn-media {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 10px 18px;
			font-size: 13px;
			font-weight: 600;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border: none;
			border-radius: 8px;
			cursor: pointer;
			box-shadow: 0 2px 6px rgba(2, 132, 199, 0.25);
			transition: all 0.18s ease;
		}
		.dnth-btn-media:hover {
			background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
			transform: translateY(-1px);
		}
		.dnth-btn-media svg {
			width: 16px;
			height: 16px;
		}
		.dnth-btn-clear-media {
			display: inline-flex;
			align-items: center;
			padding: 9px 14px;
			font-size: 12.5px;
			font-weight: 600;
			color: #dc2626;
			background: #fef2f2;
			border: 1px solid #fecaca;
			border-radius: 8px;
			cursor: pointer;
			transition: all 0.16s ease;
		}
		.dnth-btn-clear-media:hover {
			background: #fee2e2;
		}

		/* Modern Repeater UI/UX */
		.dnth-rep-container {
			display: flex;
			flex-direction: column;
			gap: 10px;
			margin-bottom: 12px;
		}
		.dnth-rep-item {
			display: flex;
			align-items: center;
			gap: 10px;
			background: #f8fafc;
			padding: 6px 8px 6px 12px;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			transition: border-color 0.2s ease, background 0.2s ease;
		}
		.dnth-rep-item:hover {
			border-color: #cbd5e1;
			background: #ffffff;
		}
		.dnth-rep-handle {
			color: #94a3b8;
			font-size: 14px;
			user-select: none;
		}
		.dnth-rep-item .dnth-ui-input {
			border: none;
			background: transparent;
			padding: 6px 4px;
			box-shadow: none;
		}
		.dnth-rep-item .dnth-ui-input:focus {
			box-shadow: none;
		}
		.dnth-btn-remove {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 32px;
			height: 32px;
			border-radius: 6px;
			border: 1px solid transparent;
			background: #fee2e2;
			color: #dc2626;
			cursor: pointer;
			transition: all 0.18s ease;
			flex-shrink: 0;
		}
		.dnth-btn-remove:hover {
			background: #dc2626;
			color: #ffffff;
			transform: scale(1.04);
		}
		.dnth-btn-add {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			width: 100%;
			padding: 10px 16px;
			font-size: 13px;
			font-weight: 600;
			color: #0284c7;
			background: #f0f9ff;
			border: 1.5px dashed #7dd3fc;
			border-radius: 8px;
			cursor: pointer;
			transition: all 0.2s ease;
		}
		.dnth-btn-add:hover {
			background: #e0f2fe;
			border-color: #0284c7;
			color: #0369a1;
		}
		.dnth-btn-add svg,
		.dnth-btn-remove svg {
			width: 15px;
			height: 15px;
		}
	</style>

	<div class="dnth-ui-wrapper">
		
		<!-- Section 1: Core Info & Descriptions -->
		<div class="dnth-ui-card">
			<h3 class="dnth-ui-section-title">
				<span class="dashicons dashicons-edit-page"></span>
				<?php esc_html_e( 'Overview & Descriptions', 'devnahian' ); ?>
			</h3>

			<div class="dnth-ui-grid-2">
				<div class="dnth-ui-field">
					<label class="dnth-ui-label" for="devnahian_project_badge"><?php esc_html_e( 'Project Badge', 'devnahian' ); ?></label>
					<input
						type="text"
						id="devnahian_project_badge"
						name="devnahian_project_badge"
						class="dnth-ui-input"
						value="<?php echo esc_attr( $badge ); ?>"
						placeholder="<?php esc_attr_e( 'e.g. Featured, Client Work, SaaS, Live…', 'devnahian' ); ?>"
					/>
					<p class="dnth-ui-hint"><?php esc_html_e( 'Highlight badge displayed on project cards and single page header.', 'devnahian' ); ?></p>
				</div>

				<div class="dnth-ui-field">
					<label class="dnth-ui-label" for="devnahian_project_version"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></label>
					<input
						type="text"
						id="devnahian_project_version"
						name="devnahian_project_version"
						class="dnth-ui-input"
						value="<?php echo esc_attr( $version ); ?>"
						placeholder="v1.0.0 — Production Live"
					/>
					<p class="dnth-ui-hint"><?php esc_html_e( 'Release version or current deployment status.', 'devnahian' ); ?></p>
				</div>
			</div>

			<div class="dnth-ui-field">
				<label class="dnth-ui-label" for="devnahian_project_short_description"><?php esc_html_e( 'Short Description', 'devnahian' ); ?></label>
				<textarea
					id="devnahian_project_short_description"
					name="devnahian_project_short_description"
					class="dnth-ui-textarea"
					rows="2"
					placeholder="<?php esc_attr_e( 'Write a brief 1-2 line summary for portfolio grid cards…', 'devnahian' ); ?>"
				><?php echo esc_textarea( $short_desc ); ?></textarea>
			</div>

			<div class="dnth-ui-field">
				<label class="dnth-ui-label" for="devnahian_project_long_description"><?php esc_html_e( 'Long Description (Case Study)', 'devnahian' ); ?></label>
				<textarea
					id="devnahian_project_long_description"
					name="devnahian_project_long_description"
					class="dnth-ui-textarea"
					rows="5"
					placeholder="<?php esc_attr_e( 'Write the detailed project architecture, goals, and solution story…', 'devnahian' ); ?>"
				><?php echo esc_textarea( $long_desc ); ?></textarea>
			</div>
		</div>

		<!-- Section 2: Visuals, SVG & WordPress Media Library Gallery -->
		<div class="dnth-ui-card">
			<h3 class="dnth-ui-section-title">
				<span class="dashicons dashicons-format-gallery"></span>
				<?php esc_html_e( 'Thumbnail SVG & Media Library Gallery', 'devnahian' ); ?>
			</h3>

			<div class="dnth-ui-field">
				<label class="dnth-ui-label" for="devnahian_project_svg_code"><?php esc_html_e( 'Featured SVG Thumbnail Code (1200×800)', 'devnahian' ); ?></label>
				<textarea
					id="devnahian_project_svg_code"
					name="devnahian_project_svg_code"
					class="dnth-ui-textarea is-code"
					rows="5"
					placeholder='<svg viewBox="0 0 1200 800" xmlns="http://www.w3.org/2000/svg">...</svg>'
				><?php echo esc_textarea( $svg_code ); ?></textarea>
				<p class="dnth-ui-hint"><?php esc_html_e( 'Replaces the default featured image with crisp, scalable vector graphics.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-ui-field">
				<label class="dnth-ui-label"><?php esc_html_e( 'Project Screenshots Gallery (Media Library)', 'devnahian' ); ?></label>
				
				<div id="dnth-media-gallery-grid" class="dnth-media-grid">
					<?php foreach ( $gallery_ids as $att_id ) : ?>
						<?php
						$thumb_url = wp_get_attachment_image_url( $att_id, 'medium' );
						if ( ! $thumb_url ) {
							continue;
						}
						?>
						<div class="dnth-media-card" data-id="<?php echo (int) $att_id; ?>">
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" />
							<input type="hidden" name="devnahian_project_gallery[]" value="<?php echo (int) $att_id; ?>" />
							<button type="button" class="dnth-media-remove dnth-js-remove-media" title="<?php esc_attr_e( 'Remove Screenshot', 'devnahian' ); ?>">
								<svg fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
							</button>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="dnth-media-actions">
					<button type="button" id="dnth-open-media-gallery" class="dnth-btn-media">
						<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
						<span><?php esc_html_e( 'Select / Upload Screenshots', 'devnahian' ); ?></span>
					</button>

					<button
						type="button"
						id="dnth-clear-media-gallery"
						class="dnth-btn-clear-media"
						style="<?php echo empty( $gallery_ids ) ? 'display:none;' : ''; ?>"
					>
						<?php esc_html_e( 'Clear All', 'devnahian' ); ?>
					</button>
				</div>
				<p class="dnth-ui-hint"><?php esc_html_e( 'Select multiple project screenshots directly from the WordPress Media Library.', 'devnahian' ); ?></p>
			</div>
		</div>

		<!-- Section 3: External Links -->
		<div class="dnth-ui-card">
			<h3 class="dnth-ui-section-title">
				<span class="dashicons dashicons-admin-links"></span>
				<?php esc_html_e( 'Project Links & Media', 'devnahian' ); ?>
			</h3>

			<div class="dnth-ui-grid-3">
				<div class="dnth-ui-field">
					<label class="dnth-ui-label" for="devnahian_project_live_url"><?php esc_html_e( 'Live Demo URL', 'devnahian' ); ?></label>
					<input
						type="url"
						id="devnahian_project_live_url"
						name="devnahian_project_live_url"
						class="dnth-ui-input"
						value="<?php echo esc_url( $live_url ); ?>"
						placeholder="https://example.com"
					/>
				</div>

				<div class="dnth-ui-field">
					<label class="dnth-ui-label" for="devnahian_project_download_url"><?php esc_html_e( 'GitHub / Download URL', 'devnahian' ); ?></label>
					<input
						type="url"
						id="devnahian_project_download_url"
						name="devnahian_project_download_url"
						class="dnth-ui-input"
						value="<?php echo esc_url( $download_url ); ?>"
						placeholder="https://github.com/devnahian/repo"
					/>
				</div>

				<div class="dnth-ui-field">
					<label class="dnth-ui-label" for="devnahian_project_video_url"><?php esc_html_e( 'Video Walkthrough URL', 'devnahian' ); ?></label>
					<input
						type="url"
						id="devnahian_project_video_url"
						name="devnahian_project_video_url"
						class="dnth-ui-input"
						value="<?php echo esc_url( $video_url ); ?>"
						placeholder="https://youtube.com/watch?v=..."
					/>
				</div>
			</div>
		</div>

		<!-- Section 4: Tech Stack & Key Features Repeaters -->
		<div class="dnth-ui-card">
			<h3 class="dnth-ui-section-title">
				<span class="dashicons dashicons-hammer"></span>
				<?php esc_html_e( 'Tech Stack & Key Features', 'devnahian' ); ?>
			</h3>

			<div class="dnth-ui-grid-2">
				<!-- Tech Stack -->
				<div class="dnth-ui-field">
					<label class="dnth-ui-label"><?php esc_html_e( 'Technologies Used', 'devnahian' ); ?></label>
					<div id="dnth-rep-tech" class="dnth-rep-container">
						<?php foreach ( $tech_stack as $tech ) : ?>
							<div class="dnth-rep-item">
								<span class="dnth-rep-handle" aria-hidden="true">&#9776;</span>
								<input
									type="text"
									name="devnahian_project_tech_stack[]"
									class="dnth-ui-input"
									value="<?php echo esc_attr( (string) $tech ); ?>"
									placeholder="<?php esc_attr_e( 'e.g. WordPress, PHP 8, Tailwind CSS…', 'devnahian' ); ?>"
								/>
								<button type="button" class="dnth-btn-remove dnth-js-remove-row" title="<?php esc_attr_e( 'Remove Tech', 'devnahian' ); ?>">
									<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
								</button>
							</div>
						<?php endforeach; ?>
					</div>
					<button
						type="button"
						class="dnth-btn-add dnth-js-add-row"
						data-target="dnth-rep-tech"
						data-type="text"
						data-name="devnahian_project_tech_stack[]"
						data-placeholder="<?php esc_attr_e( 'e.g. WordPress, PHP 8, Tailwind CSS…', 'devnahian' ); ?>"
					>
						<svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
						<span><?php esc_html_e( 'Add Technology', 'devnahian' ); ?></span>
					</button>
				</div>

				<!-- Features -->
				<div class="dnth-ui-field">
					<label class="dnth-ui-label"><?php esc_html_e( 'Key Project Features', 'devnahian' ); ?></label>
					<div id="dnth-rep-features" class="dnth-rep-container">
						<?php foreach ( $features as $feature ) : ?>
							<div class="dnth-rep-item">
								<span class="dnth-rep-handle" aria-hidden="true">&#9776;</span>
								<input
									type="text"
									name="devnahian_project_features[]"
									class="dnth-ui-input"
									value="<?php echo esc_attr( (string) $feature ); ?>"
									placeholder="<?php esc_attr_e( 'e.g. Custom Booking Engine & Fast Caching…', 'devnahian' ); ?>"
								/>
								<button type="button" class="dnth-btn-remove dnth-js-remove-row" title="<?php esc_attr_e( 'Remove Feature', 'devnahian' ); ?>">
									<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
								</button>
							</div>
						<?php endforeach; ?>
					</div>
					<button
						type="button"
						class="dnth-btn-add dnth-js-add-row"
						data-target="dnth-rep-features"
						data-type="text"
						data-name="devnahian_project_features[]"
						data-placeholder="<?php esc_attr_e( 'e.g. Custom Booking Engine & Fast Caching…', 'devnahian' ); ?>"
					>
						<svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
						<span><?php esc_html_e( 'Add Key Feature', 'devnahian' ); ?></span>
					</button>
				</div>
			</div>
		</div>

	</div>

	<script>
	document.addEventListener('DOMContentLoaded', function() {
		const wrapper = document.querySelector('.dnth-ui-wrapper');
		if (!wrapper) return;

		// 1. WordPress Media Library Gallery Selector
		const mediaBtn = document.getElementById('dnth-open-media-gallery');
		const clearMediaBtn = document.getElementById('dnth-clear-media-gallery');
		const mediaGrid = document.getElementById('dnth-media-gallery-grid');
		let mediaFrame;

		function toggleClearBtn() {
			if (!clearMediaBtn || !mediaGrid) return;
			clearMediaBtn.style.display = mediaGrid.children.length > 0 ? 'inline-flex' : 'none';
		}

		if (mediaBtn && typeof wp !== 'undefined' && wp.media) {
			mediaBtn.addEventListener('click', function(e) {
				e.preventDefault();

				if (mediaFrame) {
					mediaFrame.open();
					return;
				}

				mediaFrame = wp.media({
					title: 'Select Project Screenshots',
					button: { text: 'Add to Project Gallery' },
					library: { type: 'image' },
					multiple: 'add'
				});

				mediaFrame.on('select', function() {
					const selection = mediaFrame.state().get('selection');
					selection.each(function(attachment) {
						const data = attachment.toJSON();
						if (!data || !data.id) return;

						// Avoid duplicate attachment IDs in grid
						if (mediaGrid.querySelector('.dnth-media-card[data-id="' + data.id + '"]')) {
							return;
						}

						const thumbUrl = (data.sizes && data.sizes.medium) ? data.sizes.medium.url : data.url;
						const card = document.createElement('div');
						card.className = 'dnth-media-card';
						card.setAttribute('data-id', data.id);
						card.innerHTML = `
							<img src="${thumbUrl}" alt="" />
							<input type="hidden" name="devnahian_project_gallery[]" value="${data.id}" />
							<button type="button" class="dnth-media-remove dnth-js-remove-media" title="Remove Screenshot">
								<svg fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
							</button>
						`;
						mediaGrid.appendChild(card);
					});
					toggleClearBtn();
				});

				mediaFrame.open();
			});
		}

		if (clearMediaBtn && mediaGrid) {
			clearMediaBtn.addEventListener('click', function(e) {
				e.preventDefault();
				mediaGrid.innerHTML = '';
				toggleClearBtn();
			});
		}

		// 2. Delegated Clicks for Media Removal & Text Repeaters
		wrapper.addEventListener('click', function(e) {
			// Remove single media card
			const removeMediaBtn = e.target.closest('.dnth-js-remove-media');
			if (removeMediaBtn) {
				e.preventDefault();
				const card = removeMediaBtn.closest('.dnth-media-card');
				if (card) {
					card.remove();
					toggleClearBtn();
				}
				return;
			}

			// Add repeater row
			const addBtn = e.target.closest('.dnth-js-add-row');
			if (addBtn) {
				e.preventDefault();
				const targetId = addBtn.getAttribute('data-target');
				const inputType = addBtn.getAttribute('data-type') || 'text';
				const inputName = addBtn.getAttribute('data-name');
				const placeholder = addBtn.getAttribute('data-placeholder') || '';
				const container = document.getElementById(targetId);

				if (container) {
					const row = document.createElement('div');
					row.className = 'dnth-rep-item';
					row.innerHTML = `
						<span class="dnth-rep-handle" aria-hidden="true">&#9776;</span>
						<input type="${inputType}" name="${inputName}" class="dnth-ui-input" placeholder="${placeholder}" />
						<button type="button" class="dnth-btn-remove dnth-js-remove-row" title="Remove">
							<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
						</button>
					`;
					container.appendChild(row);
					const newInput = row.querySelector('input');
					if (newInput) newInput.focus();
				}
				return;
			}

			// Remove repeater row
			const removeBtn = e.target.closest('.dnth-js-remove-row');
			if (removeBtn) {
				e.preventDefault();
				const row = removeBtn.closest('.dnth-rep-item');
				const container = row ? row.parentElement : null;
				if (row && container) {
					if (container.children.length > 1) {
						row.remove();
					} else {
						const input = row.querySelector('input');
						if (input) input.value = '';
					}
				}
			}
		});
	});
	</script>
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

	delete_post_meta( $post_id, '_project_cover_title' );

	if ( isset( $_POST['devnahian_project_badge'] ) ) {
		$clean_badge = sanitize_text_field( trim( wp_unslash( $_POST['devnahian_project_badge'] ) ) );
		if ( '' !== $clean_badge ) {
			update_post_meta( $post_id, '_project_badge', $clean_badge );
		} else {
			delete_post_meta( $post_id, '_project_badge' );
		}
	}

	if ( isset( $_POST['devnahian_project_short_description'] ) ) {
		$clean_short_desc = sanitize_textarea_field( trim( wp_unslash( $_POST['devnahian_project_short_description'] ) ) );
		if ( '' !== $clean_short_desc ) {
			update_post_meta( $post_id, '_project_short_description', $clean_short_desc );
		} else {
			delete_post_meta( $post_id, '_project_short_description' );
		}
	}

	if ( isset( $_POST['devnahian_project_long_description'] ) ) {
		$clean_long_desc = sanitize_textarea_field( trim( wp_unslash( $_POST['devnahian_project_long_description'] ) ) );
		if ( '' !== $clean_long_desc ) {
			update_post_meta( $post_id, '_project_long_description', $clean_long_desc );
			update_post_meta( $post_id, '_project_description', $clean_long_desc );
		} else {
			delete_post_meta( $post_id, '_project_long_description' );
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

	// Save Media Library Attachment IDs for Gallery
	if ( isset( $_POST['devnahian_project_gallery'] ) && is_array( $_POST['devnahian_project_gallery'] ) ) {
		$clean_gallery_ids = array();
		foreach ( wp_unslash( $_POST['devnahian_project_gallery'] ) as $raw_id ) {
			$att_id = absint( $raw_id );
			if ( $att_id > 0 && 'attachment' === get_post_type( $att_id ) ) {
				$clean_gallery_ids[] = $att_id;
			}
		}
		$clean_gallery_ids = array_values( array_unique( $clean_gallery_ids ) );

		if ( ! empty( $clean_gallery_ids ) ) {
			update_post_meta( $post_id, '_project_gallery', $clean_gallery_ids );
		} else {
			delete_post_meta( $post_id, '_project_gallery' );
		}
	} else {
		delete_post_meta( $post_id, '_project_gallery' );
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