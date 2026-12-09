<?php
/**
 * The `inscripcion` block of the public page of an event.
 *
 * @package Evt
 */

namespace Evt\PublicFront\Block;

use Evt\Domain\DateRange;
use Evt\Domain\WorkshopChoice;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\Attendance;
use Evt\PublicFront\Captcha;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\RegistrationFiles;
use Evt\PublicFront\SignupForm;

/**
 * El formulario de inscripción, en la sección de tipo `inscripcion`.
 *
 * Solo pinta: no lee la petición para decidir nada, no escribe y no valida. De
 * eso va {@see \Evt\PublicFront\SignupForm}, y de guardar
 * {@see \Evt\PublicFront\Registrations}.
 *
 * Son los siete campos del núcleo más las preguntas del evento (ADR-0031), y
 * nada más: aquí no hay lógica condicional que esconda ni enseñe nada, porque
 * no la hay en el modelo. **Quien no se queda a comer ve igualmente la pregunta
 * de las intolerancias**, y eso está aceptado a sabiendas: la alternativa era
 * el constructor de formularios del que se sale.
 */
final class SignupBlock {

	/**
	 * Name of the block; also the CSS modifier of its section.
	 */
	public const NAME = 'inscripcion';

	/**
	 * Dónde pinta: detrás del texto y del cartel, que son la explicación, y
	 * delante de las tarjetas de las demás páginas.
	 */
	public const PRIORITY = 25;

	/**
	 * The block, or nothing when this is not a signup section.
	 *
	 * @param array<string, mixed> $m What EventView::model() decided.
	 * @return string
	 */
	public static function html( array $m ): string {
		if ( self::NAME !== ( $m['section_type'] ?? '' ) ) {
			return '';
		}

		$evento = (int) ( $m['event_id'] ?? 0 );
		if ( $evento <= 0 ) {
			return '';
		}

		// Quien llega escaneando un QR de asistencia viene a marcarla, no a
		// inscribirse: la misma página, otra cosa (ADR-0053).
		if ( '' !== Attendance::token_in_request() ) {
			return Attendance::block( $evento );
		}

		$aviso = self::notice();
		$mia   = SignupForm::current( $evento );

		// Ya inscrita: lo que queda es su taller, si hay plazo.
		if ( $mia > 0 ) {
			return $aviso . self::mine( $evento, $mia );
		}

		$cerrada = SignupForm::closed_because( $evento );
		if ( '' !== $cerrada ) {
			return $aviso . '<p class="evt-ins__cerrada alert alert-info">' . esc_html( $cerrada ) . '</p>' . self::resend_form( $evento );
		}

		$sesion = SignupForm::login_needed( $evento );
		if ( '' !== $sesion ) {
			return $aviso . sprintf(
				'<p class="evt-ins__cerrada alert alert-info">%1$s</p><p><a class="%3$s" href="%2$s">Iniciar sesión</a></p>',
				esc_html( $sesion ),
				esc_url( wp_login_url( (string) get_permalink() ) ),
				esc_attr( Assets::button_class( true ) )
			);
		}

		return $aviso . self::form( $evento ) . self::resend_form( $evento );
	}

	/**
	 * «Already signed up? We send you the link again.»
	 *
	 * Plegado y al final: lo busca quien perdió el correo, y no estorba a
	 * quien se inscribe por primera vez. Sale también con la inscripción
	 * cerrada, que es cuando más se busca el enlace para elegir taller.
	 *
	 * @param int $evento Event post ID.
	 * @return string
	 */
	private static function resend_form( int $evento ): string {
		return '<details class="evt-ins__recuperar mt-4"><summary>¿Ya se inscribió? Le reenviamos el enlace de su inscripción</summary>'
			. '<form class="evt-ins__recuperar-form mt-2" method="post">'
			. self::hidden( $evento, SignupForm::OP_RESEND )
			. '<p class="evt-campo mb-3"><label class="form-label" for="evt-ins-recuperar">Correo con el que se inscribió</label>'
			. '<input class="form-control" type="email" id="evt-ins-recuperar" name="email" autocomplete="email" required></p>'
			. '<p><button type="submit" class="' . esc_attr( Assets::button_class() ) . '">Enviarme el enlace</button></p>'
			. '</form></details>';
	}

	/**
	 * What the last submit left to say.
	 *
	 * @return string
	 */
	private static function notice(): string {
		$aviso = SignupForm::notice();
		if ( null === $aviso ) {
			return '';
		}
		$tonos = array(
			'error'   => 'danger',
			'success' => 'success',
		);
		return sprintf(
			'<p class="evt-aviso evt-aviso--%1$s alert alert-%2$s" role="alert">%3$s</p>',
			esc_attr( $aviso['level'] ),
			esc_attr( $tonos[ $aviso['level'] ] ?? 'info' ),
			esc_html( $aviso['message'] )
		);
	}

