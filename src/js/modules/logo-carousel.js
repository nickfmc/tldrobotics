/**
 * Logo Carousel block (blocks/logo-carousel): endless sideways loop.
 *
 * render.php outputs the logos once, in one "set". This copies the set until
 * the row is wider than the carousel plus one set, then a CSS animation moves
 * the row left by exactly one set and repeats, so the loop has no seam.
 * Styles: src/scss/components/_logo-carousel.scss.
 *
 * Not started for visitors who ask for reduced motion: the row then stays
 * still and can be scrolled by hand.
 */
export function initLogoCarousels() {
	const carousels = document.querySelectorAll( '.c-logo-carousel' );
	if ( ! carousels.length ) return;

	const reduced =
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		document.body.classList.contains( 'a11y-reduced-motion' );
	if ( reduced ) return;

	carousels.forEach( ( carousel ) => {
		const track = carousel.querySelector( '.c-logo-carousel__track' );
		const set = track && track.querySelector( '.c-logo-carousel__set' );
		if ( ! set || ! set.children.length ) return;

		const speed = Number( carousel.dataset.speed ) || 40;

		const layout = () => {
			const setWidth = set.getBoundingClientRect().width;
			if ( ! setWidth ) return;

			const gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
			const shift = setWidth + gap;
			const needed = Math.ceil( carousel.clientWidth / shift ) + 1;

			const copies = track.querySelectorAll( '.c-logo-carousel__set[aria-hidden]' );
			for ( let i = copies.length; i < needed; i++ ) {
				const copy = set.cloneNode( true );
				copy.setAttribute( 'aria-hidden', 'true' );
				copy.querySelectorAll( 'a' ).forEach( ( a ) => a.setAttribute( 'tabindex', '-1' ) );
				copy.querySelectorAll( 'img' ).forEach( ( img ) => {
					img.setAttribute( 'alt', '' );
					img.removeAttribute( 'loading' );
				} );
				track.append( copy );
			}

			carousel.style.setProperty( '--logo-carousel-shift', `${ shift }px` );
			carousel.style.setProperty( '--logo-carousel-duration', `${ shift / speed }s` );
			carousel.classList.add( 'is-ready' );
		};

		layout();

		// Logo widths are only known once the images have loaded; the row also
		// changes size with the window.
		if ( 'ResizeObserver' in window ) {
			const observer = new ResizeObserver( layout );
			observer.observe( set );
			observer.observe( carousel );
		} else {
			window.addEventListener( 'load', layout );
			window.addEventListener( 'resize', layout );
		}
	} );
}
