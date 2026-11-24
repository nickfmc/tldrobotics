/**
 * Image Card block.
 *
 * Dynamic: render.php builds the front-end markup and serves both images from
 * the Media Library (responsive srcset); save() only stores the inner blocks.
 *
 * On the site the card shows a photo with the eyebrow and title; hover or
 * keyboard focus cross-fades to the reveal face: gradient, cut-out image,
 * eyebrow, title, text and button. In the editor the reveal face is always
 * shown, over the photo, so everything can be edited and both images replaced.
 *
 * Front-end output (blocks/image-card/render.php):
 *   <div class="wp-block-launchpad-image-card c-image-card has-reveal">
 *     <img class="c-image-card__bg" …>
 *     <div class="c-image-card__face" aria-hidden="true">
 *       <p class="c-image-card__face-title c-eyebrow-heading">…</p>
 *     </div>
 *     <div class="c-image-card__reveal">
 *       <img class="c-image-card__cutout" …>
 *       <div class="c-image-card__body">
 *         <h3 class="c-image-card__title c-eyebrow-heading">
 *           <span class="is-eyebrow">Eyebrow</span>
 *           <span class="c-eyebrow-heading__text">Title</span>
 *         </h3>
 *         <div class="c-image-card__more-inner">…inner blocks…</div>
 *       </div>
 *     </div>
 *   </div>
 */
import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	useInnerBlocksProps,
	InnerBlocks,
	RichText,
	InspectorControls,
	BlockControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextareaControl, Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

const ALLOWED_MEDIA = [ 'image' ];

// Starting content for the revealed area: a paragraph and one GenerateBlocks button.
const TEMPLATE = [
	[ 'core/paragraph', { placeholder: __( 'Text shown when the card is hovered…', 'launchpad' ) } ],
	[
		'generateblocks/element',
		{ tagName: 'div', className: 'c-buttons pat-buttons' },
		[
			[
				'generateblocks/text',
				{
					tagName: 'a',
					className: 'c-btn c-btn--outline-light',
					content: __( 'Learn More', 'launchpad' ),
					htmlAttributes: { href: '#' },
				},
			],
		],
	],
];

