/** Exercise publication against synthetic inputs and a local, bare Git repository. */
const { strict: assert } = require( 'node:assert' );
const { execFileSync } = require( 'node:child_process' );
const { mkdirSync, mkdtempSync, rmSync, symlinkSync, writeFileSync } = require( 'node:fs' );
const { tmpdir } = require( 'node:os' );
const { join } = require( 'node:path' );
const { test } = require( 'node:test' );
const { prepare, update, replaceGallery, readGallery, writeImages } = require( '../../scripts/gallery.cjs' );

const png = Buffer.from( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', 'base64' );
const shot = { chapter: 'Curso', title: 'Evento', note: 'Prueba', img: 'img/01-mobile-evento.png', screen: 'mobile', ok: true };
const sha = 'a'.repeat( 40 );

function fixture( t ) {
	const dir = mkdtempSync( join( tmpdir(), 'evt-test-' ) );
	t.after( () => rmSync( dir, { recursive: true, force: true } ) );
	const root = join( dir, 'evt-capturas' );
	mkdirSync( join( root, 'img' ), { recursive: true } );
	writeFileSync( join( root, 'index.json' ), JSON.stringify( [ shot ] ) );
	writeFileSync( join( root, shot.img ), png );
	return { dir, root };
}

test( 'Only indexed PNGs are published and markup is escaped', ( t ) => {
	const { root } = fixture( t );
	const note = '<img src="x">@user [link](https://example.org)';
	writeFileSync( join( root, 'index.json' ), JSON.stringify( [ { ...shot, note } ] ) );
	writeFileSync( join( root, 'informe.html' ), 'do not publish' );
	const result = readGallery( root, 'org/app', sha, 86, 47 );
	assert.deepEqual( result.images, new Map( [ [ shot.img, png ] ] ) );
	assert.doesNotMatch( result.text, /src="x"|@user|\[link\]|do not publish/ );
	assert.match( result.text, /actions\/runs\/86\)/ );
	assert.match( result.text, /capturas\/pr-47\/img\/01-mobile-evento.png/ );
} );

test( 'Reject forged paths, links, duplicate names, truncated or corrupt PNGs', ( t ) => {
	const { root } = fixture( t );
	const read = () => readGallery( root, 'org/app', sha, 86, 47 );
	for ( const shots of [ [], [ shot, shot ], [ { ...shot, img: '../hack' } ], [ { ...shot, screen: 'desktop' } ] ] ) {
		writeFileSync( join( root, 'index.json' ), JSON.stringify( shots ) );
		assert.throws( read );
	}
	writeFileSync( join( root, 'index.json' ), JSON.stringify( [ shot ] ) );
	const path = join( root, shot.img );
	const corrupt = Buffer.from( png );
	corrupt[ 43 ] ^= 1;
	for ( const bytes of [ png.subarray( 0, 8 ), corrupt, Buffer.concat( [ png, png ] ) ] ) {
		writeFileSync( path, bytes );
		assert.throws( read );
	}
	rmSync( path );
	symlinkSync( join( root, 'index.json' ), path );
	assert.throws( read );
} );

test( 'Replacing a gallery preserves unrelated Markdown and literal dollar signs', () => {
	const previous = 'Descripción\n\n<!-- playground -->\n';
	const body = replaceGallery( previous, 'first' ) + '\nFinal';
	const next = replaceGallery( body, '$&' );
	assert.equal( next, replaceGallery( previous, '$&' ) + '\nFinal' );
	assert.equal( replaceGallery( next, '' ), previous + '\n\n\nFinal' );
	assert.throws( () => replaceGallery( body + body, 'test' ) );
	assert.throws( () => replaceGallery( '<!-- evt-capturas:inicio -->', 'test' ) );
} );

test( 'Publish and remove one gallery while preserving other PRs', ( t ) => {
	const { dir } = fixture( t );
	const remote = join( dir, 'remote.git' );
	execFileSync( 'git', [ 'init', '--bare', '-q', remote ] );
	const git = ( ...args ) => execFileSync( 'git', [ '-C', remote, ...args ], { encoding: 'utf8' } ).trim();
	const images = new Map( [ [ shot.img, png ] ] );
	writeImages( remote, 1, images );
	writeImages( remote, 2, images );
	writeImages( remote, 1, new Map() );
	assert.equal( git( 'ls-tree', '-r', '--name-only', 'capturas' ), `pr-2/${ shot.img }` );
	assert.equal( git( 'rev-list', '--count', 'capturas' ), '1' );
	writeImages( remote, 2, new Map() );
	assert.equal( git( 'ls-tree', '-r', '--name-only', 'capturas' ), '' );
	assert.throws( () => writeImages( join( dir, 'missing' ), 3, images ) );
} );

test( 'A stale head or a fork cannot publish, and a close during upload removes the gallery', async ( t ) => {
	const { dir } = fixture( t );
	const original = process.env.RUNNER_TEMP;
	process.env.RUNNER_TEMP = dir;
	t.after( () => {
		if ( original === undefined ) {
			delete process.env.RUNNER_TEMP;
		} else {
			process.env.RUNNER_TEMP = original;
		}
	} );
	const pr = { number: 47, head: { repo: { full_name: 'org/app' }, sha, ref: 'branch' }, base: { ref: 'main' }, state: 'open', body: 'PR' };
	const run = { head_sha: 'old', head_branch: 'branch', pull_requests: [ { number: 47 } ], id: 86 };
	const writes = [];
	const calls = [];
	const input = {
		github: { rest: { pulls: { get: async () => ( { data: pr } ), update: async ( data ) => calls.push( data.body ) } } },
		context: { repo: { owner: 'org', repo: 'app' }, payload: { workflow_run: run } },
		core: { setSecret() {}, setOutput: ( name, value ) => calls.push( value ) },
	};
	await prepare( input );
	run.head_sha = sha;
	pr.head.repo.full_name = 'other/app';
	await prepare( input );
	assert.deepEqual( calls, [] );
	pr.head.repo.full_name = 'org/app';
	await prepare( input );
	await update( input, ( remote, number, images ) => {
		writes.push( images.size );
		pr.body = replaceGallery( 'PR actualizado', 'Galería antigua' );
		pr.state = 'closed';
	} );
	assert.deepEqual( writes, [ 1, 0 ] );
	assert.deepEqual( calls, [ 'publish', 'PR actualizado\n\n' ] );
} );
