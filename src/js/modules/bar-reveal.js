/**
 * Bar reveal: items with a vertical bar on their left edge (homepage stats,
 * About value tags) slide and fade in from behind the bar when scrolled into
 * view, one after another. Styles: src/scss/components/_bar-reveal.scss.
 *
 * The hidden starting state is only applied here, so the content shows as
 * normal without JavaScript, and for visitors who ask for reduced motion.
 */
const SELECTOR = '.pat-home-stat, .pat-about-value__tags > li';
const STAGGER = 120; // ms between neighbours
const LOAD_DELAY = 500; // ms after the page has loaded before anything animates

export function initBarReveal() {
	const items = document.querySelectorAll( SELECTOR );
	if ( ! items.length || ! ( 'IntersectionObserver' in window ) ) return;

	const reduced =
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		document.body.classList.contains( 'a11y-reduced-motion' );
	if ( reduced ) return;

	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( ! entry.isIntersecting ) return;
				entry.target.classList.add( 'is-inview' );
				observer.unobserve( entry.target );
			} );
		},
		{ rootMargin: '0px 0px -10% 0px', threshold: 0.2 }
	);

	items.forEach( ( item ) => {
		// A list item's text has no element of its own to move: give it one.
		if ( item.tagName === 'LI' && ! item.querySelector( ':scope > .c-bar-reveal__inner' ) ) {
			const inner = document.createElement( 'span' );
			inner.className = 'c-bar-reveal__inner';
			inner.append( ...item.childNodes );
			item.append( inner );
		}

		const index = Array.prototype.indexOf.call( item.parentElement.children, item );
		item.style.setProperty( '--bar-reveal-delay', `${ index * STAGGER }ms` );
		item.classList.add( 'c-bar-reveal' );
	} );

	// Items already on screen when the page opens would otherwise animate
	// while the page is still loading, unseen. Start watching once the page
	// has loaded, plus a short pause.
	const start = () => {
		window.setTimeout( () => {
			items.forEach( ( item ) => observer.observe( item ) );
		}, LOAD_DELAY );
	};

	if ( document.readyState === 'complete' ) {
		start();
	} else {
		window.addEventListener( 'load', start, { once: true } );
	}
}
