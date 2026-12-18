<?php
/**
 * Full single-file native Guten Theme Block (dnth/theme-collection)
 * with ACF block transform support, uncropped responsive images,
 * feature separators, and editor/frontend styling.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the native Theme Collection Gutenberg block.
 */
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

/**
 * Enqueue block editor scripts and styles for the Theme Collection block.
 *
 * @param string $hook Current admin page hook.
 */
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
			'wp-hooks',
		),
		'1.0.8',
		true
	);

	$dnth_inline_js = <<<'JS'
( function ( blocks, element, blockEditor, components, i18n, hooks ) {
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

	function makeFeatureId() {
		return 'feat_' + Math.random().toString( 36 ).slice( 2, 10 );
	}

	hooks.addFilter(
		'blocks.registerBlockType',
		'dnth/theme-collection-transforms',
		function ( settings, name ) {
			if ( 'dnth/theme-collection' !== name ) {
				return settings;
			}

			return Object.assign( {}, settings, {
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
											parsedFeatures.push( {
												id: makeFeatureId(),
												feature_title: String( row.feature_title ),
											} );
										}
									} );
								} else if ( data.features && ! isNaN( Number( data.features ) ) ) {
									const count = Number( data.features );
									for ( let i = 0; i < count; i++ ) {
										const key = 'features_' + i + '_feature_title';
										if ( data[ key ] ) {
											parsedFeatures.push( {
												id: makeFeatureId(),
												feature_title: String( data[ key ] ),
											} );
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
							features: features.concat( [ { id: makeFeatureId(), feature_title: '' } ] ),
						} );
					}

					function updateFeature( index, value ) {
						const updated = features.map( function ( item, idx ) {
							if ( idx !== index ) {
								return item;
							}
							const existingId = item && item.id ? item.id : makeFeatureId();
							return Object.assign( {}, item, { id: existingId, feature_title: value } );
						} );
						setAttributes( { features: updated } );
					}

					function moveFeature( index, direction ) {
						const targetIndex = index + direction;
						if ( targetIndex < 0 || targetIndex >= features.length ) {
							return;
						}
						const updated = features.slice();
						const temp = updated[ index ];
						updated[ index ] = updated[ targetIndex ];
						updated[ targetIndex ] = temp;
						setAttributes( { features: updated } );
					}

					function duplicateFeature( index ) {
						const source = features[ index ] || { feature_title: '' };
						const copy = {
							id: makeFeatureId(),
							feature_title: source.feature_title || '',
						};
						const updated = features.slice();
						updated.splice( index + 1, 0, copy );
						setAttributes( { features: updated } );
					}

					function removeFeature( index ) {
						const updated = features.filter( function ( _, idx ) {
							return idx !== index;
						} );
						setAttributes( { features: updated } );
					}

					const featureRows = features.map( function ( item, index ) {
						const rowKey = item && item.id ? item.id : 'feature-' + index;
						return el(
							'div',
							{ key: rowKey, className: 'dnth-guten-theme-feature-row' },
							el( TextControl, {
								placeholder: __( 'Feature Title…', 'devnahian' ),
								value: item && item.feature_title ? item.feature_title : '',
								onChange: function ( val ) {
									updateFeature( index, val );
								},
							} ),
							el(
								'div',
								{ className: 'dnth-guten-theme-feature-actions' },
								el(
									Button,
									{
										size: 'small',
										variant: 'tertiary',
										disabled: 0 === index,
										'aria-label': __( 'Move feature up', 'devnahian' ),
										onClick: function () {
											moveFeature( index, -1 );
										},
									},
									'↑'
								),
								el(
									Button,
									{
										size: 'small',
										variant: 'tertiary',
										disabled: features.length - 1 === index,
										'aria-label': __( 'Move feature down', 'devnahian' ),
										onClick: function () {
											moveFeature( index, 1 );
										},
									},
									'↓'
								),
								el(
									Button,
									{
										size: 'small',
										variant: 'tertiary',
										onClick: function () {
											duplicateFeature( index );
										},
									},
									__( 'Duplicate', 'devnahian' )
								),
								el(
									Button,
									{
										size: 'small',
										variant: 'tertiary',
										isDestructive: true,
										onClick: function () {
											removeFeature( index );
										},
									},
									__( 'Remove', 'devnahian' )
								)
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
		}
	);
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.hooks
);
JS;

	wp_add_inline_script( $dnth_script_handle, $dnth_inline_js );
	wp_enqueue_script( $dnth_script_handle );

	wp_register_style( $dnth_style_handle, false, array(), '1.0.8' );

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
			flex-wrap: wrap;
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
			flex: 1 1 220px;
			margin-bottom: 0;
		}
		.dnth-guten-theme-feature-actions {
			display: inline-flex;
			align-items: center;
			gap: 4px;
		}
	';

	wp_add_inline_style( $dnth_style_handle, $dnth_editor_css );
	wp_enqueue_style( $dnth_style_handle );
}
add_action( 'admin_enqueue_scripts', 'dnth_enqueue_theme_collection_editor_assets' );

/**
 * Enqueue frontend styles for the Theme Collection block on singular views.
 */
function dnth_enqueue_theme_collection_frontend_styles() {
	if ( is_admin() || ! is_singular() ) {
		return;
	}

	$dnth_front_handle = 'dnth-theme-collection-frontend-css';

	wp_register_style( $dnth_front_handle, false, array(), '1.0.8' );

	$dnth_front_css = '
		.dnth-theme-collection-card,
		.dnth-theme-collection-card a,
		.dnth-theme-collection-card a:hover,
		.dnth-theme-collection-card a:focus,
		.dnth-theme-collection-card a:active {
			text-decoration: none;
		}
		.dnth-theme-collection-card {
			background: var(--dnth-bg-surface, #ffffff);
			border: 1px solid var(--dnth-border, #e2e8f0);
			border-radius: 16px;
			overflow: hidden;
			box-shadow: 0 12px 28px -16px rgba(15, 23, 42, 0.18);
			margin-bottom: 28px;
			transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
		}
		.dnth-theme-collection-card:hover {
			transform: translateY(-3px);
			border-color: var(--dnth-border-strong, #cbd5e1);
			box-shadow: 0 20px 36px -18px rgba(15, 23, 42, 0.24);
		}
		[data-dnth-theme="dark"] .dnth-theme-collection-card {
			background: #0f172a;
			border-color: rgba(148, 163, 184, 0.2);
			box-shadow: none;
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
		.dnth-theme-collection-css-cover {
			position: relative;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			min-height: 230px;
			padding: 22px 26px 26px;
			background:
				radial-gradient(ellipse 65% 70% at 90% 10%, rgba(56, 189, 248, 0.24), transparent 62%),
				radial-gradient(ellipse 55% 65% at 10% 95%, rgba(99, 102, 241, 0.22), transparent 65%),
				linear-gradient(145deg, #090e1a 0%, #111827 55%, #1e293b 100%);
			border-bottom: 1px solid rgba(148, 163, 184, 0.16);
			color: #ffffff;
			overflow: hidden;
		}
		.dnth-theme-collection-css-cover::before {
			content: "";
			position: absolute;
			inset: 0;
			background-image:
				linear-gradient(to right, rgba(255, 255, 255, 0.035) 1px, transparent 1px),
				linear-gradient(to bottom, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
			background-size: 24px 24px;
			mask-image: linear-gradient(to bottom, #000 30%, transparent 100%);
			-webkit-mask-image: linear-gradient(to bottom, #000 30%, transparent 100%);
			pointer-events: none;
		}
		.dnth-theme-collection-css-cover::after {
			content: "";
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			height: 3px;
			background: linear-gradient(90deg, #38bdf8 0%, #818cf8 55%, #34d399 100%);
			pointer-events: none;
		}
		.dnth-theme-collection-css-bar {
			position: relative;
			z-index: 1;
			display: flex;
			align-items: center;
			gap: 6px;
		}
		.dnth-theme-collection-css-bar span {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: rgba(148, 163, 184, 0.45);
		}
		.dnth-theme-collection-css-bar span:nth-child(1) {
			background: rgba(248, 113, 113, 0.8);
		}
		.dnth-theme-collection-css-bar span:nth-child(2) {
			background: rgba(251, 191, 36, 0.8);
		}
		.dnth-theme-collection-css-bar span:nth-child(3) {
			background: rgba(52, 211, 153, 0.8);
		}
		.dnth-theme-collection-css-title {
			position: relative;
			z-index: 1;
			margin: 0;
			padding-top: 18px;
			font-size: clamp(20px, 2.3vw, 27px);
			font-weight: 800;
			line-height: 1.25;
			letter-spacing: -0.025em;
			color: #f8fafc;
			text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
		}
		.dnth-theme-collection-body {
			padding: 26px;
		}
		.dnth-theme-collection-title {
			margin: 0 0 10px;
			font-size: 1.3rem;
			font-weight: 700;
			line-height: 1.35;
			color: var(--dnth-text-heading, #0f172a);
		}
		.dnth-theme-collection-desc {
			margin: 0 0 20px;
			color: var(--dnth-text-body, #475569);
			font-size: 0.96rem;
			line-height: 1.65;
		}
		.dnth-theme-collection-desc p:last-child {
			margin-bottom: 0;
		}
		.dnth-theme-collection-features {
			list-style: none;
			margin: 0 0 24px;
			padding: 6px 18px;
			background: var(--dnth-bg-subtle, #f8fafc);
			border: 1px solid var(--dnth-border, #e2e8f0);
			border-radius: 12px;
		}
		[data-dnth-theme="dark"] .dnth-theme-collection-features {
			background: rgba(15, 23, 42, 0.65);
			border-color: rgba(148, 163, 184, 0.18);
		}
		.dnth-theme-collection-feature {
			display: flex;
			align-items: flex-start;
			gap: 10px;
			padding: 11px 0;
			border-bottom: 1px solid var(--dnth-border, #e2e8f0);
			color: var(--dnth-text-heading, #1e293b);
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
			background-color: var(--dnth-bg-surface, #ffffff);
			color: var(--dnth-text-heading, #0f172a);
			border: 1px solid var(--dnth-border-strong, #cbd5e1);
			box-shadow: 0 4px 10px -6px rgba(15, 23, 42, 0.18);
		}
		.dnth-theme-btn-download:hover {
			background-color: var(--dnth-bg-subtle, #f8fafc);
			border-color: #94a3b8;
			color: var(--dnth-text-heading, #0f172a);
			transform: translateY(-1px);
		}
		.dnth-theme-btn-download:hover svg {
			transform: translateY(1px);
		}
		.dnth-theme-btn:active {
			transform: translateY(0);
		}
		@media (prefers-reduced-motion: reduce) {
			.dnth-theme-collection-card,
			.dnth-theme-btn,
			.dnth-theme-btn svg {
				transition: none !important;
			}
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

/**
 * Validate external/relative URLs for block action links.
 *
 * @param string $url Raw URL string.
 * @return string Sanitized URL or empty string if unsafe.
 */
function dnth_sanitize_collection_link_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}

	$safe_url = esc_url_raw( $url, array( 'http', 'https' ) );
	if ( '' === $safe_url ) {
		return '';
	}

	return $safe_url;
}

/**
 * Render callback for the dnth/theme-collection Gutenberg block.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function dnth_render_theme_collection_block( $attributes ) {
	$dnth_image_url = isset( $attributes['imageUrl'] ) ? trim( (string) $attributes['imageUrl'] ) : '';
	$dnth_image_id  = isset( $attributes['imageId'] ) ? absint( $attributes['imageId'] ) : 0;

	if ( '' === $dnth_image_url && $dnth_image_id > 0 ) {
		$resolved_url = wp_get_attachment_image_url( $dnth_image_id, 'full' );
		if ( is_string( $resolved_url ) ) {
			$dnth_image_url = $resolved_url;
		}
	}

	$dnth_safe_image_url      = dnth_sanitize_collection_link_url( $dnth_image_url );
	$dnth_has_image           = ( '' !== $dnth_safe_image_url );
	$dnth_title               = isset( $attributes['title'] ) ? wp_kses_post( $attributes['title'] ) : '';
	$dnth_plain_title         = trim( wp_strip_all_tags( $dnth_title ) );
	$dnth_description         = isset( $attributes['description'] ) ? trim( (string) $attributes['description'] ) : '';
	$dnth_features            = isset( $attributes['features'] ) && is_array( $attributes['features'] ) ? $attributes['features'] : array();
	$dnth_demo_link_label     = isset( $attributes['demoLinkLabel'] ) ? trim( (string) $attributes['demoLinkLabel'] ) : '';
	$dnth_demo_link           = isset( $attributes['demoLink'] ) ? dnth_sanitize_collection_link_url( $attributes['demoLink'] ) : '';
	$dnth_download_link_label = isset( $attributes['downloadLinkLabel'] ) ? trim( (string) $attributes['downloadLinkLabel'] ) : '';
	$dnth_download_link       = isset( $attributes['downloadLink'] ) ? dnth_sanitize_collection_link_url( $attributes['downloadLink'] ) : '';

	$dnth_wrapper_attributes = get_block_wrapper_attributes(
		array(
			'class' => 'dnth-theme-collection-card',
		)
	);

	ob_start();
	?>
	<div <?php echo $dnth_wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated by get_block_wrapper_attributes(). ?>>
		<div class="dnth-theme-collection-media">
			<?php if ( $dnth_has_image ) : ?>
				<?php
				if ( $dnth_image_id > 0 && wp_attachment_is_image( $dnth_image_id ) ) {
					echo wp_get_attachment_image(
						$dnth_image_id,
						'full',
						false,
						array(
							'alt'     => $dnth_plain_title,
							'loading' => 'lazy',
						)
					);
				} else {
					?>
					<img
						src="<?php echo esc_url( $dnth_safe_image_url ); ?>"
						alt="<?php echo esc_attr( $dnth_plain_title ); ?>"
						loading="lazy"
					/>
					<?php
				}
				?>
			<?php else : ?>
				<div class="dnth-theme-collection-css-cover">
					<div class="dnth-theme-collection-css-bar" aria-hidden="true">
						<span></span><span></span><span></span>
					</div>
					<?php if ( '' !== $dnth_plain_title ) : ?>
						<div class="dnth-theme-collection-css-title"><?php echo esc_html( $dnth_plain_title ); ?></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="dnth-theme-collection-body">
			<?php if ( $dnth_has_image && '' !== $dnth_plain_title ) : ?>
				<h3 class="dnth-theme-collection-title"><?php echo wp_kses_post( $dnth_title ); ?></h3>
			<?php endif; ?>

			<?php if ( '' !== $dnth_description ) : ?>
				<div class="dnth-theme-collection-desc"><?php echo wp_kses_post( wpautop( $dnth_description ) ); ?></div>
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