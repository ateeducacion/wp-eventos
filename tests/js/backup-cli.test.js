import { mkdtemp, readFile, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { afterEach, describe, expect, it } from 'vitest';
import { fileName, ROUTE, run } from '../../scripts/backup.mjs';

const dirs = [];

/**
 * Run with a fake client in a throwaway folder.
 *
 * @param {Function} rest What the fake REST call does.
 * @return {Promise<{dir: string, out: string, calls: Array}>}
 */
async function ejecutar( rest ) {
	const dir = await mkdtemp( join( tmpdir(), 'evt-backup-' ) );
	dirs.push( dir );
	const calls = [];
	let out = '';
	await run( [], {
		client: { rest: async ( ...args ) => { calls.push( args ); return rest(); } },
		write: ( s ) => { out += s; },
		dir: join( dir, 'backups' ),
		now: new Date( 2026, 11, 18, 9, 5 ),
	} );
	return { dir, out, calls };
}

afterEach( async () => {
	await Promise.all( dirs.splice( 0 ).map( ( d ) => rm( d, { recursive: true, force: true } ) ) );
} );

describe( 'npm run backup', () => {
	it( 'names the file after the local time', () => {
		expect( fileName( new Date( 2026, 0, 2, 3, 4 ) ) ).toBe( 'datos-20260102-0304.json' );
	} );

	it( 'saves what the endpoint returns and prints the counts', async () => {
		const datos = { version: '0.3.4', options: [ { option_name: 'evt_x' } ], terms: [], user_meta: [], posts: [ { ID: 1, post_type: 'evt_event' } ] };
		const { dir, out, calls } = await ejecutar( () => datos );
		expect( calls ).toEqual( [ [ ROUTE, { method: 'GET' } ] ] );
		const ruta = join( dir, 'backups', 'datos-20261218-0905.json' );
		expect( JSON.parse( await readFile( ruta, 'utf8' ) ) ).toEqual( datos );
		expect( out ).toContain( ruta );
		expect( out ).toContain( '{"evt_event":1}' );
	} );

	it( 'fails clearly when the endpoint is not deployed yet', async () => {
		const error = Object.assign( new Error( 'Not found' ), { status: 404 } );
		await expect( ejecutar( () => { throw error; } ) ).rejects.toThrow( /HTTP 404.*pull del snippet/ );
	} );

	it( 'refuses an answer that is not a backup', async () => {
		await expect( ejecutar( () => ( { code: 'rest_no_route' } ) ) ).rejects.toThrow( /falta options o posts/ );
	} );
} );
