<?php
/**
 * Tests for the public signup form: what it paints and what it does.
 *
 * @package Evt
 */

use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Block\SignupBlock;
use Evt\PublicFront\Programme;
use Evt\PublicFront\CentreTypes;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\Captcha;
use Evt\PublicFront\SignupForm;

/**
 * El formulario público, de punta a punta.
 *
 * Lo que se comprueba aquí y en ningún otro sitio: que una persona **sin cuenta
 * en el sitio** puede inscribirse, que vuelve a su inscripción con un testigo y
 * no con su correo tecleado, y que el formulario no enseña el núcleo como algo
 * editable, porque no lo es (ADR-0031).
 */
class Test_Signup_Form extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Sin nadie dentro: quien se inscribe no tiene cuenta.
	 */
	public function set_up() {
		parent::set_up();
		$this->app();
		$this->acting_as( 0 );
	}

	/**
	 * Un evento con la inscripción abierta y su sección.
	 *
	 * @return array{0:int, 1:int}
	 */
	private function evento_abierto(): array {
		$evento = $this->event(
			$this->administrator(),
			array( $this->area( 'Innovación' ) ),
			array(),
			array( 'post_title' => 'Jornadas de prueba' )
		);
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN, true );
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_PUBLIC, true );
		update_post_meta( $evento, RegistrationMetaKeys::CONSENT_VERSION, 3 );

		$seccion = $this->event_page(
			$evento,
			'inscripcion',
			array(
				'post_title' => 'Inscripción',
				'post_name'  => 'inscripcion',
			)
		);
		update_post_meta( $seccion, EventMetaKeys::SECTION_TYPE, 'inscripcion' );

		// El catálogo de centros lo contesta quien lo tenga; aquí, el test.
		add_filter(
			'evt_centres',
			static function (): array {
				return array(
					'38000001' => 'CEIP El Molino',
					'38000002' => 'IES El Mirador',
				);
			}
		);

		return array( $evento, $seccion );
	}

	/**
	 * El bloque de una sección de inscripción.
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

	/**
	 * Un envío del formulario.
	 *
	 * @param int                  $evento Event ID.
	 * @param array<string, mixed> $campos Fields.
	 * @return string|null Return URL.
	 */
	private function enviar( int $evento, array $campos ): ?string {
		$this->post(
			array_merge(
				array(
					SignupForm::FIELD_OP    => SignupForm::OP_SIGNUP,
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
				'phone'   => '600000000',
				'centre'  => '38000001',
				'consent' => '1',
			),
			$cambios
		);
	}

	// ─── lo que se pinta ───────────────────────────────────────────────────

	/**
	 * El formulario sale con el núcleo y el consentimiento, y sin más.
	 */
	public function test_the_form_shows_the_core_and_the_consent() {
		list( $evento ) = $this->evento_abierto();
		$html           = $this->pintar( $evento );

		foreach ( array( 'tax_id', 'name', 'surname', 'email', 'phone' ) as $campo ) {
			$this->assertStringContainsString( 'name="' . $campo . '"', $html, 'falta ' . $campo );
		}
		$this->assertStringContainsString( 'name="centre"', $html );
		$this->assertStringContainsString( 'name="consent"', $html );
		$this->assertStringContainsString( 'CEIP El Molino', $html, 'el centro sale del catálogo' );
		$this->assertStringContainsString( '<select', $html, 'y se elige, no se teclea' );
	}

	/**
	 * Sin catálogo de centros no se deja teclear: se dice.
	 */
	public function test_without_a_catalogue_the_centre_is_not_typed() {
		list( $evento ) = $this->evento_abierto();
		remove_all_filters( 'evt_centres' );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'No hay catálogo de centros', $html );
		$this->assertStringNotContainsString( 'name="centre"', $html );
	}

	/**
	 * Cerrada, no se pinta ningún formulario.
	 */
	public function test_a_closed_signup_paints_no_form() {
		list( $evento ) = $this->evento_abierto();
		delete_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'no está abierta', $html );
		$this->assertStringNotContainsString( 'value="' . SignupForm::OP_SIGNUP . '"', $html, 'sin formulario de inscripción' );
		$this->assertStringContainsString( 'value="' . SignupForm::OP_RESEND . '"', $html, 'pero sí el de recuperar el enlace, que es cuando más se busca' );
	}

	/**
	 * Las preguntas del evento salen con su tipo, y ninguna trae condiciones.
	 */
	public function test_the_questions_of_the_event_are_painted_by_type() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta(
			$evento,
			RegistrationMetaKeys::SIGNUP_QUESTIONS,
			wp_slash(
				(string) wp_json_encode(
					array(
						array(
							'id'       => 'qcomida000001',
							'label'    => '¿Se queda a comer?',
							'type'     => 'check',
							'required' => false,
						),
						array(
							'id'      => 'qturno0000001',
							'label'   => 'Turno',
							'type'    => 'one',
							'options' => array( 'Primero', 'Segundo' ),
						),
					)
				)
			)
		);

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( '¿Se queda a comer?', $html );
		$this->assertStringContainsString( 'type="checkbox"', $html );
		$this->assertStringContainsString( 'type="radio"', $html );
		$this->assertStringContainsString( 'Segundo', $html );
	}

	/**
	 * El formulario lleva las clases de Bootstrap 5, que es lo que carga la
	 * página del evento: sin ellas los campos salían sin estilo.
	 */
	public function test_the_form_uses_bootstrap_classes() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta(
			$evento,
			RegistrationMetaKeys::SIGNUP_QUESTIONS,
			wp_slash(
				(string) wp_json_encode(
					array(
						array(
							'id'      => 'qturno0000001',
							'label'   => 'Turno',
							'type'    => 'one',
							'options' => array( 'Primero', 'Segundo' ),
						),
					)
				)
			)
		);

		$html = $this->pintar( $evento );

		$this->assertStringContainsString( 'class="form-control" type="text" id="evt-ins-name"', $html );
		$this->assertStringContainsString( 'class="form-select" id="evt-ins-centre"', $html );
		$this->assertStringContainsString( 'class="form-check-input" type="radio"', $html );
		$this->assertStringContainsString( 'class="form-check-input" type="checkbox" id="evt-ins-consent"', $html );
		$this->assertStringContainsString( 'class="' . \Evt\PublicFront\Assets::button_class( true ) . '">Inscribirme', $html );
	}

	// ─── lo que hace ───────────────────────────────────────────────────────

	/**
	 * Una persona sin cuenta se inscribe, y sale con su enlace de vuelta.
	 */
	public function test_somebody_without_an_account_signs_up() {
		list( $evento ) = $this->evento_abierto();

		$url = $this->enviar( $evento, $this->datos() );

		$inscripciones = Registrations::all( $evento );
		$this->assertCount( 1, $inscripciones );

		$id   = (int) $inscripciones[0]->ID;
		$meta = Registrations::meta( $id );
		$this->assertSame( 'ana@example.org', $meta[ RegistrationMetaKeys::REG_EMAIL ] );
		$this->assertSame( '3', $meta[ RegistrationMetaKeys::REG_CONSENT_VERSION ], 'se guarda la versión que aceptó' );
		$this->assertNotSame( '', $meta[ RegistrationMetaKeys::REG_CONSENT_AT ], 'y cuándo' );

		// Y vuelve con su testigo en el enlace, no con su correo.
		$this->assertNotNull( $url );
		$this->assertSame(
			$meta[ RegistrationMetaKeys::REG_TOKEN ],
			$this->query_arg( (string) $url, SignupForm::ARG_TOKEN )
		);
	}

	/**
	 * Una persona con cuenta.
	 *
	 * @param string $codigo Centre code in her profile.
	 * @return int User ID.
	 */
	private function con_ficha( string $codigo = '38000002' ): int {
		$quien = (int) self::factory()->user->create(
			array(
				'role'       => 'subscriber',
				'first_name' => 'Luisa',
				'last_name'  => 'Rodríguez Díaz',
				'user_email' => 'Luisa@Example.org',
			)
		);
		update_user_meta( $quien, RegistrationMetaKeys::USER_CENTRE_CODE, $codigo );
		return $quien;
	}

	/**
	 * Con sesión, nombre, apellidos, correo y centro salen de la cuenta, de
	 * solo lectura.
	 */
	public function test_with_a_session_the_account_fills_the_core_read_only() {
		list( $evento ) = $this->evento_abierto();
		$this->acting_as( $this->con_ficha() );

		$html = $this->pintar( $evento );

		$this->assertStringContainsString( 'name="name" autocomplete="given-name" required value="Luisa" readonly', $html );
		$this->assertStringContainsString( 'value="Rodríguez Díaz" readonly', $html );
		$this->assertStringContainsString( 'value="luisa@example.org" readonly', $html );
		$this->assertStringContainsString( 'value="IES El Mirador (38000002)" readonly', $html, 'el centro, por su código, con el nombre del catálogo' );
		$this->assertStringContainsString( '<input type="hidden" name="centre" value="38000002">', $html );
		$this->assertStringNotContainsString( '<select class="form-select" id="evt-ins-centre"', $html );
		$this->assertMatchesRegularExpression( '/name="tax_id"[^>]*required>/', $html, 'lo que la cuenta no sabe se teclea' );
	}

	/**
	 * Un código que no está en el catálogo no rellena nada: se elige el centro.
	 */
	public function test_an_unknown_centre_code_leaves_the_centre_to_choose() {
		list( $evento ) = $this->evento_abierto();
		$this->acting_as( $this->con_ficha( '99999999' ) );

		$this->assertStringContainsString( '<select class="form-select" id="evt-ins-centre"', $this->pintar( $evento ) );
		$this->assertArrayNotHasKey( 'centre', Registrations::from_profile() );
	}

	/**
	 * Lo que dice la cuenta manda sobre lo que llegue en el envío.
	 */
	public function test_the_account_wins_over_what_is_posted() {
		list( $evento ) = $this->evento_abierto();
		$this->acting_as( $this->con_ficha() );

		$this->enviar(
			$evento,
			$this->datos(
				array(
					'name'   => 'Otra',
					'email'  => 'otra@example.org',
					'centre' => '38000001',
				)
			)
		);

		$inscripciones = Registrations::all( $evento );
		$this->assertCount( 1, $inscripciones );
		$meta = Registrations::meta( (int) $inscripciones[0]->ID );
		$this->assertSame( 'Luisa', $meta[ RegistrationMetaKeys::REG_NAME ] );
		$this->assertSame( 'Rodríguez Díaz', $meta[ RegistrationMetaKeys::REG_SURNAME ] );
		$this->assertSame( 'luisa@example.org', $meta[ RegistrationMetaKeys::REG_EMAIL ] );
		$this->assertSame( '38000002', $meta[ RegistrationMetaKeys::REG_CENTRE_CODE ] );
		$this->assertSame( 'IES El Mirador', $meta[ RegistrationMetaKeys::REG_CENTRE ] );
	}

	/**
	 * Sin sesión, la página de una inscripción que la pide manda a iniciarla.
	 */
	public function test_a_signup_that_needs_a_session_sends_to_log_in() {
		list( $evento, $seccion ) = $this->evento_abierto();
		$this->go_to( get_permalink( $seccion ) );

		$this->assertNull( $this->exit_url( array( SignupForm::class, 'require_login' ) ), 'pública: se queda' );

		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_PUBLIC, false );
		$url = (string) $this->exit_url( array( SignupForm::class, 'require_login' ) );
		$this->assertStringContainsString( 'wp-login.php', $url );
		$this->assertSame( get_permalink( $seccion ), $this->query_arg( $url, 'redirect_to' ) );

		// Con el enlace personal del correo no hace falta sesión: el enlace es la llave.
		$_GET[ SignupForm::ARG_TOKEN ] = str_repeat( 'a', 40 );
		$this->assertNull( $this->exit_url( array( SignupForm::class, 'require_login' ) ), 'con su enlace, se queda' );
		unset( $_GET[ SignupForm::ARG_TOKEN ] );

		// Cerrada, no: lo que hay que leer es por qué.
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN, false );
		$this->assertNull( $this->exit_url( array( SignupForm::class, 'require_login' ) ) );

		// Y con sesión, tampoco.
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN, true );
		$this->acting_as( $this->con_ficha() );
		$this->assertNull( $this->exit_url( array( SignupForm::class, 'require_login' ) ) );
	}

	/**
	 * Con un dato mal, no se guarda nada y se dice cuál.
	 */
	public function test_a_bad_field_saves_nothing_and_says_which() {
		list( $evento ) = $this->evento_abierto();

		$url = $this->enviar( $evento, $this->datos( array( 'email' => 'esto-no-es-un-correo' ) ) );

		$this->assertNull( $url, 'no redirige: se queda en la página con el aviso' );
		$this->assertSame( array(), Registrations::all( $evento ) );
		$aviso = SignupForm::notice();
		$this->assertNotNull( $aviso );
		$this->assertStringContainsString( 'correo', $aviso['message'] );
	}

	/**
	 * Sin nonce no entra nada.
	 */
	public function test_without_a_nonce_nothing_is_stored() {
		list( $evento ) = $this->evento_abierto();

		$this->post(
			array_merge(
				array(
					SignupForm::FIELD_OP    => SignupForm::OP_SIGNUP,
					SignupForm::FIELD_EVENT => (string) $evento,
				),
				$this->datos()
			)
		);
		$this->exit_url( array( SignupForm::class, 'maybe_handle_submit' ) );

		$this->assertSame( array(), Registrations::all( $evento ) );
	}

	/**
	 * Cerrada, un envío directo tampoco entra: la comprobación es del servidor.
	 */
	public function test_a_closed_signup_refuses_a_direct_post() {
		list( $evento ) = $this->evento_abierto();
		delete_post_meta( $evento, RegistrationMetaKeys::SIGNUP_OPEN );

		$this->enviar( $evento, $this->datos() );

		$this->assertSame( array(), Registrations::all( $evento ) );
	}

	// ─── el taller ─────────────────────────────────────────────────────────

	/**
	 * Con el plazo de talleres abierto, se elige al inscribirse y se cambia luego.
	 */
	public function test_the_workshop_is_chosen_and_then_changed() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );

		$uno = $this->taller( $evento, 'Taller de radio' );
		$dos = $this->taller( $evento, 'Taller de robótica' );

		$this->enviar( $evento, $this->datos( array( 'evt_workshop' => (string) $uno ) ) );

		$id = (int) Registrations::all( $evento )[0]->ID;
		$this->assertSame( $uno, (int) get_post_meta( $id, RegistrationMetaKeys::REG_WORKSHOP, true ) );

		// Y vuelve con su testigo a cambiarlo.
		$token = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );
		$this->post(
			array(
				SignupForm::FIELD_OP    => SignupForm::OP_WORKSHOP,
				SignupForm::FIELD_EVENT => (string) $evento,
				SignupForm::FIELD_TOKEN => $token,
				'evt_workshop'          => (string) $dos,
			),
			SignupForm::NONCE_ACTION,
			SignupForm::NONCE_FIELD
		);
		$this->exit_url( array( SignupForm::class, 'maybe_handle_submit' ) );

		$this->assertSame( $dos, (int) get_post_meta( $id, RegistrationMetaKeys::REG_WORKSHOP, true ) );
		$this->assertSame( 0, Registrations::taken( $evento, $uno ), 'la plaza vieja se soltó' );
	}

	/**
	 * Sin testigo válido no se le cambia el taller a nadie.
	 */
	public function test_without_a_valid_token_nobody_changes_anybody() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );
		// Aquí se inscribe sin taller: el evento lo deja opcional (ADR-0062).
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$taller = $this->taller( $evento, 'Taller de radio' );

		$this->enviar( $evento, $this->datos() );
		$id = (int) Registrations::all( $evento )[0]->ID;

		$this->post(
			array(
				SignupForm::FIELD_OP    => SignupForm::OP_WORKSHOP,
				SignupForm::FIELD_EVENT => (string) $evento,
				SignupForm::FIELD_TOKEN => 'ana@example.org',
				'evt_workshop'          => (string) $taller,
			),
			SignupForm::NONCE_ACTION,
			SignupForm::NONCE_FIELD
		);
		$this->exit_url( array( SignupForm::class, 'maybe_handle_submit' ) );

		$this->assertSame( 0, (int) get_post_meta( $id, RegistrationMetaKeys::REG_WORKSHOP, true ) );
	}

	/**
	 * Con el plazo cerrado, ni se pinta la elección ni se acepta.
	 */
	public function test_with_the_window_closed_no_workshop_is_chosen() {
		list( $evento ) = $this->evento_abierto();
		$this->taller( $evento, 'Taller de radio' );

		$this->assertFalse( SignupForm::workshops_open( $evento ) );
		$this->assertStringNotContainsString( 'evt_workshop', $this->pintar( $evento ) );
	}

	/**
	 * Un taller del evento, con aforo de sobra.
	 *
	 * @param int    $evento Event ID.
	 * @param string $titulo Title.
	 * @return int
	 */
	private function taller( int $evento, string $titulo ): int {
		return Programme::save_activity(
			$evento,
			0,
			array(
				'title'    => $titulo,
				'kind'     => ProgrammeMetaKeys::KIND_WORKSHOP,
				'date'     => '2026-10-28',
				'start'    => '10:00',
				'end'      => '12:00',
				'venue'    => 'Sede Central',
				'room'     => 'Aula 1',
				'seats'    => 20,
				'summary'  => '',
				'speakers' => array(),
			)
		);
	}
	// ─── la pantalla de quien ya está inscrita ─────────────────────────────

	/**
	 * Con su enlace, ve su inscripción y el taller que puede elegir.
	 */
	public function test_with_their_link_they_see_their_registration() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );
		// Aquí se inscribe sin taller: el evento lo deja opcional (ADR-0062).
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
		$taller = $this->taller( $evento, 'Taller de radio escolar' );

		$this->enviar( $evento, $this->datos() );
		$id    = (int) Registrations::all( $evento )[0]->ID;
		$token = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );

		$_GET[ SignupForm::ARG_TOKEN ] = $token;
		$html                          = $this->pintar( $evento );
		unset( $_GET[ SignupForm::ARG_TOKEN ] );

		$this->assertStringContainsString( 'Su inscripción está registrada', $html );
		$this->assertStringContainsString( 'Ana Martín Cabrera', $html );
		$this->assertStringContainsString( 'Guardar mi elección', $html );
		$this->assertStringContainsString( 'Taller de radio escolar', $html );
		$this->assertStringContainsString( SignupForm::OP_WORKSHOP, $html );
		// Y no se le vuelve a pedir el documento: ya está inscrita.
		$this->assertStringNotContainsString( 'name="tax_id"', $html );
		unset( $taller );
	}

	/**
	 * Con el plazo de talleres cerrado, se lo dice y no pinta formulario.
	 */
	public function test_with_the_window_closed_they_are_told_so() {
		list( $evento ) = $this->evento_abierto();
		$this->enviar( $evento, $this->datos() );
		$id = (int) Registrations::all( $evento )[0]->ID;

		$_GET[ SignupForm::ARG_TOKEN ] = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );
		$html                          = $this->pintar( $evento );
		unset( $_GET[ SignupForm::ARG_TOKEN ] );

		$this->assertStringContainsString( 'Su inscripción está registrada', $html );
		$this->assertStringContainsString( 'no está abierto', $html );
		$this->assertStringNotContainsString( 'Guardar el taller', $html );
	}

	/**
	 * Los dos textos del consentimiento salen para leerlos ahí mismo.
	 */
	public function test_the_two_consent_texts_are_there_to_be_read() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::CONSENT_PRIVACY, '<p>Quién trata sus datos.</p>' );
		update_post_meta( $evento, RegistrationMetaKeys::CONSENT_IMAGE, '<p>Grabación de las sesiones.</p>' );

		$html = $this->pintar( $evento );

		$this->assertStringContainsString( 'Información sobre el tratamiento de sus datos', $html );
		$this->assertStringContainsString( 'Consentimiento informado', $html );
		$this->assertStringContainsString( 'Quién trata sus datos.', $html );
		$this->assertStringContainsString( 'Grabación de las sesiones.', $html );
		// Se leen sin salir de la inscripción.
		$this->assertStringContainsString( '<details', $html );
	}

	/**
	 * Lo que guarda el editor visual —párrafos sin `<p>`, como una entrada— sale en párrafos.
	 */
	public function test_a_consent_text_from_the_visual_editor_keeps_its_paragraphs() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::CONSENT_PRIVACY, "Primer párrafo.\n\n<strong>Segundo</strong> párrafo." );

		$html = $this->pintar( $evento );

		$this->assertStringContainsString( '<p>Primer párrafo.</p>', $html );
		$this->assertStringContainsString( '<p><strong>Segundo</strong> párrafo.</p>', $html );
	}

	/**
	 * Y sin plazas libres en ningún taller, se dice en vez de dejar la lista sola.
	 */
	public function test_when_no_workshop_has_room_it_says_so() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );

		$taller = Programme::save_activity(
			$evento,
			0,
			array(
				'title'    => 'Taller lleno',
				'kind'     => ProgrammeMetaKeys::KIND_WORKSHOP,
				'date'     => '2026-10-28',
				'start'    => '10:00',
				'end'      => '12:00',
				'venue'    => 'Sede Central',
				'room'     => 'Aula 1',
				'seats'    => 1,
				'summary'  => '',
				'speakers' => array(),
			)
		);
		$this->enviar( $evento, $this->datos( array( 'evt_workshop' => (string) $taller ) ) );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'no queda ningún taller con plazas libres', $html );
	}

	/**
	 * Cada taller dice cuántas plazas le quedan, en el formulario y en la elección aparte.
	 */
	public function test_each_workshop_says_how_many_seats_are_left() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );
		$taller = $this->taller( $evento, 'Radio escolar' );

		$this->assertStringContainsString( 'Quedan 20 de 20 plazas', $this->pintar( $evento ), 'en el formulario de inscripción' );

		$this->enviar( $evento, $this->datos( array( 'evt_workshop' => (string) $taller ) ) );
		$id                            = (int) Registrations::all( $evento )[0]->ID;
		$_GET[ SignupForm::ARG_TOKEN ] = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );
		$html                          = $this->pintar( $evento );
		unset( $_GET[ SignupForm::ARG_TOKEN ] );
		$this->assertStringContainsString( 'Usted ocupa una de las 20 plazas', $html, 'en la elección de quien ya está inscrita' );

		// Quien llega después ve una plaza menos.
		$this->assertStringContainsString( 'Quedan 19 de 20 plazas', $this->pintar( $evento ) );
	}

	/**
	 * El contador: la última plaza se dice en singular, y sin aforo se dice que no hay límite.
	 */
	public function test_the_seats_counter_reads_well() {
		$base = array(
			'seats' => 10,
			'taken' => 9,
			'mine'  => false,
		);
		$this->assertStringContainsString( 'Queda 1 plaza de 10', SignupBlock::seats( $base ) );
		$this->assertStringContainsString( 'Sin límite de plazas', SignupBlock::seats( array( 'seats' => 0 ) + $base ) );
		$this->assertStringContainsString( 'Quedan 7 de 10 plazas', SignupBlock::seats( array( 'taken' => 3 ) + $base ) );
	}

	/**
	 * Con «aparte», el formulario no lleva talleres, lo dice, y no guarda los que se cuelen.
	 */
	public function test_workshops_chosen_apart_are_not_in_the_signup_form() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_OPEN, true );
		update_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_WHERE, RegistrationMetaKeys::WHERE_APART );
		$taller = $this->taller( $evento, 'Radio escolar' );

		$html = $this->pintar( $evento );
		$this->assertStringNotContainsString( 'name="' . SignupForm::FIELD_WORKSHOP, $html );
		$this->assertStringContainsString( 'Los talleres se eligen después de inscribirse', $html );

		$this->enviar( $evento, $this->datos( array( 'evt_workshop' => (string) $taller ) ) );
		$id = (int) Registrations::all( $evento )[0]->ID;
		$this->assertSame( array(), Registrations::workshops_of( $id ), 'un taller colado en el envío no se guarda' );

		// Y después, con su enlace, los elige.
		$_GET[ SignupForm::ARG_TOKEN ] = (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true );
		$html                          = $this->pintar( $evento );
		unset( $_GET[ SignupForm::ARG_TOKEN ] );
		$this->assertStringContainsString( 'name="' . SignupForm::FIELD_WORKSHOP, $html );
		$this->assertStringContainsString( 'Quedan 20 de 20 plazas', $html );
	}

	// ─── solo unos tipos de centro (ADR-0061) ──────────────────────────────

	/**
	 * De qué tipo es cada centro del catálogo de estos tests.
	 */
	private function con_tipos(): void {
		add_filter(
			'evt_centre_types',
			static function (): array {
				return array(
					'38000001' => 'CEIP',
					'38000002' => ' IES ',
					'38000009' => array( 'esto no es un tipo' ),
				);
			}
		);
	}

	/**
	 * Un evento solo para unos tipos de centro ofrece esos centros, y lo dice.
	 */
	public function test_an_event_for_some_kinds_of_centre_offers_only_those() {
		list( $evento ) = $this->evento_abierto();
		$this->con_tipos();

		$this->assertSame( array(), CentreTypes::of_event( $evento ) );
		$this->assertSame( '', CentreTypes::text( $evento ) );
		$this->assertStringContainsString( 'IES El Mirador', $this->pintar( $evento ), 'sin decir nada, cualquier centro' );
		$this->assertSame( array( 'CEIP', 'IES' ), CentreTypes::options(), 'los tipos que hay, limpios y en orden' );

		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, 'CEIP,CEO' );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( '<option value="38000001">CEIP El Molino</option>', $html );
		$this->assertStringNotContainsString( 'IES El Mirador', $html );
		$this->assertStringContainsString( 'Este evento es solo para centros de tipo CEIP y CEO.', $html );
		$this->assertSame( array( '38000001' => 'CEIP El Molino' ), Registrations::centres( $evento ) );
		$this->assertCount( 2, Registrations::centres(), 'la organización sigue teniendo el catálogo entero' );
	}

	/**
	 * Un centro de otro tipo colado en el envío no se inscribe, y se dice por qué.
	 */
	public function test_a_centre_of_another_kind_is_refused_and_told_why() {
		list( $evento ) = $this->evento_abierto();
		$this->con_tipos();
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, 'CEIP' );

		$url = $this->enviar( $evento, $this->datos( array( 'centre' => '38000002' ) ) );

		$this->assertNull( $url, 'no redirige: se queda en la página con el aviso' );
		$this->assertSame( array(), Registrations::all( $evento ) );
		$this->assertSame(
			'Este evento es solo para centros de tipo CEIP. El centro IES El Mirador no lo es, así que no puede inscribirse.',
			SignupForm::notice()['message']
		);

		// El de un tipo admitido entra como siempre.
		$this->assertNotNull( $this->enviar( $evento, $this->datos() ) );
		$this->assertCount( 1, Registrations::all( $evento ) );
	}

	/**
	 * A quien su cuenta trae un centro de otro tipo se le dice, sin formulario.
	 */
	public function test_an_account_from_another_kind_of_centre_sees_no_form() {
		list( $evento ) = $this->evento_abierto();
		$this->con_tipos();
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, 'CEIP' );
		$this->acting_as( $this->con_ficha() );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'El centro IES El Mirador no lo es, así que no puede inscribirse.', $html );
		$this->assertStringNotContainsString( '<form class="evt-ins"', $html );

		// Un envío directo tampoco entra: la cuenta manda sobre lo que llegue.
		$this->assertNull( $this->enviar( $evento, $this->datos() ) );
		$this->assertSame( array(), Registrations::all( $evento ) );
	}

	/**
	 * Si nadie dice de qué tipo son los centros, un evento que limita no ofrece ninguno, y lo dice.
	 */
	public function test_with_no_kinds_known_a_limited_event_says_so() {
		list( $evento ) = $this->evento_abierto();
		update_post_meta( $evento, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, 'CEIP' );

		$html = $this->pintar( $evento );
		$this->assertStringContainsString( 'Ahora mismo el catálogo no trae ningún centro de esos tipos', $html );
		$this->assertStringNotContainsString( '<select class="form-select" id="evt-ins-centre"', $html );
	}
}
