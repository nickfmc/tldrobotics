/**
 * "US / Metric value" inline format.
 *
 * Adds a toolbar button to every RichText field that allows it. It wraps a
 * measurement in the span the front-end toggle swaps (see inc/units.php):
 *
 *   <span class="unit-value" data-us="30,865 lbs" data-metric="14 t">30,865 lbs</span>
 *
 * Theme blocks that restrict formats must list UNIT_FORMAT in allowedFormats.
 */
import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import { RichTextToolbarButton } from '@wordpress/block-editor';
import { Button, Popover, TextControl } from '@wordpress/components';
import {
	applyFormat,
	create,
	getTextContent,
	insert,
	registerFormatType,
	removeFormat,
	slice,
	useAnchor,
} from '@wordpress/rich-text';

export const UNIT_FORMAT = 'launchpad/unit-value';

const icon = (
	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
		<path d="M4 8h16v8H4V8Zm1.5 1.5v5h13v-5H17v2.25h-1.5V9.5h-1.75v3.25h-1.5V9.5H10.5v2.25H9V9.5H7.25v3.25h-1.5V9.5H5.5Z" />
	</svg>
);

const hasUnitFormat = ( formats ) =>
	Array.isArray( formats ) && formats.some( ( format ) => format.type === UNIT_FORMAT );

/**
 * Start/end of the unit value the caret is in (or touching), or null.
 */
function getUnitBounds( value ) {
	const { formats, start } = value;
	let index = start;

	if ( ! hasUnitFormat( formats[ index ] ) ) {
		index = start - 1;
	}
	if ( index < 0 || ! hasUnitFormat( formats[ index ] ) ) {
		return null;
	}

	let from = index;
	let to = index;
	while ( from > 0 && hasUnitFormat( formats[ from - 1 ] ) ) from--;
	while ( to < formats.length - 1 && hasUnitFormat( formats[ to + 1 ] ) ) to++;

	return { start: from, end: to + 1 };
}

function UnitValueEdit( { isActive, activeAttributes, value, onChange, contentRef } ) {
	const [ isOpen, setIsOpen ] = useState( false );
	const [ us, setUs ] = useState( '' );
	const [ metric, setMetric ] = useState( '' );

	const popoverAnchor = useAnchor( {
		editableContentElement: contentRef.current,
		settings: { ...settings, isActive },
	} );

	const open = () => {
		// Editing an existing value: load its pair. Otherwise the selected
		// text becomes the US value.
		setUs( isActive ? activeAttributes.us || '' : getTextContent( slice( value ) ) );
		setMetric( isActive ? activeAttributes.metric || '' : '' );
		setIsOpen( true );
	};

	const apply = () => {
		const usText = us.trim();
		const metricText = metric.trim();
		if ( ! usText || ! metricText ) return;

		const bounds = ( isActive && getUnitBounds( value ) ) || { start: value.start, end: value.end };
		const unit = applyFormat(
			create( { text: usText } ),
			{ type: UNIT_FORMAT, attributes: { us: usText, metric: metricText } },
			0,
			usText.length
		);

		onChange( insert( value, unit, bounds.start, bounds.end ) );
		setIsOpen( false );
	};

	const remove = () => {
		const bounds = getUnitBounds( value );
		if ( bounds ) {
			onChange( removeFormat( value, UNIT_FORMAT, bounds.start, bounds.end ) );
		}
		setIsOpen( false );
	};

	return (
		<>
			<RichTextToolbarButton
				icon={ icon }
				title={ __( 'US / Metric value', 'launchpad' ) }
				onClick={ () => ( isOpen ? setIsOpen( false ) : open() ) }
				isActive={ isActive }
			/>
			{ isOpen && (
				<Popover
					anchor={ popoverAnchor }
					placement="bottom"
					focusOnMount="firstElement"
					onClose={ () => setIsOpen( false ) }
				>
					<form
						className="launchpad-unit-popover"
						style={ { padding: '16px', width: '260px' } }
						onSubmit={ ( event ) => {
							event.preventDefault();
							apply();
						} }
					>
						<TextControl
							label={ __( 'US value', 'launchpad' ) }
							help={ __( 'Include the unit, e.g. 30,865 lbs', 'launchpad' ) }
							value={ us }
							onChange={ setUs }
							__nextHasNoMarginBottom
						/>
						<div style={ { height: '12px' } } />
						<TextControl
							label={ __( 'Metric value', 'launchpad' ) }
							help={ __( 'Include the unit, e.g. 14 t', 'launchpad' ) }
							value={ metric }
							onChange={ setMetric }
							__nextHasNoMarginBottom
						/>
						<div style={ { display: 'flex', gap: '8px', marginTop: '16px' } }>
							<Button variant="primary" type="submit" disabled={ ! us.trim() || ! metric.trim() }>
								{ isActive ? __( 'Update', 'launchpad' ) : __( 'Insert', 'launchpad' ) }
							</Button>
							{ isActive && (
								<Button variant="tertiary" isDestructive onClick={ remove }>
									{ __( 'Remove toggle', 'launchpad' ) }
								</Button>
							) }
						</div>
					</form>
				</Popover>
			) }
		</>
	);
}

const settings = {
	name: UNIT_FORMAT,
	title: __( 'US / Metric value', 'launchpad' ),
	tagName: 'span',
	className: 'unit-value',
	attributes: {
		us: 'data-us',
		metric: 'data-metric',
	},
	edit: UnitValueEdit,
};

registerFormatType( UNIT_FORMAT, settings );
