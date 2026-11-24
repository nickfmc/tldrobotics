/**
 * Media Accordion + Media Accordion Item blocks.
 *
 * Desktop: the list sits in the left column and the open item's image fills
 * the right column; opening another item swaps the image. Exactly one item is
 * open at a time (src/js/modules/accordion.js). Small screens: the right
 * column goes away and each image sits inside its own open item, above the
 * text, so the picture always travels with the content it belongs to.
 *
 * Each item saves as a native <details>, so it works without JavaScript.
 *
 * Output:
 *   <div class="wp-block-launchpad-media-accordion c-media-accordion">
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

registerBlockType( metadata.name, {
	edit() {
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
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		);
	},

	save() {
		const blockProps = useBlockProps.save( { className: 'c-media-accordion' } );
		const innerBlocksProps = useInnerBlocksProps.save( { className: 'c-media-accordion__list' } );

		return (
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		);
	},
} );

registerBlockType( itemMetadata.name, {
	edit( { attributes, setAttributes } ) {
		const { title, headingLevel, mediaId, mediaUrl, mediaAlt, isOpen } = attributes;
		const blockProps = useBlockProps( { className: 'c-media-accordion__item is-editing' } );
		const onSelect = ( media ) =>
			setAttributes( { mediaId: media.id, mediaUrl: media.url, mediaAlt: media.alt || '' } );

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
						{ mediaUrl && (
							<MediaUploadCheck>
								<MediaUpload
									onSelect={ onSelect }
									allowedTypes={ [ 'image' ] }
									value={ mediaId }
									render={ ( { open } ) => (
										<Button variant="secondary" onClick={ open }>Replace image</Button>
									) }
								/>
								<Button variant="link" isDestructive onClick={ () => setAttributes( { mediaId: undefined, mediaUrl: undefined, mediaAlt: '' } ) }>
									Remove image
								</Button>
							</MediaUploadCheck>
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
						{ mediaUrl ? (
							<figure className="c-media-accordion__media">
								<img src={ mediaUrl } alt={ mediaAlt } />
							</figure>
						) : (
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
