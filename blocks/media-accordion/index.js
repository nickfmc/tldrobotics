/**
 * Media Accordion + Media Accordion Item blocks.
 *
 * Desktop: the list sits in the left column and an image fills the right
 * column. Exactly one item is open at a time (src/js/modules/accordion.js).
 *
 * Images are set at two levels:
 * - The block's own image is shared by every item.
 * - An item can have its own image, which replaces the shared one while that
 *   item is open. Give every item an image and the picture swaps per item.
 *
 * Small screens: the right column goes away. The shared image sits above the
 * list; an item's own image sits inside that item, above its text.
 *
 * Each item saves as a native <details>, so it works without JavaScript.
 *
 * Output:
 *   <div class="wp-block-launchpad-media-accordion c-media-accordion">
 *     <figure class="c-media-accordion__media c-media-accordion__media--shared"><img …></figure>  (optional)
 *       With a 3D model the figure also has data-model-src="….glb";
 *       src/js/modules/model-viewer.js puts a <model-viewer> over the image.
 *     <div class="c-media-accordion__list">
 *       <details class="c-media-accordion__item" open>
 *         <summary class="c-media-accordion__summary">
 *           <h3 class="c-media-accordion__title">Title</h3>
 *         </summary>
 *         <div class="c-media-accordion__panel">
 *           <figure class="c-media-accordion__media"><img …></figure>
 *           <div class="c-media-accordion__content">…inner blocks…</div>
 *         </div>
 *       </details>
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
	MediaUpload,
	MediaUploadCheck,
	MediaPlaceholder,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, Button } from '@wordpress/components';
import metadata from './block.json';
import itemMetadata from './item/block.json';

const ITEM = 'launchpad/media-accordion-item';

const noMedia = { mediaId: undefined, mediaUrl: undefined, mediaAlt: '' };
const toMedia = ( media ) => ( { mediaId: media.id, mediaUrl: media.url, mediaAlt: media.alt || '' } );

/** Sidebar buttons to choose, replace and remove an image. */
function ImageButtons( { mediaId, mediaUrl, setAttributes, addLabel } ) {
	return (
		<MediaUploadCheck>
			<MediaUpload
				onSelect={ ( media ) => setAttributes( toMedia( media ) ) }
				allowedTypes={ [ 'image' ] }
				value={ mediaId }
				render={ ( { open } ) => (
					<Button variant="secondary" onClick={ open }>{ mediaUrl ? 'Replace image' : addLabel }</Button>
				) }
			/>
			{ mediaUrl && (
				<Button variant="link" isDestructive onClick={ () => setAttributes( noMedia ) }>
					Remove image
				</Button>
			) }
		</MediaUploadCheck>
	);
}

registerBlockType( metadata.name, {
	edit( { attributes, setAttributes } ) {
		const { mediaId, mediaUrl, mediaAlt, modelId, modelUrl } = attributes;
		const modelName = modelUrl ? modelUrl.split( '/' ).pop() : '';
		const blockProps = useBlockProps( { className: 'c-media-accordion is-editing' } );
		const innerBlocksProps = useInnerBlocksProps(
			{ className: 'c-media-accordion__list' },
			{
				allowedBlocks: [ ITEM ],
				template: [ [ ITEM, { isOpen: true } ], [ ITEM ], [ ITEM ] ],
				renderAppender: InnerBlocks.ButtonBlockAppender,
			}
		);

		return (
			<>
				<InspectorControls>
					<PanelBody title="Shared image">
						<p>Shown beside the list for every item. An item with its own image shows that instead while it is open.</p>
						<ImageButtons mediaId={ mediaId } mediaUrl={ mediaUrl } setAttributes={ setAttributes } addLabel="Choose image" />
					</PanelBody>
					<PanelBody title="3D model">
						<p>
							{ modelUrl
								? `${ modelName } replaces the shared image with a viewer visitors can rotate. The image shows while the model loads.`
								: 'Optional. A .glb file replaces the shared image with a viewer visitors can rotate.' }
						</p>
						<MediaUploadCheck>
							<MediaUpload
								onSelect={ ( media ) => setAttributes( { modelId: media.id, modelUrl: media.url } ) }
								allowedTypes={ [ 'model/gltf-binary' ] }
								value={ modelId }
								render={ ( { open } ) => (
									<Button variant="secondary" onClick={ open }>{ modelUrl ? 'Replace model' : 'Choose model' }</Button>
								) }
							/>
							{ modelUrl && (
								<Button variant="link" isDestructive onClick={ () => setAttributes( { modelId: undefined, modelUrl: undefined } ) }>
									Remove model
								</Button>
							) }
						</MediaUploadCheck>
					</PanelBody>
				</InspectorControls>

				<div { ...blockProps }>
					{ mediaUrl && (
						<figure className="c-media-accordion__media c-media-accordion__media--shared">
							<img src={ mediaUrl } alt={ mediaAlt } />
						</figure>
					) }
					{ /* The viewer only runs on the site. */ }
					{ modelUrl && <p className="c-media-accordion__model-note">3D model: { modelName }</p> }
					<div { ...innerBlocksProps } />
				</div>
			</>
		);
	},

	save( { attributes } ) {
		const { mediaId, mediaUrl, mediaAlt, modelUrl } = attributes;
		const blockProps = useBlockProps.save( { className: 'c-media-accordion' } );
		const innerBlocksProps = useInnerBlocksProps.save( { className: 'c-media-accordion__list' } );

		return (
			<div { ...blockProps }>
				{ ( mediaUrl || modelUrl ) && (
					<figure className="c-media-accordion__media c-media-accordion__media--shared" data-model-src={ modelUrl || undefined }>
						{ mediaUrl && (
							<img src={ mediaUrl } alt={ mediaAlt } className={ mediaId ? `wp-image-${ mediaId }` : undefined } />
						) }
					</figure>
				) }
				<div { ...innerBlocksProps } />
			</div>
		);
	},
} );

