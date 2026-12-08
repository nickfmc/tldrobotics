/**
 * Extends @wordpress/scripts webpack config with theme-specific entry points.
 * Run:  npm run build   (production)
 *       npm run start   (watch / dev)
 */
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );
const CopyWebpackPlugin = require( 'copy-webpack-plugin' );

const threeLibs = path.resolve( __dirname, 'node_modules/three/examples/jsm/libs' );

module.exports = {
	...defaultConfig,
	module: {
		...defaultConfig.module,
		rules: [
			...defaultConfig.module.rules,
			// No third-party CDNs: blank model-viewer's built-in CDN fallbacks.
			{
				test: /@google[\\/]model-viewer[\\/]lib[\\/]features[\\/]loading\.js$/,
				enforce: 'pre',
				loader: path.resolve( __dirname, 'webpack.local-decoders.js' ),
			},
		],
	},
	plugins: [
		...defaultConfig.plugins,
		// …and ship the 3D decoders with the theme (src/js/modules/model-viewer.js).
		new CopyWebpackPlugin( {
			patterns: [
				{ from: 'draco_{decoder.js,decoder.wasm,wasm_wrapper.js}', context: path.join( threeLibs, 'draco' ), to: 'decoders/draco/[name][ext]' },
				{ from: 'basis_transcoder.{js,wasm}', context: path.join( threeLibs, 'basis' ), to: 'decoders/basis/[name][ext]' },
			],
		} ),
	],
	entry: {
		// Front-end bundle: JS + SCSS → build/site.js + build/site.css
		site: path.resolve( __dirname, 'src/site.js' ),
		// Block editor styles → build/editor-styles.css
		'editor-styles': path.resolve( __dirname, 'src/editor-styles.js' ),
		// Block editor customizations (block styles, unregister unused blocks)
		'editor': path.resolve( __dirname, 'src/editor.js' ),
		// Sets <html data-units> before first paint (loaded in <head>; CSP forbids inline)
		'units-head': path.resolve( __dirname, 'src/js/units-head.js' ),
		// Starts Google Tag Manager / Google tag from Settings → Tracking (inc/tracking.php)
		'tracking-head': path.resolve( __dirname, 'src/js/tracking-head.js' ),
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
