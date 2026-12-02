/**
 * Play button over the product video (.pat-product-video__player).
 *
 * Browsers differ on a video that has not started: Firefox draws a large play
 * button in the middle, Chrome and Safari only the small one in the control
 * bar. This puts our own button over the poster in every browser. Until the
 * video starts the native controls are taken off (so Firefox does not draw a
 * second button); pressing ours plays the video and hands over to the native
 * controls. Without JavaScript the video keeps its native controls.
 */
export function initVideoPlay() {
	document.querySelectorAll( '.pat-product-video__player video[controls]' ).forEach( ( video ) => {
		if ( video.autoplay || ! video.paused ) {
			return;
		}

		const figure = video.closest( '.pat-product-video__player' );
		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'c-video-play';
		button.setAttribute( 'aria-label', 'Play video' );

		const start = () => {
			button.remove();
			figure.classList.remove( 'has-play-button' );
			video.controls = true;
		};

		button.addEventListener( 'click', () => {
			start();
			video.focus();
			const playing = video.play();
			if ( playing && playing.catch ) {
				playing.catch( () => {} ); // native controls are back either way
			}
		} );
		video.addEventListener( 'play', start, { once: true } );

		video.controls = false;
		figure.classList.add( 'has-play-button' );
		figure.appendChild( button );
	} );
}
