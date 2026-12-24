// Builds the blocks in src/blocks plus the standalone file-chip format script,
// which wp-scripts would skip because block.json files exist.
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

const addFormat = ( config ) => ( {
	...config,
	entry: () => ( {
		...( typeof config.entry === 'function' ? config.entry() : config.entry ),
		'formats/file-chip': './src/formats/file-chip/index.js',
	} ),
} );

module.exports = Array.isArray( defaultConfig )
	? [ addFormat( defaultConfig[ 0 ] ), ...defaultConfig.slice( 1 ) ]
	: addFormat( defaultConfig );
