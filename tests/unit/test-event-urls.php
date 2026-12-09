<?php
/**
 * Tests for the URLs events keep from the pages they replace.
 *
 * @package Evt
 */

use Evt\Meta\EventMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\EventView;
use Evt\PublicFront\Fonts;

/**
 * Las direcciones de hoy siguen valiendo (ADR-0042).
 */
class Test_Event_Urls extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Con enlaces bonitos, como en el sitio.
	 */
	public function set_up() {
		parent::set_up();
		$this->set_permalink_structure( '/%postname%/' );
	}

	/**
	 * Sin opción, nada cambia.
	 */
	public function tear_down() {
		delete_option( EventPostType::OPTION_ROOT_URLS );
		parent::tear_down();
	}

	/**
	 * Resolve a path the way WordPress would hand it to the filter.
	 *
	 * @param string              $ruta Requested path.
	 * @param array<string,mixed> $vars Parsed vars.
	 * @return array<string,mixed>
	 */
	private function resolver( string $ruta, array $vars ): array {
		$GLOBALS['wp']->request = $ruta;
		return (array) EventPostType::resolve_request( $vars );
	}

	/**
	 * En la raíz: `/<evento>/<sección>/` es el evento, y su enlace es ese.
	 */
	public function test_events_answer_at_the_root_when_asked() {
		$evento = $this->event( $this->administrator(), array( $this->area() ), array(), array( 'post_name' => 'congreso-digital' ) );
		$pagina = $this->event_page( $evento, 'ponentes', array( 'post_name' => 'ponentes-ed' ) );

		$this->assertStringContainsString( '/evento/congreso-digital/', (string) get_permalink( $evento ) );
		$this->assertSame( array( 'pagename' => 'congreso-digital' ), $this->resolver( 'congreso-digital', array( 'pagename' => 'congreso-digital' ) ), 'sin la opción no se toca' );

		update_option( EventPostType::OPTION_ROOT_URLS, '1' );

		$this->assertSame( home_url( '/congreso-digital/ponentes-ed/' ), get_permalink( $pagina ) );
		$vars = $this->resolver( 'congreso-digital/ponentes-ed', array( 'attachment' => 'ponentes-ed' ) );
		$this->assertSame( 'congreso-digital/ponentes-ed', $vars[ EventPostType::POST_TYPE ] );
		$this->assertSame( EventPostType::POST_TYPE, $vars['post_type'] );

		$ficha = $this->resolver( 'congreso-digital/ponentes-ed/entry/4408', array( 'pagename' => 'congreso-digital/ponentes-ed/entry/4408' ) );
		$this->assertSame( 'congreso-digital/ponentes-ed', $ficha[ EventPostType::POST_TYPE ] );
		$this->assertSame( 4408, $ficha[ EventPostType::ENTRY_VAR ] );
	}

	/**
	 * Un evento en borrador aún no tiene nombre en la dirección: sus páginas
	 * van por `?p=`, que siempre llega, y no a `/programa/` a secas.
	 */
	public function test_the_pages_of_a_draft_event_link_to_themselves() {
		$evento = $this->event( $this->administrator(), array( $this->area() ), array(), array( 'post_status' => 'draft' ) );
		$this->assertSame( '', get_post_field( 'post_name', $evento ), 'un borrador nace sin nombre en la dirección' );
		$pagina = $this->event_page( $evento, 'programa', array( 'post_name' => 'programa' ) );
		$plana  = add_query_arg(
			array(
				'post_type' => EventPostType::POST_TYPE,
				'p'         => $pagina,
			),
			home_url( '/' )
		);

		$this->assertSame( $plana, get_permalink( $pagina ), 'con el prefijo' );
		update_option( EventPostType::OPTION_ROOT_URLS, '1' );
		$this->assertSame( $plana, get_permalink( $pagina ), 'y en la raíz, donde «/programa/» es otra página del sitio' );

		$ficha = EventPostType::entry_url( $pagina, 4408 );
		$this->assertSame( '4408', $this->query_arg( $ficha, EventPostType::ENTRY_VAR ), 'la ficha de un ponente, también por parámetro' );
		$this->assertSame( (string) $pagina, $this->query_arg( $ficha, 'p' ) );

		// Publicado, recupera su dirección de siempre.
		wp_update_post(
			array(
				'ID'          => $evento,
				'post_status' => 'publish',
				'post_name'   => 'jornadas-borrador',
			)
		);
		clean_post_cache( $pagina );
		$this->assertSame( home_url( '/jornadas-borrador/programa/' ), get_permalink( $pagina ) );
	}

	/**
	 * Las secciones de un evento que no está publicado no se ven fuera, y quien lo prepara sí las ve.
	 */
	public function test_sections_of_an_unpublished_event_are_not_public() {
		$area   = $this->area();
		$evento = $this->event( $this->administrator(), array( $area ), array(), array( 'post_status' => 'draft' ) );
		$pagina = $this->event_page( $evento, 'programa', array( 'post_name' => 'programa' ) );
		$buscar = static function (): array {
			return wp_list_pluck(
				( new WP_Query(
					array(
						'post_type'      => EventPostType::POST_TYPE,
						'post_status'    => 'publish',
						'posts_per_page' => -1,
					)
				) )->posts,
				'ID'
			);
		};

		wp_set_current_user( 0 );
		$this->assertNotContains( $pagina, $buscar(), 'sin sesión, la sección de un borrador no sale' );

		wp_set_current_user( $this->administrator() );
		$this->assertContains( $pagina, $buscar(), 'quien puede abrir el evento la sigue viendo' );

		wp_set_current_user( 0 );
		wp_update_post(
			array(
				'ID'          => $evento,
				'post_status' => 'publish',
			)
		);
		$this->assertContains( $pagina, $buscar(), 'publicado, sí' );

		wp_trash_post( $evento );
		$this->assertNotContains( $pagina, $buscar(), 'en la papelera, otra vez no' );
	}

	/**
	 * Borrar definitivamente un evento se lleva sus secciones, ponentes e inscripciones.
	 */
	public function test_deleting_an_event_for_good_takes_what_hangs_from_it() {
		$evento      = $this->event( $this->administrator(), array( $this->area() ) );
		$pagina      = $this->event_page( $evento, 'programa' );
		$ponente     = \Evt\PublicFront\Programme::save_speaker(
			$evento,
			0,
			array(
				'name' => 'Ana Pérez',
				'role' => '',
				'org'  => '',
				'bio'  => '',
			)
		);
		$inscripcion = self::factory()->post->create(
			array(
				'post_type'   => \Evt\PostType\RegistrationPostType::POST_TYPE,
				'post_parent' => $evento,
				'post_status' => 'publish',
			)
		);

		wp_delete_post( $evento, true );

		$this->assertNull( get_post( $pagina ), 'la sección no se queda suelta como evento' );
		$this->assertNull( get_post( $ponente ) );
		$this->assertNull( get_post( $inscripcion ), 'ni una inscripción huérfana con datos personales' );
	}

	/**
	 * Los ponentes de un evento en borrador tampoco salen fuera, ni por la REST.
	 */
	public function test_speakers_of_an_unpublished_event_are_not_public() {
		$evento  = $this->event( $this->administrator(), array( $this->area() ), array(), array( 'post_status' => 'draft' ) );
		$ponente = \Evt\PublicFront\Programme::save_speaker(
			$evento,
			0,
			array(
				'name' => 'Ana Pérez',
				'role' => '',
				'org'  => '',
				'bio'  => '',
			)
		);

		wp_set_current_user( 0 );
		$ids = wp_list_pluck(
			( new WP_Query(
				array(
					'post_type'      => \Evt\PostType\SpeakerPostType::POST_TYPE,
					'posts_per_page' => -1,
				)
			) )->posts,
			'ID'
		);
		$this->assertNotContains( $ponente, $ids );

		wp_update_post(
			array(
				'ID'          => $evento,
				'post_status' => 'publish',
			)
		);
		$ids = wp_list_pluck(
			( new WP_Query(
				array(
					'post_type'      => \Evt\PostType\SpeakerPostType::POST_TYPE,
					'posts_per_page' => -1,
				)
			) )->posts,
			'ID'
		);
		$this->assertContains( $ponente, $ids, 'publicado el evento, sí' );
	}

	/**
	 * Una página de verdad con la misma ruta gana.
	 */
	public function test_a_real_page_wins() {
		update_option( EventPostType::OPTION_ROOT_URLS, '1' );
		$this->event( $this->administrator(), array( $this->area() ), array(), array( 'post_name' => 'contacto' ) );
		self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'contacto',
				'post_status' => 'publish',
			)
		);

		$this->assertSame( array( 'pagename' => 'contacto' ), $this->resolver( 'contacto', array( 'pagename' => 'contacto' ) ) );
	}

	/**
	 * `?page_id=<N>` de un evento lleva al evento.
	 */
	public function test_the_old_page_id_reaches_the_event() {
		$evento = $this->event( $this->administrator(), array( $this->area() ) );

		$vars = EventPostType::resolve_request( array( 'page_id' => (string) $evento ) );

		$this->assertSame( $evento, $vars['p'] );
		$this->assertSame( EventPostType::POST_TYPE, $vars['post_type'] );
		$this->assertArrayNotHasKey( 'page_id', $vars );
	}

	/**
	 * Bajo `/evento/`, la regla del tipo lee la ficha como paginación.
	 */
	public function test_the_entry_url_also_works_under_the_prefix() {
		$vars = EventPostType::resolve_request(
			array(
				EventPostType::POST_TYPE => 'congreso/ponentes-ed/entry',
				'page'                   => '/4408',
			)
		);

		$this->assertSame( 'congreso/ponentes-ed', $vars[ EventPostType::POST_TYPE ] );
		$this->assertSame( 4408, $vars[ EventPostType::ENTRY_VAR ] );
		$this->assertArrayNotHasKey( 'page', $vars );
	}

	/**
	 * La opción se guarda desde Ajustes, con su nonce, y la pantalla la enseña.
	 */
	public function test_the_setting_is_saved_from_the_settings_screen() {
		set_current_screen( 'dashboard' );
		$this->acting_as( $this->administrator() );

		$this->post(
			array(
				'evt_action'    => 'root_urls',
				'evt_root_urls' => '1',
			),
			\Evt\Admin\Settings::NONCE_URLS,
			'_evt_urls_nonce'
		);
		$url = $this->exit_url( array( \Evt\Admin\Settings::class, 'handle_actions' ) );
		$this->assertSame( 'synced', $this->query_arg( (string) $url, 'updated' ) );
		$this->assertTrue( EventPostType::root_urls() );

		ob_start();
		\Evt\Admin\Settings::render();
		$html = (string) ob_get_clean();
		$this->assertStringContainsString( 'Direcciones de los eventos', $html );
		$this->assertMatchesRegularExpression( '/name="evt_root_urls" value="1"\s+checked/', $html );

		$this->post( array( 'evt_action' => 'root_urls' ), \Evt\Admin\Settings::NONCE_URLS, '_evt_urls_nonce' );
		$this->exit_url( array( \Evt\Admin\Settings::class, 'handle_actions' ) );
		$this->assertFalse( EventPostType::root_urls(), 'sin marcar, se apaga' );
	}

	/**
	 * Los textos de protección de datos por defecto se guardan desde Ajustes.
	 */
	public function test_the_default_consent_texts_are_saved_from_the_settings_screen() {
		set_current_screen( 'dashboard' );
		$this->acting_as( $this->administrator() );

		$this->post(
			array(
				'evt_action'          => 'consent',
				'evt_consent_privacy' => '<p>Tratamiento</p><script>x</script>',
				'evt_consent_image'   => '',
			),
			\Evt\Admin\Settings::NONCE_CONSENT,
			'_evt_consent_nonce'
		);
		$url = $this->exit_url( array( \Evt\Admin\Settings::class, 'handle_actions' ) );
		$this->assertSame( 'synced', $this->query_arg( (string) $url, 'updated' ) );

		$textos = \Evt\Admin\Settings::default_consent();
		// Qué queda de lo de dentro del `script` depende de la versión de
		// WordPress; lo que no puede quedar es el `script`.
		$this->assertStringStartsWith( '<p>Tratamiento</p>', $textos['privacy'] );
		$this->assertStringNotContainsString( 'script', $textos['privacy'], 'sin lo que no es HTML de un texto' );
		$this->assertSame( '', $textos['image'], 'en blanco también se guarda' );
		$this->assertSame( 0, $textos['from'] );

		ob_start();
		\Evt\Admin\Settings::render();
		$html = (string) ob_get_clean();
		$this->assertStringContainsString( 'Protección de datos de los eventos nuevos', $html );
		// En el editor de WordPress: escapado con el editor visual, tal cual en
		// el de código, que es el que sale sin navegador. Los dos, en su campo.
		$this->assertMatchesRegularExpression( '#name="evt_consent_privacy"[^>]*>(&lt;p&gt;|<p>)Tratamiento#', $html );
	}

	/**
	 * La organización y los enlaces del pie se guardan desde Ajustes, y se repintan.
	 */
	public function test_the_org_and_the_footer_links_are_saved_from_the_settings_screen() {
		set_current_screen( 'dashboard' );
		$this->acting_as( $this->administrator() );

		$this->post(
			array(
				'evt_action'       => 'chrome',
				'evt_org'          => ' Dirección General de Ejemplo <b>',
				'evt_footer_label' => array( 'Aviso legal', 'A medias', '' ),
				'evt_footer_url'   => array( 'https://www.example.org/aviso/', '', '' ),
			),
			\Evt\Admin\Settings::NONCE_CHROME,
			'_evt_chrome_nonce'
		);
		$url = $this->exit_url( array( \Evt\Admin\Settings::class, 'handle_actions' ) );
		$this->assertSame( 'synced', $this->query_arg( (string) $url, 'updated' ) );

		$this->assertSame( 'Dirección General de Ejemplo', get_option( \Evt\Admin\Settings::OPTION_ORG ) );
		$this->assertSame(
			array(
				array(
					'label' => 'Aviso legal',
					'url'   => 'https://www.example.org/aviso/',
				),
			),
			\Evt\Admin\Settings::footer_links(),
			'la fila a medias no se guarda'
		);

		ob_start();
		\Evt\Admin\Settings::render();
		$html = (string) ob_get_clean();
		$this->assertStringContainsString( 'value="Dirección General de Ejemplo"', $html );
		$this->assertStringContainsString( 'value="https://www.example.org/aviso/"', $html );
		$this->assertStringContainsString( 'name="evt_footer_label[2]"', $html, 'el guardado y dos huecos más' );
		$this->assertStringNotContainsString( 'name="evt_footer_label[3]"', $html );

		// Una opción corrompida no rompe la pantalla ni el pie.
		update_option( \Evt\Admin\Settings::OPTION_FOOTER_LINKS, 'no es una lista' );
		$this->assertSame( array(), \Evt\Admin\Settings::footer_links() );
	}

	/**
	 * Lo que no es un evento publicado en la raíz no se toca.
	 */
	public function test_what_is_not_a_root_event_is_left_alone() {
		update_option( EventPostType::OPTION_ROOT_URLS, '1' );
		$evento   = $this->event( $this->administrator(), array( $this->area() ), array(), array( 'post_name' => 'jornadas' ) );
		$borrador = $this->event(
			$this->administrator(),
			array( $this->area() ),
			array(),
			array(
				'post_status' => 'draft',
				'post_name'   => 'borrador',
			)
		);
		$entrada  = self::factory()->post->create();

		$this->assertSame( 'x', EventPostType::resolve_request( 'x' ), 'lo que no es una lista, tal cual' );
		$this->assertSame( array( 'pagename' => 'no-existe' ), $this->resolver( 'no-existe', array( 'pagename' => 'no-existe' ) ) );
		$this->assertSame( array( 'post_type' => 'post' ), $this->resolver( 'jornadas', array( 'post_type' => 'post' ) ), 'ya resuelta, no se toca' );
		$this->assertStringNotContainsString( home_url( '/borrador/' ), (string) EventPostType::root_link( 'u', get_post( $borrador ) ) );
		$this->assertSame( 'u', EventPostType::root_link( 'u', get_post( $entrada ) ) );
		$this->assertSame( home_url( '/jornadas/' ), get_permalink( $evento ) );

		$this->assertContains( EventPostType::ENTRY_VAR, EventPostType::query_vars( array() ) );
		$this->assertSame( 'y', EventPostType::query_vars( 'y' ) );

		set_query_var( EventPostType::ENTRY_VAR, 7 );
		$this->assertFalse( EventPostType::keep_entry_url( 'http://a/' ), 'la ficha conserva su URL' );
		set_query_var( EventPostType::ENTRY_VAR, 0 );
		$this->assertSame( 'http://a/', EventPostType::keep_entry_url( 'http://a/' ) );
	}

	/**
	 * La tipografía del evento se carga de verdad, con su SRI.
	 */
	public function test_the_fonts_of_the_event_are_loaded_with_integrity() {
		Fonts::enqueue( array( 'lato', 'times', '', 'no-existe' ) );

		$this->assertTrue( wp_style_is( 'evt-font-lato-400', 'enqueued' ) );
		$this->assertTrue( wp_style_is( 'evt-font-lato-700', 'enqueued' ) );
		$this->assertFalse( wp_style_is( 'evt-font-times-400', 'enqueued' ), 'la del sistema no carga nada' );

		$url = Fonts::url( 'lato', 400 );
		// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- es la etiqueta que WordPress le pasa al filtro, no una hoja.
		$tag = Fonts::integrity( "<link rel='stylesheet' id='evt-font-lato-400-css' href='{$url}' media='all' />", 'evt-font-lato-400', $url );
		$this->assertStringContainsString( 'integrity="' . Fonts::FILES['lato'][400] . '"', $tag );
		$this->assertStringContainsString( 'crossorigin="anonymous"', $tag );
		$this->assertStringContainsString( '@fontsource/source-serif-4@', Fonts::url( 'source-serif', 400 ) );
		$local = 'http://localhost/node_modules/@fontsource/lato/latin-400.css';
		$this->assertSame( 'x', Fonts::integrity( 'x', 'evt-font-lato-400', $local ), 'servida en local no lleva SRI' );
		$this->assertSame( 'x', Fonts::integrity( 'x', 'otra-hoja', $url ), 'las hojas de otros no se tocan' );
		$this->assertSame( 'x', Fonts::integrity( 'x', 'evt-font-x', 'https://cdn.jsdelivr.net/npm/otra@1/a.css' ) );

		wp_dequeue_style( 'evt-font-lato-400' );
		wp_dequeue_style( 'evt-font-lato-700' );
	}

	/**
	 * Un cartel en PDF se ofrece para descargar y se ve la destacada.
	 */
	public function test_a_pdf_poster_is_offered_for_download() {
		$evento = $this->event( $this->administrator(), array( $this->area() ) );
		$pdf    = self::factory()->attachment->create(
			array(
				'post_mime_type' => 'application/pdf',
				'guid'           => 'https://example.org/cartel.pdf',
				'post_parent'    => $evento,
			)
		);
		update_post_meta( $pdf, '_wp_attached_file', 'cartel.pdf' );
		update_post_meta( $evento, EventMetaKeys::POSTER_ID, $pdf );

		$m = EventView::model( $evento );

		$this->assertStringContainsString( 'cartel.pdf', (string) $m['appearance']['poster_file'] );
		$this->assertStringContainsString( 'Descargar el cartel (PDF)', \Evt\PublicFront\Block\PosterBlock::html( $m ) );
	}
}
