/**
 * Testimonial slider: shows one .c-testimonial at a time, prev/next wrap around.
 *
 * A quote can carry its own image (data-image-src / -srcset / -alt, from the
 * Testimonial block's "Quote image"). When it does, the image beside the
 * slider (the <img> inside the nearest "…testimonials__media" element)
 * changes with the quote, with a short fade.
 */
export function initTestimonials() {
	document.querySelectorAll( '.js-testimonials' ).forEach( ( slider ) => {
		const slides = [ ...slider.querySelectorAll( '.c-testimonial' ) ];
		if ( slides.length < 2 ) {
			return;
		}

		// The image that belongs to this slider: nearest ancestor that holds one.
		let media = null;
		for ( let el = slider.parentElement; el && ! media; el = el.parentElement ) {
			media = el.querySelector( '[class*="testimonials__media"] img' );
		}
		// What the page shipped with, for quotes that have no image of their own.
		const fallback = media && {
			src: media.getAttribute( 'src' ) || '',
			srcset: media.getAttribute( 'srcset' ) || '',
			alt: media.getAttribute( 'alt' ) || '',
		};

		let swapTimer = 0;
		const showImage = ( slide ) => {
			if ( ! media ) {
				return;
			}
			const next = slide.dataset.imageSrc
				? { src: slide.dataset.imageSrc, srcset: slide.dataset.imageSrcset || '', alt: slide.dataset.imageAlt || '' }
				: fallback;
			if ( ! next.src || next.src === media.getAttribute( 'src' ) ) {
				return;
			}

			const apply = () => {
				if ( next.srcset ) {
					media.setAttribute( 'srcset', next.srcset );
				} else {
					media.removeAttribute( 'srcset' );
				}
				media.setAttribute( 'src', next.src );
				media.setAttribute( 'alt', next.alt );
				media.style.opacity = '';
			};

			// Load it first so the fade never lands on a half-drawn image.
			const loader = new Image();
			if ( next.srcset ) {
				loader.sizes = media.sizes;
				loader.srcset = next.srcset;
			}
			loader.src = next.src;

			window.clearTimeout( swapTimer );
			media.style.transition = 'opacity 200ms ease';
			media.style.opacity = '0';
			swapTimer = window.setTimeout( () => {
				if ( loader.complete ) {
					apply();
				} else {
					loader.onload = loader.onerror = apply;
				}
			}, 200 );
		};

		let current = 0;
		const show = ( index ) => {
			current = ( index + slides.length ) % slides.length;
			slides.forEach( ( slide, i ) => {
				slide.hidden = i !== current;
			} );
			showImage( slides[ current ] );
		};

		slider
			.querySelector( '.js-testimonials-prev' )
			?.addEventListener( 'click', () => show( current - 1 ) );
		slider
			.querySelector( '.js-testimonials-next' )
			?.addEventListener( 'click', () => show( current + 1 ) );

		show( 0 );
	} );
}
