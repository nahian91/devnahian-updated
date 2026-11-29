import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	MediaUpload,
	MediaUploadCheck,
	RichText,
} from '@wordpress/block-editor';
import {
	Button,
	TextControl,
	TextareaControl,
	PanelBody,
} from '@wordpress/components';
import { InspectorControls } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const {
			imageUrl,
			imageId,
			title,
			description,
			features,
			demoLinkLabel,
			demoLink,
			downloadLinkLabel,
			downloadLink,
		} = attributes;

		const blockProps = useBlockProps( {
			className: 'dnth-guten-theme-editor',
		} );

		const addFeature = () => {
			setAttributes( {
				features: [ ...features, { feature_title: '' } ],
			} );
		};

		const updateFeature = ( index, value ) => {
			const updated = features.map( ( item, idx ) =>
				idx === index ? { ...item, feature_title: value } : item
			);
			setAttributes( { features: updated } );
		};

		const removeFeature = ( index ) => {
			const updated = features.filter( ( _, idx ) => idx !== index );
			setAttributes( { features: updated } );
		};

		return (
			<>
				<InspectorControls>
					<PanelBody
						title={ __( 'Action Links', 'devnahian' ) }
						initialOpen={ true }
					>
						<TextControl
							label={ __( 'Demo Link Label', 'devnahian' ) }
							value={ demoLinkLabel }
							onChange={ ( val ) =>
								setAttributes( { demoLinkLabel: val } )
							}
						/>
						<TextControl
							label={ __( 'Demo Link URL', 'devnahian' ) }
							type="url"
							value={ demoLink }
							onChange={ ( val ) =>
								setAttributes( { demoLink: val } )
							}
						/>
						<TextControl
							label={ __( 'Download Link Label', 'devnahian' ) }
							value={ downloadLinkLabel }
							onChange={ ( val ) =>
								setAttributes( { downloadLinkLabel: val } )
							}
						/>
						<TextControl
							label={ __( 'Download Link URL', 'devnahian' ) }
							type="url"
							value={ downloadLink }
							onChange={ ( val ) =>
								setAttributes( { downloadLink: val } )
							}
						/>
					</PanelBody>
				</InspectorControls>

				<div { ...blockProps }>
					<MediaUploadCheck>
						<MediaUpload
							onSelect={ ( media ) =>
								setAttributes( {
									imageUrl: media?.url || '',
									imageId: media?.id || 0,
								} )
							}
							allowedTypes={ [ 'image' ] }
							value={ imageId }
							render={ ( { open } ) => (
								<div className="dnth-guten-theme-media">
									{ imageUrl ? (
										<img
											src={ imageUrl }
											alt={ title || '' }
										/>
									) : null }
									<Button variant="secondary" onClick={ open }>
										{ imageUrl
											? __( 'Replace Image', 'devnahian' )
											: __( 'Select Image', 'devnahian' ) }
									</Button>
									{ imageUrl ? (
										<Button
											variant="link"
											isDestructive
											onClick={ () =>
												setAttributes( {
													imageUrl: '',
													imageId: 0,
												} )
											}
										>
											{ __( 'Remove', 'devnahian' ) }
										</Button>
									) : null }
								</div>
							) }
						/>
					</MediaUploadCheck>

					<RichText
						tagName="h3"
						placeholder={ __( 'Theme Title…', 'devnahian' ) }
						value={ title }
						onChange={ ( val ) => setAttributes( { title: val } ) }
					/>

					<TextareaControl
						label={ __( 'Description', 'devnahian' ) }
						value={ description }
						onChange={ ( val ) =>
							setAttributes( { description: val } )
						}
					/>

					<div className="dnth-guten-theme-features">
						<strong>{ __( 'Features', 'devnahian' ) }</strong>
						{ features.map( ( item, index ) => (
							<div
								key={ index }
								className="dnth-guten-theme-feature-row"
							>
								<TextControl
									placeholder={ __(
										'Feature Title…',
										'devnahian'
									) }
									value={ item.feature_title || '' }
									onChange={ ( val ) =>
										updateFeature( index, val )
									}
								/>
								<Button
									variant="tertiary"
									isDestructive
									onClick={ () => removeFeature( index ) }
								>
									{ __( 'Remove', 'devnahian' ) }
								</Button>
							</div>
						) ) }
						<Button variant="secondary" onClick={ addFeature }>
							{ __( '+ Add Feature', 'devnahian' ) }
						</Button>
					</div>
				</div>
			</>
		);
	},
	save: () => null,
} );