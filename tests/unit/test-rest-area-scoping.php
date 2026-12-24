<?php
/**
 * El acotado por área, visto desde la REST.
 *
 * Los tipos del aplicativo salen por `wp/v2/…` porque el editor de bloques los
 * necesita, así que la REST es una puerta más a la que le vale el guardián y no
 * un caso aparte. Lo que se comprueba aquí es que solo entra quien gestiona
 * eventos (ADR-0065), que lo que todavía no es público solo lo lee su área, y
 * que eso no se lleva por delante ni la web ni lo que ya funcionaba.
 *
 * @package Evt
 */

use Evt\Access\EventAccess;
use Evt\Meta\EventMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\SpeakerPostType;
use Evt\Taxonomy\EventTaxonomies;

/**
 * REST route authorisation for the área-scoped post types.
 */
class Test_Evt_Rest_Area_Scoping extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Área that owns the fixtures.
	 *
	 * @var int
	 */
	private $area_owner = 0;

	/**
	 * A different área.
	 *
	 * @var int
	 */
	private $area_other = 0;

	/**
	 * Organiser of the owning área.
	 *
	 * @var int
	 */
	private $owner = 0;

	/**
	 * Organiser of the other área: the one that must not get in.
	 *
	 * @var int
	 */
	private $outsider = 0;

	/**
	 * Register the app and rebuild the REST routes for this test.
	 */
	public function set_up() {
		parent::set_up();
		$this->app();

		// Los tipos se vuelven a registrar en cada test, así que el servidor
		// REST de antes tiene las rutas del mundo anterior.
		global $wp_rest_server;
		$wp_rest_server = null;
		rest_get_server();

		$this->area_owner = $this->area( 'Área que organiza' );
		$this->area_other = $this->area( 'Área de al lado' );
		$this->owner      = $this->organiser( array( $this->area_owner ) );
		$this->outsider   = $this->organiser( array( $this->area_other ) );
	}

	/**
	 * Dispatch a REST request as whoever is logged in.
	 *
	 * @param string               $method HTTP method.
	 * @param string               $route  Route.
	 * @param array<string, mixed> $params Query or body params.
	 * @return WP_REST_Response
	 */
	private function rest( string $method, string $route, array $params = array() ): WP_REST_Response {
		$request = new WP_REST_Request( $method, $route );
		foreach ( $params as $key => $value ) {
			$request->set_param( $key, $value );
		}
		return rest_get_server()->dispatch( $request );
	}

	/**
	 * A private event of the owning área.
	 *
	 * @param array<string, mixed> $args Post field overrides.
	 * @return int
	 */
	private function private_event( array $args = array() ): int {
		return $this->event(
			$this->owner,
			array( $this->area_owner ),
			array(),
			array_merge(
				array(
					'post_status' => 'private',
					'post_title'  => 'Jornada sin anunciar',
				),
				$args
			)
		);
	}

	/** REST creation defaults to the editor's direct scope and rejects unresolved profiles. */
	public function test_rest_creation_without_scope_is_fail_closed() {
		$editor = (int) self::factory()->user->create( array( 'role' => 'editor' ) );
		$admin  = $this->administrator();
		$this->acting_as( $admin );
		$before = count(
			get_posts(
				array(
					'post_type'   => EventPostType::POST_TYPE,
					'post_status' => 'any',
					'numberposts' => -1,
				)
			)
		);
		foreach ( array( array(), array( $this->area_owner, $this->area_other ), array( 99999999 ) ) as $raw ) {
			update_user_meta( $editor, EventAccess::USER_AREA_META, $raw );
			$this->acting_as( $editor );
			foreach ( array( 'draft', 'publish' ) as $status ) {
				$this->acting_as( $editor );
				$response = $this->rest(
					'POST',
					'/wp/v2/evt_event',
					array(
						'title'  => 'Sin ámbito',
						'status' => $status,
					)
				);
				$this->assertSame( 403, $response->get_status() );
				$this->acting_as( $admin );
				$this->assertSame(
					$before,
					count(
						get_posts(
							array(
								'post_type'   => EventPostType::POST_TYPE,
								'post_status' => 'any',
								'numberposts' => -1,
							)
						)
					)
				);
			}
		}
		update_user_meta( $editor, EventAccess::USER_AREA_META, array( $this->area_owner ) );
		$this->acting_as( $editor );
		$response = $this->rest(
			'POST',
			'/wp/v2/evt_event',
			array(
				'title'  => 'Con ámbito',
				'status' => 'draft',
			)
		);
		$this->assertSame( 201, $response->get_status() );
		$this->assertSame( array( $this->area_owner ), wp_get_post_terms( $response->get_data()['id'], EventTaxonomies::AREA, array( 'fields' => 'ids' ) ) );
		$response = $this->rest(
			'POST',
			'/wp/v2/evt_event',
			array(
				'title'  => 'Directo a publicación',
				'status' => 'publish',
			)
		);
		$this->assertSame( 400, $response->get_status() );
		$this->acting_as( $this->administrator() );
		$response = $this->rest(
			'POST',
			'/wp/v2/evt_event',
			array(
				'title'  => 'Reparación',
				'status' => 'publish',
			)
		);
		$this->assertSame( 201, $response->get_status() );
		$this->assertSame( array(), wp_get_post_terms( $response->get_data()['id'], EventTaxonomies::AREA, array( 'fields' => 'ids' ) ) );
	}

	/** Publication hooks must never observe a scoped editor's event as orphaned. */
	public function test_rest_publish_transition_has_scope() {
		$editor = (int) self::factory()->user->create( array( 'role' => 'editor' ) );
		update_user_meta( $editor, EventAccess::USER_AREA_META, array( $this->area_owner ) );
		$seen  = array();
		$watch = static function ( $new_status, $old_status, $post ) use ( &$seen ) {
			if ( EventPostType::POST_TYPE === $post->post_type && 'publish' === $new_status ) {
				$seen[] = wp_get_post_terms( $post->ID, EventTaxonomies::AREA, array( 'fields' => 'ids' ) );
			}
		};
		add_action( 'transition_post_status', $watch, 10, 3 );
		$this->acting_as( $editor );
		$direct = $this->rest(
			'POST',
			'/wp/v2/evt_event',
			array(
				'title'    => 'Publicación',
				'status'   => 'publish',
				'evt_area' => array( $this->area_owner ),
			)
		);
		$this->assertSame( 400, $direct->get_status() );
		$this->assertSame( array(), $seen );
		$draft = $this->rest(
			'POST',
			'/wp/v2/evt_event',
			array(
				'title'    => 'Publicación',
				'status'   => 'draft',
				'evt_area' => array( $this->area_owner ),
			)
		);
		$this->assertSame( 201, $draft->get_status() );
		$response = $this->rest( 'POST', '/wp/v2/evt_event/' . $draft->get_data()['id'], array( 'status' => 'publish' ) );
		remove_action( 'transition_post_status', $watch, 10 );
		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( array( array( $this->area_owner ) ), $seen );
	}

	/**
	 * A scoped editor cannot move an event to a foreign branch via REST.
	 */
	public function test_rest_rejects_foreign_scope_without_changing_terms() {
		$event = $this->event( $this->owner, array( $this->area_owner ) );
		$this->acting_as( $this->owner );
		$response = $this->rest( 'POST', '/wp/v2/evt_event/' . $event, array( 'evt_area' => array( $this->area_other ) ) );
		$this->assertSame( 403, $response->get_status() );
		$this->assertSame( array( $this->area_owner ), wp_get_post_terms( $event, 'evt_area', array( 'fields' => 'ids' ) ) );
	}

	/** Saving one branch of a shared event must not remove the other branch. */
	public function test_rest_preserves_foreign_scope_on_shared_event() {
		$event = $this->event( $this->owner, array( $this->area_owner, $this->area_other ) );
		$this->acting_as( $this->owner );
		$response = $this->rest( 'POST', '/wp/v2/evt_event/' . $event, array( 'evt_area' => array( $this->area_owner ) ) );
		$this->assertSame( 200, $response->get_status() );
		$this->assertEqualsCanonicalizing( array( $this->area_owner, $this->area_other ), wp_get_post_terms( $event, 'evt_area', array( 'fields' => 'ids' ) ) );
	}

	/** REST may remove an editor's own organiser only when another remains. */
	public function test_rest_can_withdraw_own_scope_from_shared_event() {
		$shared = $this->event( $this->owner, array( $this->area_owner, $this->area_other ) );
		$this->acting_as( $this->owner );
		$response = $this->rest( 'POST', '/wp/v2/evt_event/' . $shared, array( 'evt_area' => array() ) );
		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( array( $this->area_other ), wp_get_post_terms( $shared, 'evt_area', array( 'fields' => 'ids' ) ) );
		$own      = $this->event( $this->owner, array( $this->area_owner ) );
		$response = $this->rest( 'POST', '/wp/v2/evt_event/' . $own, array( 'evt_area' => array() ) );
		$this->assertSame( 400, $response->get_status() );
		$this->assertSame( array( $this->area_owner ), wp_get_post_terms( $own, 'evt_area', array( 'fields' => 'ids' ) ) );
	}

	/** Admin form rejects a foreign term before saving; programmatic writes are not given a false empty-content error. */
	public function test_classic_post_rejects_foreign_scope_without_changing_terms() {
		$event = $this->event( $this->owner, array( $this->area_owner ) );
		$this->acting_as( $this->owner );
		$result = EventAccess::admin_area_error(
			array(
				'post_type' => 'evt_event',
				'tax_input' => array( 'evt_area' => array( $this->area_other ) ),
			)
		);
		$this->assertWPError( $result );
		$this->assertSame( array( $this->area_owner ), wp_get_post_terms( $event, 'evt_area', array( 'fields' => 'ids' ) ) );
		$this->assertFalse( has_filter( 'wp_insert_post_empty_content', array( EventAccess::class, 'validate_classic_areas' ) ) );
		$updated = wp_update_post(
			array(
				'ID'        => $event,
				'tax_input' => array( 'evt_area' => array( $this->area_owner ) ),
			),
			true
		);
		$this->assertSame( $event, $updated );
	}

	/** Interactive admin saves preserve another organiser and reject foreign assignments before core writes. */
	public function test_admin_request_guard_covers_classic_quick_and_bulk_paths() {
		$event = $this->event( $this->owner, array( $this->area_owner, $this->area_other ) );
		$this->acting_as( $this->owner );
		global $pagenow;
		$previous_page = $pagenow;
		// This test deliberately builds and inspects a forged admin POST.
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotValidated, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$previous_post = $_POST;
		try {
			foreach ( array(
				'post.php'       => 'editpost',
				'admin-ajax.php' => 'inline-save',
				'edit.php'       => 'bulk_edit',
			) as $page => $action ) {
				$pagenow = $page;
				$_POST   = array(
					'action'    => $action,
					'post_type' => EventPostType::POST_TYPE,
					'post_ID'   => $event,
					'tax_input' => array( EventTaxonomies::AREA => array( $this->area_owner ) ),
				);
				EventAccess::validate_admin_areas();
				$this->assertEqualsCanonicalizing( array( $this->area_owner, $this->area_other ), $_POST['tax_input'][ EventTaxonomies::AREA ] );
				$_POST['tax_input'][ EventTaxonomies::AREA ] = array( $this->area_other );
				try {
					EventAccess::validate_admin_areas();
					$this->fail( 'The foreign term must be rejected before the post is saved.' );
				} catch ( WPDieException $exception ) {
					$this->assertStringContainsString( 'No puede asignar un ámbito de otra rama', $exception->getMessage() );
				}
				$this->assertEqualsCanonicalizing( array( $this->area_owner, $this->area_other ), wp_get_post_terms( $event, EventTaxonomies::AREA, array( 'fields' => 'ids' ) ) );
			}
		} finally {
			$pagenow = $previous_page;
			$_POST   = $previous_post;
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotValidated, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	/**
	 * A post of one of the two satellite types, in the owning área.
	 *
	 * @param string $post_type Speaker or activity.
	 * @param string $status    Post status.
	 * @param string $title     Post title.
	 * @return int
	 */
	private function scoped_post( string $post_type, string $status, string $title ): int {
		$id = (int) self::factory()->post->create(
			array(
				'post_type'   => $post_type,
				'post_status' => $status,
				'post_title'  => $title,
				'post_author' => $this->owner,
			)
		);
		wp_set_object_terms( $id, array( $this->area_owner ), EventTaxonomies::AREA );
		return $id;
	}

	/**
	 * The titles a collection response actually returned.
	 *
	 * @param WP_REST_Response $response Response.
	 * @return string[]
	 */
	private function titles( WP_REST_Response $response ): array {
		$out = array();
		foreach ( (array) $response->get_data() as $item ) {
			$out[] = (string) ( $item['title']['rendered'] ?? '' );
		}
		return $out;
	}

	/**
	 * Un área no lee por la REST el evento en privado de otra.
	 */
	public function test_outsider_cannot_read_a_private_event_item() {
		$event = $this->private_event();
		$this->acting_as( $this->outsider );

		$response = $this->rest( 'GET', '/wp/v2/evt_event/' . $event );

		$this->assertSame( 403, $response->get_status(), 'un área no lee lo privado de otra' );
		$this->assertStringNotContainsString( 'Jornada sin anunciar', wp_json_encode( $response->get_data() ) );
	}

	/**
	 * Y tampoco se lo encuentra pidiendo la colección en privado.
	 */
	public function test_outsider_cannot_see_a_private_event_in_the_collection() {
		$this->private_event();
		$this->acting_as( $this->outsider );

		$response = $this->rest( 'GET', '/wp/v2/evt_event', array( 'status' => 'private' ) );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( array(), $this->titles( $response ), 'la colección no devuelve lo de otra área' );
	}

	/**
	 * La misma regla para lo que cuelga del evento: ponentes y actividades.
	 */
	public function test_outsider_cannot_read_a_private_speaker_or_activity() {
		$casos = array(
			SpeakerPostType::POST_TYPE  => 'evt_speaker',
			ActivityPostType::POST_TYPE => 'evt_activity',
		);

		foreach ( $casos as $post_type => $base ) {
			$id = $this->scoped_post( $post_type, 'private', 'Ficha reservada' );
			$this->acting_as( $this->outsider );

			$response = $this->rest( 'GET', '/wp/v2/' . $base . '/' . $id );

			$this->assertSame( 403, $response->get_status(), $base );
			$this->assertStringNotContainsString( 'Ficha reservada', wp_json_encode( $response->get_data() ), $base );
		}
	}

	/**
	 * WordPress empareja la ruta sin distinguir mayúsculas, así que la variante
	 * en mayúsculas llega al mismo controlador y tiene que encontrarse el mismo
	 * «no».
	 */
	public function test_the_uppercase_route_variant_is_denied_the_same_way() {
		$event = $this->private_event();
		$this->acting_as( $this->outsider );

		$response = $this->rest( 'GET', '/WP/V2/evt_event/' . $event );

		$this->assertSame( 403, $response->get_status() );
		$this->assertStringNotContainsString( 'Jornada sin anunciar', wp_json_encode( $response->get_data() ) );
	}

	/**
	 * Sin entrar no se lee nada que no esté publicado.
	 */
	public function test_anonymous_cannot_read_a_private_event() {
		$event = $this->private_event();
		$this->acting_as( 0 );

		$response = $this->rest( 'GET', '/wp/v2/evt_event/' . $event );

		$this->assertSame( 401, $response->get_status() );
	}

	/**
	 * Su área sí lo lee, que es de lo que va el acotado.
	 */
	public function test_the_owning_area_still_reads_its_private_event() {
		$event = $this->private_event();
		$this->acting_as( $this->owner );

		$item       = $this->rest( 'GET', '/wp/v2/evt_event/' . $event );
		$collection = $this->rest( 'GET', '/wp/v2/evt_event', array( 'status' => 'private' ) );

		$this->assertSame( 200, $item->get_status() );
		$this->assertSame( 'Jornada sin anunciar', $item->get_data()['title']['rendered'] );
		$this->assertSame( array( 'Jornada sin anunciar' ), $this->titles( $collection ) );
	}

	/**
	 * El cierre por histórico quita la edición, no la consulta: por eso la
	 * puerta de la lectura es `can_open()` y no `can_edit()`.
	 */
	public function test_the_owning_area_still_reads_its_archived_private_event() {
		$event = $this->private_event();
		update_post_meta( $event, EventMetaKeys::ARCHIVED, true );
		$this->acting_as( $this->owner );

		$response = $this->rest( 'GET', '/wp/v2/evt_event/' . $event );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'Jornada sin anunciar', $response->get_data()['title']['rendered'] );
	}

	/**
	 * Administración se salta el acotado, como en todo lo demás.
	 */
	public function test_administration_reads_the_private_event_of_any_area() {
		$event = $this->private_event();
		$this->acting_as( $this->administrator() );

		$response = $this->rest( 'GET', '/wp/v2/evt_event/' . $event );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'Jornada sin anunciar', $response->get_data()['title']['rendered'] );
	}

	/**
	 * Lo público lo enseña la web, no la REST: sin sesión no sale nada, tampoco
	 * lo publicado. Un ponente está siempre publicado, aunque su evento siga en
	 * borrador, y por aquí se leía antes de tiempo (ADR-0065).
	 */
	public function test_published_content_needs_a_session_and_the_capability() {
		$borrador = $this->event( $this->owner, array( $this->area_owner ), array(), array( 'post_status' => 'draft' ) );
		$fichas   = array(
			'evt_event'    => $this->scoped_post( EventPostType::POST_TYPE, 'publish', 'Ficha anunciada' ),
			'evt_speaker'  => $this->scoped_post( SpeakerPostType::POST_TYPE, 'publish', 'Ficha anunciada' ),
			'evt_activity' => $this->scoped_post( ActivityPostType::POST_TYPE, 'publish', 'Ficha anunciada' ),
		);
		wp_update_post(
			array(
				'ID'          => $fichas['evt_speaker'],
				'post_parent' => $borrador,
			)
		);
		$curioso = (int) self::factory()->user->create( array( 'role' => 'subscriber' ) );

		foreach ( $fichas as $base => $id ) {
			foreach ( array( '/wp/v2/' . $base, '/wp/v2/' . $base . '/' . $id, '/WP/V2/' . strtoupper( $base ) . '/' . $id ) as $ruta ) {
				foreach ( array(
					0        => 401,
					$curioso => 403,
				) as $quien => $estado ) {
					$this->acting_as( $quien );
					$response = $this->rest( 'GET', $ruta );
					$this->assertSame( $estado, $response->get_status(), $ruta );
					$this->assertStringNotContainsString( 'Ficha anunciada', wp_json_encode( $response->get_data() ), $ruta );
				}
			}

			// El editor de bloques de quien gestiona eventos sigue leyéndolo.
			$this->acting_as( $this->owner );
			$response = $this->rest( 'GET', '/wp/v2/' . $base . '/' . $id );
			$this->assertSame( 200, $response->get_status(), $base );
			$this->assertSame( 'Ficha anunciada', $response->get_data()['title']['rendered'], $base );
			$this->assertContains( 'Ficha anunciada', $this->titles( $this->rest( 'GET', '/wp/v2/' . $base ) ), $base );
		}
	}

	/**
	 * Las secciones, los ponentes y las actividades de un evento en borrador
	 * están publicados: pedidos por su número, solo los lee quien abre el evento.
	 */
	public function test_the_pieces_of_a_draft_event_are_only_for_its_area() {
		$borrador = $this->event( $this->owner, array( $this->area_owner ), array(), array( 'post_status' => 'draft' ) );
		foreach ( array( EventPostType::POST_TYPE, SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE ) as $tipo ) {
			$id = $this->scoped_post( $tipo, 'publish', 'Sin anunciar' );
			wp_update_post(
				array(
					'ID'          => $id,
					'post_parent' => $borrador,
				)
			);

			$this->acting_as( $this->outsider );
			$response = $this->rest( 'GET', '/wp/v2/' . $tipo . '/' . $id );
			$this->assertSame( 403, $response->get_status(), $tipo );
			$this->assertStringNotContainsString( 'Sin anunciar', wp_json_encode( $response->get_data() ), $tipo );

			$this->acting_as( $this->owner );
			$this->assertSame( 200, $this->rest( 'GET', '/wp/v2/' . $tipo . '/' . $id )->get_status(), $tipo );
		}
	}

	/**
	 * Cada tipo pide su capacidad, no la de los eventos: un perfil hecho a mano
	 * con solo los ponentes trabaja con ellos, y quien lleva el aplicativo, con
	 * las taxonomías.
	 */
	public function test_each_type_asks_for_its_own_capability() {
		$ponente = $this->scoped_post( SpeakerPostType::POST_TYPE, 'publish', 'Ficha anunciada' );
		$perfil  = (int) self::factory()->user->create( array( 'role' => 'subscriber' ) );
		get_userdata( $perfil )->add_cap( 'edit_evt_speakers' );
		$this->acting_as( $perfil );
		$this->assertSame( 200, $this->rest( 'GET', '/wp/v2/evt_speaker/' . $ponente )->get_status() );
		$this->assertSame( 403, $this->rest( 'GET', '/wp/v2/evt_event' )->get_status() );

		$gestion = (int) self::factory()->user->create( array( 'role' => 'subscriber' ) );
		get_userdata( $gestion )->add_cap( EventAccess::CAP_MANAGE );
		$this->acting_as( $gestion );
		$this->assertSame( 200, $this->rest( 'GET', '/wp/v2/' . EventTaxonomies::AREA )->get_status() );
	}

	/**
	 * Lo que cierra las rutas es el enganche de `register()`: sin él, WordPress
	 * vuelve a darlas a cualquiera.
	 */
	public function test_registering_the_guard_is_what_closes_the_routes() {
		$this->acting_as( 0 );
		remove_filter( 'rest_request_before_callbacks', array( EventAccess::class, 'guard_rest_routes' ) );
		$this->assertSame( 200, $this->rest( 'GET', '/wp/v2/evt_event' )->get_status() );

		EventAccess::register();
		$this->assertSame( 401, $this->rest( 'GET', '/wp/v2/evt_event' )->get_status() );
	}

	/**
	 * Las áreas, las tipologías y los cursos van con lo que clasifican.
	 */
	public function test_the_taxonomies_need_a_session_and_the_capability() {
		foreach ( array( EventTaxonomies::AREA, EventTaxonomies::TYPE, EventTaxonomies::COURSE ) as $taxonomia ) {
			$this->acting_as( 0 );
			$this->assertSame( 401, $this->rest( 'GET', '/wp/v2/' . $taxonomia )->get_status(), $taxonomia );
			$this->acting_as( $this->owner );
			$this->assertSame( 200, $this->rest( 'GET', '/wp/v2/' . $taxonomia )->get_status(), $taxonomia );
		}
	}

	/**
	 * Cerrar la REST no cierra la web: la página del evento se ve sin entrar, y
	 * el resto de la REST del sitio sigue como estaba.
	 */
	public function test_the_public_page_and_the_rest_of_the_site_stay_open() {
		$event = $this->scoped_post( EventPostType::POST_TYPE, 'publish', 'Jornada anunciada' );
		$this->acting_as( 0 );

		$this->go_to( get_permalink( $event ) );
		$this->assertTrue( is_singular( EventPostType::POST_TYPE ) );
		$this->assertSame( $event, get_queried_object_id() );
		$this->assertSame( 200, $this->rest( 'GET', '/wp/v2/posts' )->get_status() );
	}

	/**
	 * La escritura sigue donde estaba: ni se abre ni se cierra.
	 */
	public function test_writing_permissions_are_unchanged() {
		$event = $this->event(
			$this->owner,
			array( $this->area_owner ),
			array(),
			array( 'post_title' => 'Jornada anunciada' )
		);

		$this->acting_as( $this->outsider );
		$ajena = $this->rest( 'POST', '/wp/v2/evt_event/' . $event, array( 'title' => 'Secuestrada' ) );
		$this->assertSame( 403, $ajena->get_status(), 'otra área no escribe' );

		$borrada = $this->rest( 'DELETE', '/wp/v2/evt_event/' . $event, array( 'force' => true ) );
		$this->assertSame( 403, $borrada->get_status(), 'otra área no borra' );

		$this->acting_as( $this->owner );
		$propia = $this->rest( 'POST', '/wp/v2/evt_event/' . $event, array( 'title' => 'Jornada corregida' ) );
		$this->assertSame( 200, $propia->get_status(), 'su área sigue escribiendo' );
		$this->assertSame( 'Jornada corregida', get_post_field( 'post_title', $event ) );
	}

	/**
	 * Lo publicado se lee desde cualquier área, que es lo que hace que la
	 * página de un evento sea pública. El núcleo ni llega a preguntar por
	 * `read_post` cuando el estado es público, así que la rama solo se ve
	 * desde aquí.
	 */
	public function test_the_guard_leaves_public_statuses_alone() {
		$event = $this->event(
			$this->owner,
			array( $this->area_owner ),
			array(),
			array( 'post_title' => 'Jornada anunciada' )
		);

		$this->assertTrue( user_can( $this->outsider, 'read_post', $event ) );
		$this->assertTrue( user_can( $this->owner, 'read_post', $event ) );
	}

	/**
	 * La regla vive en el guardián y no en la REST, así que se comprueba
	 * también donde de verdad está.
	 */
	public function test_the_guard_denies_read_post_across_areas() {
		$event = $this->private_event();

		$this->assertFalse( user_can( $this->outsider, 'read_post', $event ) );
		$this->assertTrue( user_can( $this->owner, 'read_post', $event ) );
		$this->assertTrue(
			user_can( $this->outsider, 'read_private_evt_events' ),
			'la capacidad suelta la sigue teniendo: lo que la acota es el guardián'
		);
	}
}
