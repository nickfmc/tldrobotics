/**
 * Extends @wordpress/scripts webpack config with theme-specific entry points.
 * Run:  npm run build   (production)
 *       npm run start   (watch / dev)
 */
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

module.exports = {
	...defaultConfig,
	entry: {
		// Front-end bundle: JS + SCSS → build/site.js + build/site.css
		site: path.resolve( __dirname, 'src/site.js' ),
		// Block editor styles → build/editor-styles.css
		'editor-styles': path.resolve( __dirname, 'src/editor-styles.js' ),
		// Block editor customizations (block styles, unregister unused blocks)
		'editor': path.resolve( __dirname, 'src/editor.js' ),
		// Sets <html data-units> before first paint (loaded in <head>; CSP forbids inline)
		'units-head': path.resolve( __dirname, 'src/js/units-head.js' ),
		// Theme blocks
		'search-trigger':  path.resolve( __dirname, 'blocks/search-trigger/index.js' ),
		'eyebrow-heading': path.resolve( __dirname, 'blocks/eyebrow-heading/index.js' ),
		'accordion':       path.resolve( __dirname, 'blocks/accordion/index.js' ),
		'media-accordion': path.resolve( __dirname, 'blocks/media-accordion/index.js' ),
		'testimonials':    path.resolve( __dirname, 'blocks/testimonials/index.js' ),
		'image-card':      path.resolve( __dirname, 'blocks/image-card/index.js' ),
		'logo-carousel':   path.resolve( __dirname, 'blocks/logo-carousel/index.js' ),
	},
};
