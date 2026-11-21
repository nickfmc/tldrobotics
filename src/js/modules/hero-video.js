/**
 * Hero background video: do not autoplay for visitors who ask for reduced
 * motion; the poster image stays in place instead.
 */
export function initHeroVideo() {
	if ( ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	document.querySelectorAll( '.js-hero-video' ).forEach( ( video ) => {
		video.removeAttribute( 'autoplay' );
		video.pause();
	} );
}