registerBlockType( metadata.name, {
	edit( { attributes, setAttributes } ) {
		const {
			imageId,
			imageUrl,
			imageAlt,
			revealImageId,
			revealImageUrl,
			revealImageAlt,
			eyebrow,
			title,
			headingLevel,
		} = attributes;
		const Heading = headingLevel || 'h3';
		const blockProps = useBlockProps( { className: 'c-image-card c-image-card--editor has-reveal' } );
		const innerBlocksProps = useInnerBlocksProps(
			{ className: 'c-image-card__more-inner' },
			{ template: TEMPLATE, templateLock: false }
		);

		const onSelectPhoto = ( media ) =>
			setAttributes( {
				imageId: media.id || 0,
				imageUrl: media.url || '',
				imageAlt: media.alt || '',
			} );
		const onSelectCutout = ( media ) =>
			setAttributes( {
				revealImageId: media.id || 0,
				revealImageUrl: media.url || '',
				revealImageAlt: media.alt || '',
			} );

		return (
			<>
				<BlockControls group="other">
					{ imageUrl && (
						<MediaReplaceFlow
							mediaId={ imageId }
							mediaURL={ imageUrl }
							allowedTypes={ ALLOWED_MEDIA }
							accept="image/*"
							onSelect={ onSelectPhoto }
							name={ __( 'Replace photo', 'launchpad' ) }
						/>
					) }
					{ revealImageUrl && (
						<MediaReplaceFlow
							mediaId={ revealImageId }
							mediaURL={ revealImageUrl }
							allowedTypes={ ALLOWED_MEDIA }
							accept="image/*"
							onSelect={ onSelectCutout }
							name={ __( 'Replace cut-out', 'launchpad' ) }
						/>
					) }
				</BlockControls>

				<InspectorControls>
					<PanelBody title={ __( 'Card', 'launchpad' ) }>
						<SelectControl
							label={ __( 'Title tag', 'launchpad' ) }
							value={ headingLevel }
							options={ [ 'h2', 'h3', 'h4', 'h5', 'h6' ].map( ( v ) => ( {
								label: v.toUpperCase(),
								value: v,
							} ) ) }
							onChange={ ( value ) => setAttributes( { headingLevel: value } ) }
						/>
					</PanelBody>
					<PanelBody title={ __( 'Photo (shown first)', 'launchpad' ) }>
						{ imageUrl ? (
							<>
								<TextareaControl
									label={ __( 'Alt text', 'launchpad' ) }
									help={ __( 'Leave empty if the photo is decorative.', 'launchpad' ) }
									value={ imageAlt }
									onChange={ ( value ) => setAttributes( { imageAlt: value } ) }
								/>
								<Button
									variant="link"
									isDestructive
									onClick={ () => setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ) }
								>
									{ __( 'Remove photo', 'launchpad' ) }
								</Button>
							</>
						) : (
							<p>{ __( 'Add a photo with the placeholder on the card.', 'launchpad' ) }</p>
						) }
					</PanelBody>
					<PanelBody title={ __( 'Cut-out image (shown on hover)', 'launchpad' ) }>
						{ revealImageUrl ? (
							<>
								<TextareaControl
									label={ __( 'Alt text', 'launchpad' ) }
									help={ __( 'Leave empty if the image is decorative.', 'launchpad' ) }
									value={ revealImageAlt }
									onChange={ ( value ) => setAttributes( { revealImageAlt: value } ) }
								/>
								<Button
									variant="link"
									isDestructive
									onClick={ () =>
										setAttributes( { revealImageId: 0, revealImageUrl: '', revealImageAlt: '' } )
									}
								>
									{ __( 'Remove cut-out', 'launchpad' ) }
								</Button>
							</>
						) : (
							<p>
								{ __(
									'Optional. A product image on a transparent background (PNG or WebP).',
									'launchpad'
								) }
							</p>
						) }
					</PanelBody>
				</InspectorControls>

				<div { ...blockProps }>
					{ imageUrl ? (
						<img className="c-image-card__bg" src={ imageUrl } alt={ imageAlt } />
					) : (
						<MediaPlaceholder
							className="c-image-card__placeholder"
							icon="format-image"
							labels={ {
								title: __( 'Card photo', 'launchpad' ),
								instructions: __( 'Upload a photo or pick one from the Media Library.', 'launchpad' ),
							} }
							accept="image/*"
							allowedTypes={ ALLOWED_MEDIA }
							onSelect={ onSelectPhoto }
						/>
					) }
					<div className="c-image-card__reveal">
						{ revealImageUrl ? (
							<img className="c-image-card__cutout" src={ revealImageUrl } alt={ revealImageAlt } />
						) : (
							<div className="c-image-card__cutout-empty">
								<MediaUploadCheck>
									<MediaUpload
										allowedTypes={ ALLOWED_MEDIA }
										onSelect={ onSelectCutout }
										value={ revealImageId }
										render={ ( { open } ) => (
											<Button variant="secondary" onClick={ open }>
												{ __( 'Add cut-out image', 'launchpad' ) }
											</Button>
										) }
									/>
								</MediaUploadCheck>
							</div>
						) }
						<div className="c-image-card__body">
							<Heading className="c-image-card__title c-eyebrow-heading">
								<RichText
									tagName="span"
									className="is-eyebrow"
									value={ eyebrow }
									onChange={ ( value ) => setAttributes( { eyebrow: value } ) }
									placeholder={ __( 'Eyebrow', 'launchpad' ) }
									allowedFormats={ [] }
								/>
								<RichText
									tagName="span"
									className="c-eyebrow-heading__text"
									value={ title }
									onChange={ ( value ) => setAttributes( { title: value } ) }
									placeholder={ __( 'Card title', 'launchpad' ) }
									allowedFormats={ [ 'core/bold', 'core/italic', 'launchpad/unit-value' ] }
								/>
							</Heading>
							<div { ...innerBlocksProps } />
						</div>
					</div>
				</div>
			</>
		);
	},

	save() {
		return <InnerBlocks.Content />;
	},
} );
