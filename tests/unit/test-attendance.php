<?php
/**
 * Tests for the attendance checkpoints, the QR page and the paper sheet.
 *
 * @package Evt
 */

use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Attendance;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Programme;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\View\EventWorkspaceView;

/**
 * El control de asistencia (ADR-0053).
 *
 * - Un punto conserva su testigo aunque se le cambie el nombre: el QR impreso
 *   sigue valiendo.
 * - Se marca con la cuenta, solo con el punto abierto, y la primera hora se
 *   queda.
 * - La organización marca y desmarca a mano, y queda como tal.
 * - La hoja de firmas y el CSV salen de lo mismo.
 */
class Test_Attendance extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * The event.
	 *
	 * @var int
	 */
	private $evento;

	/**
	 * Who organises it.
	 *
	 * @var int
	 */
	private $admin;

	/**
	 * Un evento con su página de inscripción y catálogo.
	 */
	public function set_up(): void {
		parent::set_up();
		add_filter(
			'evt_centres',
			static function (): array {
				return array( '38000001' => 'CEIP El Molino' );
			}
		);
		add_filter( 'pre_wp_mail', '__return_true' );
		$this->app();
		$this->pages();
		$this->admin  = $this->administrator();
		$this->evento = $this->event( $this->admin, array( $this->area( 'Innovación' ) ) );
		$seccion      = $this->event_page( $this->evento, 'inscripcion', array( 'post_name' => 'inscripcion' ) );
		update_post_meta( $seccion, EventMetaKeys::SECTION_TYPE, 'inscripcion' );
	}

	/**
	 * Sin filtros de otro test.
	 */
	public function tear_down(): void {
		remove_all_filters( 'evt_centres' );
		remove_all_filters( 'pre_wp_mail' );
		parent::tear_down();
	}

	/**
	 * Una inscripción.
	 *
	 * @param string $nombre Name.
	 * @param string $dni    Tax ID.
	 * @param string $correo Email.
	 * @return int
	 */
	private function inscripcion( string $nombre, string $dni, string $correo ): int {
		$v = Registrations::validate(
			$this->evento,
			array(
				'tax_id'  => $dni,
				'name'    => $nombre,
				'surname' => 'Pérez',
				'email'   => $correo,
				'centre'  => '38000001',
				'consent' => '1',
			),
			array()
		);
		return (int) Registrations::add( $this->evento, $v['core'], $v['answers'] )['id'];
	}

	/**
	 * Guarda los puntos como lo haría la pestaña.
	 *
	 * @param array<int, array<string, mixed>> $filas Rows.
	 * @return array<int, array<string, mixed>>
	 */
	private function guardar_puntos( array $filas ): array {
		$puntos = Attendance::merge_points( Attendance::points( $this->evento ), $filas );
		update_post_meta( $this->evento, RegistrationMetaKeys::ATTENDANCE_POINTS, wp_slash( (string) wp_json_encode( $puntos ) ) );
		return Attendance::points( $this->evento );
	}

	/**
	 * Pulsar «Confirmar asistencia» desde el QR.
	 *
	 * @param array<string, mixed> $punto Checkpoint.
	 * @return string|null
	 */
	private function marcar( array $punto ): ?string {
		$this->post(
			array(
				Attendance::FIELD_OP    => Attendance::OP_MARK,
				Attendance::FIELD_EVENT => (string) $this->evento,
				Attendance::FIELD_TOKEN => $punto['token'],
			),
			Attendance::NONCE_ACTION,
			Attendance::NONCE_FIELD
		);
		return $this->exit_url( array( Attendance::class, 'maybe_handle_submit' ) );
	}

	/**
	 * Un punto nuevo tiene testigo; renombrarlo no se lo cambia; dejarlo sin nombre lo borra.
	 */
	public function test_points_keep_their_token_when_renamed() {
		$puntos = $this->guardar_puntos(
			array(
				array( 'label' => 'Entrada' ),
				array( 'label' => '' ),
			)
		);
		$this->assertCount( 1, $puntos, 'la fila en blanco no añade nada' );
		$token = $puntos[0]['token'];
		$this->assertMatchesRegularExpression( '/^[a-f0-9]{32}$/', $token );
		$this->assertFalse( $puntos[0]['open'], 'nace cerrado' );

		$puntos = $this->guardar_puntos(
			array(
				array(
					'id'    => $puntos[0]['id'],
					'label' => 'Acreditación',
					'open'  => true,
				),
				array( 'label' => 'Salida' ),
			)
		);
		$this->assertSame( 'Acreditación', $puntos[0]['label'] );
		$this->assertSame( $token, $puntos[0]['token'], 'el QR impreso sigue valiendo' );
		$this->assertTrue( $puntos[0]['open'] );
		$this->assertCount( 2, $puntos );

		$puntos = $this->guardar_puntos(
			array(
				array(
					'id'    => $puntos[0]['id'],
					'label' => '',
				),
				array(
					'id'    => $puntos[1]['id'],
					'label' => 'Salida',
				),
			)
		);
		$this->assertSame( array( 'Salida' ), wp_list_pluck( $puntos, 'label' ) );
		$this->assertNull( Attendance::point_by_token( $this->evento, $token ), 'quitado, su QR ya no abre nada' );
	}

	/**
	 * Mandar «eliminar este punto» desde la pestaña.
	 *
	 * @param int         $evento Event the form says it is about.
	 * @param string      $punto  Checkpoint ID.
	 * @param string|null $nonce  Null for the good one, '' for none.
	 * @return string|null
	 */
	private function eliminar_punto( int $evento, string $punto, ?string $nonce = null ): ?string {
		$op     = EventWorkspace::OP_ATT_POINT_DELETE;
		$fila   = (int) hexdec( $punto );
		$campos = array(
			EventWorkspace::FIELD_DO    => $op,
			EventWorkspace::FIELD_EVENT => (string) $evento,
			EventWorkspace::FIELD_ROW   => (string) $fila,
		);
		$this->acting_as( $this->admin );
		if ( null === $nonce ) {
			$this->post( $campos, EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op, $fila ) );
		} else {
			$this->post( $campos );
		}
		return $this->exit_url( array( EventWorkspace::class, 'handle' ) );
	}

	/**
	 * Guardar la pestaña: los nombres y cuál está abierto llegan del formulario, fila a fila.
	 */
	public function test_saving_the_tab_names_the_checkpoints_and_opens_them() {
		$op = EventWorkspace::PANEL_ATTENDANCE;
		$this->acting_as( $this->admin );
		$this->post(
			array(
				EventWorkspace::FIELD_DO    => $op,
				EventWorkspace::FIELD_EVENT => (string) $this->evento,
				'evt_pt_id'                 => array( '', '' ),
				'evt_pt_label'              => array( 'Entrada', ' Salida <b>tarde</b> ' ),
				'evt_pt_open'               => array( 1 => '1' ),
			),
			EventWorkspace::nonce_action( $op ),
			EventWorkspace::nonce_name( $op, 0 )
		);
		$destino = $this->exit_url( array( EventWorkspace::class, 'handle' ) );

		$puntos = Attendance::points( $this->evento );
		$this->assertSame( array( 'Entrada', 'Salida tarde' ), wp_list_pluck( $puntos, 'label' ), 'cada nombre, saneado' );
		$this->assertSame( array( false, true ), wp_list_pluck( $puntos, 'open' ), 'abierto, solo el que traía su interruptor' );
		$this->assertStringContainsString( EventWorkspace::ARG_PANEL . '=' . EventWorkspace::PANEL_ATTENDANCE, (string) $destino );
		$this->assertSame( 'Puntos de asistencia guardados.', (string) get_transient( 'evt_ws_flash_' . $this->admin )['texto'] );
	}

	/**
	 * El botón «Eliminar» quita ese punto y solo ese; los demás conservan su QR.
	 */
	public function test_the_delete_button_removes_that_checkpoint_only() {
		$puntos = $this->guardar_puntos(
			array(
				array(
					'label' => 'Entrada',
					'open'  => true,
				),
				array( 'label' => 'Salida' ),
			)
		);

		// Sin nonce no se escribe nada.
		$this->eliminar_punto( $this->evento, $puntos[0]['id'], '' );
		$this->assertCount( 2, Attendance::points( $this->evento ) );

		// Desde otro evento no se alcanza: el punto no es suyo.
		$otro = $this->event( $this->admin, array( $this->area( 'Otra' ) ) );
		$this->eliminar_punto( $otro, $puntos[0]['id'] );
		$this->assertCount( 2, Attendance::points( $this->evento ) );
		$this->assertSame( 'error', (string) get_transient( 'evt_ws_flash_' . $this->admin )['tipo'] );

		$destino = $this->eliminar_punto( $this->evento, $puntos[0]['id'] );
		$this->assertStringContainsString( EventWorkspace::ARG_PANEL . '=' . EventWorkspace::PANEL_ATTENDANCE, (string) $destino, 'vuelve a «Asistencia»' );
		$this->assertSame( 'Punto de control eliminado.', (string) get_transient( 'evt_ws_flash_' . $this->admin )['texto'] );
		$quedan = Attendance::points( $this->evento );
		$this->assertSame( array( 'Salida' ), wp_list_pluck( $quedan, 'label' ) );
		$this->assertSame( $puntos[1]['token'], $quedan[0]['token'], 'el QR del que queda sigue valiendo' );
		$this->assertNull( Attendance::point_by_token( $this->evento, $puntos[0]['token'] ), 'el del eliminado ya no abre nada' );
	}

	/**
	 * Con la cuenta y el punto abierto se marca; la primera hora se queda.
	 */
	public function test_marking_with_the_account_while_open() {
		$uid = self::factory()->user->create( array( 'user_email' => 'ana@example.org' ) );
		$id  = $this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );

		$punto = $this->guardar_puntos(
			array(
				array(
					'label' => 'Entrada',
					'open'  => false,
				),
			)
		)[0];

		$this->acting_as( $uid );
		$_GET[ Attendance::ARG_TOKEN ] = $punto['token'];
		$this->assertStringContainsString( 'no está abierto', Attendance::block( $this->evento ) );
		$this->marcar( $punto );
		$this->assertSame( array(), Attendance::marks( $id ), 'cerrado, no marca' );

		$punto = $this->guardar_puntos(
			array(
				array(
					'id'    => $punto['id'],
					'label' => 'Entrada',
					'open'  => true,
				),
			)
		)[0];
		$this->assertStringContainsString( 'Confirmar asistencia', Attendance::block( $this->evento ) );
		$vuelta = $this->marcar( $punto );
		$this->assertSame( $punto['token'], $this->query_arg( (string) $vuelta, Attendance::ARG_TOKEN ), 'vuelve a la misma página' );

		$marcas = Attendance::marks( $id );
		$this->assertArrayHasKey( $punto['id'], $marcas );
		$this->assertSame( Attendance::BY_QR, $marcas[ $punto['id'] ]['by'] );

		update_post_meta(
			$id,
			RegistrationMetaKeys::REG_ATTENDANCE,
			wp_slash(
				(string) wp_json_encode(
					array(
						$punto['id'] => array(
							'at' => '2027-02-06 09:05:00',
							'by' => 'qr',
						),
					)
				)
			)
		);
		$this->marcar( $punto );
		$this->assertSame( '2027-02-06 09:05:00', Attendance::marks( $id )[ $punto['id'] ]['at'], 'escanear dos veces no mueve la hora' );
		$this->assertStringContainsString( 'Asistencia confirmada', Attendance::block( $this->evento ) );
		$this->assertStringContainsString( '9:05', Attendance::block( $this->evento ) );
	}

	/**
	 * Una cuenta sin inscripción en el evento no marca nada, y se le dice qué hacer.
	 */
	public function test_an_account_without_registration_marks_nothing() {
		$otra  = self::factory()->user->create( array( 'user_email' => 'nadie@example.org' ) );
		$id    = $this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );
		$punto = $this->guardar_puntos(
			array(
				array(
					'label' => 'Entrada',
					'open'  => true,
				),
			)
		)[0];

		$this->acting_as( $otra );
		$_GET[ Attendance::ARG_TOKEN ] = $punto['token'];
		$this->marcar( $punto );
		$this->assertSame( array(), Attendance::marks( $id ) );
		$this->assertStringContainsString( 'Avise a la organización', Attendance::block( $this->evento ) );

		$_GET[ Attendance::ARG_TOKEN ] = str_repeat( 'a', 32 );
		$this->assertStringContainsString( 'no es de este evento', Attendance::block( $this->evento ) );
	}

	/**
	 * A mano: lo marcado se marca ahora como manual, lo desmarcado se quita.
	 */
	public function test_manual_marks_from_the_tab() {
		$id     = $this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );
		$puntos = $this->guardar_puntos(
			array(
				array( 'label' => 'Entrada' ),
				array( 'label' => 'Salida' ),
			)
		);
		Attendance::mark( $id, $puntos[0]['id'], Attendance::BY_QR );

		$this->acting_as( $this->admin );
		$op = EventWorkspace::OP_ATT_MARKS;
		$this->post(
			array(
				EventWorkspace::FIELD_DO    => $op,
				EventWorkspace::FIELD_EVENT => (string) $this->evento,
				'evt_at_rows'               => array( (string) $id, '999999' ),
				'evt_at'                    => array( $id => array( $puntos[1]['id'] => '1' ) ),
				'evt_at_was'                => array( $id => array( $puntos[0]['id'] => '1' ) ),
			),
			EventWorkspace::nonce_action( $op ),
			EventWorkspace::nonce_name( $op )
		);
		$this->exit_url( array( EventWorkspace::class, 'handle' ) );

		$marcas = Attendance::marks( $id );
		$this->assertArrayNotHasKey( $puntos[0]['id'], $marcas, 'desmarcada a mano' );
		$this->assertSame( Attendance::BY_MANUAL, $marcas[ $puntos[1]['id'] ]['by'] );
	}

	/**
	 * Una marca por QR que llegó con la pestaña abierta no se borra al guardar.
	 */
	public function test_saving_the_tab_keeps_marks_it_did_not_show() {
		$id     = $this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );
		$puntos = $this->guardar_puntos( array( array( 'label' => 'Entrada' ) ) );

		// La pestaña se pintó sin marca; entretanto, Ana escanea.
		Attendance::mark( $id, $puntos[0]['id'], Attendance::BY_QR );

		$this->acting_as( $this->admin );
		$op = EventWorkspace::OP_ATT_MARKS;
		$this->post(
			array(
				EventWorkspace::FIELD_DO    => $op,
				EventWorkspace::FIELD_EVENT => (string) $this->evento,
				'evt_at_rows'               => array( (string) $id ),
			),
			EventWorkspace::nonce_action( $op ),
			EventWorkspace::nonce_name( $op )
		);
		$this->exit_url( array( EventWorkspace::class, 'handle' ) );

		$this->assertSame( Attendance::BY_QR, Attendance::marks( $id )[ $puntos[0]['id'] ]['by'] );
	}

	/**
	 * El CSV y la hoja de firmas: una columna por punto, la gente por apellidos y, si se pide, solo un taller.
	 */
	public function test_the_csv_and_the_sheet() {
		$taller = Programme::save_activity(
			$this->evento,
			0,
			array(
				'title'    => 'Música',
				'kind'     => ProgrammeMetaKeys::KIND_WORKSHOP,
				'date'     => '2027-02-06',
				'start'    => '15:00',
				'end'      => '16:15',
				'venue'    => '',
				'room'     => '',
				'seats'    => 15,
				'summary'  => '',
				'speakers' => array(),
			)
		);
		$ana    = $this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );
		$luis   = $this->inscripcion( 'Luis', '00000001R', 'luis@example.org' );
		Registrations::seat( $this->evento, $luis, array( $taller ) );
		$puntos = $this->guardar_puntos(
			array(
				array( 'label' => 'Entrada' ),
				array( 'label' => 'Salida' ),
			)
		);
		Attendance::mark( $ana, $puntos[0]['id'], Attendance::BY_MANUAL );

		$csv = Attendance::csv( $this->evento );
		$this->assertStringContainsString( '"Entrada";"Salida"', $csv );
		$this->assertStringContainsString( '(a mano)', $csv );
		$this->assertStringContainsString( '"Música"', $csv );

		$hoja = Attendance::sheet( $this->evento );
		$this->assertStringContainsString( 'Pérez, Ana', $hoja );
		$this->assertStringContainsString( 'Pérez, Luis', $hoja );
		$this->assertStringContainsString( '<th>Salida</th>', $hoja );

		$solo = Attendance::sheet( $this->evento, $taller );
		$this->assertStringContainsString( 'Pérez, Luis', $solo );
		$this->assertStringNotContainsString( 'Pérez, Ana', $solo, 'la hoja del taller, solo con su gente' );
		$this->assertStringContainsString( 'Taller: Música', $solo );
	}

	/**
	 * La hoja de firmas solo se sirve a quien puede abrir el evento.
	 */
	public function test_the_sheet_needs_to_open_the_event() {
		$this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );
		$this->go_to( (string) get_permalink( get_page_by_path( 'evento' ) ) );
		$_GET[ Attendance::ARG_SHEET ]     = '1';
		$_GET[ EventWorkspace::ARG_EVENT ] = (string) $this->evento;

		$this->acting_as( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertSame( '', $this->served( array( Attendance::class, 'maybe_print_sheet' ) ) );

		$this->acting_as( $this->admin );
		$this->assertStringContainsString( 'Hoja de firmas', $this->served( array( Attendance::class, 'maybe_print_sheet' ) ) );
	}

	/**
	 * La pestaña pinta los puntos con su QR y la tabla con las casillas.
	 */
	public function test_the_tab_paints_points_and_marks() {
		$this->inscripcion( 'Ana', '12345678Z', 'ana@example.org' );
		$this->guardar_puntos(
			array(
				array(
					'label' => 'Entrada',
					'open'  => true,
				),
			)
		);
		$this->acting_as( $this->admin );
		$_GET[ EventWorkspace::ARG_EVENT ] = (string) $this->evento;
		$_GET[ EventWorkspace::ARG_PANEL ] = EventWorkspace::PANEL_ATTENDANCE;
		$html                              = EventWorkspaceView::html( EventWorkspace::model() );

		$this->assertStringContainsString( 'data-evt-qr="', $html );
		$this->assertStringContainsString( Attendance::ARG_TOKEN . '=', $html, 'el enlace del QR lleva el testigo' );
		$this->assertStringContainsString( 'Hoja de firmas para imprimir', $html );
		$this->assertStringContainsString( 'Pérez, Ana', $html );
		$this->assertStringContainsString( 'name="evt_at[', $html );

		// Lo que lee `evt-qr.js` para bajar el cartel: si un lado renombra un
		// atributo, el botón no aparece o el cartel sale sin texto.
		$this->assertStringContainsString( 'class="evt-punto ', $html );
		$this->assertStringContainsString( 'data-evt-qr-descargar hidden', $html );
		$this->assertStringContainsString( 'data-evt-qr-despues', $html );
		$this->assertStringContainsString( 'data-evt-qr-label="Entrada"', $html );
		$this->assertStringContainsString( 'data-evt-qr-heading="' . Attendance::HEADING . 'Entrada"', $html );
		$this->assertStringContainsString( 'Pulse «' . Attendance::BUTTON . '»', $html );
		$this->assertStringContainsString( 'data-evt-qr-event="', $html );

		// Eliminar un punto: un botón en su tarjeta que envía un formulario
		// aparte, y ese formulario pregunta antes de enviarse.
		$punto = Attendance::points( $this->evento )[0];
		$this->assertStringContainsString( 'type="submit" form="evt-pt-del-' . $punto['id'] . '"', $html );
		$this->assertStringContainsString( '<form id="evt-pt-del-' . $punto['id'] . '" method="post" action="" data-evt-confirm="¿Eliminar el punto de control «Entrada»? Su código QR dejará de servir', $html );
		$this->assertStringContainsString( EventWorkspace::nonce_name( EventWorkspace::OP_ATT_POINT_DELETE, (int) hexdec( $punto['id'] ) ), $html );
		$this->assertStringNotContainsString( 'evt_pt_remove', $html, 'la casilla de quitar al guardar ya no existe' );
	}

	/**
	 * Sin la página de inscripción publicada no se ofrece un cartel que no lleva a ningún sitio.
	 */
	public function test_no_poster_without_the_signup_page() {
		$this->guardar_puntos(
			array(
				array(
					'label' => 'Entrada',
					'open'  => true,
				),
			)
		);
		foreach ( get_children(
			array(
				'post_parent' => $this->evento,
				'post_type'   => 'evt_event',
			)
		) as $hija ) {
			wp_update_post(
				array(
					'ID'          => $hija->ID,
					'post_status' => 'draft',
				)
			);
		}
		$this->acting_as( $this->admin );
		$_GET[ EventWorkspace::ARG_EVENT ] = (string) $this->evento;
		$_GET[ EventWorkspace::ARG_PANEL ] = EventWorkspace::PANEL_ATTENDANCE;
		$html                              = EventWorkspaceView::html( EventWorkspace::model() );

		$this->assertStringNotContainsString( 'data-evt-qr-descargar', $html );
		$this->assertStringContainsString( 'no tiene publicada su página de inscripción', $html );
	}

	/**
	 * El enlace del QR va por ID y la salida de la sesión vuelve con el testigo.
	 */
	public function test_the_link_survives_a_new_slug_and_logout_comes_back() {
		$punto = $this->guardar_puntos(
			array(
				array(
					'label' => 'Entrada',
					'open'  => true,
				),
			)
		)[0];
		$url   = Attendance::url( $this->evento, $punto );
		$this->assertSame( (string) \Evt\PublicFront\SignupForm::page( $this->evento ), $this->query_arg( $url, 'p' ), 'por ID: un slug nuevo no rompe lo impreso' );
		$this->assertSame( $punto['token'], $this->query_arg( $url, Attendance::ARG_TOKEN ) );

		// Una cuenta sin inscripción: tiene que poder salir y volver aquí.
		$otra = self::factory()->user->create();
		$this->acting_as( $otra );
		$_GET[ Attendance::ARG_TOKEN ] = $punto['token'];
		$html                          = Attendance::block( $this->evento );
		$this->assertStringContainsString( 'Cierre la sesión', $html );
		$this->assertStringContainsString( rawurlencode( Attendance::ARG_TOKEN . '=' . $punto['token'] ), $html );
		$this->assertStringContainsString( get_the_title( $this->evento ), $html );
	}
}
