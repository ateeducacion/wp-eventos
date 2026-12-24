<?php
/**
 * Capability checks for events: who edits and publishes what, scoped by área.
 *
 * @package Evt
 */

namespace Evt\Access;

use Evt\Meta\EventMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\RegistrationPostType;
use Evt\PostType\SpeakerPostType;
use Evt\Taxonomy\EventTaxonomies;

/**
 * El único guardián del aplicativo: aquí se responde «¿quién puede qué?».
 *
 * Falla en cerrado. Quien no tiene ningún área en su perfil y tampoco
 * `evt_edit_all_areas` no edita nada: abrir cuando falta el dato es como un
 * área acaba tocando los eventos de otra.
 */
final class EventAccess {

	/**
	 * User option containing one term ID, per site; historical formats remain readable.
	 *
	 * **Por sitio** (`update_user_option()`, ADR-0054): los ámbitos son términos
	 * de una taxonomía de cada sitio, y en un multisitio la meta de usuario es
	 * de toda la red. Guardado en la red, el mismo número sería otro ámbito en
	 * otro subsitio, y cambiarlo en uno lo cambiaría en todos.
	 */
	public const USER_AREA_META = 'evt_area';

	/**
	 * Cap propia del aplicativo: ajustes y diagnóstico.
	 */
	public const CAP_MANAGE = 'evt_manage_app';

	/**
	 * Cap propia del aplicativo: saltarse el acotado por área.
	 */
	public const CAP_ALL_AREAS = 'evt_edit_all_areas';

	/**
	 * Cap propia del aplicativo: escribir el CSS a medida de un evento.
	 *
	 * La tienen `evt_organiser` —acotada a su área, como todo lo demás— y
	 * `administrator`. Dar aspecto a la jornada es parte de organizarla, y
	 * quien la organiza es quien sabe cómo tiene que verse.
	 */
	public const CAP_CUSTOM_CSS = 'evt_edit_custom_css';

	/**
	 * Cap propia del aplicativo: escribir el JavaScript a medida de un evento.
	 *
	 * Solo `administrator`, y distinta a propósito de la del CSS porque el
	 * riesgo no es el mismo: una hoja de estilos cambia cómo se ve una página;
	 * un guion ejecuta código en el navegador de cada persona que la visite.
	 * Ahí es donde está la raya, y es la única de las dos que no cruza el área.
	 */
	public const CAP_CUSTOM_JS = 'evt_edit_custom_js';

	/**
	 * Register filters.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_filter( 'map_meta_cap', array( self::class, 'map_meta_cap' ), 10, 4 );
		add_filter( 'rest_request_before_callbacks', array( self::class, 'guard_rest_routes' ), 10, 3 );
		add_filter( 'rest_pre_insert_evt_event', array( self::class, 'validate_rest_areas' ), 10, 2 );
		add_action( 'admin_init', array( self::class, 'validate_admin_areas' ) );
		add_filter( 'wp_insert_post_data', array( self::class, 'guard_parent' ), 10, 2 );
		add_action( 'save_post_' . EventPostType::POST_TYPE, array( self::class, 'stamp_area' ), 20 );
		add_action( 'save_post_' . SpeakerPostType::POST_TYPE, array( self::class, 'stamp_area' ) );
		add_action( 'save_post_' . ActivityPostType::POST_TYPE, array( self::class, 'stamp_area' ) );
	}

	/**
	 * The post types this guard scopes, each with the cap that opens its list.
	 *
	 * Van juntos porque un área gestiona su evento entero: la portada, sus
	 * páginas, sus ponentes, sus actividades y sus inscripciones. Lo que cambia
	 * de uno a otro es la capacidad primitiva, no la regla.
	 *
	 * La inscripción no lleva área propia: la hereda de su evento por
	 * `root_id()`. Sin esta entrada, `edit_evt_registrations` a secas —que
	 * tiene todo `evt_organiser`— abría por la edición rápida las inscripciones
	 * de cualquier área, y con ellas sus datos personales.
	 *
	 * @return array<string, string> Post type => primitive cap.
	 */
	public static function scoped_types(): array {
		return array(
			EventPostType::POST_TYPE        => 'edit_evt_events',
			SpeakerPostType::POST_TYPE      => 'edit_evt_speakers',
			ActivityPostType::POST_TYPE     => 'edit_evt_activities',
			RegistrationPostType::POST_TYPE => 'edit_evt_registrations',
		);
	}

	/**
	 * Whether the user administers the application itself.
	 *
	 * @param int $user_id User ID (0 = current).
	 * @return bool
	 */
	public static function is_manager( int $user_id = 0 ): bool {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		return user_can( $user_id, self::CAP_MANAGE ) || user_can( $user_id, 'manage_options' );
	}

