/**
 * Homepage application panels (.pat-home-application): scroll reveal.
 *
 * The reveal itself is CSS (position: sticky, _home.scss): the first panel pins
 * and the second slides up over it. For the second to cover the first exactly,
 * both must be the same height, so this measures the taller one and hands it
 * to the styles as --application-height. Without the script the panels still
 * pin; one just shows a sliver of the other.
 */
export function initApplicationPanels() {
	const section = document.querySelector( '.pat-home-applications' );
	const panels = section ? [ ...section.querySelectorAll( '.pat-home-application' ) ] : [];
	if ( panels.length < 2 ) return;

	const measure = () => {
		// Natural heights: clear the shared height first.
		section.style.removeProperty( '--application-height' );
		const tallest = Math.max( ...panels.map( ( panel ) => panel.offsetHeight ) );
		section.style.setProperty( '--application-height', `${ tallest }px` );
	};

	measure();
	window.addEventListener( 'resize', measure );
	window.addEventListener( 'load', measure );
	if ( document.fonts && document.fonts.ready ) document.fonts.ready.then( measure );
}
