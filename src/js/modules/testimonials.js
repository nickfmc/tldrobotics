/**
 * Testimonial slider: shows one .c-testimonial at a time, prev/next wrap around.
 */
export function initTestimonials() {
	document.querySelectorAll( '.js-testimonials' ).forEach( ( slider ) => {
		const slides = [ ...slider.querySelectorAll( '.c-testimonial' ) ];
		if ( slides.length < 2 ) {
			return;
		}

		let current = 0;
		const show = ( index ) => {
			current = ( index + slides.length ) % slides.length;
			slides.forEach( ( slide, i ) => {
				slide.hidden = i !== current;
			} );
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
