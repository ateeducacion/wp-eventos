<?php
/**
 * Tests for coming back to a registration: the email, the session, and several workshops.
 *
 * @package Evt
 */

use Evt\Domain\WorkshopChoice;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Block\SignupBlock;
use Evt\PublicFront\Captcha;
use Evt\PublicFront\Participants;
use Evt\PublicFront\Programme;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\SignupForm;
use Evt\PublicFront\SignupMail;

/**
 * Volver a la propia inscripción y elegir varios talleres (ADR-0050, ADR-0051).
 *
 * - Un documento, una inscripción por evento.
 * - El correo de confirmación lleva el enlace personal; si se pierde, se pide
 *   otra vez con el correo, y la respuesta no dice si existe.
 * - Con sesión, la cuenta encuentra su inscripción sin enlace.
 * - Un taller que se repite son dos sesiones con el mismo título, y nadie
 *   entra en las dos.
 */
class Test_Signup_Return extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Lo que se habría enviado por correo.
	 *
	 * @var array<int, array<string, mixed>>
	 */
	private $correos = array();

	/**
	 * Qué contesta el servidor de correo de mentira.
	 *
	 * @var bool
	 */
	private $servidor = true;

	/**
	 * Sin nadie dentro, y el correo capturado.
	 */
	public function set_up() {
		parent::set_up();
		$this->app();
		$this->acting_as( 0 );
		$this->correos  = array();
		$this->servidor = true;
		add_filter( 'pre_wp_mail', array( $this, 'capturar' ), 10, 2 );
	}

	/**
	 * Sin filtros de otro test.
	 */
	public function tear_down() {
		remove_all_filters( 'evt_centres' );
		remove_all_filters( 'pre_wp_mail' );
		remove_all_filters( SignupMail::HOOK );
		parent::tear_down();
	}

	/**
	 * Captura un correo en vez de mandarlo.
	 *
	 * @param mixed                $nulo  Short-circuit value.
	 * @param array<string, mixed> $atts  What wp_mail got.
	 * @return bool
	 */
	public function capturar( $nulo, array $atts ): bool {
		unset( $nulo );
		$this->correos[] = $atts;
		return $this->servidor;
	}

	/**
	 * Un evento abierto, con su sección y dos talleres por persona.
	 *
	 * @return int
	 */
	private function evento(): int {
		$evento = $this->event(
			$this->administrator(),
			array( $this->area( 'Innovación' ) ),
			array(),
			array( 'post_title' => 'Jornadas del primer ciclo' )
		);
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN, true );
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_PUBLIC, true );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_MAX, 2 );
		$seccion = $this->event_page(
			$evento,
			'inscripcion',
			array(
				'post_title' => 'Inscripción',
				'post_name'  => 'inscripcion',
			)
		);
		update_post_meta( $seccion, EventMetaKeys::SECTION_TYPE, 'inscripcion' );
		add_filter(
			'evt_centres',
			static function (): array {
				return array(
					'38000001' => 'CEIP El Molino',
					'38000002' => 'IES El Mirador',
				);
			}
		);
		return $evento;
	}

	/**
	 * Un taller.
	 *
	 * @param int    $evento Event ID.
	 * @param string $titulo Title.
	 * @param string $inicio Start.
	 * @param int    $aforo  Seats.
	 * @param string $dia    Day.
	 * @return int
	 */
	private function taller( int $evento, string $titulo, string $inicio, int $aforo = 15, string $dia = '2027-02-06' ): int {
		$fin = gmdate( 'H:i', (int) strtotime( '2027-02-06 ' . $inicio ) + 75 * 60 );
		return Programme::save_activity(
			$evento,
			0,
			array(
				'title'    => $titulo,
				'kind'     => ProgrammeMetaKeys::KIND_WORKSHOP,
				'date'     => $dia,
				'start'    => $inicio,
				'end'      => $fin,
				'venue'    => 'Centro de formación Norte',
				'room'     => '',
				'seats'    => $aforo,
				'summary'  => '',
				'speakers' => array(),
			)
		);
	}

	/**
	 * Un envío del formulario público.
	 *
	 * @param int                  $evento Event ID.
	 * @param array<string, mixed> $campos Fields.
	 * @param string               $op     Operation.
	 * @return string|null
	 */
	private function enviar( int $evento, array $campos, string $op = SignupForm::OP_SIGNUP ): ?string {
		$this->post(
			array_merge(
				array(
					SignupForm::FIELD_OP    => $op,
					SignupForm::FIELD_EVENT => (string) $evento,
					Captcha::FIELD          => $this->altcha_payload(),
				),
				$campos
			),
			SignupForm::NONCE_ACTION,
			SignupForm::NONCE_FIELD
		);
		return $this->exit_url( array( SignupForm::class, 'maybe_handle_submit' ) );
	}

	/**
	 * Los datos que pasan.
	 *
	 * @param array<string, mixed> $cambios Overrides.
	 * @return array<string, mixed>
	 */
	private function datos( array $cambios = array() ): array {
		return array_merge(
			array(
				'tax_id'  => '12345678Z',
				'name'    => 'Ana',
				'surname' => 'Martín Cabrera',
				'email'   => 'ana@example.org',
				'phone'   => '',
				'centre'  => '38000001',
				'consent' => '1',
			),
			$cambios
		);
	}

	/**
	 * El bloque de la sección de inscripción.
	 *
	 * @param int $evento Event ID.
	 * @return string
	 */
	private function pintar( int $evento ): string {
		return SignupBlock::html(
			array(
				'section_type' => 'inscripcion',
				'event_id'     => $evento,
			)
		);
	}

	// ─── varios talleres ───────────────────────────────────────────────────

	/**
	 * Dos talleres en dos franjas se guardan juntos, y la lista los enseña.
	 */
	public function test_two_workshops_in_two_slots_are_kept() {
		$evento  = $this->evento();
		$primero = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$musica  = $this->taller( $evento, 'Música', '16:30' );

		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $primero, (string) $musica ) ) ) );
		$id = (int) Registrations::all( $evento )[0]->ID;

		$this->assertSame( array( $primero, $musica ), Registrations::workshops_of( $id ) );
		$this->assertSame( 1, Registrations::taken( $evento, $primero ) );
		$this->assertSame( 1, Registrations::taken( $evento, $musica ) );

		$fila = Participants::rows( $evento )[0];
		$this->assertSame( 'Primeros auxilios' . Participants::SEPARATOR . 'Música', $fila['workshop'] );
		$this->assertCount( 1, Participants::filter( Participants::rows( $evento ), '', 'Música' ), 'se filtra por cualquiera de los dos' );
		$this->assertSame( array( 'Música', 'Primeros auxilios' ), Participants::workshops( Participants::rows( $evento ) ) );
	}

	/**
	 * Las dos sesiones del mismo taller no se eligen juntas, y no se crea nada.
	 */
	public function test_two_sessions_of_one_workshop_are_refused_before_signing_up() {
		$evento = $this->evento();
		$tres   = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$cuatro = $this->taller( $evento, 'Primeros auxilios', '16:30' );

		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $tres, (string) $cuatro ) ) ) );

		$this->assertSame( array(), Registrations::all( $evento ), 'no se crea una inscripción a medias' );
		$this->assertStringContainsString( 'mismo taller', (string) SignupForm::notice()['message'] );
	}

	/**
	 * Las dos sesiones salen en las listas con su hora, para distinguirlas.
	 */
	public function test_repeated_sessions_are_labelled_with_their_time() {
		$evento = $this->evento();
		$tres   = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$cuatro = $this->taller( $evento, 'Primeros auxilios', '16:30' );
		$musica = $this->taller( $evento, 'Música', '16:30' );

		$rotulos = Registrations::workshop_labels( $evento );
		$this->assertStringContainsString( '15:00', $rotulos[ $tres ] );
		$this->assertStringContainsString( '16:30', $rotulos[ $cuatro ] );
		$this->assertSame( 'Música', $rotulos[ $musica ], 'el que no se repite, con su título y nada más' );
	}

	/**
	 * Con varios, el formulario pinta casillas y las instrucciones.
	 */
	public function test_the_form_paints_checkboxes_and_the_instructions() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, 'Elija uno de mañana y otro de tarde.' );
		$this->taller( $evento, 'Primeros auxilios', '15:00' );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'type="checkbox" id="evt-taller-', $html );
		$this->assertStringContainsString( 'name="evt_workshop[]"', $html );
		$this->assertStringContainsString( 'Tiene que elegir al menos un taller, y puede elegir hasta 2.', $html );
		$this->assertStringContainsString( 'Elija uno de mañana y otro de tarde.', $html );
		$this->assertStringContainsString( '15:00', $html, 'cada taller con su hora' );
	}

	// ─── por franjas y en cuadrante (ADR-0060) ─────────────────────────────

	/**
	 * Por franjas, cada franja es su grupo de botones de radio, con su «ninguno».
	 */
	public function test_by_slots_each_time_slot_is_its_own_radio_group() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$uno = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$dos = $this->taller( $evento, 'Primeros auxilios', '16:30' );
		$this->taller( $evento, 'Música', '16:30' );

		$html = $this->pintar( $evento );
		$this->assertStringNotContainsString( 'type="checkbox" id="evt-taller-', $html, 'ya no son casillas' );
		$this->assertSame( 2, substr_count( $html, 'Ninguno en esta franja' ), 'dos franjas, dos grupos' );
		$this->assertStringContainsString( '<legend class="evt-tall__paso h6">Primer taller <span class="evt-tall__hora">15:00–16:15</span></legend>', $html );
		$this->assertStringContainsString( 'Segundo taller <span class="evt-tall__hora">16:30–17:45</span>', $html );
		$this->assertStringContainsString( 'id="evt-taller-' . $uno . '" name="evt_workshop[0]" value="' . $uno . '" data-evt-taller="primeros auxilios"', $html );
		$this->assertStringContainsString( 'id="evt-taller-' . $dos . '" name="evt_workshop[1]"', $html );
		$this->assertStringContainsString( 'En cada franja', $html, 'las reglas, dichas para este dibujo' );
		$this->assertStringContainsString( 'data-evt-talleres-dia="2027-02-06"', $html );
		$this->assertStringNotContainsString( 'evt-tall__dias', $html, 'con un solo día de talleres no se pregunta cuál' );
		$this->assertStringContainsString( '[data-evt-talleres]', $html, 'el guion viaja con el bloque' );
	}

	/**
	 * Lo que mandan los grupos —uno por franja, con sus ceros— se guarda como la lista de siempre.
	 */
	public function test_what_the_slots_send_is_stored_as_the_usual_list() {
		$evento = $this->evento();
		// Aquí se inscribe sin taller: el evento lo deja opcional (ADR-0062).
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$uno = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$this->taller( $evento, 'Música', '16:30' );

		$this->enviar(
			$evento,
			$this->datos(
				array(
					SignupForm::FIELD_WORKSHOP => array(
						'0' => (string) $uno,
						'1' => '0',
					),
				)
			)
		);
		$id = (int) Registrations::all( $evento )[0]->ID;
		$this->assertSame( array( $uno ), Registrations::workshops_of( $id ) );

		// Al volver, su franja lo trae marcado y la otra, «ninguno».
		$_GET[ SignupForm::ARG_TOKEN ] = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );
		$html                          = $this->pintar( $evento );
		unset( $_GET[ SignupForm::ARG_TOKEN ] );
		$this->assertStringContainsString( 'value="' . $uno . '" data-evt-taller="primeros auxilios" checked', $html );
		$this->assertStringContainsString( 'id="evt-taller-1-0" name="evt_workshop[1]" value="0" checked', $html );
		$this->assertStringNotContainsString( 'id="evt-taller-0-0" name="evt_workshop[0]" value="0" checked', $html );
	}

	/**
	 * Por franjas el taller completo sigue a la vista, apagado; en la lista deja de salir.
	 */
	public function test_by_slots_a_full_workshop_stays_in_view_turned_off() {
		$evento = $this->evento();
		$lleno  = $this->taller( $evento, 'Primeros auxilios', '15:00', 1 );
		$this->taller( $evento, 'Música', '16:30' );
		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $lleno ) ) ) );

		$this->assertStringNotContainsString( 'Primeros auxilios', $this->pintar( $evento ), 'en la lista, el lleno no sale' );

		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'value="' . $lleno . '" data-evt-taller="primeros auxilios" disabled data-evt-completo', $html );
		$this->assertStringContainsString( '>Completo</span>', $html );
	}

	/**
	 * En cuadrante: una fila por taller, una columna por franja y la fila de «ninguno».
	 */
	public function test_the_grid_has_a_row_per_workshop_and_a_column_per_slot() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_GRID );
		$uno = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$dos = $this->taller( $evento, 'Primeros auxilios', '16:30' );
		$this->taller( $evento, 'Música', '16:30' );

		$html = $this->pintar( $evento );
		$this->assertSame( 2, substr_count( $html, '<th scope="col">1' ), 'dos franjas, dos columnas' );
		$this->assertSame( 3, substr_count( $html, '<th scope="row">' ), 'dos talleres y «ninguno»: las dos sesiones comparten fila' );
		$this->assertStringContainsString( 'name="evt_workshop[0]" value="' . $uno . '"', $html );
		$this->assertStringContainsString( 'name="evt_workshop[1]" value="' . $dos . '"', $html );
		$this->assertStringContainsString( '<td><span aria-hidden="true">—</span></td>', $html, 'Música no se da a las 15:00' );
		$this->assertStringContainsString( '15 libres', $html );
		$this->assertStringContainsString( 'Primeros auxilios, 15:00–16:15: ', $html, 'cada botón dice de qué taller y de qué franja es' );
		$this->assertSame( 2, substr_count( $html, 'value="0" checked' ), '«ninguno», marcado en las dos franjas' );
		$this->assertStringContainsString( 'tabindex="0" role="region" aria-labelledby="evt-tall-tabla-0"', $html, 'la caja que se desliza recibe el foco y dice qué es' );
		$this->assertStringContainsString( '<caption id="evt-tall-tabla-0" class="visually-hidden">Talleres por franja: ', $html );
	}

	/**
	 * Cada celda dice lo que hay —su plaza, completo, sin límite—, y a quien ya eligió se le marca su día.
	 */
	public function test_the_grid_says_what_is_left_and_marks_the_day_already_chosen() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_GRID );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_ONE_DAY, true );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, 'Traiga ropa cómoda.' );
		$suyo  = $this->taller( $evento, 'Música', '15:00', 2 );
		$lleno = $this->taller( $evento, 'Juego', '15:00', 1 );
		$this->taller( $evento, 'Juego', '15:00', 0 );
		$this->taller( $evento, 'Salud', '16:30', 15, '2027-02-13' );

		// Otra persona llena «Juego»; la cuenta de la prueba se queda con «Música».
		$this->enviar(
			$evento,
			$this->datos(
				array(
					'tax_id'                   => '87654321X',
					'email'                    => 'otra@example.org',
					SignupForm::FIELD_WORKSHOP => array( (string) $lleno ),
				)
			)
		);
		$this->acting_as( self::factory()->user->create( array( 'user_email' => 'luis@example.org' ) ) );
		$this->enviar(
			$evento,
			$this->datos(
				array(
					'email'                    => 'luis@example.org',
					SignupForm::FIELD_WORKSHOP => array( (string) $suyo ),
				)
			)
		);

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'Traiga ropa cómoda.', $html, 'las instrucciones del evento, antes de las reglas' );
		$this->assertStringContainsString( 'value="' . $suyo . '" data-evt-taller="musica" checked', $html );
		$this->assertStringContainsString( '<span class="evt-tall__plazas">Su plaza</span>', $html );
		$this->assertStringContainsString( 'value="' . $lleno . '" data-evt-taller="juego" disabled data-evt-completo', $html );
		$this->assertStringContainsString( '<span class="evt-tall__plazas">Completo</span>', $html );
		$this->assertStringContainsString( '<span class="evt-tall__plazas">Sin límite</span>', $html );
		$this->assertSame( 2, substr_count( $html, '<th scope="row">Juego</th>' ), 'dos sesiones a la misma hora: cada una en su fila' );
		$this->assertStringContainsString( 'name="evt_workshop_day" value="2027-02-06" checked', $html, 'el día de los talleres que ya tiene' );
		$this->assertStringNotContainsString( 'value="2027-02-13" checked', $html );
	}

	/**
	 * Por franjas, sin un solo taller con plazas, se dice y no se pinta un horario apagado entero.
	 */
	public function test_by_slots_with_nothing_left_it_says_so() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$lleno = $this->taller( $evento, 'Música', '15:00', 1 );
		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $lleno ) ) ) );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'no queda ningún taller con plazas libres', $html );
		$this->assertStringNotContainsString( 'data-evt-talleres', $html );
	}

	/**
	 * Con «un solo día» y talleres en dos, se pregunta el día y dos días no se guardan.
	 */
	public function test_one_day_asks_for_the_day_and_refuses_two() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_ONE_DAY, true );
		$uno  = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$otro = $this->taller( $evento, 'Música', '16:30', 15, '2027-02-13' );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'data-evt-talleres-dias hidden', $html, 'la pregunta nace oculta: la enseña el guion' );
		$this->assertStringContainsString( 'name="evt_workshop_day" value="2027-02-13"', $html );
		$this->assertSame( 2, substr_count( $html, 'data-evt-talleres-dia="' ), 'sin guion salen los dos días' );
		$this->assertStringContainsString( 'un solo día', $html );

		// Al inscribirse, dos días no pasan y no se crea nada a medias.
		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $uno, (string) $otro ) ) ) );
		$this->assertSame( array(), Registrations::all( $evento ) );
		$this->assertStringContainsString( 'un solo día', (string) SignupForm::notice()['message'] );

		// Y cambiar después tampoco: la regla va dentro del candado.
		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $uno ) ) ) );
		$id = (int) Registrations::all( $evento )[0]->ID;
		$this->assertSame( WorkshopChoice::OTHER_DAY, Registrations::seat( $evento, $id, array( $uno, $otro ) )['error'] );
		$this->assertSame( array( $uno ), Registrations::workshops_of( $id ) );

		// Sin la regla, los mismos dos talleres se guardan.
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_ONE_DAY, false );
		$this->assertTrue( Registrations::seat( $evento, $id, array( $uno, $otro ) )['ok'] );
	}

	/**
	 * Cambiar de taller desde la inscripción: lo que no cabe se dice, y con el plazo cerrado no se cambia.
	 */
	public function test_changing_workshops_says_why_when_it_cannot() {
		$evento = $this->evento();
		// Aquí se inscribe sin taller: el evento lo deja opcional (ADR-0062).
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$uno = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$dos = $this->taller( $evento, 'Primeros auxilios', '16:30' );
		$this->acting_as( self::factory()->user->create( array( 'user_email' => 'luis@example.org' ) ) );
		$this->enviar( $evento, $this->datos( array( 'email' => 'luis@example.org' ) ) );
		$id = (int) Registrations::all( $evento )[0]->ID;

		$this->enviar( $evento, array( SignupForm::FIELD_WORKSHOP => array( (string) $uno, (string) $dos ) ), SignupForm::OP_WORKSHOP );
		$this->assertSame( 'error', SignupForm::notice()['level'] );
		$this->assertStringContainsString( 'dos sesiones del mismo taller', (string) SignupForm::notice()['message'] );
		$this->assertSame( array(), Registrations::workshops_of( $id ) );

		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, false );
		$this->enviar( $evento, array( SignupForm::FIELD_WORKSHOP => array( (string) $uno ) ), SignupForm::OP_WORKSHOP );
		$this->assertSame( 'El plazo para elegir taller está cerrado.', (string) SignupForm::notice()['message'] );
		$this->assertSame( array(), Registrations::workshops_of( $id ) );
	}

	/**
	 * Inscribirse con un taller que se acaba de llenar: la inscripción se guarda y se avisa del taller.
	 */
	public function test_signing_up_for_a_workshop_that_just_filled_keeps_the_signup() {
		$evento = $this->evento();
		$lleno  = $this->taller( $evento, 'Música', '15:00', 1 );
		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $lleno ) ) ) );

		$vuelta = $this->enviar(
			$evento,
			$this->datos(
				array(
					'tax_id'                   => '87654321X',
					'email'                    => 'otra@example.org',
					SignupForm::FIELD_WORKSHOP => array( (string) $lleno ),
				)
			)
		);
		$this->assertCount( 2, Registrations::all( $evento ), 'la inscripción no se pierde por el taller' );
		$this->assertNotSame( '', $this->query_arg( (string) $vuelta, SignupForm::ARG_SEAT ), 'y la vuelta dice que el taller no pudo ser' );
		$this->assertSame( 1, Registrations::taken( $evento, $lleno ) );
	}

	/**
	 * Lo guardado antes de poder elegir varios —un número— se sigue leyendo.
	 */
	public function test_a_single_stored_workshop_still_counts() {
		$evento = $this->evento();
		// Aquí se inscribe sin taller: el evento lo deja opcional (ADR-0062).
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$taller = $this->taller( $evento, 'Música', '16:30' );
		$this->enviar( $evento, $this->datos() );
		$id = (int) Registrations::all( $evento )[0]->ID;
		update_post_meta( $id, RegistrationMetaKeys::REG_WORKSHOP, $taller );

		$this->assertSame( array( $taller ), Registrations::workshops_of( $id ) );
		$this->assertSame( 1, Registrations::taken( $evento, $taller ) );
	}

	// ─── un documento, una inscripción ─────────────────────────────────────

	/**
	 * El mismo documento no se inscribe dos veces en el mismo evento.
	 */
	public function test_the_same_tax_id_cannot_sign_up_twice() {
		$evento = $this->evento();
		$this->enviar( $evento, $this->datos() );
		$this->enviar( $evento, $this->datos( array( 'email' => 'otra@example.org' ) ) );

		$this->assertCount( 1, Registrations::all( $evento ) );
		$this->assertStringContainsString( 'documento de identidad', (string) SignupForm::notice()['message'] );
		$this->assertSame( 'repetida', Registrations::add( $evento, array( 'tax_id' => '12345678z' ), array() )['error'], 'da igual cómo se escriba' );
	}

	// ─── el correo ─────────────────────────────────────────────────────────

	/**
	 * Al inscribirse sale un correo en texto plano con el enlace personal y los talleres.
	 */
	public function test_signing_up_sends_the_personal_link() {
		$evento = $this->evento();
		$taller = $this->taller( $evento, 'Música', '16:30' );

		$vuelta = $this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $taller ) ) ) );
		$id     = (int) Registrations::all( $evento )[0]->ID;
		$token  = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );

		$this->assertCount( 1, $this->correos );
		$correo = $this->correos[0];
		$this->assertSame( 'ana@example.org', $correo['to'] );
		$this->assertStringContainsString( 'Jornadas del primer ciclo', $correo['subject'] );
		$this->assertStringContainsString( $token, $correo['message'], 'el enlace lleva el testigo' );
		$this->assertStringContainsString( 'Taller: Música', $correo['message'] );
		$this->assertContains( 'Content-Type: text/plain; charset=UTF-8', (array) $correo['headers'] );
		$this->assertSame( '', $this->query_arg( (string) $vuelta, SignupForm::ARG_MAIL ), 'salió bien: no se avisa de nada' );
	}

	/**
	 * Si el correo no sale, la inscripción se queda y se avisa de guardar el enlace.
	 */
	public function test_a_failed_email_keeps_the_signup_and_says_so() {
		$evento         = $this->evento();
		$this->servidor = false;

		$vuelta = $this->enviar( $evento, $this->datos() );
		$this->assertCount( 1, Registrations::all( $evento ) );
		$this->assertSame( '1', $this->query_arg( (string) $vuelta, SignupForm::ARG_MAIL ) );

		$_GET[ SignupForm::ARG_TOKEN ] = $this->query_arg( (string) $vuelta, SignupForm::ARG_TOKEN );
		$_GET[ SignupForm::ARG_MAIL ]  = '1';
		$this->assertStringContainsString( 'Guarde la dirección de esta página', $this->pintar( $evento ) );
	}

	/**
	 * El filtro `evt_mail` puede no mandar nada.
	 */
	public function test_the_filter_can_drop_the_email() {
		$evento = $this->evento();
		add_filter( SignupMail::HOOK, '__return_false' );
		$this->enviar( $evento, $this->datos() );
		$this->assertSame( array(), $this->correos );
	}

	/**
	 * Recuperar el enlace: solo a la dirección inscrita, la misma respuesta siempre, y no a cada clic.
	 */
	public function test_resending_the_link_says_the_same_and_waits() {
		$evento = $this->evento();
		$this->enviar( $evento, $this->datos() );
		$this->correos = array();

		$this->enviar( $evento, array( 'email' => 'nadie@example.org' ), SignupForm::OP_RESEND );
		$nadie = (string) SignupForm::notice()['message'];
		$this->assertSame( array(), $this->correos, 'a un correo no inscrito no se manda nada' );

		$this->enviar( $evento, array( 'email' => 'ANA@example.org' ), SignupForm::OP_RESEND );
		$this->assertSame( $nadie, (string) SignupForm::notice()['message'], 'la respuesta no dice quién está inscrito' );
		$this->assertCount( 1, $this->correos );
		$this->assertSame( 'ana@example.org', $this->correos[0]['to'] );
		$this->assertStringContainsString( 'de nuevo el enlace', $this->correos[0]['message'] );

		$this->enviar( $evento, array( 'email' => 'ana@example.org' ), SignupForm::OP_RESEND );
		$this->assertCount( 1, $this->correos, 'y no se vuelve a mandar enseguida' );

		// Lo que no es un correo se dice, que eso no descubre a nadie.
		$this->enviar( $evento, array( 'email' => 'ana arroba example' ), SignupForm::OP_RESEND );
		$this->assertSame( 'Escriba el correo con el que se inscribió.', (string) SignupForm::notice()['message'] );
	}

	// ─── con sesión ────────────────────────────────────────────────────────

	/**
	 * Con sesión, la cuenta encuentra su inscripción sin enlace, y puede cambiar de taller.
	 */
	public function test_with_a_session_the_account_finds_its_registration() {
		$evento = $this->evento();
		// Aquí se inscribe sin taller: el evento lo deja opcional (ADR-0062).
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$taller = $this->taller( $evento, 'Música', '16:30' );
		$uid    = self::factory()->user->create( array( 'user_email' => 'luis@example.org' ) );
		$this->acting_as( $uid );

		$this->enviar( $evento, $this->datos( array( 'email' => 'luis@example.org' ) ) );
		$id = (int) Registrations::all( $evento )[0]->ID;
		$this->assertSame( $uid, (int) get_post_meta( $id, RegistrationMetaKeys::REG_USER, true ) );
		$this->assertSame( $id, SignupForm::current( $evento ) );
		$this->assertStringContainsString( 'Su inscripción está registrada', $this->pintar( $evento ) );

		$this->enviar( $evento, array( SignupForm::FIELD_WORKSHOP => array( (string) $taller ) ), SignupForm::OP_WORKSHOP );
		$this->assertSame( array( $taller ), Registrations::workshops_of( $id ), 'sin testigo: la cuenta dice quién es' );
	}

	/**
	 * Una inscripción hecha sin sesión —o por la organización— la encuentra la cuenta con ese correo.
	 */
	public function test_an_account_finds_a_registration_by_its_email() {
		$evento = $this->evento();
		$this->enviar( $evento, $this->datos() );
		$id = (int) Registrations::all( $evento )[0]->ID;

		$suya = self::factory()->user->create( array( 'user_email' => 'Ana@Example.org' ) );
		$otra = self::factory()->user->create( array( 'user_email' => 'otra@example.org' ) );
		$this->assertSame( $id, Registrations::of_user( $evento, $suya ) );
		$this->assertSame( 0, Registrations::of_user( $evento, $otra ) );
	}

	// ─── elegir taller es obligatorio (ADR-0062) ───────────────────────────

	/**
	 * Otra persona, para ocupar una plaza.
	 *
	 * @param array<string, mixed> $cambios Overrides.
	 * @return array<string, mixed>
	 */
	private function otra( array $cambios = array() ): array {
		return $this->datos(
			array_merge(
				array(
					'tax_id' => '00000000T',
					'email'  => 'otra@example.org',
				),
				$cambios
			)
		);
	}

	/**
	 * Sin taller no hay inscripción mientras quede alguno; en lista basta con uno.
	 */
	public function test_a_signup_needs_a_workshop_while_there_is_one() {
		$evento = $this->evento();
		$uno    = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$this->taller( $evento, 'Música', '16:30' );
		$this->assertTrue( \Evt\PublicFront\WorkshopRule::required( $evento ), 'un evento que no dice nada lo pide' );

		$this->assertNull( $this->enviar( $evento, $this->datos() ) );
		$this->assertSame( array(), Registrations::all( $evento ) );
		$aviso = (string) SignupForm::notice()['message'];
		$this->assertStringContainsString( 'Le falta algún taller por elegir', $aviso );
		$this->assertStringContainsString( 'No se ha guardado la inscripción', $aviso );

		$this->enviar( $evento, $this->datos( array( SignupForm::FIELD_WORKSHOP => array( (string) $uno ) ) ) );
		$this->assertCount( 1, Registrations::all( $evento ), 'en lista, con uno basta' );
	}

	/**
	 * Por franjas se pide uno en cada franja; y la franja en la que ya no queda ninguno no se pide.
	 */
	public function test_by_slots_every_slot_needs_its_workshop_while_it_has_room() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$uno = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$dos = $this->taller( $evento, 'Música', '16:30', 1 );

		$solo_uno = array(
			SignupForm::FIELD_WORKSHOP => array(
				'0' => (string) $uno,
				'1' => '0',
			),
		);
		$this->assertNull( $this->enviar( $evento, $this->datos( $solo_uno ) ) );
		$this->assertSame( array(), Registrations::all( $evento ), 'falta el de la segunda franja' );

		// Otra persona se lleva la única plaza de la segunda franja: ya no se le pide a nadie.
		$this->enviar( $evento, $this->otra( array( SignupForm::FIELD_WORKSHOP => array( (string) $uno, (string) $dos ) ) ) );
		$this->assertCount( 1, Registrations::all( $evento ) );

		$this->enviar( $evento, $this->datos( $solo_uno ) );
		$this->assertCount( 2, Registrations::all( $evento ), 'obligatorio no es imposible' );
	}

	/**
	 * Sin plazas nadie se queda sin inscribirse; y si el evento lo deja opcional, se envía sin taller.
	 */
	public function test_with_no_seats_left_or_when_optional_no_workshop_is_asked() {
		$evento = $this->evento();
		$lleno  = $this->taller( $evento, 'Música', '16:30', 1 );
		$this->enviar( $evento, $this->otra( array( SignupForm::FIELD_WORKSHOP => array( (string) $lleno ) ) ) );

		$this->enviar( $evento, $this->datos() );
		$this->assertCount( 2, Registrations::all( $evento ), 'sin plazas, la inscripción entra sin taller' );

		$this->taller( $evento, 'Radio', '15:00' );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$this->assertFalse( \Evt\PublicFront\WorkshopRule::required( $evento ) );
		$this->enviar(
			$evento,
			$this->datos(
				array(
					'tax_id' => '00000001R',
					'email'  => 'tercera@example.org',
				)
			)
		);
		$this->assertCount( 3, Registrations::all( $evento ) );
		$this->assertStringContainsString( 'Puede elegir hasta 2 talleres', $this->pintar( $evento ) );
	}

	/**
	 * Quien ya está inscrita no puede quedarse sin taller al cambiarlo.
	 */
	public function test_changing_cannot_leave_somebody_without_a_workshop() {
		$evento = $this->evento();
		$uno    = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$this->acting_as( self::factory()->user->create( array( 'user_email' => 'luis@example.org' ) ) );
		$this->enviar(
			$evento,
			$this->datos(
				array(
					'email'                    => 'luis@example.org',
					SignupForm::FIELD_WORKSHOP => array( (string) $uno ),
				)
			)
		);
		$id = (int) Registrations::all( $evento )[0]->ID;

		$this->enviar( $evento, array( SignupForm::FIELD_WORKSHOP => array( '0' ) ), SignupForm::OP_WORKSHOP );
		$this->assertSame( array( $uno ), Registrations::workshops_of( $id ) );
		$this->assertStringContainsString( 'No se ha cambiado nada', (string) SignupForm::notice()['message'] );
	}

	/**
	 * Con un taller por persona, «No elijo taller» no se ofrece y el navegador pide uno; si es opcional, vuelve.
	 */
	public function test_with_one_workshop_each_none_is_not_offered() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_MAX, 1 );
		$uno = $this->taller( $evento, 'Primeros auxilios', '15:00' );

		$html = $this->pintar( $evento );
		$this->assertStringNotContainsString( 'No elijo taller', $html );
		$this->assertStringContainsString( 'id="evt-taller-' . $uno . '" name="evt_workshop" value="' . $uno . '" required>', $html );
		$this->assertStringContainsString( 'Tiene que elegir un taller.', $html );

		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'No elijo taller', $html );
		$this->assertStringContainsString( 'id="evt-taller-' . $uno . '" name="evt_workshop" value="' . $uno . '">', $html );
	}

	/**
	 * Por franjas, el día cuyas franjas caben en «Talleres por persona» va marcado para que cada una pida su taller.
	 */
	public function test_by_slots_a_day_that_fits_is_marked_as_compulsory() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$this->taller( $evento, 'Primeros auxilios', '15:00' );
		$this->taller( $evento, 'Música', '16:30' );
		// El guion va dentro del bloque y también nombra el atributo: se busca como va escrito en la etiqueta.
		$marca = '" data-evt-talleres-obligatorio>';

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'data-evt-talleres-dia="2027-02-06' . $marca, $html );
		$this->assertStringContainsString( 'Tiene que elegir 2 talleres, uno por franja', $html );

		// Con más franjas de las que se pueden elegir, «ninguno» tiene que seguir: la cuenta la pide el servidor.
		$this->taller( $evento, 'Radio', '18:00' );
		$this->assertStringNotContainsString( $marca, $this->pintar( $evento ) );

		// Si se asiste un solo día, a cada día le cuentan sus franjas y no las de todos.
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_MAX, 3 );
		$this->taller( $evento, 'Radio', '15:00', 15, '2027-02-13' );
		$this->assertStringNotContainsString( $marca, $this->pintar( $evento ), 'cuatro franjas entre los dos días, y se eligen tres' );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_ONE_DAY, true );
		$this->assertSame( 2, substr_count( $this->pintar( $evento ), $marca ) );

		// Y si elegir es opcional, ningún día lo pide.
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$this->assertStringNotContainsString( $marca, $this->pintar( $evento ) );
	}

	/**
	 * Por franjas cada taller es una tarjeta con sus plazas en color, y debajo va el hueco de «Su elección».
	 */
	public function test_by_slots_each_workshop_is_a_card_and_the_choice_is_summed_up() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		$uno  = $this->taller( $evento, 'Primeros auxilios', '15:00' );
		$poca = $this->taller( $evento, 'Música', '16:30', 1 );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( '<label class="evt-opcion evt-tall__opcion"><input class="form-check-input" type="radio" id="evt-taller-' . $uno . '"', $html, 'la tarjeta entera es la etiqueta' );
		$this->assertStringContainsString( '<span class="evt-tall__titulo">Primeros auxilios</span><span class="evt-tall__motivo" hidden></span>', $html, 'con el hueco del motivo, que rellena el guion' );
		$this->assertStringContainsString( 'id="evt-taller-' . $poca . '" name="evt_workshop[1]" value="' . $poca . '" data-evt-taller="musica" data-evt-hora="16:30"', $html );
		$this->assertStringContainsString( '<span class="evt-cupo evt-cupo--hay">Quedan 15 de 15 plazas</span>', $html );
		$this->assertStringContainsString( '<span class="evt-cupo evt-cupo--pocas">Queda 1 plaza de 1</span>', $html );
		$this->assertStringContainsString( 'data-evt-talleres-resumen hidden', $html, 'el resumen nace oculto: lo escribe el guion' );
		$this->assertStringContainsString( 'data-evt-talleres-estado role="status"', $html );

		// Una sola franja no es «el primer taller»: es el taller.
		wp_trash_post( $poca );
		$this->assertStringContainsString( '>Taller <span class="evt-tall__hora">15:00–16:15</span>', $this->pintar( $evento ) );

		// Con más franjas de las que se pueden elegir, ninguna es «la segunda»: son franjas.
		wp_untrash_post( $poca );
		wp_publish_post( $poca );
		$this->taller( $evento, 'Radio', '18:00' );
		$html = $this->pintar( $evento );
		$this->assertStringContainsString( '>Franja <span class="evt-tall__hora">15:00–16:15</span>', $html );
		$this->assertStringNotContainsString( 'Primer taller', $html );

		// En el cuadrante no hay resumen: el guion no encuentra hueco y no hace nada.
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_GRID );
		$this->assertStringNotContainsString( 'data-evt-talleres-resumen hidden', $this->pintar( $evento ) );
	}

	/**
	 * La pregunta del día es una tarjeta por día, con la sede arriba cuando todo el día es en una.
	 */
	public function test_the_day_question_names_the_venue_of_each_day() {
		$evento = $this->evento();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaKeys::VIEW_SLOTS );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_ONE_DAY, true );
		$this->taller( $evento, 'Primeros auxilios', '15:00' );
		$otro = $this->taller( $evento, 'Música', '16:30', 15, '2027-02-13' );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'value="2027-02-06" data-evt-rotulo="Centro de formación Norte – 6 de ', $html );
		$this->assertStringContainsString( '<strong class="evt-tall__titulo">Centro de formación Norte</strong><span class="evt-tall__sub">6 de ', $html );

		// Sin sede común, el día se llama por su fecha y nada más. El mes no
		// se mira: lo escribe WordPress en el idioma del sitio.
		update_post_meta( $otro, ProgrammeMetaKeys::ACTIVITY_VENUE, '' );
		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'value="2027-02-13" data-evt-rotulo="13 de ', $html );
		$this->assertStringContainsString( '<strong class="evt-tall__titulo">13 de ', $html );
	}
}