	/**
	 * The signup form itself.
	 *
	 * @param int $evento Event post ID.
	 * @return string
	 */
	private static function form( int $evento ): string {
		// `multipart/form-data` **solo** porque ahora puede llevar un documento
		// (ADR-0036). No se convierte nada a Base64 ni viaja por JavaScript: el
		// fichero sube como un fichero HTTP normal.
		$html  = '<form class="evt-ins" method="post" enctype="multipart/form-data">';
		$html .= self::hidden( $evento, SignupForm::OP_SIGNUP );

		$ficha = Registrations::from_profile();
		$html .= '<fieldset class="evt-ins__nucleo"><legend class="h5">Sus datos</legend>';
		if ( array() !== $ficha ) {
			$html .= '<p class="form-text">Los datos en gris salen de su cuenta y no se pueden cambiar aquí.</p>';
		}
		foreach ( self::core_fields() as $nombre => $campo ) {
			$html .= self::field( $nombre, $campo, $ficha[ $nombre ] ?? '' );
		}
		$html .= self::centre( $ficha['centre'] ?? '' );
		$html .= '</fieldset>';

		$html .= self::questions( $evento );
		$html .= SignupForm::workshops_in_form( $evento ) ? self::workshops( $evento, 0 ) : self::workshops_later( $evento );
		$html .= self::consent( $evento );

		// Sin sesión, la casilla de ALTCHA (ADR-0040); con sesión no hace falta.
		if ( ! is_user_logged_in() && Captcha::enabled() ) {
			$html .= Captcha::widget();
		}

		$html .= '<p class="evt-ins__enviar"><button type="submit" class="' . esc_attr( Assets::button_class( true ) ) . '">Inscribirme</button></p>';
		$html .= '</form>';

		return $html;
	}

