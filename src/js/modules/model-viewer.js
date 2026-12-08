/**
 * 3D model viewer for the Media Accordion's shared media.
 *
 * The block saves <figure data-model-src="….glb"> with its image inside. When
 * the figure nears the viewport this loads Google's <model-viewer> (a separate
 * chunk, so pages without a model never download it) and adds the viewer over
 * the image. Until the model has drawn, a "Loading 3D view" indicator stands in
 * for the image, so visitors do not see a still photo swap to the model. The
 * figure sits outside the accordion items, so the model loads once and stays
 * put as items open and close. Without JavaScript, or if the model fails, the
 * image shows.
 */
let library;

// Two crossed orbits with arrowheads: turns in any direction.
const HINT_ICON =
	'<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" focusable="false">' +
	'<ellipse cx="12" cy="12" rx="9.5" ry="3.8"/>' +
	'<ellipse cx="12" cy="12" rx="3.8" ry="9.5"/>' +
	'<path d="M18.2 13.2l2.6 1.4.9-2.9"/>' +
	'<path d="M10.8 5.8l-1.4-2.6 2.9-.9"/>' +
	'</svg>';

function loadLibrary() {
	if ( ! library ) {
		library = import( /* webpackChunkName: "model-viewer" */ '@google/model-viewer' ).then(
			( { ModelViewerElement } ) => {
				// Meshopt-compressed models: the decoder is already in the chunk, but
				// model-viewer only switches it on after loading a script from this
				// location (a CDN in its docs). An empty file of ours keeps it local.
				const empty = new URL( './meshopt-ready.js', import.meta.url ).href;
				ModelViewerElement.meshoptDecoderLocation = empty;

				// No third-party requests. model-viewer's CDN fallbacks are blanked
				// at build time (webpack.local-decoders.js); Draco and KTX2 models
				// decode from copies in build/decoders/. Lottie textures are not
				// used on this site, so that loader points at the empty file.
				// eslint-disable-next-line camelcase, no-undef
				const decoders = new URL( 'decoders/', new URL( __webpack_public_path__, document.baseURI ) ).href;
				ModelViewerElement.dracoDecoderLocation   = decoders + 'draco/';
				ModelViewerElement.ktx2TranscoderLocation = decoders + 'basis/';
				ModelViewerElement.lottieLoaderLocation   = empty;

				// Each new viewer re-reads these from the global of this name and
				// otherwise falls back to its (blanked) defaults, undoing the above.
				window.ModelViewerElement = ModelViewerElement;
			}
		);
	}
	return library;
}

// Image hidden, spinner shown (styles: components/_accordion.scss).
function showLoading( host ) {
	const loading = document.createElement( 'span' );
	loading.className = 'c-model-loading';
	loading.setAttribute( 'role', 'status' );
	loading.innerHTML = '<span class="c-model-loading__spinner" aria-hidden="true"></span><span>Loading 3D view…</span>';
	host.appendChild( loading );
	host.classList.add( 'is-loading' );
}

// Model drawn (loaded = true) or given up on (false: the image comes back).
function endLoading( host, loaded ) {
	const loading = host.querySelector( '.c-model-loading' );
	if ( loading ) {
		loading.remove();
	}
	host.classList.remove( 'is-loading' );
	host.classList.toggle( 'is-loaded', loaded );
}

function mount( host ) {
	const image = host.querySelector( 'img' );

	loadLibrary()
		.then( () => {
			const viewer = document.createElement( 'model-viewer' );
			viewer.setAttribute( 'src', host.dataset.modelSrc );
			viewer.setAttribute( 'alt', ( image && image.alt ) || '3D model. Drag to rotate.' );
			viewer.setAttribute( 'camera-controls', '' );
			viewer.setAttribute( 'disable-zoom', '' ); // the mouse wheel keeps scrolling the page
			viewer.setAttribute( 'touch-action', 'pan-y' ); // so does a vertical swipe
			viewer.setAttribute( 'shadow-intensity', '1' );
			viewer.setAttribute( 'loading', 'eager' );

			if ( ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
				viewer.setAttribute( 'auto-rotate', '' );
			}

			// Our own hint (below) replaces the built-in animated hand and stays on.
			viewer.setAttribute( 'interaction-prompt', 'none' );

			const hint = document.createElement( 'span' );
			hint.className = 'c-model-hint';
			hint.setAttribute( 'aria-hidden', 'true' ); // the viewer's alt text already says it
			hint.innerHTML = HINT_ICON + '<span>Drag to rotate</span>';

			viewer.addEventListener( 'load', () => endLoading( host, true ), { once: true } );
			viewer.addEventListener( 'error', () => { viewer.remove(); hint.remove(); endLoading( host, false ); }, { once: true } );

			host.appendChild( viewer );
			host.appendChild( hint );
		} )
		.catch( () => endLoading( host, false ) ); // the image comes back
}

export function initModelViewers() {
	const hosts = document.querySelectorAll( '[data-model-src]' );
	if ( ! hosts.length ) {
		return;
	}

	hosts.forEach( showLoading );

	if ( ! ( 'IntersectionObserver' in window ) ) {
		hosts.forEach( mount );
		return;
	}

	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					mount( entry.target );
				}
			} );
		},
		{ rootMargin: '600px 0px' }
	);
	hosts.forEach( ( host ) => observer.observe( host ) );
}
