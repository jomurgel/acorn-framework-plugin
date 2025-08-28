/* eslint-disable no-console */

const fs = require( 'fs' );
const { glob } = require( 'glob' );
const inquirer = require( 'inquirer' );
async function renameFramework() {
	console.log( 'Framework Plugin Renamer' );
	console.log(
		'This will replace all "framework" references with your custom name.\n'
	);

	// Get the new name
	const answers = await inquirer.prompt( [
		{
			type: 'input',
			name: 'newName',
			message: 'Enter your new plugin name (lowercase, hyphens allowed):',
			validate: ( input ) => {
				if ( ! input.trim() ) {
					return 'Plugin name is required';
				}
				if ( ! /^[a-z][a-z0-9-]*$/.test( input.trim() ) ) {
					return 'Plugin name must be lowercase with hyphens only (e.g., my-awesome-plugin)';
				}
				return true;
			},
		},
		{
			type: 'input',
			name: 'displayName',
			message: 'Enter the display name for your plugin:',
			default: ( ans ) => {
				return ans.newName
					.split( '-' )
					.map(
						( word ) =>
							word.charAt( 0 ).toUpperCase() + word.slice( 1 )
					)
					.join( ' ' );
			},
		},
		{
			type: 'confirm',
			name: 'confirm',
			message: ( ans ) =>
				`This will rename "Framework" to "${ ans.displayName }" throughout your codebase. Continue?`,
			default: false,
		},
	] );

	if ( ! answers.confirm ) {
		console.log( 'Operation cancelled' );
		process.exit( 0 );
	}

	const newName = answers.newName.trim();
	const displayName = answers.displayName.trim();

	// Generate all the naming variations
	const replacements = generateReplacements( newName, displayName );

	console.log( '\nReplacement mapping:' );
	Object.entries( replacements ).forEach( ( [ from, to ] ) => {
		console.log( `  ${ from } → ${ to }` );
	} );

	console.log( '\nFinding files to update...' );

	// Find all files to process (excluding ignored directories)
	const filesToProcess = await findFilesToProcess();

	console.log( `Found ${ filesToProcess.length } files to process` );

	// Process each file
	let processedCount = 0;
	let modifiedCount = 0;

	for ( const filePath of filesToProcess ) {
		try {
			const originalContent = fs.readFileSync( filePath, 'utf8' );
			const newContent = applyReplacements(
				originalContent,
				replacements
			);

			if ( originalContent !== newContent ) {
				fs.writeFileSync( filePath, newContent );
				console.log( `Modified: ${ filePath }` );
				modifiedCount++;
			}

			processedCount++;
		} catch ( error ) {
			console.error(
				`❌ Error processing ${ filePath }:`,
				error.message
			);
		}
	}

	console.log( '\nRenaming complete!' );
	console.log( `Processed: ${ processedCount } files` );
	console.log( `Modified: ${ modifiedCount } files` );
	console.log( `Your plugin is now "${ displayName }"` );

	console.log( '\nNext steps:' );
	console.log( '1. Update your README.md file' );
	console.log( '2. Update any documentation' );
	console.log( '3. Test your plugin thoroughly' );
	console.log( '4. Consider updating the plugin description and metadata' );
}

function generateReplacements( newName, displayName ) {
	// Convert names to different formats
	const kebabCase = newName; // my-awesome-plugin
	const snakeCase = newName.replace( /-/g, '_' ); // my_awesome_plugin
	const pascalCase = newName
		.split( '-' )
		.map( ( word ) => word.charAt( 0 ).toUpperCase() + word.slice( 1 ) )
		.join( '' ); // MyAwesomePlugin
	const constantCase = newName.replace( /-/g, '_' ).toUpperCase(); // MY_AWESOME_PLUGIN
	const camelCase = newName
		.split( '-' )
		.map( ( word, index ) =>
			index === 0
				? word
				: word.charAt( 0 ).toUpperCase() + word.slice( 1 )
		)
		.join( '' ); // myAwesomePlugin

	return {
		// Plugin names and identifiers
		'acorn-framework': kebabCase,
		acorn_framework_plugin: snakeCase,
		AcornFramework: pascalCase,
		AcornFramework: camelCase,
		ACORN_FRAMEWORK_PLUGIN: constantCase,

		// Constants and variables
		ACORN_FRAMEWORK_VERSION: `${ constantCase }_VERSION`,
		ACORN_FRAMEWORK_PLUGIN_FILE: `${ constantCase }_PLUGIN_FILE`,
		ACORN_FRAMEWORK_PLUGIN_PATH: `${ constantCase }_PLUGIN_PATH`,
		ACORN_FRAMEWORK_PLUGIN_URL: `${ constantCase }_PLUGIN_URL`,
		ACORN_FRAMEWORK_PLUGIN_BASENAME: `${ constantCase }_PLUGIN_BASENAME`,

		// Text and display names
		'Acorn Framework Plugin': displayName,
		'Acorn Framework Block Plugin': `${ displayName } Block Plugin`,
		'Acorn Framework Block Creator': `${ displayName } Block Creator`,
		'Acorn Framework Plugin Renamer': `${ displayName } Plugin Renamer`,
		'Acorn Framework Block Manager': `${ displayName } Block Manager`,

		// Generic framework references (be careful with these)
		acorn_framework_version: `${ snakeCase }_version`,
		'acorn-framework-block': `${ kebabCase }-block`,
		acorn_frameworkBlocks: `${ camelCase }Blocks`,
		'acorn-framework/v1': `${ kebabCase }/v1`,

		// Namespace and package references
		"'acorn-framework'": `'${ kebabCase }'`,
		'"acorn-framework"': `"${ kebabCase }"`,
		'acorn-framework-test': `${ kebabCase }-test`,

		// Comments and documentation
		// eslint-disable-next-line no-dupe-keys
		'Acorn Framework Plugin': displayName,
		'acorn framework plugin': displayName.toLowerCase(),
		'ACORN FRAMEWORK PLUGIN': displayName.toUpperCase(),
	};
}