	/**
	 * What somebody already signed up sees.
	 *
	 * @param int $evento Event post ID.
	 * @param int $mia    Their registration.
	 * @return string
	 */
	private static function mine( int $evento, int $mia ): string {
		$meta   = Registrations::meta( $mia );
		$nombre = trim( $meta[ RegistrationMetaKeys::REG_NAME ] . ' ' . $meta[ RegistrationMetaKeys::REG_SURNAME ] );

		$html  = '<div class="evt-ins evt-ins--mia">';
		$html .= '<p class="evt-ins__hecha alert alert-success">Su inscripción está registrada, ' . esc_html( $nombre ) . '.</p>';

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- avisos de la redirección y el testigo de lectura; las escrituras llevan su nonce.
		$sin_taller = isset( $_GET[ SignupForm::ARG_SEAT ] ) ? sanitize_key( wp_unslash( $_GET[ SignupForm::ARG_SEAT ] ) ) : '';
		$sin_correo = isset( $_GET[ SignupForm::ARG_MAIL ] );
		$token      = isset( $_GET[ SignupForm::ARG_TOKEN ] ) ? sanitize_text_field( wp_unslash( $_GET[ SignupForm::ARG_TOKEN ] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if ( '' !== $sin_taller ) {
			$html .= '<p class="evt-aviso alert alert-warning" role="alert">'
				. esc_html( 'Está inscrito, pero sus talleres no se han guardado: ' . SignupForm::why_no_seat( $sin_taller, Registrations::max_workshops( $evento ) ) )
				. '</p>';
		}
		if ( $sin_correo ) {
			$html .= '<p class="evt-aviso alert alert-warning" role="alert">No hemos podido enviarle el correo de confirmación. '
				. '<strong>Guarde la dirección de esta página</strong>: es el enlace para volver a su inscripción.</p>';
		}

		$rotulos = Registrations::workshop_labels( $evento );
		$suyos   = array();
		foreach ( Registrations::workshops_of( $mia ) as $taller ) {
			if ( isset( $rotulos[ $taller ] ) ) {
				$suyos[] = $rotulos[ $taller ];
			}
		}
		if ( array() !== $suyos ) {
			$html .= '<p class="evt-ins__mis-talleres"><strong>' . ( count( $suyos ) > 1 ? 'Sus talleres' : 'Su taller' ) . ':</strong> '
				. esc_html( implode( '; ', $suyos ) ) . '</p>';
		}

		if ( ! SignupForm::workshops_open( $evento ) ) {
			$html .= '<p class="evt-ins__cerrada alert alert-info">El plazo para elegir taller no está abierto.</p>';
			return $html . '</div>';
		}

		$html .= '<form class="evt-ins__taller" method="post">';
		$html .= self::hidden( $evento, SignupForm::OP_WORKSHOP );
		// Sin testigo —con sesión— no viaja: la cuenta dice de quién es.
		if ( '' !== $token ) {
			$html .= sprintf( '<input type="hidden" name="%1$s" value="%2$s">', esc_attr( SignupForm::FIELD_TOKEN ), esc_attr( $token ) );
		}
		$html .= self::workshops( $evento, $mia );
		$html .= '<p class="evt-ins__enviar"><button type="submit" class="' . esc_attr( Assets::button_class( true ) ) . '">Guardar mi elección</button></p>';
		$html .= '</form></div>';

		return $html;
	}

	/**
	 * The hidden fields every submit carries.
	 *
	 * @param int    $evento Event post ID.
	 * @param string $op     Operation.
	 * @return string
	 */
	private static function hidden( int $evento, string $op ): string {
		return sprintf(
			'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d">%5$s',
			esc_attr( SignupForm::FIELD_OP ),
			esc_attr( $op ),
			esc_attr( SignupForm::FIELD_EVENT ),
			$evento,
			wp_nonce_field( SignupForm::NONCE_ACTION, SignupForm::NONCE_FIELD, true, false )
		);
	}

	/**
	 * The six typed fields of the core, with their label and input type.
	 *
	 * @return array<string, array{label:string, type:string, required:bool, autocomplete:string}>
	 */
	private static function core_fields(): array {
		return array(
			'tax_id'  => array(
				'label'        => 'Documento de identidad',
				'type'         => 'text',
				'required'     => true,
				'autocomplete' => 'off',
			),
			'name'    => array(
				'label'        => 'Nombre',
				'type'         => 'text',
				'required'     => true,
				'autocomplete' => 'given-name',
			),
			'surname' => array(
				'label'        => 'Apellidos',
				'type'         => 'text',
				'required'     => true,
				'autocomplete' => 'family-name',
			),
			'email'   => array(
				'label'        => 'Correo electrónico',
				'type'         => 'email',
				'required'     => true,
				'autocomplete' => 'email',
			),
			'phone'   => array(
				'label'        => 'Teléfono',
				'type'         => 'tel',
				'required'     => false,
				'autocomplete' => 'tel',
			),
		);
	}

	/**
	 * One field of the core.
	 *
	 * Con un valor de la ficha, el campo va relleno y de solo lectura.
	 *
	 * @param string                                                               $nombre Field name.
	 * @param array{label:string, type:string, required:bool, autocomplete:string} $campo  Its shape.
	 * @param string                                                               $valor  Value from the account; '' when typed.
	 * @return string
	 */
	private static function field( string $nombre, array $campo, string $valor = '' ): string {
		$id = 'evt-ins-' . $nombre;
		return sprintf(
			'<p class="evt-campo mb-3"><label class="form-label" for="%1$s">%2$s%3$s</label>'
				. '<input class="form-control" type="%4$s" id="%1$s" name="%5$s" autocomplete="%6$s"%7$s%8$s></p>',
			esc_attr( $id ),
			esc_html( $campo['label'] ),
			$campo['required'] ? ' <span class="evt-campo__obl" aria-hidden="true">*</span>' : '',
			esc_attr( $campo['type'] ),
			esc_attr( $nombre ),
			esc_attr( $campo['autocomplete'] ),
			$campo['required'] ? ' required' : '',
			'' !== $valor ? ' value="' . esc_attr( $valor ) . '" readonly' : ''
		);
	}

	/**
	 * The centre, from the catalogue and never typed.
	 *
	 * Sin catálogo no se deja teclear: un centro tecleado es el mismo centro
	 * escrito de cinco maneras, y a partir de ahí no hay recuento ni cruce que
	 * valga (ADR-0031). Se dice, en vez de fabricar variantes en silencio.
	 *
	 * Si la cuenta ya trae el código, el centro sale de solo lectura con su
	 * nombre del catálogo, y el código viaja oculto.
	 *
	 * @param string $codigo Centre code from the account; '' to choose it.
	 * @return string
	 */
	private static function centre( string $codigo = '' ): string {
		$centros = Registrations::centres();
		if ( array() === $centros ) {
			return '<p class="evt-aviso evt-aviso--error alert alert-danger">No hay catálogo de centros configurado, '
				. 'así que no se puede completar la inscripción. Avise a quien organiza el evento.</p>';
		}

		if ( isset( $centros[ $codigo ] ) ) {
			return sprintf(
				'<p class="evt-campo mb-3"><label class="form-label" for="evt-ins-centre">Centro</label>'
					. '<input class="form-control" type="text" id="evt-ins-centre" value="%1$s" readonly>'
					. '<input type="hidden" name="centre" value="%2$s"></p>',
				esc_attr( $centros[ $codigo ] . ' (' . $codigo . ')' ),
				esc_attr( $codigo )
			);
		}

		$html = '<p class="evt-campo mb-3"><label class="form-label" for="evt-ins-centre">Centro <span class="evt-campo__obl" aria-hidden="true">*</span></label>'
			. '<select class="form-select" id="evt-ins-centre" name="centre" required><option value="">Elija su centro</option>';
		foreach ( $centros as $codigo => $denominacion ) {
			$html .= sprintf(
				'<option value="%1$s">%2$s</option>',
				esc_attr( (string) $codigo ),
				esc_html( (string) $denominacion )
			);
		}
		return $html . '</select></p>';
	}

	/**
	 * The questions of this event, if it has any.
	 *
	 * @param int $evento Event post ID.
	 * @return string
	 */
	private static function questions( int $evento ): string {
		$preguntas = Registrations::questions( $evento );
		if ( array() === $preguntas ) {
			return '';
		}

		// Sin sesión no se adjunta nada: las preguntas de archivo no salen y se
		// dice por qué. Las obligatorias ya mandaron a iniciar sesión antes.
		$anonimo = ! is_user_logged_in();
		$sin_doc = false;
		$html    = '<fieldset class="evt-ins__preguntas"><legend class="h5">Sobre este evento</legend>';
		foreach ( $preguntas as $pregunta ) {
			if ( $anonimo && 'file' === $pregunta['type'] ) {
				$sin_doc = true;
				continue;
			}
			$html .= self::question( $pregunta );
		}
		if ( $sin_doc ) {
			$html .= sprintf(
				'<p class="evt-ayuda form-text">Para adjuntar documentos a su inscripción, <a href="%s">inicie sesión</a>.</p>',
				esc_url( wp_login_url( (string) get_permalink() ) )
			);
		}
		return $html . '</fieldset>';
	}

	/**
	 * One question, by its type.
	 *
	 * @param array<string, mixed> $p Normalised question.
	 * @return string
	 */
	private static function question( array $p ): string {
		$id     = 'evt-q-' . $p['id'];
		$name   = SignupForm::FIELD_ANSWERS . '[' . $p['id'] . ']';
		$rotulo = esc_html( (string) $p['label'] ) . ( $p['required'] ? ' <span class="evt-campo__obl" aria-hidden="true">*</span>' : '' );

		if ( 'check' === $p['type'] ) {
			return sprintf(
				'<div class="evt-campo evt-campo--casilla form-check mb-3"><input class="form-check-input" type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> <label class="form-check-label" for="%1$s">%4$s</label></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				$p['required'] ? ' required' : '',
				$rotulo
			);
		}

		if ( 'file' === $p['type'] ) {
			return sprintf(
				'<p class="evt-campo evt-campo--fichero mb-3"><label class="form-label" for="%1$s">%2$s</label>'
					. '<input class="form-control" type="file" id="%1$s" name="%3$s" accept="%4$s"%5$s>'
					. '<small class="form-text">Un solo documento, de hasta %6$s. Se admiten PDF, JPG, PNG, DOCX y ODT.</small></p>',
				esc_attr( $id ),
				$rotulo,
				esc_attr( RegistrationFiles::FIELD . '[' . $p['id'] . ']' ),
				esc_attr( implode( ',', array_values( RegistrationFiles::mimes() ) ) ),
				$p['required'] ? ' required' : '',
				esc_html( size_format( RegistrationFiles::max_bytes() ) )
			);
		}

		if ( 'text' === $p['type'] ) {
			return sprintf(
				'<p class="evt-campo mb-3"><label class="form-label" for="%1$s">%2$s</label><input class="form-control" type="text" id="%1$s" name="%3$s" maxlength="250"%4$s></p>',
				esc_attr( $id ),
				$rotulo,
				esc_attr( $name ),
				$p['required'] ? ' required' : ''
			);
		}

		$varias = 'many' === $p['type'];
		$html   = '<fieldset class="evt-campo evt-campo--opciones mb-3"><legend class="form-label fs-6">' . $rotulo . '</legend>';
		foreach ( (array) $p['options'] as $i => $opcion ) {
			$html .= sprintf(
				'<div class="evt-opcion form-check"><input class="form-check-input" type="%1$s" id="%4$s" name="%2$s" value="%3$s"> <label class="form-check-label" for="%4$s">%3$s</label></div>',
				$varias ? 'checkbox' : 'radio',
				esc_attr( $varias ? $name . '[]' : $name ),
				esc_attr( $opcion ),
				esc_attr( $id . '-' . $i )
			);
		}
		return $html . '</fieldset>';
	}

	/**
	 * The workshops still choosable, when the window is open.
	 *
	 * Un taller lleno no sale. Que no salga **no es el control**: la página se
	 * pudo pintar hace cinco minutos y la comprobación que manda es la del
	 * candado al guardar (ADR-0033).
	 *
	 * @param int $evento Event post ID.
	 * @param int $mia    Registration choosing, 0 for a new signup.
	 * @return string
	 */
	private static function workshops( int $evento, int $mia ): string {
		if ( ! SignupForm::workshops_open( $evento ) ) {
			return '';
		}
		// Por franjas y en cuadrante es otro dibujo, con sus propias piezas (ADR-0060).
		if ( RegistrationMetaKeys::VIEW_LIST !== SignupForm::workshop_view( $evento ) ) {
			return self::workshops_by_slot( $evento, $mia );
		}

		$opciones = Registrations::choices( $evento, $mia );
		if ( array() === $opciones ) {
			return '<p class="evt-ins__sin-talleres alert alert-warning">Ahora mismo no queda ningún taller con plazas libres.</p>';
		}

		$maximo = Registrations::max_workshops( $evento );
		$varios = $maximo > 1;
		$ayuda  = trim( (string) get_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, true ) );

		$html = '<fieldset class="evt-ins__talleres mb-3"><legend class="h5">' . ( $varios ? 'Talleres' : 'Taller' ) . '</legend>';
		// Las instrucciones, antes de la lista: las reglas que el aplicativo hace
		// cumplir, dichas siempre igual, y lo que quiera añadir la organización.
		$html .= '<div class="evt-ins__instrucciones form-text mb-2">';
		if ( '' !== $ayuda ) {
			$html .= wp_kses_post( wpautop( esc_html( $ayuda ) ) );
		}
		$html .= '<p>' . esc_html( WorkshopChoice::rules_text( $maximo, Registrations::one_day( $evento ) ) ) . '</p></div>';

		if ( ! $varios ) {
			$ninguno = array() === array_filter( wp_list_pluck( $opciones, 'mine' ) );
			$html   .= '<div class="evt-opcion form-check"><input class="form-check-input" type="radio" id="evt-taller-0" name="' . esc_attr( SignupForm::FIELD_WORKSHOP ) . '" value="0"' . ( $ninguno ? ' checked' : '' ) . '> <label class="form-check-label" for="evt-taller-0">No elijo taller</label></div>';
		}
		foreach ( $opciones as $taller ) {
			$detalle = array_filter( array( $taller['when'], $taller['venue'] ), 'strlen' );
			$html   .= sprintf(
				'<div class="evt-opcion form-check"><input class="form-check-input" type="%5$s" id="evt-taller-%1$d" name="%6$s" value="%1$d"%2$s> <label class="form-check-label" for="evt-taller-%1$d">%3$s%7$s%4$s</label></div>',
				$taller['id'],
				$taller['mine'] ? ' checked' : '',
				esc_html( $taller['title'] ),
				' ' . self::seats( $taller ),
				$varios ? 'checkbox' : 'radio',
				esc_attr( SignupForm::FIELD_WORKSHOP . ( $varios ? '[]' : '' ) ),
				array() !== $detalle ? ' <span class="evt-taller__cuando">— ' . esc_html( implode( ', ', $detalle ) ) . '</span>' : ''
			);
		}
		return $html . '</fieldset>';
	}

	/**
	 * The workshops as a timetable: by day and by time slot (ADR-0060).
	 *
	 * Cada franja es un grupo de botones de radio con su «ninguno»: que se elija
	 * uno por franja lo hace el propio formulario, sin regla nueva. El mismo
	 * armazón sirve a los dos dibujos, la lista por franja y el cuadrante.
	 *
	 * Con «un solo día» y talleres en más de uno, se pregunta primero cuál. La
	 * pregunta **nace oculta** y la enseña el guion, porque sin él no haría
	 * nada: entonces salen todos los días, uno debajo de otro, y quien rechaza
	 * lo que no vale es el servidor, que es quien manda siempre.
	 *
	 * @param int $evento Event post ID.
	 * @param int $mia    Registration choosing, 0 for a new signup.
	 * @return string
	 */
	private static function workshops_by_slot( int $evento, int $mia ): string {
		$opciones = array();
		$quedan   = false;
		foreach ( Registrations::choices( $evento, $mia, true ) as $taller ) {
			$opciones[ $taller['id'] ] = $taller;
			$quedan                    = $quedan || ! $taller['full'];
		}
		if ( ! $quedan ) {
			return '<p class="evt-ins__sin-talleres alert alert-warning">Ahora mismo no queda ningún taller con plazas libres.</p>';
		}

		$un_dia  = Registrations::one_day( $evento );
		$rejilla = RegistrationMetaKeys::VIEW_GRID === SignupForm::workshop_view( $evento );
		$dias    = WorkshopChoice::slots( $opciones );
		$ayuda   = trim( (string) get_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, true ) );

		$html  = '<fieldset class="evt-ins__talleres evt-tall mb-3" data-evt-talleres><legend class="h5">Talleres</legend>';
		$html .= '<div class="evt-ins__instrucciones form-text mb-2">';
		if ( '' !== $ayuda ) {
			$html .= wp_kses_post( wpautop( esc_html( $ayuda ) ) );
		}
		$html .= '<p>' . esc_html( WorkshopChoice::rules_text( Registrations::max_workshops( $evento ), $un_dia, true ) ) . '</p></div>';

		// El rótulo de cada día: su fecha y, si todos sus talleres son en el
		// mismo sitio, el sitio, como en la página del programa.
		$rotulos = array();
		foreach ( $dias as $dia => $franjas ) {
			$sitios          = array();
			$rotulos[ $dia ] = array( '', '' === (string) $dia ? 'Sin día asignado' : DateRange::of( (string) $dia, (string) $dia ) );
			foreach ( $franjas as $ids ) {
				foreach ( $ids as $id ) {
					$sitios[ $opciones[ $id ]['venue'] ] = true;
				}
			}
			if ( 1 === count( $sitios ) ) {
				$rotulos[ $dia ][0] = (string) key( $sitios );
			}
		}

		if ( $un_dia && count( $dias ) > 1 ) {
			$html .= self::day_question( $rotulos, $opciones );
		}

		$n = 0;
		foreach ( $dias as $dia => $franjas ) {
			$rotulo = implode( ' – ', array_filter( $rotulos[ $dia ], 'strlen' ) );
			$html  .= '<section class="evt-tall__dia" data-evt-talleres-dia="' . esc_attr( (string) $dia ) . '">';
			if ( count( $dias ) > 1 ) {
				$html .= '<h3 class="evt-tall__fecha h6">' . esc_html( $rotulo ) . '</h3>';
			}
			$html .= $rejilla
				? self::slots_grid( $franjas, $opciones, $n, $rotulos[ $dia ][0], $rotulo )
				: self::slots_lists( $franjas, $opciones, $n, $rotulos[ $dia ][0] );
			$html .= '</section>';
			$n    += count( $franjas );
		}

		$js = Assets::contents( 'js/evt-talleres.js' );
		return $html . '</fieldset>' . ( '' !== $js ? '<script>' . $js . '</script>' : '' );
	}

