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
	 * La cabecera sobrevive al empaquetado, con las cuatro claves que se leen.
	 *
	 * No es decoración: `evt_parse_snippet_header()` saca de ahí el nombre, el
	 * ámbito y la prioridad con los que el snippet se crea en Code Snippets, y
	 * `make release` busca el `@version` para negarse a publicar un bundle que
	 * no sea el de la versión del CHANGELOG.
	 */
	public function test_the_snippet_header_survives() {
		$bundle = $this->bundle();

		foreach ( array( 'Snippet Name:', 'Description:', 'Scope:', 'Priority:', '@version' ) as $clave ) {
			$this->assertStringContainsString( $clave, $bundle, 'falta ' . $clave . ' en la cabecera' );
		}

		// Y va en las primeras líneas, donde el analizador de cabeceras mira.
		$this->assertStringContainsString( 'Snippet Name:', substr( $bundle, 0, 600 ) );
	}

	/**
	 * `App::VERSION` lleva en el bundle la versión del CHANGELOG, la de la cabecera.
	 */
	public function test_the_app_version_is_the_changelog_one() {
		$bundle = $this->bundle();

		$this->assertSame( 1, preg_match( '/@version (\d+\.\d+\.\d+)/', $bundle, $cabecera ) );
		$this->assertStringContainsString( "const VERSION = '{$cabecera[1]}';", $bundle );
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
	 * La guarda nombra cada clase del bundle, que es lo único que entiende el validador de Code Snippets 4 (ADR-0063).
	 */
	public function test_the_guard_names_every_class_of_the_bundle() {
		$bundle = $this->bundle();
		$this->assertSame(
			1,
			preg_match( "/if \\( \\\\defined\\( 'EVT_BUNDLE_LOADED' \\) \\) \\{\n(.*?)\n\treturn;\n\\}/s", $bundle, $guarda ),
			'la guarda no tiene la forma esperada'
		);

		// De dónde salen las clases aquí: de lo que hay cargado, no de cómo las
		// busca el empaquetador. Así el test no repite su mismo error.
		$raiz   = wp_normalize_path( dirname( __DIR__, 2 ) . '/src/Evt/' );
		$clases = 0;
		foreach ( get_declared_classes() as $clase ) {
			if ( 0 !== strpos( $clase, 'Evt\\' ) ) {
				continue;
			}
			$fichero = wp_normalize_path( (string) ( new \ReflectionClass( $clase ) )->getFileName() );
			if ( 0 !== strpos( $fichero, $raiz ) ) {
				continue;
			}
			++$clases;
			$this->assertStringContainsString( "\tclass_exists( '" . $clase . "', false );", $guarda[1], $clase . ' no está nombrada en la guarda' );
		}
		$this->assertGreaterThan( 50, $clases, 'no se han encontrado las clases del aplicativo' );
		$this->assertSame( $clases, substr_count( $guarda[1], 'class_exists(' ), 'ni una de más' );
		// Sin barra delante: el validador busca la palabra suelta, y con ella no la ve.
		$this->assertStringNotContainsString( '\\class_exists', $guarda[1] );
		$this->assertLessThan( strpos( $bundle, "\nfinal class " ), strpos( $bundle, $guarda[0] ), 'y va antes de la primera clase' );
	}
}
