/**
 * Publish a screenshot gallery from the trusted branch. Nothing downloaded
 * from the PR is required as code, opened in a browser or passed to a shell.
 */
const { strict: assert } = require( 'node:assert' );
const { spawnSync } = require( 'node:child_process' );
const { lstatSync, mkdtempSync, readFileSync, rmSync } = require( 'node:fs' );
const { tmpdir } = require( 'node:os' );
const { join } = require( 'node:path' );
const { crc32 } = require( 'node:zlib' );

const START = '<!-- evt-capturas:inicio -->';
const END = '<!-- evt-capturas:fin -->';

/** Read just regular files within the size budget. */
function read( file, limit ) {
	const stat = lstatSync( file );
	assert( stat.isFile() && stat.size > 0 && stat.size <= limit, 'Fichero de capturas no válido' );
	return readFileSync( file );
}

/** Check the PNG container and chunk CRCs. This does not decode the pixels. */
function validatePng( bytes ) {
	assert( bytes.subarray( 0, 8 ).equals( Buffer.from( '89504e470d0a1a0a', 'hex' ) ) );
	let hasData = false;
	for ( let pos = 8; pos + 12 <= bytes.length; ) {
		const length = bytes.readUInt32BE( pos );
		const end = pos + 8 + length;
		assert( end + 4 <= bytes.length );
		const type = bytes.toString( 'latin1', pos + 4, pos + 8 );
		assert.match( type, /^[A-Za-z]{4}$/ );
		assert.equal( crc32( bytes.subarray( pos + 4, end ) ), bytes.readUInt32BE( end ) );
		if ( pos === 8 ) {
			assert.equal( type, 'IHDR' );
			assert.equal( length, 13 );
			const width = bytes.readUInt32BE( pos + 8 );
			const height = bytes.readUInt32BE( pos + 12 );
			assert( width && height && width <= 4096 && height <= 32768 && width * height <= 40000000 );
		} else if ( type === 'IEND' ) {
			assert( hasData && ! length && end + 4 === bytes.length );
			return;
		} else {
			assert.notEqual( type, 'IHDR' );
			if ( type === 'IDAT' && length ) {
				hasData = true;
			}
		}
		pos = end + 4;
	}
	throw new Error( 'PNG incompleto' );
}

/** Keep all markup, URLs and mentions out of the labels. */
function label( text ) {
	assert( typeof text === 'string' && text.trim() && text.length <= 280 && ! /\p{C}/u.test( text ) );
	return text.replace( /[^\p{L}\p{N} ¡¿.!?,]/gu, ( ch ) => `&#${ ch.codePointAt( 0 ) };` );
}

