/**
 * Image Card flip (blocks/image-card, .c-image-card.has-reveal).
 *
 * Hover and keyboard focus turn the card in CSS. On touch screens, where there
 * is no hover, a tap turns it (and a tap on its button follows the link).
 */
export function initImageCards() {
	const cards = document.querySelectorAll( '.c-image-card.has-reveal' );
	if ( ! cards.length ) return;

	const noHover = window.matchMedia( '(hover: none)' );

	cards.forEach( ( card ) => {
		card.addEventListener( 'click', ( e ) => {
			if ( ! noHover.matches || e.target.closest( 'a' ) ) return;
			card.classList.toggle( 'is-flipped' );
		} );
	} );
}
