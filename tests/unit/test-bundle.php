<?php
/**
 * Tests for the generated Code Snippets bundle.
 *
 * @package Evt
 */

/**
 * El bundle es un artefacto, y por eso mismo nadie lo mira.
 *
 * `tests/bootstrap.php` carga los módulos de `src/Evt/` y **se salta** el
 * bundle, así que ni un solo test del resto de la suite lo toca. Lo único que
 * lo vigilaba era el `php -l` de `make bundle`, y eso solo dice que es PHP
 * válido: un empaquetador que se coma media línea por el medio produce PHP
 * perfectamente válido y un aplicativo roto.
 *
 * Estos tests son el contrato del artefacto: que la cabecera que lee Code
 * Snippets siga entera, que el CSS y el JavaScript inlineados lleguen **byte a
 * byte**, y que los comentarios del código se hayan quitado —que es para lo que
 * se quitan—.
 */
class Test_Bundle extends WP_UnitTestCase {

	/**
	 * El bundle generado.
	 *
	 * @return string
	 */
	private function bundle(): string {
		$ruta = dirname( __DIR__, 2 ) . '/snippets/evt-eventos-app.bundle.php';
		$this->assertFileIsReadable( $ruta, 'no está el bundle: ejecute `make bundle`' );
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichero del repositorio.
		return (string) file_get_contents( $ruta );
	}

	/**
	 * The kit must still read the four snippet fields and release must find the version.
	 */
	public function test_the_snippet_header_survives() {
		$bundle = $this->bundle();

		foreach ( array( 'Snippet Name:', 'Description:', 'Scope:', 'Priority:', '@version' ) as $clave ) {
			$this->assertStringContainsString( $clave, $bundle, 'falta ' . $clave . ' en la cabecera' );
		}

		$header = \SnippetAppKit\Dev\SnippetHeader::parse( $bundle );
		$this->assertSame( 'EVT — Aplicativo de eventos (CPT)', $header['name'] );
		$this->assertNotEmpty( $header['desc'] );
		$this->assertSame( 'global', $header['scope'] );
		$this->assertSame( 15, $header['priority'] );
		$this->assertStringContainsString( 'Snippet Name:', substr( $bundle, 0, 600 ) );
	}

	/**
	 * El cuerpo va sin comentarios: es lo que hace el snippet manejable.
	 *
	 * Se cuenta sobre el código, no sobre el fichero entero: la cabecera es un
	 * docblock a propósito, y dentro del JavaScript inlineado hay comentarios
	 * que son **contenido de ese fichero** y tienen que seguir ahí.
	 */
	public function test_the_body_carries_no_php_comments() {
		$bundle = $this->bundle();

		$docblocks = preg_match_all( '#^\s*/\*\*#m', $bundle );
		$this->assertLessThanOrEqual(
			1,
			$docblocks,
			'el cuerpo del bundle trae docblocks: solo tenía que quedar el de la cabecera'
		);

		$this->assertStringNotContainsString(
			'@package Evt',
			substr( $bundle, 600 ),
			'los docblocks de los ficheros de src/Evt no se han quitado'
		);
	}

	/**
	 * El CSS y el JavaScript llegan **byte a byte**.
	 *
	 * Es la comprobación que importa de verdad, porque es la que `php -l` no
	 * puede hacer: el CSS y el JavaScript viajan **dentro de cadenas PHP**, así
	 * que cualquier cosa que el empaquetador les haga por el medio —recortar
	 * espacios, colapsar líneas, normalizar saltos— produce PHP perfectamente
	 * válido y un aplicativo que se ve mal. Hoy los assets no tienen rachas de
	 * líneas en blanco que se puedan colapsar; mañana sí, y entonces esto es lo
	 * único que lo dice.
	 */
	public function test_the_inlined_assets_are_byte_identical() {
		$bundle = $this->bundle();

		$this->assertSame(
			1,
			preg_match( '/set_inline\( (array \(.*?\n\) )\);/s', $bundle, $coincidencia ),
			'no se encontró el mapa de assets inlineados'
		);

		// phpcs:ignore Squiz.PHP.Eval.Discouraged -- es el propio artefacto del repositorio, recién generado.
		$inlineados = eval( 'return ' . $coincidencia[1] . ';' );
		$this->assertIsArray( $inlineados );
		$this->assertNotEmpty( $inlineados, 'el bundle no lleva ningún asset dentro' );

		$raiz = dirname( __DIR__, 2 ) . '/assets/';
		foreach ( $inlineados as $rel => $contenido ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichero del repositorio.
			$real = (string) file_get_contents( $raiz . $rel );
			$this->assertSame( $real, $contenido, $rel . ' no llega igual al bundle' );
		}
	}

	/**
	 * Y la guarda del doble `eval()` sigue detrás del primer `namespace`.
	 */
	public function test_the_double_eval_guard_is_in_place() {
		$bundle = $this->bundle();

		$this->assertSame(
			1,
			preg_match( '/namespace [^;]+;(.*?)EVT_BUNDLE_LOADED/s', $bundle, $entre ),
			'la guarda EVT_BUNDLE_LOADED no está detrás del primer namespace'
		);
		// Entre el namespace y la guarda solo puede haber la comprobación de
		// acceso directo: cualquier otra cosa sería código que corre dos veces.
		$this->assertStringContainsString( "defined( 'ABSPATH' )", $entre[1] );
	}

	/**
	 * Each class needs its own non-autoloading guard for reactivation (ADR-0063).
	 */
	public function test_the_guard_names_every_class_of_the_bundle() {
		$bundle = $this->bundle();
		$guard  = "if ( \\defined( 'EVT_BUNDLE_LOADED' ) ) {\n\treturn;\n}";
		$this->assertStringContainsString( $guard, $bundle );
		$this->assertLessThan( strpos( $bundle, "\nfinal class " ), strpos( $bundle, $guard ) );

		// Derive the expected names independently from the modular sources.
		$root  = wp_normalize_path( dirname( __DIR__, 2 ) . '/src/Evt/' );
		$count = 0;
		foreach ( get_declared_classes() as $name ) {
			if ( ! str_starts_with( $name, 'Evt\\' ) ) {
				continue;
			}
			$class = new \ReflectionClass( $name );
			if ( ! str_starts_with( wp_normalize_path( (string) $class->getFileName() ), $root ) ) {
				continue;
			}
			++$count;
			$condition = "if ( ! class_exists( '" . $name . "', false ) ) {\nfinal class " . $class->getShortName() . ' ';
			$this->assertSame( 1, substr_count( $bundle, $condition ), $name );
		}
		$this->assertGreaterThan( 50, $count );
		$this->assertSame( $count, substr_count( $bundle, "if ( ! class_exists( 'Evt\\" ) );
	}
}
