#!/usr/bin/env node
/**
 * Copia de los datos del aplicativo en el sitio de destino, antes de desplegar.
 *
 *   npm run backup [-- --env-file .env]
 *
 * Pide `GET /evt/v1/backup` con la sesión de `npm run snippets` y lo guarda en
 * `.local/backups/datos-AAAAMMDD-HHMM.json`, que no se versiona: lleva las
 * inscripciones con sus datos personales. El código se copia aparte, con el
 * `pull` del snippet.
 */
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { parseArgs, parseEnv } from 'node:util';

export const ROUTE = '/evt/v1/backup';

/**
 * File name for a backup taken at a given local time.
 *
 * @param {Date} now When.
 * @return {string}
 */
export function fileName( now ) {
	const p = ( n ) => String( n ).padStart( 2, '0' );
	return `datos-${ now.getFullYear() }${ p( now.getMonth() + 1 ) }${ p( now.getDate() ) }-${ p( now.getHours() ) }${ p( now.getMinutes() ) }.json`;
}

/**
 * Take the backup.
 *
 * @param {string[]} argv Arguments.
 * @param {{env?: Record<string, string|undefined>, client?: {rest: Function}, write?: (s: string) => void, dir?: string, now?: Date}} deps Injected for tests.
 * @return {Promise<number>} Exit code.
 */
export async function run( argv, deps = {} ) {
	const write = deps.write ?? ( ( s ) => process.stdout.write( s ) );
	const { values } = parseArgs( {
		args: argv,
		strict: true,
		options: { 'env-file': { type: 'string', default: '.env' } },
	} );
	let client = deps.client;
	if ( ! client ) {
		// Lo mismo que hace `wp-code-snippets --env-file`: el proceso manda sobre el fichero.
		const { CodeSnippetsClient, clientOptions } = await import( '@erseco/code-snippets-client' );
		const env = { ...parseEnv( await readFile( values[ 'env-file' ], 'utf8' ) ), ...( deps.env ?? process.env ) };
		client = new CodeSnippetsClient( clientOptions( env ) );
	}
	let datos;
	try {
		datos = await client.rest( ROUTE, { method: 'GET' } );
	} catch ( error ) {
		if ( 404 === error?.status ) {
			throw new Error( `El sitio no tiene ${ ROUTE } (HTTP 404): la versión desplegada es anterior a la copia de datos. Respalde este despliegue con el pull del snippet.` );
		}
		throw error;
	}
	if ( ! Array.isArray( datos?.options ) || ! Array.isArray( datos?.posts ) ) {
		throw new Error( `${ ROUTE } no devolvió una copia: falta options o posts` );
	}
	const dir = deps.dir ?? join( '.local', 'backups' );
	await mkdir( dir, { recursive: true } );
	const ruta = join( dir, fileName( deps.now ?? new Date() ) );
	const json = JSON.stringify( datos, null, 1 );
	await writeFile( ruta, json );
	const porTipo = {};
	for ( const post of datos.posts ) {
		porTipo[ post.post_type ] = ( porTipo[ post.post_type ] ?? 0 ) + 1;
	}
	write( `${ ruta } (${ Buffer.byteLength( json ) } bytes, versión ${ datos.version })\n` );
	write( `opciones: ${ datos.options.length }, términos: ${ datos.terms?.length ?? 0 }, opciones de usuario: ${ datos.user_meta?.length ?? 0 }\n` );
	write( `contenidos: ${ datos.posts.length } ${ JSON.stringify( porTipo ) }\n` );
	return 0;
}

if ( import.meta.url === pathToFileURL( process.argv[ 1 ] ?? '' ).href ) {
	run( process.argv.slice( 2 ) ).then(
		( code ) => process.exit( code ),
		( error ) => {
			process.stderr.write( `No se ha hecho la copia: ${ error?.message ?? error }\n` );
			process.exit( 1 );
		}
	);
}