	/**
	 * Whether the user works across every área (administración).
	 *
	 * @param int $user_id User ID (0 = current).
	 * @return bool
	 */
	public static function can_edit_all_areas( int $user_id = 0 ): bool {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		return user_can( $user_id, self::CAP_ALL_AREAS ) || self::is_manager( $user_id );
	}

	/**
	 * Áreas the user belongs to.
	 *
	 * @param int $user_id User ID (0 = current).
	 * @return int[] Term IDs of evt_area; empty when the profile has none.
	 */
	public static function user_areas( int $user_id = 0 ): array {
		$assignment = self::scope_assignment_state( $user_id );
		return 'resolved' === $assignment['state'] ? $assignment['ids'] : array();
	}

	/**
	 * The key the scope of a person is stored under on this site.
	 *
	 * La de `update_user_option()`: el prefijo de las tablas del sitio delante
	 * (`wp_evt_area`, `wp_3_evt_area`). Para buscar personas por ámbito con
	 * `get_users()`, que no sabe de opciones de usuario.
	 *
	 * @return string
	 */
	public static function user_area_key(): string {
		global $wpdb;
		return $wpdb->get_blog_prefix() . self::USER_AREA_META;
	}

	/**
	 * Store the scope of a person on this site, and drop the old network-wide copy.
	 *
	 * La copia de la red es la de antes de guardarse por sitio: se quita la
	 * primera vez que alguien guarda el perfil, y desde entonces manda la del
	 * sitio. Hasta entonces se sigue leyendo, así que desplegar esto no deja a
	 * nadie sin ámbito.
	 *
	 * @param int   $user_id User ID.
	 * @param int[] $areas   Term IDs of evt_area.
	 * @return void
	 */
	public static function set_user_areas( int $user_id, array $areas ): void {
		if ( $user_id <= 0 ) {
			return;
		}
		update_user_option( $user_id, self::USER_AREA_META, array_values( array_map( 'intval', $areas ) ) );
		delete_user_meta( $user_id, self::USER_AREA_META );
	}

	/**
	 * Classify the stored profile without changing it or granting ambiguous access.
	 *
	 * `network` dice que el ámbito sale todavía de la copia de toda la red, la
	 * de antes de guardarse por sitio: vale, pero conviene volver a guardarlo.
	 *
	 * @param int $user_id User ID (0 = current).
	 * @return array{state:string,ids:int[],invalid:string[],legacy:bool,network:bool}
	 */
	public static function scope_assignment_state( int $user_id = 0 ): array {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		if ( $user_id <= 0 ) {
			return array(
				'state'   => 'empty',
				'ids'     => array(),
				'invalid' => array(),
				'legacy'  => false,
				'network' => false,
			);
		}
		$local   = metadata_exists( 'user', $user_id, self::user_area_key() );
		$raw     = $local
			? get_user_meta( $user_id, self::user_area_key(), true )
			: get_user_meta( $user_id, self::USER_AREA_META, true );
		$network = ! $local && metadata_exists( 'user', $user_id, self::USER_AREA_META );
		$scalar  = is_scalar( $raw ) ? trim( (string) $raw ) : '';
		$legacy  = ! is_array( $raw ) && '' !== $scalar;
		$values  = is_array( $raw ) ? $raw : ( '' === $scalar ? array() : explode( ',', $scalar ) );
		$ids     = array();
		$invalid = array();
		foreach ( $values as $value ) {
			$value = is_scalar( $value ) ? trim( (string) $value ) : '';
			$id    = ctype_digit( $value ) ? absint( $value ) : 0;
			if ( $id > 0 && get_term( $id, EventTaxonomies::AREA ) instanceof \WP_Term ) {
				$ids[] = $id;
			} else {
				$invalid[] = $value;
			}
		}
		$ids   = array_values( array_unique( $ids ) );
		$state = $invalid ? 'invalid' : ( count( $ids ) > 1 ? 'ambiguous' : ( $ids ? 'resolved' : 'empty' ) );
		return compact( 'state', 'ids', 'invalid', 'legacy', 'network' );
	}

	/**
	 * Human explanation shared by lists and object-level denial messages.
	 *
	 * @param int $user_id User ID.
	 * @return string Explanation.
	 */
	public static function scope_assignment_message( int $user_id ): string {
		$state = self::scope_assignment_state( $user_id )['state'];
		if ( 'ambiguous' === $state ) {
			return 'Su perfil conserva varios ámbitos y necesita que administración elija uno.';
		}
		if ( 'invalid' === $state ) {
			return 'Su perfil contiene un ámbito inválido y necesita que administración lo revise.';
		}
		return 'No tiene ningún ámbito asignado en su perfil. El ámbito lo pone quien administra el aplicativo.';
	}

