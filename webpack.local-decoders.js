/**
 * Webpack loader for @google/model-viewer's loading.js.
 *
 * model-viewer hard-codes Google and jsDelivr CDN URLs as the fallback homes of
 * its Draco, KTX2 and Lottie loaders. This site may not contact third parties,
 * so the fallbacks are blanked at build time and src/js/modules/model-viewer.js
 * points all three at copies in build/decoders/.
 *
 * The build fails if a URL is not found, so a model-viewer update that moves
 * or renames them cannot quietly bring the CDNs back.
 */
const CDN_DEFAULTS = [
	/(DEFAULT_DRACO_DECODER_LOCATION\s*=\s*)'https?:\/\/[^']+'/,
	/(DEFAULT_KTX2_TRANSCODER_LOCATION\s*=\s*)'https?:\/\/[^']+'/,
	/(DEFAULT_LOTTIE_LOADER_LOCATION\s*=\s*)'https?:\/\/[^']+'/,
];

module.exports = function ( source ) {
	return CDN_DEFAULTS.reduce( ( code, pattern ) => {
		if ( ! pattern.test( code ) ) {
			throw new Error( `webpack.local-decoders.js: CDN default not found (${ pattern }). Check @google/model-viewer/lib/features/loading.js.` );
		}
		return code.replace( pattern, "$1''" );
	}, source );
};
