/**
 * Logo Carousel block.
 *
 * Dynamic: render.php wraps the logos in the carousel markup; save() only
 * stores the inner blocks (one core Image block per logo).
 *
 * In the editor every logo is shown, wrapping onto new lines, so each can be
 * selected, replaced, reordered or removed. On the site the row scrolls in an
 * endless loop (src/js/modules/logo-carousel.js) and pauses on hover or focus.
 *
 * Front-end output (blocks/logo-carousel/render.php):
 *   <div class="wp-block-launchpad-logo-carousel c-logo-carousel" data-speed="40">
 *     <div class="c-logo-carousel__track">
 *       <div class="c-logo-carousel__set">…Image blocks…</div>
 *       (copies of the set, added by the script, aria-hidden)
 *     </div>
 *   </div>
 */
import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	useInnerBlocksProps,
	InnerBlocks,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

const ALLOWED = [ 'core/image' ];
const TEMPLATE = [ [ 'core/image', { sizeSlug: 'full', linkDestination: 'none' } ] ];

registerBlockType( metadata.name, {
	edit( { attributes, setAttributes } ) {
		const blockProps = useBlockProps( { className: 'c-logo-carousel c-logo-carousel--editor' } );
		const innerBlocksProps = useInnerBlocksProps(
			{ className: 'c-logo-carousel__set' },
			{
				allowedBlocks: ALLOWED,
				template: TEMPLATE,
				templateLock: false,
				orientation: 'horizontal',
				renderAppender: InnerBlocks.ButtonBlockAppender,
			}
		);

		return (
			<>
				<InspectorControls>
					<PanelBody title={ __( 'Carousel', 'launchpad' ) }>
						<RangeControl
							label={ __( 'Speed (pixels per second)', 'launchpad' ) }
							help={ __(
								'How fast the logos move. The row pauses while it is hovered or focused.',
								'launchpad'
							) }
							value={ attributes.speed }
							onChange={ ( value ) => setAttributes( { speed: value || 40 } ) }
							min={ 10 }
							max={ 120 }
							step={ 5 }
						/>
					</PanelBody>
				</InspectorControls>

				<div { ...blockProps }>
					<div className="c-logo-carousel__track">
						<div { ...innerBlocksProps } />
					</div>
				</div>
			</>
		);
	},

	save() {
		return <InnerBlocks.Content />;
	},
} );
