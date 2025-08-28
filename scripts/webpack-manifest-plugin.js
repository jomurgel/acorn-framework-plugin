// webpack-manifest-plugin.js
const { exec } = require( 'child_process' );

class ManifestGeneratorPlugin {
	apply( compiler ) {
		compiler.hooks.afterEmit.tap( 'ManifestGeneratorPlugin', () => {
			exec(
				'node ./scripts/generate-manifest.js',
				( error, stdout, stderr ) => {
					if ( error ) {
						console.error(
							`Manifest generation error: ${ error }`
						);
						return;
					}
					console.log( '✓ Manifest generated successfully' );
				}
			);
		} );
	}
}

module.exports = ManifestGeneratorPlugin;
