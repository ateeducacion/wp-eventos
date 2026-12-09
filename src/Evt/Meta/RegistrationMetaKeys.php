<?php
/**
 * Meta keys of a registration, and of the signup settings of its event.
 *
 * @package Evt
 */

namespace Evt\Meta;

/**
 * Las claves de una inscripción y las de la inscripción de un evento.
 *
 * Dos grupos que no hay que confundir:
 *
 * - `REG_*` cuelgan de la **inscripción** (`evt_registration`): son los datos
 *   de una persona. Su `auth_callback` devuelve `false` siempre: no hay
 *   ninguna vía por la que se escriban desde fuera del aplicativo (ADR-0032).
 * - `SIGNUP_*` cuelgan del **evento**: son los ajustes de su inscripción —el
 *   plazo, las preguntas, los textos del consentimiento— y los edita quien
 *   organiza.
 *
 * El núcleo de la inscripción son los siete campos que fijó la ADR-0031, y
 * está aquí entero y en un solo sitio para que se vea que no crece solo.
 */
final class RegistrationMetaKeys {

	// ─── El núcleo de la inscripción (ADR-0031) ────────────────────────────

	public const REG_TAX_ID      = 'evt_reg_tax_id';
	public const REG_NAME        = 'evt_reg_name';
	public const REG_SURNAME     = 'evt_reg_surname';
	public const REG_EMAIL       = 'evt_reg_email';
	public const REG_PHONE       = 'evt_reg_phone';
	public const REG_CENTRE      = 'evt_reg_centre';
	public const REG_CENTRE_CODE = 'evt_reg_centre_code';

	/**
	 * User meta with the official code of the person's centre.
	 *
	 * No la escribe el aplicativo: la rellena, al iniciar sesión, lo que el
	 * sitio tenga para eso. El aplicativo solo la lee para completar la
	 * inscripción ({@see \Evt\PublicFront\Registrations::from_profile()}).
	 */
	public const USER_CENTRE_CODE = 'codigo';

	/**
	 * Which version of the consent texts this person accepted, and when.
	 *
	 * Las dos juntas son la constancia que pide la ADR-0020: una casilla sin
	 * saber qué texto se aceptó y cuándo no vale si alguien lo reclama.
	 */
	public const REG_CONSENT_VERSION = 'evt_reg_consent_version';
	public const REG_CONSENT_AT      = 'evt_reg_consent_at';

	/**
	 * The activity IDs of the chosen workshops, comma-separated; '' for none.
	 *
	 * Identificadores y no títulos: el título se retoca y la elección seguiría
	 * apuntando al taller que es (ADR-0033). Una lista desde la ADR-0050; lo
	 * guardado antes, un solo número, se sigue leyendo igual
	 * ({@see \Evt\Domain\WorkshopChoice::ids()}).
	 */
	public const REG_WORKSHOP = 'evt_reg_workshop';

	/**
	 * The account that signed up, 0 when nobody had a session (ADR-0051).
	 *
	 * Es lo que deja volver a la propia inscripción con la sesión iniciada, sin
	 * el enlace del correo, y lo que la reconoce al marcar la asistencia.
	 */
	public const REG_USER = 'evt_reg_user';

	/**
	 * Who in the organisation made this registration, 0 when the person did (ADR-0052).
	 *
	 * Con esto, el consentimiento de esa inscripción se lee como lo que es: lo
	 * declaró quien organiza en nombre de la persona, no lo marcó ella.
	 */
	public const REG_BY = 'evt_reg_by';

	/**
	 * Attendance marks, as JSON keyed by checkpoint ID (ADR-0053).
	 *
	 * Cada marca dice cuándo y cómo: `{"at":"Y-m-d H:i:s","by":"qr"|"manual"}`.
	 */
	public const REG_ATTENDANCE = 'evt_reg_attendance';

	/**
	 * Answers to the questions of the event, as JSON keyed by question ID.
	 *
	 * Por identificador y nunca por rótulo: reescribir el rótulo de una
	 * pregunta no puede desconectar lo que ya contestó nadie (ADR-0032).
	 */
	public const REG_ANSWERS = 'evt_reg_answers';

