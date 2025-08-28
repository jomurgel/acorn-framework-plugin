/* eslint-disable no-console */

const fs = require( 'fs' );
const path = require( 'path' );
const { glob } = require( 'glob' );

/**
 * Generate blocks manifest.
 */
function generateBlocksManifest() {
	const srcDir = 'src/blocks';
	const buildDir = 'build';
	const manifestPath = path.join( buildDir, 'blocks-manifest.php' );

	console.log( 'Generating blocks manifest...' );

	// Find all block.json files in src/blocks.
	const blockJsonFiles = glob.sync( `${ srcDir }/*/block.json` );

	if ( blockJsonFiles.length === 0 ) {
		console.error( 'No blocks found in src/blocks' );
		return;
	}

	const manifest = {};

	blockJsonFiles.forEach( ( blockJsonPath ) => {
		try {
			const blockData = JSON.parse(
				fs.readFileSync( blockJsonPath, 'utf8' )
			);
			const blockName = path.basename( path.dirname( blockJsonPath ) );

			manifest[ blockName ] = blockData;
			console.log( `Added block: ${ blockName }` );
		} catch ( error ) {
			console.error( `Error reading ${ blockJsonPath }:`, error.message );
		}
	} );

	// Ensure build directory exists.
	if ( ! fs.existsSync( buildDir ) ) {
		fs.mkdirSync( buildDir, { recursive: true } );
	}

	// Generate PHP manifest file.
	const phpContent = `<?php
// This file is generated. Do not modify it manually.
return ${ phpArrayFormat( manifest ) };
`;

	fs.writeFileSync( manifestPath, phpContent );
	console.log( `Generated manifest: ${ manifestPath }` );
	console.log( `Total blocks: ${ Object.keys( manifest ).length }` );
}

/**
 * Format object as PHP array.
 *
 * @param {Object} obj    The object to format.
 * @param {number} indent The number of spaces to indent.
 * @return {string} The formatted PHP array.
 */
function phpArrayFormat( obj, indent = 0 ) {
	const spaces = '\t'.repeat( indent );
	const entries = [];

	for ( const [ key, value ] of Object.entries( obj ) ) {
		if (
			typeof value === 'object' &&
			value !== null &&
			! Array.isArray( value )
		) {
			entries.push(
				`${ spaces }\t'${ key }' => ${ phpArrayFormat(
					value,
					indent + 1
				) }`
			);
		} else if ( Array.isArray( value ) ) {
			const arrayItems = value
				.map( ( item ) =>
					typeof item === 'string'
						? `'${ item }'`
						: JSON.stringify( item )
				)
				.join( ', ' );
			entries.push( `${ spaces }\t'${ key }' => array(${ arrayItems })` );
		} else if ( typeof value === 'string' ) {
			entries.push(
				`${ spaces }\t'${ key }' => '${ value.replace( /'/g, "\\'" ) }'`
			);
		} else if ( typeof value === 'boolean' ) {
			entries.push(
				`${ spaces }\t'${ key }' => ${ value ? 'true' : 'false' }`
			);
		} else if ( typeof value === 'number' ) {
			entries.push( `${ spaces }\t'${ key }' => ${ value }` );
		} else {
			entries.push( `${ spaces }\t'${ key }' => null` );
		}
	}

	return `array(\n${ entries.join( ',\n' ) }\n${ spaces })`;
}

// Run the generator
generateBlocksManifest();