	/**
	 * «Which day are you coming?», for events where people come one day only.
	 *
	 * Sale marcado el día de quien ya tenía talleres. No se guarda: lo que
	 * cuenta es de qué día son los talleres elegidos.
	 *
	 * @param array<string, array{0:string, 1:string}> $rotulos  Day => venue and date.
	 * @param array<int, array<string, mixed>>         $opciones Workshops by ID.
	 * @return string
	 */
	private static function day_question( array $rotulos, array $opciones ): string {
		$suyo = null;
		foreach ( $opciones as $taller ) {
			if ( $taller['mine'] ) {
				$suyo = (string) $taller['date'];
				break;
			}
		}

		$html = '<fieldset class="evt-tall__dias mb-3" data-evt-talleres-dias hidden><legend class="h6">¿Qué día viene?</legend>';
		$i    = 0;
		foreach ( $rotulos as $dia => $rotulo ) {
			$html .= sprintf(
				'<div class="evt-opcion form-check"><input class="form-check-input" type="radio" id="evt-tall-dia-%1$d" name="evt_workshop_day" value="%2$s"%3$s> <label class="form-check-label" for="evt-tall-dia-%1$d">%4$s</label></div>',
				$i,
				esc_attr( (string) $dia ),
				(string) $dia === $suyo ? ' checked' : '',
				esc_html( implode( ' – ', array_filter( $rotulo, 'strlen' ) ) )
			);
			++$i;
		}
		return $html . '</fieldset>';
	}

