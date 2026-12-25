// Packs the store into playground/uthan-demo.zip, a single file WordPress Playground can open.
import { readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { zipSync } from 'fflate';

const root = join( import.meta.dirname, '..' );

// Lists a folder's files as { 'prefix/path': bytes }, leaving out any folder named in skip.
const collect = ( dir, prefix = '', skip = [] ) =>
	Object.assign(
		{},
		...readdirSync( dir, { withFileTypes: true } )
			.filter( ( entry ) => ! skip.includes( entry.name ) )
			.map( ( entry ) =>
				entry.isDirectory()
					? collect( join( dir, entry.name ), `${ prefix }${ entry.name }/`, skip )
					: { [ prefix + entry.name ]: readFileSync( join( dir, entry.name ) ) }
			)
	);

const bundle = zipSync( {
	'blueprint.json': readFileSync( join( root, 'playground/blueprint.json' ) ),
	'store.zip': zipSync( {
		...collect( join( root, 'themes/uthan-child' ), 'themes/uthan-child/' ),
		...collect( join( root, 'plugins/uthan-configurator' ), 'plugins/uthan-configurator/', [ 'tests' ] ),
		...collect( join( root, 'scripts/images' ), 'uthan-scripts/images/' ),
		'uthan-scripts/seed.php': readFileSync( join( root, 'scripts/seed.php' ) ),
		'uthan-scripts/setup-demo.php': readFileSync( join( root, 'playground/setup-demo.php' ) ),
	} ),
} );

writeFileSync( join( root, 'playground/uthan-demo.zip' ), bundle );
console.log( `playground/uthan-demo.zip is ready (${ Math.round( bundle.length / 1024 ) } KB).` );