/** Ignore the HTML and any file outside the list of validated images. */
function readGallery( root, url, sha, runId, number ) {
	assert( lstatSync( root ).isDirectory() && lstatSync( join( root, 'img' ) ).isDirectory() );
	const shots = JSON.parse( read( join( root, 'index.json' ), 128 * 1024 ).toString( 'utf8' ) );
	assert( Array.isArray( shots ) && shots.length && shots.length <= 60 );
	const images = new Map();
	const scenes = new Map();
	let size = 0;
	for ( const { img, chapter, title, note, screen, ok } of shots ) {
		assert.match( img, /^img\/[0-9]{2}-(desktop|mobile)-[a-z0-9-]{1,90}\.png$/ );
		assert( ! images.has( img ) && typeof ok === 'boolean' );
		assert.equal( screen, img.split( '-' )[ 1 ] );
		const image = read( join( root, img ), 8 * 1024 * 1024 );
		size += image.length;
		assert( size <= 64 * 1024 * 1024 );
		validatePng( image );
		images.set( img, image );

		const key = JSON.stringify( [ chapter, title ] );
		if ( ! scenes.has( key ) ) {
			scenes.set( key, { chapter: label( chapter ), title: label( title ), note: label( note ), shots: [] } );
		}
		scenes.get( key ).shots.push( { img, screen, ok } );
	}

	const base = `https://raw.githubusercontent.com/${ url }/capturas/`;
	const link = `https://github.com/${ url }/actions/runs/${ runId }`;
	const lines = [
		`## Capturas de ${ sha.slice( 0, 7 ) }`,
		`${ shots.length } capturas de ${ scenes.size } pantallas. [Informe de la ejecución](${ link }).`,
	];
	let heading;
	for ( const scene of scenes.values() ) {
		if ( heading !== scene.chapter ) {
			heading = scene.chapter;
			lines.push( `### ${ heading }` );
		}
		const open = scene.shots.some( ( shot ) => ! shot.ok );
		lines.push( `<details${ open ? ' open' : '' }><summary><b>${ scene.title }</b> — ${ scene.note }</summary>` );
		for ( const shot of scene.shots ) {
			const mobile = shot.screen === 'mobile';
			const alt = mobile ? 'Móvil' : 'Ordenador';
			const src = `${ base }pr-${ number }/${ shot.img }?v=${ sha }`;
			if ( ! shot.ok ) {
				lines.push( 'Captura incompleta. Consulte el informe de la ejecución.' );
			}
			lines.push( `<a href="${ src }"><img alt="${ alt }" src="${ src }" width="${ mobile ? 240 : 760 }"></a>` );
		}
		lines.push( '</details>' );
	}
	return { images, text: lines.join( '\n\n' ) };
}

/** Preserve every byte outside a single, well-formed gallery block. */
function replaceGallery( body, text ) {
	const start = body.indexOf( START );
	const end = body.indexOf( END );
	const block = text ? `${ START }\n${ text }\n${ END }` : '';
	if ( start < 0 && end < 0 ) {
		return text ? `${ body }\n\n${ block }` : body;
	}
	assert( start >= 0 && end > start && body.lastIndexOf( START ) === start && body.lastIndexOf( END ) === end );
	return body.slice( 0, start ) + block + body.slice( end + END.length );
}

/**
 * Change one PR directory, using the index without checking out other PRs.
 * A lease protects concurrent uploads. A missing ref and a failed fetch differ.
 */
function writeImages( remote, number, images, auth = '' ) {
	assert( Number.isSafeInteger( number ) && number > 0 );
	const cwd = mkdtempSync( join( tmpdir(), 'evt-gallery-' ) );
	const env = { ...process.env };
	if ( auth ) {
		env.GIT_CONFIG_COUNT = '1';
		env.GIT_CONFIG_KEY_0 = 'http.https://github.com/.extraheader';
		env.GIT_CONFIG_VALUE_0 = `AUTHORIZATION: basic ${ auth }`;
	}
	const git = ( args, input, allowed = [ 0 ] ) => {
		const result = spawnSync( 'git', args, { cwd, env, input, encoding: 'utf8' } );
		assert( allowed.includes( result.status ), `git ${ args[ 0 ] } falló. ${ result.stderr }` );
		return result;
	};
	const ref = 'refs/heads/capturas';
	const prefix = `pr-${ number }/`;
	try {
		git( [ 'init', '-q' ] );
		for ( let attempt = 0; attempt < 3; attempt++ ) {
			let base = '';
			if ( git( [ 'ls-remote', '--exit-code', remote, ref ], null, [ 0, 2 ] ).status === 0 ) {
				git( [ 'fetch', '-q', '--depth=1', '--filter=blob:none', remote, ref ] );
				base = git( [ 'rev-parse', 'FETCH_HEAD' ] ).stdout.trim();
				git( [ 'read-tree', base ] );
			} else {
				git( [ 'read-tree', '--empty' ] );
			}
			const paths = git( [ 'ls-files', '-z', '--', prefix ] ).stdout;
			if ( ! paths && ! images.size ) {
				return;
			}
			git( [ 'update-index', '--force-remove', '-z', '--stdin' ], paths );
			for ( const [ path, bytes ] of images ) {
				const blob = git( [ 'hash-object', '-w', '--stdin' ], bytes ).stdout.trim();
				git( [ 'update-index', '--add', '--cacheinfo', `100644,${ blob },${ prefix }${ path }` ] );
			}
			const tree = git( [ 'write-tree' ] ).stdout.trim();
			const commit = git( [
				'-c', 'user.name=github-actions[bot]', '-c', 'user.email=41898282+github-actions[bot]@users.noreply.github.com',
				'commit-tree', tree, '-m', `capturas: PR #${ number }`,
			] ).stdout.trim();
			if ( git( [ 'push', '-q', `--force-with-lease=${ ref }:${ base }`, remote, `${ commit }:${ ref }` ], null, [ 0, 1 ] ).status === 0 ) {
				return;
			}
		}
		throw new Error( 'No se pudo actualizar la rama de capturas tras tres intentos.' );
	} finally {
		rmSync( cwd, { recursive: true, force: true } );
	}
}

