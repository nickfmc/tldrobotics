/**
 * Testimonials + Testimonial blocks.
 *
 * Both are dynamic: render.php builds the front-end markup (and the prev/next
 * buttons), so save() only stores the children. The slider behaviour is
 * src/js/modules/testimonials.js; in the editor every quote stays visible so
 * each one can be edited in place.
 *
 * Front-end output (blocks/testimonials/render.php):
 *   <div class="wp-block-launchpad-testimonials c-testimonials js-testimonials">
 *     <div class="wp-block-launchpad-testimonial c-testimonial" data-image-src="…">
 *       <p class="c-testimonial__quote is-style-subhead">…</p>
 *       <p class="c-testimonial__name">…</p>
 *     </div>
 *     <div class="c-testimonials__nav">…prev / next…</div>
 *   </div>
 */
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, useInnerBlocksProps, InnerBlocks, RichText, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, Button, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import itemMetadata from './item/block.json';

const ITEM = itemMetadata.name;

registerBlockType( metadata.name, {
	edit() {
		const blockProps = useBlockProps( { className: 'c-testimonials c-testimonials--editor' } );
		const innerBlocksProps = useInnerBlocksProps(
			{ className: 'c-testimonials__slides' },
			{
				allowedBlocks: [ ITEM ],
				template: [ [ ITEM ], [ ITEM ], [ ITEM ] ],
				renderAppender: InnerBlocks.ButtonBlockAppender,
			}
		);

		return (
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
				{ /* Preview of the front-end buttons; they only work on the site. */ }
				<div className="c-testimonials__nav" aria-hidden="true">
					<span className="c-icon-btn c-icon-btn--prev">
						<span className="c-icon-btn__icon" />
					</span>
					<span className="c-icon-btn c-icon-btn--next">
						<span className="c-icon-btn__icon" />
					</span>
				</div>
			</div>
		);
	},

	save() {
		return <InnerBlocks.Content />;
	},
} );

registerBlockType( ITEM, {
	edit( { attributes, setAttributes } ) {
		const { quote, name, imageId, imageUrl, imageAlt } = attributes;
		const blockProps = useBlockProps( { className: 'c-testimonial' } );

		return (
			<div { ...blockProps }>
				{ /* Image tied to this quote: on the site it replaces the image beside the slider while the quote shows. */ }
				<InspectorControls>
					<PanelBody title={ __( 'Quote image', 'launchpad' ) }>
						<p>{ __( 'Shown beside the slider while this quote is up. Leave empty to keep the section image.', 'launchpad' ) }</p>
						{ imageUrl && <img src={ imageUrl } alt="" style={ { display: 'block', marginBottom: 12, width: '100%' } } /> }
						<MediaUploadCheck>
							<MediaUpload
								allowedTypes={ [ 'image' ] }
								value={ imageId }
								onSelect={ ( media ) => setAttributes( { imageId: media.id, imageUrl: media.url, imageAlt: media.alt || '' } ) }
								render={ ( { open } ) => (
									<Button variant="secondary" onClick={ open }>
										{ imageUrl ? __( 'Replace image', 'launchpad' ) : __( 'Choose image', 'launchpad' ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						{ imageUrl && (
							<>
								<Button variant="link" isDestructive style={ { marginLeft: 12 } } onClick={ () => setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ) }>
									{ __( 'Remove', 'launchpad' ) }
								</Button>
								<div style={ { marginTop: 16 } }>
									<TextControl
										label={ __( 'Alt text', 'launchpad' ) }
										value={ imageAlt }
										onChange={ ( value ) => setAttributes( { imageAlt: value } ) }
										__nextHasNoMarginBottom
									/>
								</div>
							</>
						) }
					</PanelBody>
				</InspectorControls>
				<RichText
					tagName="p"
					className="c-testimonial__quote is-style-subhead"
					value={ quote }
					onChange={ ( value ) => setAttributes( { quote: value } ) }
					placeholder={ __( 'Quote…', 'launchpad' ) }
					allowedFormats={ [ 'core/bold', 'core/italic', 'launchpad/unit-value' ] }
				/>
				<RichText
					tagName="p"
					className="c-testimonial__name"
					value={ name }
					onChange={ ( value ) => setAttributes( { name: value } ) }
					placeholder={ __( 'Name, job title, company', 'launchpad' ) }
					allowedFormats={ [] }
				/>
			</div>
		);
	},

	save() {
		return null;
	},
} );
