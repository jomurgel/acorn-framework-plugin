/* eslint-disable no-console */

const fs = require( 'fs' );
const path = require( 'path' );
const mustache = require( 'mustache' );
const inquirer = require( 'inquirer' );
const autocomplete = require( 'inquirer-autocomplete-prompt' );
const dashicons = require( './dashicons.json' );

// Register the autocomplete prompt.
inquirer.registerPrompt( 'autocomplete', autocomplete );

/**
 * Create a new Framework block.
 */
async function createFrameworkBlock() {
	console.log( 'Welcome to Framework Block Creator!' );
	console.log( 'Creating blocks following WordPress standards...\n' );

	// Get block name first (required).
	const blockName = process.argv[ 2 ];

	if ( ! blockName ) {
		console.error( 'Usage: npm run create-block <block-name>' );
		console.error( 'Example: npm run create-block hero-banner' );
		process.exit( 1 );
	}

	// Validate block name.
	if ( ! /^[a-z][a-z0-9-]*$/.test( blockName ) ) {
		console.error(
			'Block name must be lowercase with hyphens only (e.g., hero-banner)'
		);
		process.exit( 1 );
	}

	// Generate default title.
	const defaultTitle = blockName
		.split( '-' )
		.map( ( word ) => word.charAt( 0 ).toUpperCase() + word.slice( 1 ) )
		.join( ' ' );

	// Interactive prompts following @wordpress/create-block style.
	const answers = await inquirer.prompt( [
		{
			type: 'input',
			name: 'title',
			message: 'The block title:',
			default: defaultTitle,
			validate: ( input ) =>
				input.trim().length > 0 || 'Title is required',
		},
		{
			type: 'input',
			name: 'description',
			message: 'The block description:',
			default: `Example block scaffolded with Framework Plugin.`,
		},
		{
			type: 'list',
			name: 'category',
			message: 'The block category:',
			choices: [
				{ name: 'text', value: 'text' },
				{ name: 'media', value: 'media' },
				{ name: 'design', value: 'design' },
				{ name: 'widgets', value: 'widgets' },
				{ name: 'theme', value: 'theme' },
				{ name: 'embed', value: 'embed' },
			],
			default: 'widgets',
		},
		{
			type: 'autocomplete',
			name: 'dashicon',
			message: 'The block dashicon (type to search):',
			source( _, input ) {
				input = input || '';
				return new Promise( function ( resolve ) {
					const filtered = dashicons.filter( ( icon ) =>
						icon.toLowerCase().includes( input.toLowerCase() )
					);
					resolve( filtered );
				} );
			},
			default: 'smiley',
		},
		{
			type: 'list',
			name: 'variant',
			message: 'Choose block variant:',
			choices: [
				{
					name: 'dynamic - server-side rendered block (uses render.php)',
					value: 'dynamic',
				},
				{
					name: 'static - client-side rendered block (uses save.js)',
					value: 'static',
				},
			],
			default: 'dynamic',
		},
	] );

	// Convert block-name to different formats.
	const pascalCasedBlockName = blockName
		.split( '-' )
		.map( ( word ) => word.charAt( 0 ).toUpperCase() + word.slice( 1 ) )
		.join( '_' );

	const slug = blockName;

	// Template variables.
	const templateVars = {
		slug,
		title: answers.title,
		description: answers.description,
		category: answers.category,
		dashicon: answers.dashicon,
		variant: answers.variant,
		isDynamic: answers.variant === 'dynamic',
		isStatic: answers.variant === 'static',
		namespace: 'acorn-framework',
		textdomain: 'acorn-framework',
		pascalCasedBlockName,
		phpNamespace: 'AcornFramework\\\\Blocks',
		baseClass: 'Abstract_Block',
		blockClassName: `wp-block-acorn-framework-${ slug }`,
	};

	console.log( `\nCreating ${ answers.variant } block: ${ blockName }` );
	console.log( `Title: ${ answers.title }` );
	console.log( `Description: ${ answers.description }` );
	console.log( `Category: ${ answers.category }` );
	console.log( `Dashicon: ${ answers.dashicon }` );
	console.log( `Variant: ${ answers.variant }` );
	console.log( `Class: ${ pascalCasedBlockName }` );

	// Create block directory.
	const blockDir = path.join( 'src', 'blocks', blockName );
	console.log( `\nCreating directory: ${ blockDir }` );

	if ( ! fs.existsSync( blockDir ) ) {
		fs.mkdirSync( blockDir, { recursive: true } );
	} else {
		console.log( 'Directory already exists' );
	}

	// Process template files.
	const templateDir = path.join( 'block-template', 'files' );
	console.log( `Looking for templates in: ${ templateDir }` );

	if ( ! fs.existsSync( templateDir ) ) {
		console.error( `Template directory not found: ${ templateDir }` );
		console.error(
			'Make sure you have a block-template/files/ directory with your .mustache files'
		);
		process.exit( 1 );
	}

	const templateFiles = fs.readdirSync( templateDir );
	console.log( `Found template files: ${ templateFiles.join( ', ' ) }` );

	if ( templateFiles.length === 0 ) {
		console.error( 'No template files found' );
		process.exit( 1 );
	}

	let processedCount = 0;

	templateFiles.forEach( ( file ) => {
		const templatePath = path.join( templateDir, file );
		console.log( `Processing: ${ file }` );

		// Skip files based on variant.
		if ( answers.variant === 'static' && file === 'render.php.mustache' ) {
			console.log( `Skipping ${ file } (static variant)` );
			return;
		}

		if ( answers.variant === 'dynamic' && file === 'save.js.mustache' ) {
			console.log( `Skipping ${ file } (dynamic variant)` );
			return;
		}

		if ( file.endsWith( '.mustache' ) ) {
			try {
				const templateContent = fs.readFileSync( templatePath, 'utf8' );
				const rendered = mustache.render(
					templateContent,
					templateVars
				);
				const outputFile = file.replace( '.mustache', '' );
				const outputPath = path.join( blockDir, outputFile );

				// Validate JSON if it's a block.json file.
				if ( outputFile === 'block.json' ) {
					try {
						JSON.parse( rendered );
						console.log( `Valid JSON: ${ outputFile }` );
					} catch ( jsonError ) {
						console.error(
							`Invalid JSON in ${ outputFile }:`,
							jsonError.message
						);
						console.error( 'Generated content:', rendered );
						process.exit( 1 );
					}
				}

				fs.writeFileSync( outputPath, rendered );
				console.log( `Created: ${ outputFile }` );
				processedCount++;
			} catch ( error ) {
				console.error( `Error processing ${ file }:`, error.message );
			}
		} else {
			// Copy non-mustache files as-is.
			try {
				const content = fs.readFileSync( templatePath );
				const outputPath = path.join( blockDir, file );
				fs.writeFileSync( outputPath, content );
				console.log( `Copied: ${ file }` );
				processedCount++;
			} catch ( error ) {
				console.error( `Error copying ${ file }:`, error.message );
			}
		}
	} );

	console.log( `\nBlock "${ blockName }" created successfully!` );
	console.log( `Files processed: ${ processedCount }` );
	console.log( `Location: ${ blockDir }` );
	console.log( `Variant: ${ answers.variant }` );
	console.log( '\nNext steps:' );
	console.log( '1. Run: npm run build' );
	console.log( '2. Check your WordPress admin for the new block' );

	if ( answers.variant === 'dynamic' ) {
		console.log(
			'3. Your block uses server-side rendering - edit render.php for output'
		);
	} else {
		console.log(
			'3. Your block uses client-side rendering - edit save.js for output'
		);
	}
}

// Run the interactive creator.
createFrameworkBlock().catch( ( error ) => {
	console.error( 'Error creating block:', error );
	process.exit( 1 );
} );