registerBlockType( itemMetadata.name, {
	edit( { attributes, setAttributes, context } ) {
		const { title, headingLevel, mediaId, mediaUrl, mediaAlt, isOpen } = attributes;
		const hasShared = !! context[ 'launchpad/mediaAccordionShared' ];
		const blockProps = useBlockProps( { className: 'c-media-accordion__item is-editing' } );
		const onSelect = ( media ) => setAttributes( toMedia( media ) );

		return (
			<>
				<InspectorControls>
					<PanelBody title="Item">
						<ToggleControl
							label="Open on load"
							help="The first item opens if none is set."
							checked={ isOpen }
							onChange={ ( value ) => setAttributes( { isOpen: value } ) }
						/>
						<SelectControl
							label="Title tag"
							value={ headingLevel }
							options={ [ 'h2', 'h3', 'h4', 'h5', 'h6' ].map( ( v ) => ( { label: v.toUpperCase(), value: v } ) ) }
							onChange={ ( value ) => setAttributes( { headingLevel: value } ) }
						/>
						{ ( mediaUrl || hasShared ) && (
							<>
								{ hasShared && <p>Uses the block's shared image unless this item has its own.</p> }
								<ImageButtons mediaId={ mediaId } mediaUrl={ mediaUrl } setAttributes={ setAttributes } addLabel="Add item image" />
							</>
						) }
					</PanelBody>
				</InspectorControls>

				{ /* Always expanded in the editor, image inline, so everything is editable. */ }
				<div { ...blockProps }>
					<div className="c-media-accordion__summary">
						<RichText
							tagName={ headingLevel }
							className="c-media-accordion__title"
							value={ title }
							onChange={ ( value ) => setAttributes( { title: value } ) }
							placeholder="Item title…"
							allowedFormats={ [ 'core/bold', 'core/italic', 'launchpad/unit-value' ] }
						/>
					</div>
					<div className="c-media-accordion__panel">
						{ mediaUrl && (
							<figure className="c-media-accordion__media">
								<img src={ mediaUrl } alt={ mediaAlt } />
							</figure>
						) }
						{ /* No placeholder per item once the block has a shared image. */ }
						{ ! mediaUrl && ! hasShared && (
							<MediaPlaceholder
								icon="format-image"
								labels={ { title: 'Item image', instructions: 'Shown beside the list when this item is open.' } }
								accept="image/*"
								allowedTypes={ [ 'image' ] }
								onSelect={ onSelect }
							/>
						) }
						<div className="c-media-accordion__content">
							<InnerBlocks
								template={ [ [ 'core/paragraph', { placeholder: 'Description…' } ] ] }
								templateLock={ false }
							/>
						</div>
					</div>
				</div>
			</>
		);
	},

	save( { attributes } ) {
		const { title, headingLevel, mediaId, mediaUrl, mediaAlt, isOpen } = attributes;
		const blockProps = useBlockProps.save( { className: 'c-media-accordion__item' } );

		return (
			<details { ...blockProps } open={ isOpen || undefined }>
				<summary className="c-media-accordion__summary">
					<RichText.Content tagName={ headingLevel } className="c-media-accordion__title" value={ title } />
				</summary>
				<div className="c-media-accordion__panel">
					{ mediaUrl && (
						<figure className="c-media-accordion__media">
							<img src={ mediaUrl } alt={ mediaAlt } className={ mediaId ? `wp-image-${ mediaId }` : undefined } />
						</figure>
					) }
					<div className="c-media-accordion__content">
						<InnerBlocks.Content />
					</div>
				</div>
			</details>
		);
	},
} );
