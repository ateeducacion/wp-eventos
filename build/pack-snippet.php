<?php
/**
 * Bundle src/Evt into a single Code Snippets-compatible PHP file.
 *
 * Usage (host):
 *   php build/pack-snippet.php
 *
 * Writes: snippets/evt-eventos-app.bundle.php
 *
 * @package Evt
 */

$root    = dirname( __DIR__ );
$src_dir = $root . '/src/Evt';
$out     = $root . '/snippets/evt-eventos-app.bundle.php';

// The changelog's top version heading is the single source of truth.
$changelog = (string) file_get_contents( $root . '/CHANGELOG.md' );
if ( ! preg_match( '/^## \[(\d+\.\d+\.\d+)\]/m', $changelog, $evt_version ) ) {
	fwrite( STDERR, "No version heading (## [X.Y.Z]) found in CHANGELOG.md\n" );
	exit( 1 );
}

$order = require $src_dir . '/load-order.php';

// Guard: every source file must be in the load order, or it silently would not ship.
$ignored = array( 'bootstrap.php', 'load-order.php' );
$files   = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $src_dir, FilesystemIterator::SKIP_DOTS ) );
foreach ( $files as $file ) {
	if ( 'php' !== $file->getExtension() ) {
		continue;
	}
	$rel = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $src_dir ) + 1 ) );
	if ( ! in_array( $rel, $ignored, true ) && ! in_array( $rel, $order, true ) ) {
		fwrite( STDERR, "Not in src/Evt/load-order.php: {$rel}\n" );
		exit( 1 );
	}
}

$header = <<<'HDR'
<?php
/**
 * Snippet Name: EVT — Aplicativo de eventos (CPT)
 * Description: CPT evt_event jerárquico (el evento y sus páginas satélite), evt_speaker y evt_activity, taxonomías evt_area / evt_type / evt_course, el acotado por área y las pantallas propias del aplicativo (portada, listado, taller del evento, formulario de sección y vista pública). Código generado desde src/Evt — no editar a mano; ejecutar php build/pack-snippet.php.
 * Scope: global
 * Priority: 15
 *
 * @package Evt
 * @version {{VERSION}}
 */

// phpcs:disable

HDR;

$header = str_replace( '{{VERSION}}', $evt_version[1], $header );

/**
 * Placeholder, inside the double-eval guard, for the classes the bundle declares.
 */
const EVT_DECLARED_MARK = "\t// @@EVT_DECLARED_CLASSES@@";

/**
 * The fully qualified names of the classes a unit declares.
 *
 * Con el analizador léxico y no con una expresión regular, por lo mismo que
 * los comentarios: `Foo::class` y `new class` llevan la palabra y no declaran
 * nada, y dentro de una cadena puede haber cualquier cosa.
 *
 * @param string $code One source file, without its opening tag.
 * @return string[]
 */
function evt_declared_classes( string $code ): array {
	$tokens    = array_values(
		array_filter(
			token_get_all( '<?php ' . $code ),
			static function ( $token ) {
				return ! is_array( $token ) || T_WHITESPACE !== $token[0];
			}
		)
	);
	$namespace = '';
	$classes   = array();

	foreach ( $tokens as $i => $token ) {
		if ( ! is_array( $token ) ) {
			continue;
		}
		$next = $tokens[ $i + 1 ] ?? '';
		if ( T_NAMESPACE === $token[0] && is_array( $next ) && in_array( $next[0], array( T_STRING, T_NAME_QUALIFIED ), true ) ) {
			$namespace = $next[1] . '\\';
			continue;
		}
		$prev = $tokens[ $i - 1 ] ?? '';
		if ( T_CLASS === $token[0] && is_array( $next ) && T_STRING === $next[0]
			&& ! ( is_array( $prev ) && in_array( $prev[0], array( T_DOUBLE_COLON, T_NEW ), true ) ) ) {
			$classes[] = $namespace . $next[1];
		}
	}

	return $classes;
}