	/**
	 * Read-only inventory of editorial accounts for deployment preparation.
	 *
	 * @return array<int, array{user_id:int,login:string,state:string,ids:int[],invalid:string[],legacy:bool}>
	 */
	public static function scope_diagnostics(): array {
		$rows = array();
		foreach ( get_users() as $user ) {
			if ( ! ( $user instanceof \WP_User ) || self::can_edit_all_areas( $user->ID ) ) {
				continue;
			}
			if ( ! user_can( $user, 'edit_evt_events' ) && ! array_intersect( array( 'editor', 'evt_organiser' ), $user->roles ) ) {
				continue;
			}
			$rows[] = array_merge(
				array(
					'user_id' => $user->ID,
					'login'   => $user->user_login,
				),
				self::scope_assignment_state( $user->ID )
			);
		}
		return $rows;
	}

	/**
	 * Assigned scope terms and all their descendants. An invalid tree grants nothing.
	 *
	 * @param int $user_id User ID (0 = current).
	 * @return int[] Effective term IDs.
	 */
	public static function scope_areas( int $user_id = 0 ): array {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		static $cache = array();
		$assigned     = self::user_areas( $user_id );
		$key          = $user_id . ':' . implode( ',', $assigned ) . ':' . wp_cache_get_last_changed( 'terms' );
		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}
		$areas = array();
		foreach ( $assigned as $id ) {
			$children = get_term_children( $id, EventTaxonomies::AREA );
			if ( is_wp_error( $children ) ) {
				return array();
			}
			$areas = array_merge( $areas, array( $id ), $children );
		}
		$cache[ $key ] = self::clean_ids( $areas );
		return $cache[ $key ];
	}

	/**
	 * Keep the core REST routes of the application for those who edit its content.
	 *
	 * Lo público lo enseña la web; la REST está porque la necesita el editor de
	 * bloques, y WordPress da a cualquiera todo lo que esté publicado (ADR-0065).
	 * WordPress empareja las rutas sin distinguir mayúsculas, y aquí también.
	 * Cada tipo pide su capacidad; las taxonomías, la de los eventos. Y lo que
	 * cuelga de un evento sin publicar, que sí está publicado, solo se da a quien
	 * puede abrir ese evento: es la misma regla que ya siguen las listas.
	 *
	 * @param mixed                $response Response so far, or a prior error.
	 * @param array<string, mixed> $handler  Route handler.
	 * @param \WP_REST_Request     $request  REST request.
	 * @return mixed
	 */
	public static function guard_rest_routes( $response, $handler, $request ) {
		unset( $handler );
		if ( is_wp_error( $response ) || ! preg_match( '#^/wp/v2/(evt_[^/]+)#i', $request->get_route(), $ruta ) ) {
			return $response;
		}
		$tipo  = strtolower( $ruta[1] );
		$tipos = self::scoped_types();
		$id    = isset( $tipos[ $tipo ] ) ? absint( $request->get_url_params()['id'] ?? 0 ) : 0;
		$abre  = current_user_can( $tipos[ $tipo ] ?? 'edit_evt_events' ) || self::is_manager();
		if ( $abre && ( 0 === $id || array() !== EventPostType::hide_unpublished_sections( array( get_post( $id ) ) ) ) ) {
			return $response;
		}
		return new \WP_Error( 'evt_rest_forbidden', 'Entre con una cuenta que gestione eventos.', array( 'status' => rest_authorization_required_code() ) );
	}

	/**
	 * Resolve REST creation and explicit assignment before saving the post.
	 *
	 * @param mixed            $prepared Prepared post or prior error.
	 * @param \WP_REST_Request $request REST request.
	 * @return mixed
	 */
	public static function validate_rest_areas( $prepared, $request ) {
		if ( is_wp_error( $prepared ) ) {
			return $prepared;
		}
		$post_id = absint( $request->get_url_params()['id'] ?? 0 );
		if ( ! $request->has_param( EventTaxonomies::AREA ) ) {
			if ( $post_id > 0 || self::can_edit_all_areas() ) {
				return $prepared;
			}
			$assigned = self::user_areas();
			if ( array() === $assigned ) {
				return new \WP_Error( 'evt_area_forbidden', self::scope_assignment_message( get_current_user_id() ), array( 'status' => 403 ) );
			}
			$requested = $assigned;
		} else {
			$requested = (array) $request->get_param( EventTaxonomies::AREA );
		}
		$final = self::resolve_area_assignment( $post_id, $requested );
		if ( is_wp_error( $final ) ) {
			return $final;
		}
		if ( 0 === $post_id && ! self::can_edit_all_areas() && in_array( $request->get_param( 'status' ), array( 'publish', 'future', 'private' ), true ) ) {
			return new \WP_Error( 'evt_scope_draft_first', 'Cree el evento como borrador antes de publicarlo, para que tenga ámbito desde el principio.', array( 'status' => 400 ) );
		}
		$request->set_param( EventTaxonomies::AREA, $final );
		return $prepared;
	}

	/**
	 * Resolve selected terms while preserving organisers outside the editor's scope.
	 *
	 * @param int               $post_id   Existing post ID, or zero for a new post.
	 * @param array<int, mixed> $requested Terms explicitly selected by this actor.
	 * @param int               $user_id   User ID (0 = current).
	 * @return int[]|\WP_Error Final term IDs or a denial.
	 */
	public static function resolve_area_assignment( int $post_id, array $requested, int $user_id = 0 ) {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();
		$ids     = array();
		foreach ( $requested as $value ) {
			if ( ! is_scalar( $value ) ) {
				return new \WP_Error( 'evt_area_invalid', 'El ámbito solicitado no existe.', array( 'status' => 400 ) );
			}
			$value = trim( (string) $value );
			$id    = ctype_digit( $value ) ? absint( $value ) : 0;
			if ( $id <= 0 || ! ( get_term( $id, EventTaxonomies::AREA ) instanceof \WP_Term ) ) {
				return new \WP_Error( 'evt_area_invalid', 'El ámbito solicitado no existe.', array( 'status' => 400 ) );
			}
			$ids[] = $id;
		}
		$ids = array_values( array_unique( $ids ) );
		if ( self::can_edit_all_areas( $user_id ) ) {
			return $ids;
		}
		$allowed = self::scope_areas( $user_id );
		if ( array() === $allowed ) {
			return new \WP_Error( 'evt_area_forbidden', self::scope_assignment_message( $user_id ), array( 'status' => 403 ) );
		}
		if ( array_diff( $ids, $allowed ) ) {
			return new \WP_Error( 'evt_area_forbidden', 'No puede asignar un ámbito de otra rama.', array( 'status' => 403 ) );
		}
		$foreign = $post_id > 0 ? array_diff( self::post_areas( $post_id ), $allowed ) : array();
		$final   = array_values( array_unique( array_merge( $ids, $foreign ) ) );
		if ( array() === $final ) {
			return new \WP_Error( 'evt_area_required', 'El contenido debe conservar al menos un ámbito organizador.', array( 'status' => 400 ) );
		}
		return $final;
	}

	/**
	 * Check a requested set of scope terms before any assignment path writes it.
	 *
	 * @param array<int, mixed> $requested Requested term IDs.
	 * @param int               $user_id User ID (0 = current).
	 * @return bool
	 */
	public static function may_assign_areas( array $requested, int $user_id = 0 ): bool {
		if ( self::can_edit_all_areas( $user_id ) ) {
			return true;
		}
		$allowed = self::scope_areas( $user_id );
		if ( array() === $requested || array() === $allowed ) {
			return false;
		}
		foreach ( $requested as $term_id ) {
			$id = absint( $term_id );
			if ( ! in_array( $id, $allowed, true ) || ! ( get_term( $id, EventTaxonomies::AREA ) instanceof \WP_Term ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Validate only the interactive wp-admin post form, before WordPress writes.
	 *
	 * Programmatic wp_insert_post calls do not pass through this request guard.
	 */
	public static function validate_admin_areas(): void {
		global $pagenow;
		// Core verifies the post nonce before writing; this guard does not persist data.
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$action = isset( $_POST['action'] ) ? (string) $_POST['action'] : '';
		if ( ! ( 'post.php' === $pagenow && 'editpost' === $action ) && ! ( 'admin-ajax.php' === $pagenow && 'inline-save' === $action ) && ! ( 'edit.php' === $pagenow && in_array( $action, array( 'edit', 'bulk_edit' ), true ) ) ) {
			return;
		}
		$request = wp_unslash( $_POST );
		if ( EventPostType::POST_TYPE !== ( $request['post_type'] ?? '' ) || ( ! isset( $request['tax_input'][ EventTaxonomies::AREA ] ) && empty( $request['evt_area_present'] ) ) ) {
			return;
		}
		$requested = $request['tax_input'][ EventTaxonomies::AREA ] ?? array();
		$requested = is_array( $requested ) ? $requested : explode( ',', (string) $requested );
		$final     = self::resolve_area_assignment( absint( $request['post_ID'] ?? 0 ), $requested );
		if ( is_wp_error( $final ) ) {
			wp_die( esc_html( $final->get_error_message() ), 'Ámbito no permitido', array( 'response' => absint( $final->get_error_data()['status'] ?? 403 ) ) );
		}
		$_POST['tax_input'][ EventTaxonomies::AREA ] = $final;
		// phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	/**
	 * Keep a scoped post from being hung under an event the user may not edit.
	 *
	 * `map_meta_cap` mira el padre que el contenido **tiene**, no el que se le
	 * pide: sin esto, un área movía su página —por la REST, la edición rápida o
	 * `post.php`— debajo del evento de otra, y la publicaba allí. Va en
	 * `wp_insert_post_data` porque es la única costura por la que pasan todos
	 * esos caminos. El padre pedido se descarta y se queda el que había: el
	 * filtro no puede devolver un error.
	 *
	 * Una inscripción no cambia de evento nunca; la crea el aplicativo al
	 * inscribirse alguien, también de otra área, y por eso el alta no se mira.
	 *
	 * @param array<string, mixed> $data    Sanitized post fields about to be written.
	 * @param array<string, mixed> $postarr Raw post array, with the ID on updates.
	 * @return array<string, mixed>
	 */
	public static function guard_parent( array $data, array $postarr ): array {
		$tipo    = (string) ( $data['post_type'] ?? '' );
		$user_id = get_current_user_id();
		// Sin nadie delante —cron, WP-CLI, la inscripción pública— no hay área que acotar.
		if ( $user_id <= 0 || ! isset( self::scoped_types()[ $tipo ] ) ) {
			return $data;
		}
		$post_id = absint( $postarr['ID'] ?? 0 );
		$antes   = $post_id > 0 ? (int) get_post_field( 'post_parent', $post_id ) : 0;
		$pedido  = (int) ( $data['post_parent'] ?? 0 );
		if ( $pedido === $antes ) {
			return $data;
		}
		if ( RegistrationPostType::POST_TYPE === $tipo ) {
			if ( $post_id > 0 ) {
				$data['post_parent'] = $antes;
			}
			return $data;
		}
		if ( $pedido > 0 && ! self::can_edit( $user_id, $pedido ) ) {
			$data['post_parent'] = $antes;
		}
		// Soltar una sección de su evento la convierte en un evento raíz sin
		// ámbito —el ámbito es del evento, no de la sección—, que nadie del
		// área puede abrir después. Solo quien administra todas las áreas.
		if ( 0 === $pedido && $antes > 0 && ! self::can_edit_all_areas( $user_id ) ) {
			$data['post_parent'] = $antes;
		}
		return $data;
	}

	/**
	 * Return an error before an interactive post request can alter its terms.
	 *
	 * @param array<string, mixed> $request Unslashed admin request.
	 * @return \WP_Error|null
	 */
	public static function admin_area_error( array $request ) {
		if ( EventPostType::POST_TYPE !== ( $request['post_type'] ?? '' ) || ( ! isset( $request['tax_input'][ EventTaxonomies::AREA ] ) && empty( $request['evt_area_present'] ) ) ) {
			return null;
		}
		$requested = $request['tax_input'][ EventTaxonomies::AREA ] ?? array();
		$requested = is_array( $requested ) ? $requested : explode( ',', (string) $requested );
		$result    = self::resolve_area_assignment( absint( $request['post_ID'] ?? 0 ), $requested );
		return is_wp_error( $result ) ? $result : null;
	}

	/**
	 * Áreas a post belongs to.
	 *
	 * Las páginas satélite no llevan área propia: la del evento manda, que es
	 * lo que evita que una hija se quede huérfana de permisos al moverla. Un
	 * ponente y una actividad sí llevan la suya, y pueden llevar varias: son
	 * reutilizables entre ediciones, así que compartir un ponente con otra área
	 * es añadirle ese término, no duplicar la ficha. `root_id()` devuelve el
	 * propio post cuando no cuelga de nadie, que es siempre su caso.
	 *
	 * @param int $post_id Post ID.
	 * @return int[] Term IDs of evt_area.
	 */
	public static function post_areas( int $post_id ): array {
		$terms = get_the_terms( self::root_id( $post_id ), EventTaxonomies::AREA );
		if ( ! is_array( $terms ) ) {
			return array();
		}
		return self::clean_ids( wp_list_pluck( $terms, 'term_id' ) );
	}

	/**
	 * The event a page belongs to (itself when it is the event).
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	public static function root_id( int $post_id ): int {
		$guard = 0;
		while ( $post_id > 0 && $guard < 10 ) {
			$parent = (int) get_post_field( 'post_parent', $post_id );
			if ( $parent <= 0 ) {
				break;
			}
			$post_id = $parent;
			++$guard;
		}
		return $post_id;
	}

	/**
	 * Whether this event is closed for good: the «histórico» mark.
	 *
	 * Se mira siempre en la raíz, así que el cierre alcanza a las páginas
	 * satélite del evento sin que cada pantalla tenga que acordarse: quien
	 * pregunte por una sección recibe la respuesta de su evento. Lo mismo
	 * valdría para un ponente o una actividad colgados de un evento, si algún
	 * día los cuelgan: hoy no lo están, se acotan por área y `root_id()`
	 * devuelve el propio post.
	 *
	 * @param int $post_id Post ID; the event, or anything under it.
	 * @return bool
	 */
	public static function is_archived( int $post_id ): bool {
		if ( $post_id <= 0 ) {
			return false;
		}
		return (bool) get_post_meta( self::root_id( $post_id ), EventMetaKeys::ARCHIVED, true );
	}

	/**
	 * Whether the user may MARK this event as «histórico».
	 *
	 * Lo marca el área que lo organiza, que es quien sabe cuándo está
	 * terminado; no hace falta administrar el aplicativo para cerrar lo tuyo.
	 *
	 * La puerta es {@see can_open()} y no {@see can_edit()} a propósito, y no
	 * es un descuido: `can_edit()` lleva el cierre encima, así que preguntar
	 * por él aquí se mordería la cola —marcar exigiría poder editar, y lo
	 * primero que hace la marca es quitar esa posibilidad—. Lo que hay que
	 * comprobar es la regla del área, que es lo que `can_open()` responde.
	 *
	 * Que la marca ya esté puesta no lo comprueba esta función: eso es el
	 * estado, no el permiso, y quien decide qué botón se pinta y qué POST se
	 * acepta es la pantalla. Volver a marcar lo marcado no cambia nada.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Event ID.
	 * @return bool
	 */
	public static function can_archive( int $user_id, int $post_id ): bool {
		return self::can_open( $user_id, $post_id );
	}

	/**
	 * Whether the user may UNMARK an event as «histórico».
	 *
	 * Solo administración, y la asimetría con {@see can_archive()} es
	 * deliberada: cerrar lo tuyo es tuyo, reabrirlo necesita a otra persona.
	 * Si el área pudiera desmarcarlo sola, el cierre sería una preferencia y
	 * no un cierre.
	 *
	 * @param int $user_id User ID (0 = current).
	 * @return bool
	 */
	public static function can_unarchive( int $user_id = 0 ): bool {
		return self::is_manager( $user_id );
	}

	/**
	 * Whether the user may write the «histórico» mark as it stands today.
	 *
	 * La suma de las dos reglas de arriba, y la que contesta a la pregunta que
	 * de verdad se hace desde fuera de la pantalla —el `auth_callback` de la
	 * meta—, donde no se sabe qué valor se va a escribir: mientras el evento
	 * está abierto, la marca la toca su área; en cuanto está cerrado, solo la
	 * toca administración. Así el área no se desmarca el evento por la puerta
	 * de al lado con un `update_post_meta()`.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Event ID.
	 * @return bool
	 */
	public static function can_toggle_archived( int $user_id, int $post_id ): bool {
		return self::is_archived( $post_id )
			? self::can_unarchive( $user_id )
			: self::can_archive( $user_id, $post_id );
	}

	/**
	 * Whether the user may open this event, even if only to read it.
	 *
	 * Es la regla del área, sin el cierre por encima: un evento marcado como
	 * histórico se sigue consultando y exportando desde su taller, y por eso
	 * el listado y el taller preguntan por aquí y no por {@see can_edit()}.
	 * Esconderlo sería peor: quien lo busque tiene que encontrarlo y entender
	 * por qué no puede tocarlo.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function can_open( int $user_id, int $post_id ): bool {
		if ( $user_id <= 0 || $post_id <= 0 ) {
			return false;
		}
		$cap = self::scoped_cap( $post_id );
		if ( '' === $cap ) {
			return false;
		}
		if ( self::can_edit_all_areas( $user_id ) ) {
			return true;
		}
		if ( ! user_can( $user_id, $cap ) ) {
			return false;
		}

		$mine = self::scope_areas( $user_id );
		if ( array() === $mine ) {
			return false;
		}

		$theirs = self::post_areas( $post_id );
		if ( array() === $theirs ) {
			// El auto-borrador todavía sin ámbito solo lo abre quien lo creó.
			// `stamp_area()` asigna el ámbito al guardar; fuera de esa ventana
			// el contenido huérfano no concede acceso a una persona acotada.
			return 'auto-draft' === get_post_status( self::root_id( $post_id ) )
				&& (int) get_post_field( 'post_author', self::root_id( $post_id ) ) === $user_id;
		}

		return array() !== array_intersect( $mine, $theirs );
	}

	/**
	 * Whether the user may edit this event, page, speaker or activity.
	 *
	 * La misma regla para los tres tipos, que es lo que hace que un área
	 * gestione su evento entero: comparte alguna área con el contenido, o no
	 * lo toca. Y por encima de esa regla, el cierre: con el evento marcado
	 * como histórico no lo edita el área que lo organizó —tampoco sus
	 * secciones—, y sí administración, porque alguien tiene que
	 * poder corregir una errata o desmarcarlo.
	 *
	 * El calendario no cierra nada: la ADR-0012 decidió que el área manda en
	 * su evento sin límite de fechas, y que lo que lo cierra es un botón, el
	 * de histórico (ADR-0017), que pone una persona y no se abre con el tiempo.
	 *
	 * Este es el único sitio donde se junta todo: `map_meta_cap()` manda aquí
	 * `edit_post`, `delete_post` y `publish_post`, así que el cierre alcanza
	 * también al escritorio, a la edición rápida y a la REST.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function can_edit( int $user_id, int $post_id ): bool {
		if ( ! self::can_open( $user_id, $post_id ) ) {
			return false;
		}
		return ! self::is_archived( $post_id ) || self::is_manager( $user_id );
	}

	/**
	 * The primitive cap that scopes this post, '' when it is not ours.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private static function scoped_cap( int $post_id ): string {
		$tipos = self::scoped_types();
		$tipo  = (string) get_post_type( $post_id );
		return isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ] : '';
	}

	/**
	 * Give a new event, speaker or activity the creator's direct scope.
	 *
	 * Solo escribe cuando todavía no hay términos, así que no deshace un
	 * contenido compartido. Usa el perfil del autor, no el de quien guarda,
	 * también en migraciones y WP-CLI.
	 *
	 * @param int $post_id Post being saved.
	 * @return void
	 */
	public static function stamp_area( int $post_id ): void {
		if ( array() !== self::post_areas( $post_id ) ) {
			return;
		}
		$areas = self::user_areas( (int) get_post_field( 'post_author', $post_id ) );
		if ( array() === $areas ) {
			return;
		}
		wp_set_object_terms( $post_id, $areas, EventTaxonomies::AREA );
	}

	/**
	 * Whether the user may publish events, and this one in particular.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Post ID (0 = just the capability).
	 * @return bool
	 */
	public static function can_publish( int $user_id, int $post_id = 0 ): bool {
		if ( $user_id <= 0 || ! user_can( $user_id, 'publish_evt_events' ) ) {
			return false;
		}
		if ( $post_id <= 0 ) {
			return true;
		}
		return self::can_edit( $user_id, $post_id );
	}

	/**
	 * Whether the user may write the custom CSS of this event or page.
	 *
	 * Las dos condiciones, siempre: la capacidad propia y poder editar ese
	 * evento. Tener la capacidad no abre los eventos de otra área.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function can_edit_custom_css( int $user_id, int $post_id ): bool {
		return self::can_edit_code( $user_id, $post_id, self::CAP_CUSTOM_CSS );
	}

	/**
	 * Whether the user may write the custom JavaScript of this event or page.
	 *
	 * Lo mismo que el CSS y una condición más: en multisitio hace falta
	 * `unfiltered_html`. WordPress se la quita a propósito a quien administra
	 * un subsitio y se la reserva a la superadministración; esa decisión es de
	 * la plataforma y aquí se respeta en vez de rodearla.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function can_edit_custom_js( int $user_id, int $post_id ): bool {
		if ( ! self::can_edit_code( $user_id, $post_id, self::CAP_CUSTOM_JS ) ) {
			return false;
		}

		$suelto = ! is_multisite() || user_can( $user_id, 'unfiltered_html' );

		/**
		 * Filter the multisite rule for the custom JavaScript field.
		 *
		 * La válvula explícita para el caso legítimo en que haga falta abrirlo
		 * en una red: un `add_filter` que se ve en el repositorio y se audita,
		 * y no una concesión global y silenciosa de `unfiltered_html` como la
		 * del sistema anterior.
		 *
		 * Solo puede relajar la regla de multisitio. La capacidad
		 * `evt_edit_custom_js` y el acotado por área se comprueban antes y este
		 * filtro no los toca: quien no puede editar el evento sigue sin poder.
		 *
		 * @param bool $suelto  Whether the multisite rule is satisfied.
		 * @param int  $user_id User ID.
		 * @param int  $post_id Post ID.
		 */
		return (bool) apply_filters( 'evt_allow_custom_js', $suelto, $user_id, $post_id );
	}

	/**
	 * Shared rule of the two code fields: the capability and the event.
	 *
	 * @param int    $user_id User ID.
	 * @param int    $post_id Post ID.
	 * @param string $cap     Capability to require.
	 * @return bool
	 */
	private static function can_edit_code( int $user_id, int $post_id, string $cap ): bool {
		if ( $user_id <= 0 || ! user_can( $user_id, $cap ) ) {
			return false;
		}
		return self::can_edit( $user_id, $post_id );
	}

	/**
	 * Why the user cannot touch this event, in words.
	 *
	 * Vive aquí y no en cada pantalla para que todas lo cuenten igual.
	 *
	 * @param int $user_id User ID.
	 * @param int $post_id Post ID.
	 * @return string Empty when there is nothing to explain.
	 */
	public static function why_not_editable( int $user_id, int $post_id ): string {
		if ( self::can_edit( $user_id, $post_id ) ) {
			return '';
		}
		// El cierre va primero porque es la regla de arriba: si el área podría
		// editarlo y no puede, es por esto y no por el área ni por el perfil.
		if ( self::can_open( $user_id, $post_id ) ) {
			return 'Este evento está marcado como histórico: se puede consultar y exportar, pero ya no se edita. Para volver a abrirlo, pídalo a quien administre el aplicativo.';
		}
		$cap = self::scoped_cap( $post_id );
		if ( '' === $cap || ! user_can( $user_id, $cap ) ) {
			return 'Su perfil no organiza eventos. Si debería hacerlo, pídalo a quien administre el aplicativo.';
		}
		if ( array() === self::user_areas( $user_id ) ) {
			return self::scope_assignment_message( $user_id );
		}
		$nombres = array(
			EventPostType::POST_TYPE    => 'Este evento',
			SpeakerPostType::POST_TYPE  => 'Este ponente',
			ActivityPostType::POST_TYPE => 'Esta actividad',
		);
		$que     = $nombres[ (string) get_post_type( $post_id ) ] ?? 'Esto';
		return $que . ' es de otro ámbito. Solo lo edita el ámbito que lo organiza o quien administra el aplicativo.';
	}

	/**
	 * Turn the área policy into a denial for the core meta caps.
	 *
	 * Esta es la capa que de verdad protege: el acotado del listado solo
	 * esconde, y deja abiertos el enlace directo, la edición rápida y la REST.
	 *
	 * `read_post` va aquí junto a la escritura porque el acotado por área no es
	 * solo de escritura: un evento en privado o en borrador es de su área hasta
	 * que se publica, y sin esta rama WordPress lo resolvía con la capacidad
	 * suelta `read_private_evt_events` —que tiene todo `evt_organiser`— y lo
	 * entregaba entero a cualquier otra área por la REST.
	 *
	 * @param string[] $caps    Primitive caps.
	 * @param string   $cap     Meta cap.
	 * @param int      $user_id User ID.
	 * @param array    $args    Cap args (post ID in the first position).
	 * @return string[]
	 */
	public static function map_meta_cap( array $caps, string $cap, int $user_id, array $args ): array {
		if ( 'assign_term' === $cap ) {
			$term = isset( $args[0] ) ? get_term( (int) $args[0] ) : null;
			if ( $term instanceof \WP_Term && EventTaxonomies::AREA === $term->taxonomy && ! self::may_assign_areas( array( (int) $term->term_id ), $user_id ) ) {
				return array( 'do_not_allow' );
			}
			return $caps;
		}
		if ( ! in_array( $cap, array( 'edit_post', 'delete_post', 'publish_post', 'read_post' ), true ) ) {
			return $caps;
		}
		$post_id = isset( $args[0] ) ? (int) $args[0] : 0;
		if ( $post_id <= 0 || ! isset( self::scoped_types()[ (string) get_post_type( $post_id ) ] ) ) {
			return $caps;
		}
		if ( 'read_post' === $cap ) {
			return self::map_read_post( $caps, $user_id, $post_id );
		}
		if ( ! self::can_edit( $user_id, $post_id ) ) {
			return array( 'do_not_allow' );
		}
		return $caps;
	}

	/**
	 * Scope reading a not-yet-public event, speaker or activity to its área.
	 *
	 * La puerta es {@see can_open()} y no {@see can_edit()}: un evento marcado
	 * como histórico se sigue consultando y exportando desde su taller, así que
	 * el cierre no puede quitar la lectura a su propia área.
	 *
	 * Los estados públicos se dejan como están: ahí `read_post` es la lectura de
	 * una página publicada, que la ve cualquiera —incluido quien no ha entrado—
	 * y no hay área que acotar. La rama solo entra cuando el estado no es
	 * público, que es donde WordPress aceptaba `read_private_evt_events` a secas.
	 *
	 * @param string[] $caps    Primitive caps as core mapped them.
	 * @param int      $user_id User ID.
	 * @param int      $post_id Post ID.
	 * @return string[]
	 */
	private static function map_read_post( array $caps, int $user_id, int $post_id ): array {
		$status = get_post_status_object( (string) get_post_status( $post_id ) );
		if ( null !== $status && $status->public ) {
			return $caps;
		}
		return self::can_open( $user_id, $post_id ) ? $caps : array( 'do_not_allow' );
	}

	/**
	 * Keep positive integers only, without repeats.
	 *
	 * @param array<int, mixed> $values Raw values.
	 * @return int[]
	 */
	private static function clean_ids( array $values ): array {
		$out = array();
		foreach ( $values as $value ) {
			$id = (int) $value;
			if ( $id > 0 ) {
				$out[] = $id;
			}
		}
		return array_values( array_unique( $out ) );
	}
}