async function findFilesToProcess() {
	// Define patterns for files to include
	const includePatterns = [
		'*.php',
		'*.js',
		'*.json',
		'*.md',
		'*.txt',
		'**/*.php',
		'**/*.js',
		'**/*.json',
		'**/*.md',
		'**/*.txt',
		'classes/**/*',
		'scripts/**/*',
		'block-template/**/*',
	];

	// Define directories to exclude
	const excludePatterns = [
		'node_modules/**',
		'vendor/**',
		'build/**',
		'src/blocks/**',
		'.git/**',
		'languages/**',
		'*.min.js',
		'*.min.css',
	];

	const files = [];

	for ( const pattern of includePatterns ) {
		try {
			const matchedFiles = glob.sync( pattern, {
				ignore: excludePatterns,
				nodir: true,
			} );
			files.push( ...matchedFiles );
		} catch ( error ) {
			console.warn(
				`Warning: Error processing pattern ${ pattern }:`,
				error.message
			);
		}
	}

	// Remove duplicates and return
	return [ ...new Set( files ) ];
}

function applyReplacements( content, replacements ) {
	let newContent = content;

	// Sort replacements by length (longest first) to avoid partial replacements
	const sortedReplacements = Object.entries( replacements ).sort(
		( a, b ) => b[ 0 ].length - a[ 0 ].length
	);

	for ( const [ from, to ] of sortedReplacements ) {
		// Use global regex replacement
		const regex = new RegExp( escapeRegExp( from ), 'g' );
		newContent = newContent.replace( regex, to );
	}

	return newContent;
}

function escapeRegExp( string ) {
	return string.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
}

// Add a dry-run option for testing
async function dryRunRename() {
	console.log( 'Dry Run Mode - No files will be modified\n' );

	const answers = await inquirer.prompt( [
		{
			type: 'input',
			name: 'newName',
			message: 'Enter your new plugin name (for preview):',
			default: 'my-awesome-plugin',
		},
	] );

	const newName = answers.newName.trim();
	const displayName = newName
		.split( '-' )
		.map( ( word ) => word.charAt( 0 ).toUpperCase() + word.slice( 1 ) )
		.join( ' ' );

	const replacements = generateReplacements( newName, displayName );

	console.log( '\nReplacement mapping (preview):' );
	Object.entries( replacements ).forEach( ( [ from, to ] ) => {
		console.log( `  ${ from } → ${ to }` );
	} );

	console.log( '\nFiles that would be processed:' );
	const files = await findFilesToProcess();
	files.slice( 0, 10 ).forEach( ( file ) => console.log( `  ${ file }` ) );
	if ( files.length > 10 ) {
		console.log( `  ... and ${ files.length - 10 } more files` );
	}

	console.log( `\nTotal files: ${ files.length }` );
	console.log(
		'\nTo perform the actual rename, run: npm run rename-framework'
	);
}

// Main execution
const isDryRun = process.argv.includes( '--dry-run' );

if ( isDryRun ) {
	dryRunRename().catch( ( error ) => {
		console.error( 'Error in dry run:', error );
		process.exit( 1 );
	} );
} else {
	renameFramework().catch( ( error ) => {
		console.error( 'Error renaming framework:', error );
		process.exit( 1 );
	} );
}