$body     = '';
$declared = array();
foreach ( $order as $rel ) {
	$path = $src_dir . '/' . $rel;
	if ( ! is_readable( $path ) ) {
		fwrite( STDERR, "Missing: {$path}\n" );
		exit( 1 );
	}
	$code = file_get_contents( $path );
	if ( false === $code ) {
		fwrite( STDERR, "Cannot read {$path}\n" );
		exit( 1 );
	}
	// Strip opening PHP tag from each unit.
	$code = preg_replace( '/^\s*<\?php\s*/', '', $code );
	// Code Snippets re-evaluates an active snippet when it is saved. PHP wants
	// `namespace` first, so the guard goes right after the first one. It checks
	// a constant, not class_exists( App ): parentless classes are early-bound
	// while the eval()'d code compiles, so App would already exist on the first
	// pass and the bundle would return before booting anything.
	if ( $rel === $order[0] ) {
		$code = preg_replace(
			'/^namespace [^;]+;/m',
			"$0\n\n// La guarda de acceso directo va AQUÍ y no en la cabecera: antes de un\n// `namespace` no puede haber ninguna sentencia, y el bundle empieza por el\n// suyo. Code Snippets evalúa este código, no lo incluye, así que no hay\n// acceso directo que valga; va igual por si el fichero acaba servido.\ndefined( 'ABSPATH' ) || exit;\n\n// Code Snippets vuelve a evaluar un snippet activo al guardarlo: si el\n// bundle ya se cargó hay que salir, o el segundo eval() muere redeclarando\n// clases. Una constante, porque class_exists() ya es cierto al compilar.\nif ( \\defined( 'EVT_BUNDLE_LOADED' ) ) {\n" . EVT_DECLARED_MARK . "\n\treturn;\n}\n\\define( 'EVT_BUNDLE_LOADED', true );",
			(string) $code,
			1,
			$n
		);
		if ( 1 !== $n ) {
			fwrite( STDERR, "First unit must start with a namespace: {$rel}\n" );
			exit( 1 );
		}
	}
	$declared = array_merge( $declared, evt_declared_classes( (string) $code ) );
	$body    .= "\n// ---- src/Evt/{$rel} ----\n";
	$body    .= trim( $code ) . "\n";
}

// Desde la versión 4, el validador de Code Snippets compara las clases de un
// snippet por su nombre completo con las ya declaradas. Al guardar un snippet
// activo lo están todas —el bundle ya corrió en esa petición—, lo da por
// «Cannot redeclare class» sin llegar a evaluar nada y lo guarda DESACTIVADO.
// La constante de arriba no la ve: solo entiende un `class_exists( '…' )` con
// el nombre escrito, y uno por clase. Van dentro de la guarda, que es donde
// son verdad y donde no se ejecutan más que en esa segunda pasada. Tienen que
// ir sin barra delante y con el nombre en barras simples: el validador busca
// la palabra `class_exists` y lee la cadena tal cual está escrita.
$exceptions = array();
foreach ( $declared as $class ) {
	$exceptions[] = "\tclass_exists( '{$class}', false );";
}
// La versión del CHANGELOG también la lee el aplicativo (`App::VERSION`), y
// la copia de seguridad de antes de desplegar la deja escrita.
$body = str_replace( "const VERSION = '0.0.0-dev';", "const VERSION = '{$evt_version[1]}';", $body, $n );
if ( 1 !== $n ) {
	fwrite( STDERR, "App::VERSION placeholder not found.\n" );
	exit( 1 );
}

$body = str_replace( EVT_DECLARED_MARK, implode( "\n", $exceptions ), $body, $n );
if ( 1 !== $n || array() === $exceptions ) {
	fwrite( STDERR, "The double-eval guard did not get its list of classes.\n" );
	exit( 1 );
}

// Los assets viajan dentro del bundle: en producción no hay repositorio en
// disco ni URL de plugin, así que un `src` registrado daría 404 y el aplicativo
// se vería sin hoja de estilos. Véase src/Evt/PublicFront/Assets.php.
// La lista sale del directorio y no de aquí: escrita a mano, un fichero nuevo se
// olvida, `Assets::contents()` devuelve cadena vacía y el guion sencillamente no
// sale en la página, sin error que lo delate. El orden de este mapa da igual: es
// una búsqueda por ruta, y quien decide en qué orden se cargan es
// `Assets::register_assets()`.
/**
 * Strip every comment from the bundled body, keeping its line structure.
 *
 * El bundle es un artefacto: se pega en Code Snippets, no se lee ni se edita
 * —AGENTS.md lo prohíbe— y `src/Evt/` conserva los comentarios enteros, que es
 * donde se leen. Quitarlos aquí hace el snippet bastante más pequeño y más
 * manejable en el editor del plugin, que es lo que se pidió.
 *
 * Se hace con el analizador léxico de PHP y **no con expresiones regulares**:
 * un `//` dentro de una cadena o una URL no es un comentario, y un reemplazo a
 * ciegas se llevaría por delante medio fichero. `token_get_all()` sabe la
 * diferencia.
 *
 * Cada comentario se sustituye por sus propios saltos de línea, no por nada:
 * así el número de línea del bundle sigue significando algo cuando PHP informa
 * de un error, y la guarda del empaquetador —que el primer fichero abra con su
 * `namespace`— se sigue viendo donde estaba.
 *
 * **La cabecera no pasa por aquí.** Es un docblock y la leen dos cosas:
 * `evt_parse_snippet_header()` al sincronizar —de ahí salen el nombre, el
 * ámbito y la prioridad del snippet— y `make release`, que busca su
 * `@version`. Sin ella el snippet no se puede publicar.
 *
 * @param string $code Concatenated body of the bundle.
 * @return string The same code without comments.
 */