	/**
	 * One day by slots: a list of workshops under each time slot.
	 *
	 * @param array<string, int[]>             $franjas  Slot => workshop IDs.
	 * @param array<int, array<string, mixed>> $opciones Workshops by ID.
	 * @param int                              $n        Number of the first slot, for the field names.
	 * @param string                           $sitio    Venue all of them share, not to repeat it.
	 * @return string
	 */
	private static function slots_lists( array $franjas, array $opciones, int $n, string $sitio ): string {
		$html = '';
		foreach ( $franjas as $franja => $ids ) {
			$html .= '<fieldset class="evt-tall__franja mb-3"><legend class="h6">' . esc_html( WorkshopChoice::slot_label( (string) $franja ) ) . '</legend>';
			$html .= sprintf(
				'<div class="evt-opcion form-check"><input class="form-check-input" type="radio" id="evt-taller-%1$d-0" name="%2$s" value="0"%3$s> <label class="form-check-label" for="evt-taller-%1$d-0">Ninguno en esta franja</label></div>',
				$n,
				esc_attr( self::slot_name( $n ) ),
				self::none_chosen( $ids, $opciones ) ? ' checked' : ''
			);
			foreach ( $ids as $id ) {
				$taller = $opciones[ $id ];
				$html  .= sprintf(
					'<div class="evt-opcion form-check"><input class="form-check-input" type="radio" id="evt-taller-%1$d" name="%2$s" value="%1$d"%3$s> <label class="form-check-label" for="evt-taller-%1$d">%4$s%5$s %6$s</label></div>',
					$id,
					esc_attr( self::slot_name( $n ) ),
					self::slot_state( $taller ),
					esc_html( $taller['title'] ),
					'' !== $taller['venue'] && $taller['venue'] !== $sitio ? ' <span class="evt-taller__cuando">— ' . esc_html( $taller['venue'] ) . '</span>' : '',
					self::seats( $taller )
				);
			}
			$html .= '</fieldset>';
			++$n;
		}
		return $html;
	}