/** Select the PR from the GitHub event, never from downloaded metadata. */
async function target( github, context ) {
	const run = context.payload.workflow_run;
	if ( run && run.pull_requests.length !== 1 ) {
		return null;
	}
	const number = run ? run.pull_requests[ 0 ].number : context.payload.pull_request.number;
	const { data: pr } = await github.rest.pulls.get( { ...context.repo, pull_number: number } );
	const repo = `${ context.repo.owner }/${ context.repo.repo }`;
	if ( pr.head.repo?.full_name !== repo || pr.base.ref !== 'main' ) {
		return null;
	}
	if ( pr.state === 'closed' ) {
		return { pr, repo, action: 'cleanup' };
	}
	if ( run && pr.state === 'open' && pr.head.sha === run.head_sha && pr.head.ref === run.head_branch ) {
		return { pr, repo, action: 'publish' };
	}
	return null;
}

/** A failure before capture may have no report at all. */
async function prepare( { github, context, core } ) {
	const current = await target( github, context );
	if ( ! current ) {
		return;
	}
	const run = context.payload.workflow_run;
	if ( current.action === 'publish' && run.conclusion === 'failure' ) {
		const { data } = await github.rest.actions.listWorkflowRunArtifacts( {
			...context.repo, run_id: run.id, name: 'capturas',
		} );
		if ( ! data.artifacts.some( ( artifact ) => ! artifact.expired ) ) {
			return;
		}
	}
	core.setOutput( 'action', current.action );
}

/** Re-read the current PR before writing the branch and its description. */
async function update( { github, context, core }, write = writeImages ) {
	const current = await target( github, context );
	if ( ! current ) {
		return;
	}
	const { pr, repo, action } = current;
	const cleanup = { images: new Map(), text: '' };
	const gallery = action === 'publish'
		? readGallery( join( process.env.RUNNER_TEMP, 'evt-capturas' ), repo, pr.head.sha, context.payload.workflow_run.id, pr.number )
		: cleanup;
	const remote = `https://github.com/${ repo }.git`;
	const auth = Buffer.from( `x-access-token:${ process.env.GH_TOKEN }` ).toString( 'base64' );
	core.setSecret( auth );
	write( remote, pr.number, gallery.images, auth );
	const latest = await target( github, context );
	if ( action === 'publish' && latest?.action !== 'publish' ) {
		write( remote, pr.number, cleanup.images, auth );
	}
	if ( ! latest ) {
		return;
	}
	const body = latest.pr.body || '';
	const next = replaceGallery( body, latest.action === 'publish' ? gallery.text : '' );
	assert( next.length <= 65536, 'La galería no cabe en la descripción del PR.' );
	if ( next !== body ) {
		await github.rest.pulls.update( { ...context.repo, pull_number: pr.number, body: next } );
	}
}

module.exports = { prepare, update, replaceGallery, readGallery, writeImages };
