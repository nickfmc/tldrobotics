/**
 * US / Metric unit toggle.
 *
 * Every value on the site is a span carrying both versions:
 *   <span class="unit-value" data-us="30,865 lbs" data-metric="14 t">30,865 lbs</span>
 * The toggle (template-part/navigation/unit-toggle.php, rendered in the header
 * and the mobile menu) swaps the text and remembers the choice.
 *
 * Other scripts can react to a change:
 *   document.addEventListener( 'launchpad:unitschange', ( e ) => e.detail.units );
 */

const STORAGE_KEY = 'launchpad_units';
const SYSTEMS = [ 'us', 'metric' ];

function readPreference() {
	try {
		const stored = window.localStorage.getItem( STORAGE_KEY );
		return SYSTEMS.includes( stored ) ? stored : 'us';
	} catch ( e ) {
		return 'us';
	}
}

function savePreference( units ) {
	try {
		window.localStorage.setItem( STORAGE_KEY, units );
	} catch ( e ) {
		// Storage blocked: the choice lasts for this page only.
	}
}

function applyUnits( units ) {
	document.documentElement.setAttribute( 'data-units', units );

	document.querySelectorAll( '.unit-value' ).forEach( ( el ) => {
		const text = el.getAttribute( `data-${ units }` );
		if ( text ) {
			el.textContent = text;
		}
		el.classList.add( 'is-ready' );
	} );

	document.querySelectorAll( '.c-unit-toggle [data-unit]' ).forEach( ( button ) => {
		const on = button.dataset.unit === units;
		button.setAttribute( 'aria-pressed', String( on ) );

		// Screen readers get the same sentence the tooltip shows.
		const tip = on ? button.dataset.tipOn : button.dataset.tip;
		if ( tip ) {
			button.setAttribute( 'aria-description', tip );
		}
	} );
}

export function initUnitToggle() {
	applyUnits( readPreference() );

	document.querySelectorAll( '.c-unit-toggle [data-unit]' ).forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			const units = button.dataset.unit;
			if ( ! SYSTEMS.includes( units ) ) return;

			savePreference( units );
			applyUnits( units );
			document.dispatchEvent( new CustomEvent( 'launchpad:unitschange', { detail: { units } } ) );
		} );
	} );
}