	/**
	 * One day as a grid: a row per workshop, a column per time slot.
	 *
	 * Una fila es un taller con sus sesiones, que se reconocen por el título
	 * (ADR-0050). Si dos sesiones del mismo taller van a la vez, la segunda
	 * abre otra fila en vez de taparse.
	 *
	 * Con muchas franjas la tabla se desliza dentro de su caja: por eso la caja
	 * recibe el foco y dice qué es, para quien la recorre con el teclado o con
	 * un lector de pantalla.
	 *
	 * @param array<string, int[]>             $franjas  Slot => workshop IDs.
	 * @param array<int, array<string, mixed>> $opciones Workshops by ID.
	 * @param int                              $n        Number of the first slot, for the field names.
	 * @param string                           $sitio    Venue all of them share, not to repeat it.
	 * @param string                           $dia      The day as it is read, for the caption.
	 * @return string
	 */
	private static function slots_grid( array $franjas, array $opciones, int $n, string $sitio, string $dia ): string {
		$filas = array();
		foreach ( $franjas as $franja => $ids ) {
			foreach ( $ids as $id ) {
				$clave = WorkshopChoice::key( (string) $opciones[ $id ]['title'] );
				$fila  = $clave;
				$veces = 1;
				while ( isset( $filas[ $fila ]['cells'][ $franja ] ) ) {
					++$veces;
					$fila = $clave . ' #' . $veces;
				}
				$filas[ $fila ]['title']            = $filas[ $fila ]['title'] ?? $opciones[ $id ]['title'];
				$filas[ $fila ]['cells'][ $franja ] = $opciones[ $id ];
			}
		}

		$html = sprintf(
			'<div class="evt-tall__rejilla table-responsive" tabindex="0" role="region" aria-labelledby="evt-tall-tabla-%1$d">'
				. '<table class="evt-tall__tabla table align-middle"><caption id="evt-tall-tabla-%1$d" class="visually-hidden">%2$s</caption>'
				. '<thead><tr><th scope="col">Taller</th>',
			$n,
			esc_html( 'Talleres por franja: ' . $dia )
		);
		foreach ( array_keys( $franjas ) as $franja ) {
			$html .= '<th scope="col">' . esc_html( WorkshopChoice::slot_label( (string) $franja ) ) . '</th>';
		}
		$html .= '</tr></thead><tbody>';

		foreach ( $filas as $fila ) {
			$html .= '<tr><th scope="row">' . esc_html( $fila['title'] ) . '</th>';
			$i     = $n;
			foreach ( array_keys( $franjas ) as $franja ) {
				$taller = $fila['cells'][ $franja ] ?? null;
				$html  .= null === $taller ? '<td><span aria-hidden="true">—</span></td>' : sprintf(
					'<td><label class="evt-tall__celda"><input class="form-check-input" type="radio" name="%1$s" value="%2$d"%3$s> <span class="visually-hidden">%4$s, %5$s: </span><span class="evt-tall__plazas">%6$s</span>%7$s</label></td>',
					esc_attr( self::slot_name( $i ) ),
					$taller['id'],
					self::slot_state( $taller ),
					esc_html( $taller['title'] ),
					esc_html( WorkshopChoice::slot_label( (string) $franja ) ),
					esc_html( self::seats_short( $taller ) ),
					'' !== $taller['venue'] && $taller['venue'] !== $sitio ? ' <small class="evt-tall__lugar">' . esc_html( $taller['venue'] ) . '</small>' : ''
				);
				++$i;
			}
			$html .= '</tr>';
		}

		// La fila de «ninguno»: un botón de radio marcado no se desmarca solo.
		$html .= '<tr class="evt-tall__ninguno"><th scope="row">Ninguno</th>';
		foreach ( $franjas as $franja => $ids ) {
			$html .= sprintf(
				'<td><label class="evt-tall__celda"><input class="form-check-input" type="radio" name="%1$s" value="0"%2$s> <span class="visually-hidden">Ninguno, %3$s</span></label></td>',
				esc_attr( self::slot_name( $n ) ),
				self::none_chosen( $ids, $opciones ) ? ' checked' : '',
				esc_html( WorkshopChoice::slot_label( (string) $franja ) )
			);
			++$n;
		}
		return $html . '</tr></tbody></table></div>';
	}

