/**
 * Front-end behaviour for the Accordion and Media Accordion blocks.
 * Both save native <details>, which already open and close on their own;
 * this only adds the "one open at a time" rules.
 *
 * - Accordion with data-exclusive: items share a `name`, so the browser
 *   closes the others when one opens.
 * - Media Accordion: always exactly one item open (its image fills the
 *   right column), so clicking the open item's title does not close it.
 */
let groupId = 0;

function shareName( items ) {
	const name = `launchpad-accordion-${ ++groupId }`;
	items.forEach( ( item ) => item.setAttribute( 'name', name ) );
}

export function initAccordions() {
	document.querySelectorAll( '.c-accordion[data-exclusive]' ).forEach( ( accordion ) => {
		shareName( accordion.querySelectorAll( ':scope > .c-accordion__item' ) );
	} );

	document.querySelectorAll( '.c-media-accordion' ).forEach( ( accordion ) => {
		const items = [ ...accordion.querySelectorAll( '.c-media-accordion__item' ) ];
		if ( ! items.length ) {
			return;
		}

		shareName( items );

		// Open the first item when none is set to open on load.
		if ( ! items.some( ( item ) => item.open ) ) {
			items[ 0 ].open = true;
		}

		items.forEach( ( item ) => {
			item.querySelector( 'summary' ).addEventListener( 'click', ( e ) => {
				if ( item.open ) {
					e.preventDefault(); // keep one item (and its image) showing
				}
			} );
		} );
	} );
}
