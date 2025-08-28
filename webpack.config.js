// webpack.config.js
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const ManifestGeneratorPlugin = require( './scripts/webpack-manifest-plugin' );
const RemoveEmptyScriptsPlugin = require( 'webpack-remove-empty-scripts' );
const path = require( 'path' );
const glob = require( 'glob' );

// Function to get asset entries
function getAssetEntries() {
	const entries = {};

	// SCSS files - output to css directory
	const scssFiles = glob.sync( './assets/scss/*.scss' );
	scssFiles.forEach( ( file ) => {
		const filename = path.basename( file, '.scss' );
		entries[ `css/${ filename }` ] = './' + file;
	} );

	// JS files - output to js directory
	const jsFiles = glob.sync( './assets/js/*.js' );
	jsFiles.forEach( ( file ) => {
		const filename = path.basename( file, '.js' );
		entries[ `js/${ filename }` ] = './' + file;
	} );

	return entries;
}

// Custom assets config
const customAssetsConfig = {
	...defaultConfig,
	name: 'custom-assets',
	entry: getAssetEntries(),
	plugins: [
		new RemoveEmptyScriptsPlugin(),
		...defaultConfig.plugins.filter(
			( plugin ) =>
				// Remove any manifest plugins from default config to avoid conflicts
				plugin.constructor.name !== 'WebpackManifestPlugin'
		),
		new ManifestGeneratorPlugin(),
	],
};

// Export both configurations
module.exports = [
	// First: Default WordPress blocks config
	{
		...defaultConfig,
		name: 'wordpress-blocks',
	},
	// Second: Custom assets config
	customAssetsConfig,
];
