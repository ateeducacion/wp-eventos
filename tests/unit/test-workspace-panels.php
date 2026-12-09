<?php
/**
 * Rendering tests for the five panels of the event workshop.
 *
 * @package Evt
 */

use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Programme;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\View\EventWorkspaceView;

/**
 * Que las cinco pestañas del taller se pinten, y con datos dentro.
 *
 * `test-views.php` ya comprueba que la pantalla se monta; esto es lo otro: que
 * cada panel **enseña lo que tiene que enseñar** cuando el evento trae ponentes,
 * programa, talleres, inscripciones y preguntas. Son los paneles que más código
 * tienen y los que nadie mira hasta abrir el navegador: una clave que ya no está
 * en el modelo aquí es un error fatal, no un hueco de estilo.
 */
class Test_Workspace_Panels extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Con las páginas del aplicativo ya creadas.
	 */
	public function set_up() {
		parent::set_up();
		$this->pages();
	}

	/**
	 * El evento de estas pruebas, con todo lo que puede colgar de él.
	 *
	 * @return int
	 */
	private function evento(): int {
		$area   = $this->area( 'Innovación' );
		$autor  = $this->administrator();
		$evento = $this->event(
			$autor,
			array( $area ),
			array(
				EventMetaKeys::START_DATE => '2026-10-28',
				EventMetaKeys::END_DATE   => '2026-10-30',
			),
			array( 'post_title' => 'Jornadas de prueba' )
		);
		$this->acting_as( $autor );
		return $evento;
	}

	/**
	 * El modelo del taller abierto por una pestaña.
	 *
	 * @param int    $evento Event ID.
	 * @param string $panel  Panel key.
	 * @return array<string, mixed>
	 */
	private function modelo( int $evento, string $panel ): array {
		$_GET[ EventWorkspace::ARG_EVENT ] = (string) $evento;
		$_GET[ EventWorkspace::ARG_PANEL ] = $panel;
		return EventWorkspace::model();
	}

	/**
	 * «Datos del evento» abre con «Publicación» y su interruptor.
	 */
	public function test_the_data_panel_shows_the_publish_switch() {
		$admin  = $this->administrator();
		$evento = $this->event( $admin, array( $this->area() ) );
		$this->acting_as( $admin );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_SETTINGS );

		$this->assertStringContainsString( 'evt-publicacion', $html );
		$this->assertStringContainsString( 'value="' . EventWorkspace::OP_UNPUBLISH . '"', $html );
		$this->assertStringContainsString( 'data-evt-switch', $html );
	}

	/**
	 * El PDF del programa se sube en «Programa», con su casilla, y ya no en «Apariencia».
	 */
	public function test_the_programme_pdf_lives_in_the_programme_tab() {
		$evento = $this->evento();

		$programa = $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME );
		$this->assertStringContainsString( 'value="' . EventWorkspace::OP_PROGRAMME_FILE . '"', $programa );
		$this->assertStringContainsString( 'name="evt_programme_file_id"', $programa );
		$this->assertStringContainsString( 'name="' . EventMetaKeys::PROGRAMME_EMBED . '"', $programa );
		$this->assertStringContainsString( 'sin PDF', $programa );
		$this->assertStringContainsString( 'Elija un PDF</strong> o arrástrelo aquí', $programa, 'el PDF, en masculino' );

		$this->assertStringNotContainsString( 'name="evt_programme_file_id"', $this->pintar( $evento, EventWorkspace::PANEL_LOOK ) );

		// Con el PDF puesto, la tarjeta dice qué se hace con él.
		$pdf = self::factory()->attachment->create(
			array(
				'post_mime_type' => 'application/pdf',
				'file'           => 'programa.pdf',
				'post_parent'    => $evento,
			)
		);
		update_post_meta( $evento, EventMetaKeys::PROGRAMME_FILE_ID, $pdf );
		$this->assertStringContainsString( 'botón de descarga', $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME ) );
		update_post_meta( $evento, EventMetaKeys::PROGRAMME_EMBED, true );
		$this->assertStringContainsString( 'se ve en la página, en lugar de la parrilla', $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME ) );
	}

	/**
	 * Eliminar un punto de control es un botón que pregunta antes, y dice qué se pierde.
	 */
	public function test_removing_a_checkpoint_says_what_it_does() {
		$evento = $this->evento();
		update_post_meta(
			$evento,
			RegistrationMetaKeys::ATTENDANCE_POINTS,
			wp_slash(
				(string) wp_json_encode(
					array(
						array(
							'id'    => 'abcdef12',
							'label' => 'Entrada',
							'token' => str_repeat( 'a', 32 ),
							'open'  => false,
						),
					)
				)
			)
		);

		$html = $this->pintar( $evento, EventWorkspace::PANEL_ATTENDANCE );
		$this->assertStringContainsString( 'form="evt-pt-del-abcdef12"', $html, 'el botón de la tarjeta envía el formulario de eliminar' );
		$this->assertStringContainsString( 'data-evt-confirm="¿Eliminar el punto de control «Entrada»? Su código QR dejará de servir', $html );
		$this->assertStringContainsString( 'data-evt-confirm-ok="Eliminar el punto"', $html );
		$this->assertStringContainsString( 'name="' . EventWorkspace::FIELD_ROW . '" value="' . hexdec( 'abcdef12' ) . '"', $html );
		$this->assertStringNotContainsString( 'evt_pt_remove', $html, 'ya no hay casilla que quite al guardar' );
	}

	/**
	 * Fechas y horas se piden con los campos del navegador, en todos los paneles.
	 *
	 * El valor viaja como AAAA-MM-DD y HH:MM; cómo se pinta lo decide el
	 * navegador de cada cual (ADR-0058).
	 */
	public function test_dates_and_times_use_the_fields_of_the_browser() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_START, '2026-09-01' );

		$alta = $this->pintar_alta( $evento, EventWorkspace::PANEL_PROGRAMME );
		$this->assertStringContainsString( '<input type="date" id="evt-ac-date" name="evt_ac_date" value="" required list="evt-dias"', $alta );
		$this->assertStringContainsString( '<input type="time" id="evt-ac-start" name="evt_ac_start" value=""', $alta );
		$this->assertStringContainsString( '<input type="time" id="evt-ac-end" name="evt_ac_end" value=""', $alta );
		// Los días del evento, a un clic.
		$this->assertStringContainsString( '<option value="2026-10-28"', $alta );
		$this->assertStringContainsString( '<option value="2026-10-30"', $alta );

		$plazos = $this->pintar( $evento, EventWorkspace::PANEL_SIGNUP );
		$this->assertStringContainsString( '<input type="date" id="evt-ins-desde" name="evt_signup_start" value="2026-09-01"', $plazos );

		foreach ( array( $alta, $plazos, $this->pintar( $evento, EventWorkspace::PANEL_SETTINGS ) ) as $html ) {
			$this->assertStringNotContainsString( 'placeholder="dd/mm/aaaa"', $html );
			$this->assertStringNotContainsString( 'placeholder="hh:mm"', $html );
		}
	}

	/**
	 * Lo que una sección no toma del evento se ve en la tabla y en «Apariencia».
	 *
	 * Sin esto, quien cambia el color del evento y no lo ve en una sección
	 * piensa que no se ha guardado.
	 */
	public function test_sections_with_their_own_look_are_pointed_out() {
		$evento   = $this->evento();
		$propia   = $this->event_page( $evento, 'contacto', array( 'post_title' => 'Contacto' ) );
		$heredada = $this->event_page( $evento, 'programa', array( 'post_title' => 'Programa' ) );
		update_post_meta( $propia, EventMetaKeys::HEADER_BG, '#aa0000' );
		update_post_meta( $propia, EventMetaKeys::TITLE_FONT, 'lato' );

		$filas = array_column( (array) $this->modelo( $evento, EventWorkspace::PANEL_SECTIONS )['sections'], 'own_look', 'id' );
		$this->assertSame( array( 'color de fondo de la cabecera', 'tipografía de los títulos' ), $filas[ $propia ] );
		$this->assertSame( array(), $filas[ $heredada ] );

		update_post_meta( $heredada, EventMetaKeys::MENU_HIDDEN, true );
		$tabla = $this->pintar( $evento, EventWorkspace::PANEL_SECTIONS );
		$this->assertSame( 1, substr_count( $tabla, '>Apariencia propia</span>' ) );
		$this->assertSame( 1, substr_count( $tabla, '>Fuera del menú</span>' ), 'la que no sale en el menú lo dice en su fila' );

		$apariencia = wp_strip_all_tags( $this->pintar( $evento, EventWorkspace::PANEL_LOOK ) );
		$this->assertStringContainsString( 'Estas secciones tienen apariencia propia', $apariencia );
		$this->assertStringContainsString( 'color de fondo de la cabecera, tipografía de los títulos', $apariencia );
		$this->assertStringNotContainsString( 'Programa:', $apariencia );

		delete_post_meta( $propia, EventMetaKeys::HEADER_BG );
		delete_post_meta( $propia, EventMetaKeys::TITLE_FONT );
		$this->assertStringNotContainsString( 'apariencia propia', $this->pintar( $evento, EventWorkspace::PANEL_LOOK ), 'si todas siguen al evento, no se dice nada' );
	}

	/**
	 * «Datos del evento» pinta los ámbitos en árbol, con las listas bien anidadas.
	 */
	public function test_the_scopes_are_painted_as_a_tree() {
		$raiz   = $this->area( 'Organismo' );
		$hija   = $this->area( 'Servicio' );
		$nieta  = $this->area( 'Unidad' );
		$suelta = $this->area( 'Otro organismo' );
		wp_update_term( $hija, 'evt_area', array( 'parent' => $raiz ) );
		wp_update_term( $nieta, 'evt_area', array( 'parent' => $hija ) );
		$evento = $this->event( $this->administrator(), array( $nieta ) );

		$this->acting_as( $this->organiser( array( $hija ) ) );
		$html = $this->pintar( $evento, EventWorkspace::PANEL_SETTINGS );

		$this->assertStringContainsString( 'data-evt-arbol', $html );
		$this->assertStringContainsString( '<span class="evt-arbol__contexto" title="Organismo">Organismo</span>', $html, 'lo de encima, sin casilla' );
		$this->assertMatchesRegularExpression( '/value="' . $nieta . '"\s+checked/', $html, 'lo del evento, marcado' );
		$this->assertStringNotContainsString( 'Otro organismo', $html );

		// Tantas listas abiertas como cerradas: el anidado cuadra.
		$arbol = substr( $html, strpos( $html, '<ul class="evt-arbol"' ) );
		$arbol = substr( $arbol, 0, strpos( $arbol, '</fieldset>' ) );
		$this->assertSame( substr_count( $arbol, '<ul' ), substr_count( $arbol, '</ul>' ) );
		$this->assertSame( substr_count( $arbol, '<li' ), substr_count( $arbol, '</li>' ) );
	}

	/**
	 * Elegir cualquier ámbito es de administración, y se pinta en amarillo.
	 */
	public function test_choosing_any_scope_is_marked_as_administration_only() {
		$area   = $this->area( 'Innovación' );
		$evento = $this->event( $this->administrator(), array( $area ) );

		$this->acting_as( $this->administrator() );
		$admin = $this->pintar( $evento, EventWorkspace::PANEL_SETTINGS );
		$this->assertStringContainsString( 'evt-solo-admin--nota', $admin );
		$this->assertStringContainsString( 'Puede asignar cualquier ámbito', $admin );

		$this->acting_as( $this->organiser( array( $area ) ) );
		$suyo = $this->pintar( $evento, EventWorkspace::PANEL_SETTINGS );
		$this->assertStringNotContainsString( 'evt-solo-admin', $suyo );
	}

	/**
	 * Lo que se pinta de una pestaña.
	 *
	 * @param int    $evento Event ID.
	 * @param string $panel  Panel key.
	 * @return string
	 */
	private function pintar( int $evento, string $panel ): string {
		return EventWorkspaceView::html( $this->modelo( $evento, $panel ) );
	}

	/**
	 * Lo que se pinta de una pestaña con el panel lateral de alta abierto.
	 *
	 * @param int    $evento Event ID.
	 * @param string $panel  Panel key.
	 * @return string
	 */
	private function pintar_alta( int $evento, string $panel ): string {
		$_GET[ EventWorkspace::ARG_NEW ] = '1';
		$html                            = $this->pintar( $evento, $panel );
		unset( $_GET[ EventWorkspace::ARG_NEW ] );
		return $html;
	}

	/**
	 * Un ponente.
	 *
	 * @param int    $evento Event ID.
	 * @param string $nombre Name.
	 * @return int
	 */
	private function ponente( int $evento, string $nombre ): int {
		return Programme::save_speaker(
			$evento,
			0,
			array(
				'name' => $nombre,
				'role' => 'Asesora de formación',
				'org'  => 'Centro de formación Norte',
				'bio'  => 'Trabaja en formación del profesorado.',
			)
		);
	}

	/**
	 * Una actividad.
	 *
	 * @param int                  $evento  Event ID.
	 * @param array<string, mixed> $cambios Overrides.
	 * @return int
	 */
	private function actividad( int $evento, array $cambios = array() ): int {
		return Programme::save_activity(
			$evento,
			0,
			array_merge(
				array(
					'title'    => 'Ponencia inaugural',
					'kind'     => 'ponencia',
					'date'     => '2026-10-28',
					'start'    => '09:30',
					'end'      => '10:30',
					'venue'    => 'Centro de formación Norte',
					'room'     => 'Salón de actos',
					'seats'    => 0,
					'summary'  => 'Abre las jornadas.',
					'speakers' => array(),
				),
				$cambios
			)
		);
	}

	/**
	 * Lo que se mandó a la papelera sale en «Papelera (N)», ponentes y actividades juntos, con su «Restaurar».
	 */
	public function test_the_trash_lists_what_was_sent_to_it() {
		$evento = $this->evento();
		$this->assertStringNotContainsString( 'Papelera (', $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME ), 'vacía, no se enseña' );

		wp_trash_post( $this->ponente( $evento, 'Ana Martín' ) );
		wp_trash_post( $this->actividad( $evento, array( 'title' => '' ) ) );

		foreach ( array( EventWorkspace::PANEL_PROGRAMME, EventWorkspace::PANEL_SPEAKERS ) as $panel ) {
			$html = $this->pintar( $evento, $panel );
			$this->assertStringContainsString( 'Papelera (2)', $html );
			$this->assertStringContainsString( '<td data-rotulo="Qué era">Ponente</td>', $html );
			$this->assertStringContainsString( '<td data-rotulo="Título">Ana Martín</td>', $html );
			$this->assertStringContainsString( '<td data-rotulo="Qué era">Actividad</td>', $html );
			$this->assertStringContainsString( 'Restaurar esta ficha', $html );
			$this->assertStringContainsString( 'value="row_restore"', $html );
		}
	}

	// ─── Ponentes ──────────────────────────────────────────────────────────

	/**
	 * La ficha de cada ponente, con sus botones de icono y su orden.
	 */
	public function test_the_speakers_panel_paints_its_cards() {
		$evento = $this->evento();
		$this->ponente( $evento, 'Ana Martín Cabrera' );
		$this->ponente( $evento, 'Luis Gómez Perdomo' );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_SPEAKERS );

		$this->assertStringContainsString( 'Ana Martín Cabrera', $html );
		$this->assertStringContainsString( 'Luis Gómez Perdomo', $html );
		$this->assertStringContainsString( 'Asesora de formación', $html );
		// Los botones son de icono con bocadillo (ADR-0029): lo que dice qué
		// hacen es su texto accesible, no el dibujo.
		$this->assertStringContainsString( 'Editar', $html );
		$this->assertStringContainsString( 'papelera', $html );
		$this->assertStringContainsString( '<svg', $html, 'los iconos van en línea' );
		$this->assertStringContainsString( 'method="post"', $html );
	}

	/**
	 * Y el formulario de alta, con su lista de campos.
	 */
	public function test_the_speakers_panel_paints_the_form() {
		$evento = $this->evento();
		$this->assertMatchesRegularExpression( '/data-evt-cajon\s+hidden/', $this->pintar( $evento, EventWorkspace::PANEL_SPEAKERS ), 'sin pedirlo, el panel de alta está en la página pero escondido' );
		$html = $this->pintar_alta( $evento, EventWorkspace::PANEL_SPEAKERS );

		$this->assertStringContainsString( 'data-evt-cajon', $html, 'el alta va en el panel lateral' );
		foreach ( array( 'evt_sp_name', 'evt_sp_role', 'evt_sp_org', 'evt_sp_bio' ) as $campo ) {
			$this->assertStringContainsString( 'name="' . $campo . '"', $html, 'falta ' . $campo );
		}
	}

	/**
	 * Sin ponentes, lo dice en vez de pintar una tabla vacía.
	 */
	public function test_the_speakers_panel_says_when_there_is_nobody() {
		$html = $this->pintar( $this->evento(), EventWorkspace::PANEL_SPEAKERS );
		$this->assertStringContainsString( 'ponente', $html );
		$this->assertStringNotContainsString( 'Ana Martín', $html );
	}

	// ─── Programa ──────────────────────────────────────────────────────────

	/**
	 * La parrilla agrupa por día y, dentro del día, por sede (ADR-0024).
	 */
	public function test_the_programme_panel_groups_by_day_and_venue() {
		$evento = $this->evento();
		$this->actividad( $evento );
		$this->actividad(
			$evento,
			array(
				'title' => 'Taller de radio escolar',
				'kind'  => ProgrammeMetaKeys::KIND_WORKSHOP,
				'start' => '16:00',
				'end'   => '18:00',
				'venue' => 'Instituto Sur',
				'seats' => 20,
			)
		);

		$html = $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME );

		$this->assertStringContainsString( 'Ponencia inaugural', $html );
		$this->assertStringContainsString( 'Taller de radio escolar', $html );
		// Dos sedes el mismo día: las dos tienen que salir con su rótulo.
		$this->assertStringContainsString( 'Centro de formación Norte', $html );
		$this->assertStringContainsString( 'Instituto Sur', $html );
		$this->assertStringContainsString( '09:30', $html );
	}

	/**
	 * «Duplicar» abre el alta con los datos de la otra actividad, y no crea nada hasta guardar.
	 */
	public function test_duplicating_an_activity_opens_a_new_one_with_its_data() {
		$evento = $this->evento();
		$taller = $this->actividad(
			$evento,
			array(
				'title' => 'Taller de radio escolar',
				'kind'  => ProgrammeMetaKeys::KIND_WORKSHOP,
				'start' => '16:00',
				'end'   => '18:00',
				'seats' => 20,
			)
		);

		$html = $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME );
		$this->assertStringContainsString( EventWorkspace::ARG_COPY . '=' . $taller, $html, 'cada fila trae su enlace' );
		$this->assertStringContainsString( 'Duplicar esta actividad', $html );

		$_GET[ EventWorkspace::ARG_COPY ] = (string) $taller;
		$modelo                           = $this->modelo( $evento, EventWorkspace::PANEL_PROGRAMME );
		$html                             = $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME );
		$this->assertSame( 0, $modelo['edit_values']['id'], 'sin identificador: se guardará como una nueva' );
		$this->assertTrue( $modelo['drawer'] );
		$this->assertStringContainsString( 'Duplicar actividad', $html );
		$this->assertStringContainsString( 'name="' . EventWorkspace::FIELD_ROW . '" value="0"', $html );
		$this->assertStringContainsString( 'value="Taller de radio escolar"', $html );
		$this->assertStringContainsString( 'value="16:00"', $html );
		$this->assertCount( 1, Programme::activities( $evento ), 'abrir el formulario no crea nada' );

		// Lo que no es una actividad de este evento no se copia, y en «Ponentes» no pinta nada.
		$otro                             = $this->event( get_current_user_id(), array( $this->area( 'Otra área' ) ) );
		$_GET[ EventWorkspace::ARG_COPY ] = (string) $this->actividad( $otro );
		$this->assertSame( array(), $this->modelo( $evento, EventWorkspace::PANEL_PROGRAMME )['edit_values'] );
		$_GET[ EventWorkspace::ARG_COPY ] = (string) $taller;
		$this->assertSame( array(), $this->modelo( $evento, EventWorkspace::PANEL_SPEAKERS )['edit_values'] );
		unset( $_GET[ EventWorkspace::ARG_COPY ] );
	}

	/**
	 * El formulario de actividad trae la lista cerrada de tipos.
	 */
	public function test_the_programme_panel_offers_the_closed_list_of_kinds() {
		$html = $this->pintar_alta( $this->evento(), EventWorkspace::PANEL_PROGRAMME );

		foreach ( ProgrammeMetaKeys::activity_kinds() as $rotulo ) {
			$this->assertStringContainsString( esc_html( $rotulo ), $html );
		}
		$this->assertStringContainsString( 'name="evt_ac_date"', $html );
		$this->assertStringContainsString( 'name="evt_ac_seats"', $html );
	}

	// ─── Talleres, dentro del programa ─────────────────────────────────────

	/**
	 * Un taller lleva en su fila su ocupación; con «Solo talleres», el resto
	 * de actividades no sale.
	 */
	public function test_the_programme_shows_workshop_seats_and_filters_them() {
		$evento = $this->evento();
		$taller = $this->actividad(
			$evento,
			array(
				'title' => 'Taller de robótica',
				'kind'  => ProgrammeMetaKeys::KIND_WORKSHOP,
				'seats' => 12,
			)
		);
		// Una actividad que no es taller no tiene por qué salir aquí.
		$this->actividad(
			$evento,
			array(
				'title' => 'Debate de clausura',
				'kind'  => 'mesa',
			)
		);

		$todo = $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME );
		$this->assertStringContainsString( 'Debate de clausura', $todo );
		$this->assertStringContainsString( '0 de 12 plazas', $todo, 'el aforo y la ocupación en la fila del taller' );

		$_GET[ EventWorkspace::ARG_ONLY ] = 'talleres';
		$solo                             = $this->pintar( $evento, EventWorkspace::PANEL_PROGRAMME );
		unset( $_GET[ EventWorkspace::ARG_ONLY ] );

		$this->assertStringContainsString( 'Taller de robótica', $solo );
		$this->assertStringNotContainsString( 'Debate de clausura', $solo, 'solo talleres' );
		unset( $taller );
	}

	/**
	 * La ocupación es la que cuenta el candado, por taller y no por título:
	 * dos turnos con el mismo nombre no se suman las plazas uno al otro.
	 */
	public function test_the_workshop_seats_count_by_id_not_by_title() {
		$evento = $this->evento();
		$turnos = array();
		foreach ( array( 1, 2 ) as $n ) {
			$turnos[ $n ] = $this->actividad(
				$evento,
				array(
					'title' => 'Taller de robótica',
					'kind'  => ProgrammeMetaKeys::KIND_WORKSHOP,
					'seats' => 12,
				)
			);
		}
		$una = $this->inscribir( $evento, 'Ana', 'Pérez', 'ana@example.org' );
		Registrations::seat( $evento, $una, $turnos[1] );

		$plazas = $this->modelo( $evento, EventWorkspace::PANEL_PROGRAMME )['workshop_seats'];

		$this->assertSame( 1, $plazas[ $turnos[1] ]['taken'] );
		$this->assertSame( 0, $plazas[ $turnos[2] ]['taken'] );
	}

	/**
	 * El «+» de los botones de alta se ve: `wp_kses_post()` se comía el SVG.
	 */
	public function test_the_add_buttons_keep_their_plus_icon() {
		$evento = $this->evento();
		foreach ( array( EventWorkspace::PANEL_SECTIONS, EventWorkspace::PANEL_SPEAKERS, EventWorkspace::PANEL_PROGRAMME ) as $panel ) {
			$this->assertStringContainsString( 'M12 4a1 1 0 0 1 1 1v6h6', $this->pintar( $evento, $panel ), $panel );
		}
	}

	/**
	 * El botón «Restaurar» de la papelera de secciones lleva su icono.
	 */
	public function test_the_section_restore_button_has_its_icon() {
		$evento  = $this->evento();
		$seccion = $this->event_page( $evento );
		wp_trash_post( $seccion );
		$_GET[ EventWorkspace::ARG_TRASH ] = '1';

		$html = $this->pintar( $evento, EventWorkspace::PANEL_SECTIONS );
		unset( $_GET[ EventWorkspace::ARG_TRASH ] );

		$this->assertStringContainsString( 'M12 5a7 7 0 1 1-6.7 9h2.2', $html );
		$this->assertStringContainsString( 'name="' . EventWorkspace::FIELD_SECTION . '" value="' . $seccion . '"', $html );
	}

	// ─── Participantes ─────────────────────────────────────────────────────

	/**
	 * La tabla de participantes, sus columnas y su exportación.
	 */
	public function test_the_participants_panel_paints_the_table() {
		$evento = $this->evento();
		$this->inscribir( $evento, 'Ana', 'Martín Cabrera', 'ana@example.org' );
		$this->inscribir( $evento, 'Luis', 'Gómez Perdomo', 'luis@example.org' );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_PEOPLE );

		$this->assertStringContainsString( 'Ana Martín Cabrera', $html );
		$this->assertStringContainsString( 'luis@example.org', $html );
		foreach ( \Evt\PublicFront\Participants::columns() as $rotulo ) {
			$this->assertStringContainsString( esc_html( $rotulo ), $html );
		}
		// La exportación va por POST con nonce: un enlace en GET que descarga
		// la lista de personas es justo lo que no puede pegarse en un correo.
		$this->assertStringContainsString( EventWorkspace::OP_EXPORT, $html );
		$this->assertStringContainsString( 'method="post"', $html );
	}

	/**
	 * Y el buscador acota lo que se ve.
	 */
	public function test_the_participants_panel_filters() {
		$evento = $this->evento();
		$this->inscribir( $evento, 'Ana', 'Martín Cabrera', 'ana@example.org' );
		$this->inscribir( $evento, 'Luis', 'Gómez Perdomo', 'luis@example.org' );

		$_GET[ EventWorkspace::ARG_Q ] = 'perdomo';
		$html                          = $this->pintar( $evento, EventWorkspace::PANEL_PEOPLE );

		$this->assertStringContainsString( 'Luis Gómez Perdomo', $html );
		$this->assertStringNotContainsString( 'Ana Martín Cabrera', $html );
		unset( $_GET[ EventWorkspace::ARG_Q ] );
	}

	// ─── Inscripción ───────────────────────────────────────────────────────

	/**
	 * El panel de inscripción trae los plazos, el consentimiento y las preguntas.
	 */
	public function test_the_signup_panel_paints_the_settings_and_the_questions() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN, true );
		update_post_meta( $evento, RegistrationMetaKeys::CONSENT_VERSION, 4 );
		update_post_meta(
			$evento,
			RegistrationMetaKeys::SIGNUP_QUESTIONS,
			wp_slash(
				(string) wp_json_encode(
					array(
						array(
							'id'       => 'qcomida000001',
							'label'    => 'Se queda a comer',
							'type'     => 'check',
							'options'  => array(),
							'required' => false,
						),
					)
				)
			)
		);

		$html = $this->pintar( $evento, EventWorkspace::PANEL_SIGNUP );

		$this->assertStringContainsString( 'name="evt_signup_open"', $html );
		$this->assertStringContainsString( 'name="evt_workshop_open"', $html );
		$this->assertStringContainsString( 'name="evt_consent_privacy"', $html );
		$this->assertStringContainsString( 'versión 4', $html, 'la versión del consentimiento está a la vista' );

		// La pregunta guardada, y la fila en blanco para añadir otra.
		$this->assertStringContainsString( 'Se queda a comer', $html );
		$this->assertStringContainsString( 'evt_q_label[0]', $html );
		$this->assertStringContainsString( 'evt_q_label[1]', $html, 'la fila en blanco del final' );
		$this->assertStringContainsString( 'Añadir una pregunta', $html );
		$this->assertStringContainsString( 'name="evt_q_remove[0]"', $html, 'la guardada se quita con una casilla' );
		$this->assertStringNotContainsString( 'name="evt_q_remove[1]"', $html, 'la fila en blanco no tiene nada que quitar' );
		$this->assertStringContainsString( 'data-evt-q-opciones="one many"', $html, 'el guion sabe qué tipos llevan opciones' );
		$this->assertStringContainsString( 'data-evt-pregunta-nueva hidden', $html, 'el botón de añadir otra lo enseña el guion' );
		$this->assertStringContainsString( 'role="switch"', $html, 'los interruptores son interruptores' );
		$this->assertStringContainsString( 'data-evt-guardar', $html, 'la barra de guardar' );

		// Y los cuatro tipos, que son lista cerrada.
		foreach ( RegistrationMetaKeys::question_types() as $rotulo ) {
			$this->assertStringContainsString( esc_html( $rotulo ), $html );
		}
	}

	/**
	 * Con gente inscrita, el panel avisa de lo que ya no se puede tocar.
	 */
	public function test_the_signup_panel_warns_once_somebody_signed_up() {
		$evento = $this->evento();
		$this->inscribir( $evento, 'Ana', 'Martín Cabrera', 'ana@example.org' );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_SIGNUP );

		$this->assertStringContainsString( 'Ya hay personas inscritas', $html );
		$this->assertStringContainsString( 'no cambiar el tipo', $html );
	}

	/**
	 * Las cinco pestañas salen en la barra, con su recuento.
	 */
	public function test_every_tab_is_in_the_bar_with_its_count() {
		$evento = $this->evento();
		$this->ponente( $evento, 'Ana Martín Cabrera' );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_SECTIONS );

		foreach ( array( 'Contenido', 'Ponentes', 'Programa y talleres', 'Formulario y plazos', 'Participantes', 'Configuración', 'Datos del evento' ) as $rotulo ) {
			$this->assertStringContainsString( $rotulo, $html, 'falta en el menú ' . $rotulo );
		}
		$this->assertStringNotContainsString( '>Talleres<', $html, 'los talleres ya no son una pestaña' );
	}

	/**
	 * Una inscripción de prueba.
	 *
	 * @param int    $evento    Event ID.
	 * @param string $nombre    Name.
	 * @param string $apellidos Surname.
	 * @param string $correo    Email.
	 * @return int
	 */
	private function inscribir( int $evento, string $nombre, string $apellidos, string $correo ): int {
		return Registrations::create(
			$evento,
			array(
				'tax_id'  => '12345678Z',
				'name'    => $nombre,
				'surname' => $apellidos,
				'email'   => $correo,
				'phone'   => '600000000',
				'centre'  => 'CEIP El Molino',
				'consent' => true,
			),
			array()
		);
	}
	// ─── el estado vacío y el desplegable de talleres ──────────────────────

	/**
	 * Sin nadie inscrito, la pestaña dice dónde se abre la inscripción.
	 *
	 * Y no deja una tabla sin filas, que parece un fallo del evento.
	 */
	public function test_the_participants_panel_explains_when_there_is_nobody() {
		$evento = $this->evento();
		$html   = $this->pintar( $evento, EventWorkspace::PANEL_PEOPLE );

		$this->assertStringContainsString( 'Todavía no hay nadie inscrito', $html );
		$this->assertStringContainsString( 'Inscripción', $html );
		$this->assertStringNotContainsString( 'por construir', $html, 'el formulario ya existe' );
	}

	/**
	 * Un evento que aún apunta a su formulario antiguo lo dice, y dice que no se lee.
	 */
	public function test_the_participants_panel_names_the_legacy_form_as_history() {
		$evento = $this->evento();
		update_post_meta( $evento, EventMetaKeys::SIGNUP_FORM_ID, '41' );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_PEOPLE );

		$this->assertStringContainsString( '41', $html );
		$this->assertStringContainsString( 'histórico', strtolower( $html ) );
	}

	/**
	 * Con talleres, el filtro trae su desplegable.
	 */
	public function test_the_participants_panel_offers_the_workshop_filter() {
		$evento = $this->evento();
		$this->actividad(
			$evento,
			array(
				'title' => 'Taller de radio escolar',
				'kind'  => ProgrammeMetaKeys::KIND_WORKSHOP,
				'seats' => 20,
			)
		);
		$id = $this->inscribir( $evento, 'Ana', 'Martín Cabrera', 'ana@example.org' );
		Registrations::seat( $evento, $id, \Evt\PublicFront\Programme::workshops( $evento )[0]->ID );

		$html = $this->pintar( $evento, EventWorkspace::PANEL_PEOPLE );

		$this->assertStringContainsString( 'evt-people-taller', $html );
		$this->assertStringContainsString( 'Taller de radio escolar', $html );
		$this->assertStringContainsString( '>Todos<', $html );
	}
}