	/**
	 * The private documents of this registration, as JSON keyed by question ID.
	 *
	 * **Ni una ruta absoluta, ni una URL, ni un identificador de adjunto**: un
	 * descriptor con lo que hace falta para enseñarlo y para encontrarlo
	 * (ADR-0036). Va aparte de {@see REG_ANSWERS} a propósito: ahí viven las
	 * respuestas a las preguntas de lista cerrada, y un almacén de ficheros
	 * metido dentro las convertiría en otra cosa.
	 */
	public const REG_FILES = 'evt_reg_files';

	/**
	 * The one-time token that lets this person back into their registration.
	 *
	 * No es una sesión: abre esta inscripción y nada más del sitio (ADR-0033).
	 */
	public const REG_TOKEN = 'evt_reg_token';

	// ─── Los ajustes de inscripción, en el evento ──────────────────────────

	/**
	 * Whether the signup form is open at all.
	 */
	public const SIGNUP_OPEN = 'evt_signup_open';

	/**
	 * The signup window. Optional: without dates, the switch decides.
	 */
	public const SIGNUP_START = 'evt_signup_start';
	public const SIGNUP_END   = 'evt_signup_end';

	/**
	 * Whether people who have not logged in may sign up too.
	 *
	 * Apagado por defecto: sin sesión no hay a quién pedirle cuentas, y por eso
	 * quien se inscribe así tampoco adjunta documentos.
	 */
	public const SIGNUP_PUBLIC = 'evt_signup_public';

	/**
	 * The questions of this event, as JSON.
	 */
	public const SIGNUP_QUESTIONS = 'evt_signup_questions';

	/**
	 * The window in which workshops can be chosen, and its own switch.
	 *
	 * Tiene plazo propio porque se abre cuando quien organiza ha cerrado el
	 * programa, que casi nunca es cuando se abre la inscripción (ADR-0033).
	 */
	public const WORKSHOP_OPEN  = 'evt_workshop_open';
	public const WORKSHOP_START = 'evt_workshop_start';
	public const WORKSHOP_END   = 'evt_workshop_end';

	/**
	 * How many workshops one person may choose; 0 or nothing means one (ADR-0050).
	 */
	public const WORKSHOP_MAX = 'evt_workshop_max';

	/**
	 * Extra instructions shown above the workshop choice, in the organiser's words.
	 */
	public const WORKSHOP_HELP = 'evt_workshop_help';

	/**
	 * Where workshops are chosen: in the signup form, or apart, after signing up.
	 *
	 * «En el formulario» es lo de siempre y el valor por defecto. «Aparte»
	 * deja el formulario sin talleres: se eligen después con el enlace del
	 * correo o con la cuenta, cuando la organización abre el plazo (ADR-0056).
	 */
	public const WORKSHOP_WHERE = 'evt_workshop_where';

	/**
	 * Values of WORKSHOP_WHERE.
	 */
	public const WHERE_SIGNUP = 'inscripcion';
	public const WHERE_APART  = 'aparte';

	/**
	 * Where workshops are chosen, as people read it.
	 *
	 * @return array<string, string>
	 */
	public static function workshop_places(): array {
		return array(
			self::WHERE_SIGNUP => 'En el formulario de inscripción',
			self::WHERE_APART  => 'Aparte, después de inscribirse',
		);
	}

	/**
	 * How the workshops are shown to whoever chooses (ADR-0060).
	 *
	 * «Lista» es lo de siempre y el valor por defecto: todos seguidos. Las otras
	 * dos los ordenan por día y franja horaria, que es como los piensa quien
	 * asiste: una lista por franja, o un cuadrante con una fila por taller.
	 */
	public const WORKSHOP_VIEW = 'evt_workshop_view';

	/**
	 * Values of WORKSHOP_VIEW.
	 */
	public const VIEW_LIST  = 'lista';
	public const VIEW_SLOTS = 'franjas';
	public const VIEW_GRID  = 'cuadrante';

	/**
	 * How the workshops are shown, as people read it.
	 *
	 * @return array<string, string>
	 */
	public static function workshop_views(): array {
		return array(
			self::VIEW_LIST  => 'En una lista, todos seguidos',
			self::VIEW_SLOTS => 'Por franjas: una lista de talleres en cada franja horaria',
			self::VIEW_GRID  => 'En cuadrante: una fila por taller y una columna por franja',
		);
	}

	/**
	 * Whether each person comes one day only: every workshop on the same day (ADR-0060).
	 */
	public const WORKSHOP_ONE_DAY = 'evt_workshop_one_day';

