/**
 * Accordion + Accordion Item blocks.
 *
 * Each item saves as a native <details>/<summary>, so it opens and closes
 * without JavaScript and is keyboard/screen-reader accessible. The optional
 * "one open at a time" setting is applied on the front end by
 * src/js/modules/accordion.js (it gives the items a shared `name`).
 *
 * Output:
 *   <div class="wp-block-launchpad-accordion c-accordion" data-exclusive>
 *     <details class="c-accordion__item" open>
 *       <summary class="c-accordion__summary">
 *         <h3 class="c-accordion__title">Question</h3>
 *         <span class="c-accordion__icon" aria-hidden="true"></span>
 *       </summary>
 *       <div class="c-accordion__content">…inner blocks…</div>
 *     </details>
 *   </div>
 */
import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	useInnerBlocksProps,
	InnerBlocks,
	RichText,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import metadata from './block.json';
import itemMetadata from './item/block.json';

const ITEM = 'launchpad/accordion-item';

registerBlockType( metadata.name, {
	edit( { attributes, setAttributes } ) {
		const blockProps = useBlockProps( { className: 'c-accordion' } );
		const innerBlocksProps = useInnerBlocksProps( blockProps, {
			allowedBlocks: [ ITEM ],
			template: [ [ ITEM ], [ ITEM ], [ ITEM ] ],
			renderAppender: InnerBlocks.ButtonBlockAppender,
		} );

		return (
			<>
				<InspectorControls>
					<PanelBody title="Behaviour">
						<ToggleControl
							label="One open at a time"
							help="Opening an item closes the others."
							checked={ attributes.exclusive }
							onChange={ ( value ) => setAttributes( { exclusive: value } ) }
						/>
					</PanelBody>
				</InspectorControls>
				<div { ...innerBlocksProps } />
			</>
		);
	},

	save( { attributes } ) {
		const blockProps = useBlockProps.save( {
			className: 'c-accordion',
			'data-exclusive': attributes.exclusive ? 'true' : undefined,
		} );
		return <div { ...useInnerBlocksProps.save( blockProps ) } />;
	},
} );

registerBlockType( itemMetadata.name, {
	edit( { attributes, setAttributes } ) {
		const { title, headingLevel, isOpen } = attributes;
		const blockProps = useBlockProps( { className: 'c-accordion__item is-editing' } );

		return (
			<>
				<InspectorControls>
					<PanelBody title="Item">
						<ToggleControl
							label="Open by default"
							checked={ isOpen }
							onChange={ ( value ) => setAttributes( { isOpen: value } ) }
						/>
						<SelectControl
							label="Title tag"
							value={ headingLevel }
							options={ [ 'h2', 'h3', 'h4', 'h5', 'h6' ].map( ( v ) => ( { label: v.toUpperCase(), value: v } ) ) }
							onChange={ ( value ) => setAttributes( { headingLevel: value } ) }
						/>
					</PanelBody>
				</InspectorControls>

				{ /* Always expanded in the editor so the content stays editable. */ }
				<div { ...blockProps }>
					<div className="c-accordion__summary">
						<RichText
							tagName={ headingLevel }
							className="c-accordion__title"
							value={ title }
							onChange={ ( value ) => setAttributes( { title: value } ) }
							placeholder="Question or title…"
							allowedFormats={ [ 'core/bold', 'core/italic', 'launchpad/unit-value' ] }
						/>
						<span className={ `c-accordion__icon${ isOpen ? ' is-open' : '' }` } aria-hidden="true" />
					</div>
					<div className="c-accordion__content">
						<InnerBlocks
							template={ [ [ 'core/paragraph', { placeholder: 'Answer…' } ] ] }
							templateLock={ false }
						/>
					</div>
				</div>
			</>
		);
	},

	save( { attributes } ) {
		const { title, headingLevel, isOpen } = attributes;
		const blockProps = useBlockProps.save( { className: 'c-accordion__item' } );

		return (
			<details { ...blockProps } open={ isOpen || undefined }>
				<summary className="c-accordion__summary">
					<RichText.Content tagName={ headingLevel } className="c-accordion__title" value={ title } />
					<span className="c-accordion__icon" aria-hidden="true" />
				</summary>
				<div className="c-accordion__content">
					<InnerBlocks.Content />
				</div>
			</details>
		);
	},
} );
