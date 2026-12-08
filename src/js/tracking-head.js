/**
 * Starts Google Tag Manager (GTM-XXXXXXX) or a Google tag (G-XXXXXXXXXX).
 *
 * Google's own snippet is an inline script, which the site's CSP blocks, so
 * this file does the same job from the theme. The ID comes from the
 * data-tracking-id attribute on this file's <script> tag (inc/tracking.php),
 * set under Settings → Tracking.
 */
// With Complianz this file is added to the page on consent; the fallback covers
// a consent tool that starts it some other way.
const tag = document.currentScript || document.querySelector( 'script[data-tracking-id]' );
const id = tag ? tag.getAttribute( 'data-tracking-id' ) : '';

if ( id ) {
	window.dataLayer = window.dataLayer || [];

	const loader = document.createElement( 'script' );
	loader.async = true;

	if ( 0 === id.indexOf( 'GTM-' ) ) {
		window.dataLayer.push( { 'gtm.start': new Date().getTime(), event: 'gtm.js' } );
		loader.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent( id );
	} else {
		// gtag() must push the arguments object itself, not an array copy.
		window.gtag = function () {
			window.dataLayer.push( arguments );
		};
		window.gtag( 'js', new Date() );
		window.gtag( 'config', id );
		loader.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent( id );
	}

	tag.parentNode.insertBefore( loader, tag );
}