	/**
	 * Whether a signup may go without a workshop (ADR-0062).
	 *
	 * Al revés de como se pregunta, a propósito: sin el ajuste, elegir taller
	 * es **obligatorio**, que es lo que casi todos los eventos quieren.
	 */
	public const WORKSHOP_OPTIONAL = 'evt_workshop_optional';

	/**
	 * The kinds of centre that may sign up, as the catalogue names them (ADR-0061).
	 *
	 * Separados por comas —«CEIP,CEO»—; vacío, cualquier centro. Los tipos
	 * no son una lista cerrada de aquí: son los que traiga el catálogo.
	 */
	public const SIGNUP_CENTRE_TYPES = 'evt_signup_centre_types';

	/**
	 * The attendance checkpoints of the event, as JSON (ADR-0053).
	 *
	 * Una lista de `{"id","label","token","open"}`: «Entrada», «Mediodía»,
	 * «Salida»… El testigo va en el enlace del QR y solo marca si el punto está
	 * abierto.
	 */
	public const ATTENDANCE_POINTS = 'evt_attendance_points';

	/**
	 * The two consent texts and the version they are on.
	 *
	 * La versión sube cuando se cambia cualquiera de los dos textos, y **no**
	 * reescribe lo que ya aceptó nadie (ADR-0020).
	 */
	public const CONSENT_PRIVACY = 'evt_consent_privacy';
	public const CONSENT_IMAGE   = 'evt_consent_image';
	public const CONSENT_VERSION = 'evt_consent_version';

	/**
	 * Every meta key that hangs off a registration.
	 *
	 * @return string[]
	 */
	public static function registration_keys(): array {
		return array(
			self::REG_TAX_ID,
			self::REG_NAME,
			self::REG_SURNAME,
			self::REG_EMAIL,
			self::REG_PHONE,
			self::REG_CENTRE,
			self::REG_CENTRE_CODE,
			self::REG_CONSENT_VERSION,
			self::REG_CONSENT_AT,
			self::REG_WORKSHOP,
			self::REG_ANSWERS,
			self::REG_FILES,
			self::REG_TOKEN,
			self::REG_USER,
			self::REG_BY,
			self::REG_ATTENDANCE,
		);
	}

	/**
	 * Every meta key of the signup settings of an event.
	 *
	 * @return string[]
	 */
	public static function signup_keys(): array {
		return array(
			self::SIGNUP_OPEN,
			self::SIGNUP_START,
			self::SIGNUP_END,
			self::SIGNUP_PUBLIC,
			self::SIGNUP_QUESTIONS,
			self::WORKSHOP_OPEN,
			self::WORKSHOP_START,
			self::WORKSHOP_END,
			self::WORKSHOP_MAX,
			self::WORKSHOP_HELP,
			self::WORKSHOP_WHERE,
			self::WORKSHOP_VIEW,
			self::WORKSHOP_ONE_DAY,
			self::WORKSHOP_OPTIONAL,
			self::SIGNUP_CENTRE_TYPES,
			self::ATTENDANCE_POINTS,
			self::CONSENT_PRIVACY,
			self::CONSENT_IMAGE,
			self::CONSENT_VERSION,
		);
	}

	/**
	 * The five field types a question may have, with their label.
	 *
	 * Lista cerrada y corta a propósito. Eran las cuatro de la ADR-0031 y son
	 * cinco desde la ADR-0036, que añadió `file` porque pedir un documento
	 * —una autorización, un justificante— era lo único que obligaba a mandar a
	 * la gente fuera del formulario. La raya sigue donde estaba: un `file`
	 * tiene rótulo, tipo y si es obligatorio, **y nada más**. Ni tamaño, ni
	 * tipos, ni varios ficheros por pregunta: eso es del aplicativo entero y
	 * vive en {@see \Evt\PublicFront\RegistrationFiles}.
	 *
	 * @return array<string, string>
	 */
	public static function question_types(): array {
		return array(
			'check' => 'Casilla',
			'one'   => 'Una opción',
			'many'  => 'Varias opciones',
			'text'  => 'Texto corto',
			'file'  => 'Archivo',
		);
	}

	/**
	 * Whether a question type carries a list of options.
	 *
	 * @param string $type Question type.
	 * @return bool
	 */
	public static function has_options( string $type ): bool {
		return 'one' === $type || 'many' === $type;
	}
}
