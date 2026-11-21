/**
 * Team flip cards (About page, .pat-about-member).
 *
 * Hover and keyboard focus turn the card in CSS. This adds:
 *  - tap to turn on touch screens, where there is no hover;
 *  - keyboard access to a bio that is long enough to scroll.
 */
export function initTeamCards() {
	const cards = document.querySelectorAll( '.pat-about-member' );
	if ( ! cards.length ) return;

	const noHover = window.matchMedia( '(hover: none)' );

	cards.forEach( ( card ) => {
		if ( ! card.querySelector( '.pat-about-member__back' ) ) return;

		card.addEventListener( 'click', ( e ) => {
			if ( ! noHover.matches || e.target.closest( 'a' ) ) return;
			card.classList.toggle( 'is-flipped' );
		} );
	} );

	// A scrolling bio must be reachable by keyboard.
	const markScrollable = () => {
		document.querySelectorAll( '.pat-about-member__bio' ).forEach( ( bio ) => {
			if ( bio.scrollHeight > bio.clientHeight + 1 ) {
				bio.setAttribute( 'tabindex', '0' );
			} else {
				bio.removeAttribute( 'tabindex' );
			}
		} );
	};

	markScrollable();
	window.addEventListener( 'resize', markScrollable );
}