	/**
	 * The field name of one time slot: each is its own radio group.
	 *
	 * Todas llegan al servidor en la misma lista, que es lo que ya lee
	 * {@see WorkshopChoice::ids()}; el 0 de «ninguno» no es un taller.
	 *
	 * @param int $n Number of the slot.
	 * @return string
	 */
	private static function slot_name( int $n ): string {
		return SignupForm::FIELD_WORKSHOP . '[' . $n . ']';
	}

	/**
	 * Whether none of the workshops of a slot is this person's.
	 *
	 * @param int[]                            $ids      Workshops of the slot.
	 * @param array<int, array<string, mixed>> $opciones Workshops by ID.
	 * @return bool
	 */
	private static function none_chosen( array $ids, array $opciones ): bool {
		foreach ( $ids as $id ) {
			if ( $opciones[ $id ]['mine'] ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * The attributes of one workshop's radio button: which workshop, chosen, full.
	 *
	 * `data-evt-taller` es el título plegado: con él apaga el guion las demás
	 * sesiones del taller que se acaba de elegir.
	 *
	 * @param array<string, mixed> $taller One of Registrations::choices().
	 * @return string
	 */
	private static function slot_state( array $taller ): string {
		return ' data-evt-taller="' . esc_attr( WorkshopChoice::key( (string) $taller['title'] ) ) . '"'
			. ( $taller['mine'] ? ' checked' : '' )
			. ( $taller['full'] ? ' disabled data-evt-completo' : '' );
	}

	/**
	 * The seats of one workshop in a couple of words, for a cell of the grid.
	 *
	 * @param array<string, mixed> $taller One of Registrations::choices().
	 * @return string
	 */
	private static function seats_short( array $taller ): string {
		if ( $taller['full'] ) {
			return 'Completo';
		}
		if ( $taller['mine'] ) {
			return 'Su plaza';
		}
		$aforo = (int) $taller['seats'];
		if ( $aforo <= 0 ) {
			return 'Sin límite';
		}
		$libres = max( 0, $aforo - (int) $taller['taken'] );
		return 1 === $libres ? '1 libre' : $libres . ' libres';
	}

	/**
	 * The seats counter of one workshop, as the person choosing reads it.
	 *
	 * Lo que quede **antes** de su elección: en el taller que ya es suyo, su
	 * plaza no se cuenta como libre, y se le dice que ocupa una. Sin aforo, se
	 * dice también, para que la ausencia de cifra no parezca un olvido.
	 *
	 * @param array<string, mixed> $taller One of Registrations::choices().
	 * @return string
	 */
	public static function seats( array $taller ): string {
		// Solo por franjas y en cuadrante: en la lista, el lleno no llega a salir.
		if ( ! empty( $taller['full'] ) ) {
			return '<span class="evt-cupo evt-cupo--completo badge text-bg-secondary">Completo</span>';
		}
		$aforo = (int) $taller['seats'];
		if ( $aforo <= 0 ) {
			return '<span class="evt-cupo evt-cupo--libre badge text-bg-light">Sin límite de plazas</span>';
		}
		$libres = max( 0, $aforo - (int) $taller['taken'] );
		if ( ! empty( $taller['mine'] ) ) {
			$texto = sprintf( 'Usted ocupa una de las %d plazas', $aforo );
			$clase = 'evt-cupo--suya text-bg-success';
		} elseif ( 1 === $libres ) {
			$texto = sprintf( 'Queda 1 plaza de %d', $aforo );
			$clase = 'evt-cupo--pocas text-bg-warning';
		} else {
			$texto = sprintf( 'Quedan %1$d de %2$d plazas', $libres, $aforo );
			$clase = $libres <= max( 2, (int) ceil( $aforo / 10 ) ) ? 'evt-cupo--pocas text-bg-warning' : 'text-bg-light';
		}
		return '<span class="evt-cupo badge ' . esc_attr( $clase ) . '">' . esc_html( $texto ) . '</span>';
	}

	/**
	 * What the signup form says instead of the workshops, when they are chosen apart.
	 *
	 * @param int $evento Event post ID.
	 * @return string
	 */
	private static function workshops_later( int $evento ): string {
		if ( array() === Registrations::workshop_labels( $evento ) ) {
			return '';
		}
		return '<p class="evt-ins__talleres-despues alert alert-info">Los talleres se eligen después de inscribirse: '
			. 'con el enlace que le llegará por correo, o entrando con su cuenta, mientras el plazo de talleres esté abierto.</p>';
	}

	/**
	 * The consent: the two texts and one checkbox (ADR-0020).
	 *
	 * @param int $evento Event post ID.
	 * @return string
	 */
	private static function consent( int $evento ): string {
		$privacidad = (string) get_post_meta( $evento, RegistrationMetaKeys::CONSENT_PRIVACY, true );
		$imagen     = (string) get_post_meta( $evento, RegistrationMetaKeys::CONSENT_IMAGE, true );

		$html = '<fieldset class="evt-ins__consentimiento"><legend class="h5">Protección de datos</legend>';
		foreach ( array(
			'Información sobre el tratamiento de sus datos' => $privacidad,
			'Consentimiento informado' => $imagen,
		) as $titulo => $texto ) {
			if ( '' === trim( $texto ) ) {
				continue;
			}
			$html .= '<details class="evt-consent__doc mb-2"><summary>' . esc_html( $titulo ) . '</summary>'
				// Del editor visual salen los párrafos como en una entrada: sin `<p>`.
				. wp_kses_post( wpautop( $texto ) ) . '</details>';
		}

		$html .= '<div class="evt-campo evt-campo--casilla form-check mb-3">'
			. '<input class="form-check-input" type="checkbox" id="evt-ins-consent" name="consent" value="1" required> '
			. '<label class="form-check-label" for="evt-ins-consent">'
			. 'He leído la información sobre el tratamiento de mis datos y el consentimiento informado, y los acepto '
			. '<span class="evt-campo__obl" aria-hidden="true">*</span></label>'
			. '<div class="form-text">Obligatorio para inscribirse. Se guarda la versión exacta que ha aceptado y el momento.</div></div>';

		return $html . '</fieldset>';
	}
}