function evt_strip_comments( string $code ): string {
	// El `<?php` de entrada no es decorativo: sin él `token_get_all()` empieza
	// en modo HTML y devuelve el fichero entero como un solo T_INLINE_HTML…
	// hasta que tropieza con un `<?php` metido dentro de una cadena, y a
	// partir de ahí tokeniza desincronizado. Se le da la apertura y se le quita
	// después el token que corresponde.
	$tokens = token_get_all( '<?php ' . $code );
	$out    = '';
	$abrio  = false;

	foreach ( $tokens as $token ) {
		if ( ! $abrio && is_array( $token ) && T_OPEN_TAG === $token[0] ) {
			$abrio = true;
			continue;
		}
		if ( is_string( $token ) ) {
			$out .= $token;
			continue;
		}
		if ( T_COMMENT === $token[0] || T_DOC_COMMENT === $token[0] ) {
			// Los saltos que tuviera dentro se conservan; el texto no.
			$out .= str_repeat( "\n", substr_count( $token[1], "\n" ) );
			continue;
		}
		$out .= $token[1];
	}

	// Un comentario que ocupaba su línea deja la sangría suelta detrás. Se
	// recoge, pero **solo eso**: colapsar líneas en blanco tocaría también las
	// de dentro de las cadenas del CSS y el JavaScript inlineados, que son
	// contenido y no formato.
	$out = (string) preg_replace( '/^[ \t]+$/m', '', $out );

	return $out;
}

$assets = array();
foreach ( array( 'css', 'js' ) as $tipo ) {
	$encontrados = glob( $root . '/assets/' . $tipo . '/*.' . $tipo );
	if ( false === $encontrados ) {
		fwrite( STDERR, "Cannot list assets/{$tipo}\n" );
		exit( 1 );
	}
	foreach ( $encontrados as $path ) {
		$assets[] = $tipo . '/' . basename( $path );
	}
}
sort( $assets );

$inlined = array();
foreach ( $assets as $rel ) {
	$path = $root . '/assets/' . $rel;
	$data = is_readable( $path ) ? file_get_contents( $path ) : false;
	if ( false === $data ) {
		fwrite( STDERR, "Cannot read asset: {$path}\n" );
		exit( 1 );
	}
	$inlined[ $rel ] = $data;
}

$body .= "\n// ---- assets/ (inlined) ----\n";
$body .= '\Evt\PublicFront\Assets::set_inline( ' . var_export( $inlined, true ) . " );\n";

$footer = <<<'FTR'

if ( \class_exists( \Evt\App::class ) ) {
	\Evt\App::boot();
}

// phpcs:enable

FTR;

$body = evt_strip_comments( $body );

if ( false === file_put_contents( $out, $header . $body . $footer ) ) {
	fwrite( STDERR, "Cannot write {$out}\n" );
	exit( 1 );
}

// The test suite loads the modular sources, never the bundle: a per-file legal
// `declare(strict_types=1)` becomes a fatal once concatenated. Lint the result.
$lint   = array();
$status = 0;
// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_exec -- Build script, host-only.
exec( escapeshellarg( PHP_BINARY ) . ' -l ' . escapeshellarg( $out ) . ' 2>&1', $lint, $status );
if ( 0 !== $status ) {
	fwrite( STDERR, implode( "\n", $lint ) . "\nBundle is not valid PHP; fix the source and rebuild.\n" );
	exit( 1 );
}

fwrite( STDOUT, "Wrote {$out} (" . filesize( $out ) . " bytes, syntax OK)\n" );
