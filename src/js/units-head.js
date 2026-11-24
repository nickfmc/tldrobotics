/**
 * Runs in <head>, before first paint. Marks <html> for visitors who chose
 * Metric so the CSS can hold unit values back until unit-toggle.js swaps them
 * (no flash of US values). Keep this tiny: it is render-blocking.
 */
try {
	if ( window.localStorage.getItem( 'launchpad_units' ) === 'metric' ) {
		document.documentElement.setAttribute( 'data-units', 'metric' );
	}
} catch ( e ) {
	// Storage blocked: stay on the US default.
}
