<?php
/**
 * Tests for the event list: área scoping, filters, counts and paging.
 *
 * @package Evt
 */

use Evt\Meta\EventMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\EventList;
use Evt\PublicFront\Shell;
use Evt\Taxonomy\EventTaxonomies;

/**
 * La pantalla «Eventos», que es donde se empieza el día.
 *
 * Lo que más importa es lo que NO sale: ni una fila que esta persona no pueda
 * editar. El acotado por área falla en cerrado, y quien no tiene área no ve
 * nada aunque tenga el rol.
 */
class Test_Event_List extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Con las páginas del aplicativo ya creadas.
	 */
	public function set_up() {
		parent::set_up();
		$this->pages();
	}

	/**
	 * Los títulos de las filas del modelo, en el orden en que se pintan.
	 *
	 * @param array<string, mixed> $m What model() returned.
	 * @return string[]
	 */
	private function titulos( array $m ): array {
		return array_map( 'strval', array_column( (array) $m['rows'], 'title' ) );
	}

	/**
	 * Los identificadores de las filas del modelo.
	 *
	 * @param array<string, mixed> $m What model() returned.
	 * @return int[]
	 */
	private function ids( array $m ): array {
		return array_map( 'intval', array_column( (array) $m['rows'], 'id' ) );
	}

	/**
	 * Una fecha a tantos días de hoy.
	 *
	 * @param int $dias Offset in days.
	 * @return string Y-m-d.
	 */
	private function dia( int $dias ): string {
		return gmdate( 'Y-m-d', time() + ( $dias * DAY_IN_SECONDS ) );
	}

	// ─── quién ve qué ──────────────────────────────────────────────────────

	/**
	 * Sin sesión no hay listado: hay un aviso.
	 */
	public function test_without_a_session_there_is_no_list() {
		$this->acting_as( 0 );

		$m = EventList::model();

		$this->assertFalse( $m['can_use'] );
		$this->assertSame( array(), $m['rows'] );
		$this->assertStringContainsString( 'Debe iniciar sesión', $m['reason'] );
	}

	/**
	 * Quien no tiene área no ve nada, aunque haya eventos y tenga el rol.
	 */
	public function test_without_an_area_nothing_is_listed() {
		$area = $this->area( 'Formación del Profesorado' );
		$this->event( $this->administrator(), array( $area ) );

		$this->acting_as( $this->organiser() );
		$m = EventList::model();

		$this->assertFalse( $m['can_use'] );
		$this->assertSame( array(), $m['rows'] );
		$this->assertSame( 0, $m['total'] );
		$this->assertStringContainsString( 'ningún ámbito asignado', $m['reason'] );

		// Y sin el rol, el motivo es otro: no se arregla en el mismo sitio.
		$this->acting_as( (int) self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertStringContainsString( 'todavía no organiza eventos', EventList::model()['reason'] );
	}

	/**
	 * El listado se acota por área: lo de otro ámbito no se enumera.
	 */
	public function test_the_list_is_scoped_by_area() {
		$mia   = $this->area( 'Formación del Profesorado' );
		$otra  = $this->area( 'Innovación' );
		$ajena = $this->organiser( array( $otra ) );

		$mio  = $this->event( $ajena, array( $mia ), array(), array( 'post_title' => 'Jornadas de mi área' ) );
		$suyo = $this->event( $ajena, array( $otra ), array(), array( 'post_title' => 'Jornadas ajenas' ) );

		$this->acting_as( $this->organiser( array( $mia ) ) );
		$m = EventList::model();

		$this->assertTrue( $m['can_use'] );
		$this->assertTrue( $m['scoped'] );
		$this->assertSame( array( $mio ), $this->ids( $m ) );
		$this->assertNotContains( $suyo, $this->ids( $m ) );
		$this->assertStringContainsString( 'Solo los eventos de su ámbito', $m['subtitle'] );

		// La administración ve las dos.
		$this->acting_as( $this->administrator() );
		$m = EventList::model();
		$this->assertFalse( $m['scoped'] );
		$this->assertEqualSets( array( $mio, $suyo ), $this->ids( $m ) );
		$this->assertStringContainsString( 'Todos los eventos', $m['subtitle'] );
	}

	/**
	 * El desplegable de ámbitos: cada uno una vez, en árbol, y los que tocan.
	 *
	 * Administración ve todos los del sitio, tengan eventos o no; el resto,
	 * solo aquellos en los que tiene eventos. Un evento con dos ámbitos no
	 * crea un tercero. Elegir un ámbito trae también lo de los que cuelgan de él.
	 */
	public function test_the_area_dropdown_is_a_tree_of_single_areas() {
		$madre = $this->area( 'Centros de formación' );
		$hija  = (int) self::factory()->term->create(
			array(
				'taxonomy' => EventTaxonomies::AREA,
				'name'     => 'Centro de la costa',
				'parent'   => $madre,
			)
		);
		$otra  = $this->area( 'Área de idiomas' );
		$vacia = $this->area( 'Sin eventos' );
		$admin = $this->administrator();

		$abajo = $this->event( $admin, array( $hija ), array(), array( 'post_title' => 'En la hija' ) );
		$dos   = $this->event( $admin, array( $hija, $otra ), array(), array( 'post_title' => 'En dos ámbitos' ) );

		$this->acting_as( $admin );
		$m = EventList::model();
		$this->assertSame(
			array(
				$otra  => 'Área de idiomas',
				$madre => 'Centros de formación',
				$hija  => '— Centro de la costa',
				$vacia => 'Sin eventos',
			),
			array_intersect_key( $m['options']['area'], array_flip( array( $otra, $madre, $hija, $vacia ) ) ),
			'orden alfabético sin tildes, las hijas bajo su madre'
		);
		$this->assertSame( count( $m['options']['area'] ), count( array_unique( $m['options']['area'] ) ), 'ninguno repetido ni combinado' );

		$_GET[ EventList::VAR_AREA ] = (string) $madre;
		$this->assertEqualSets( array( $abajo, $dos ), $this->ids( EventList::model() ), 'la madre trae lo de sus hijas' );
		$_GET[ EventList::VAR_AREA ] = '';

		// Quien organiza la madre ve la madre y la hija en las que tiene
		// eventos, y no el otro ámbito del evento compartido.
		$this->event( $admin, array( $madre ), array(), array( 'post_title' => 'En la madre' ) );
		$this->acting_as( $this->organiser( array( $madre ) ) );
		$this->assertSame(
			array(
				$madre => 'Centros de formación',
				$hija  => '— Centro de la costa',
			),
			EventList::model()['options']['area']
		);
	}

	/**
	 * La tarjeta enseña la destacada cuando el cartel es un PDF.
	 */
	public function test_a_pdf_poster_falls_back_to_the_featured_image() {
		$evento = $this->event( $this->administrator(), array( $this->area() ), array( EventMetaKeys::HEADER_BG => '#f5f5f5' ) );
		$pdf    = self::factory()->attachment->create(
			array(
				'post_mime_type' => 'application/pdf',
				'post_parent'    => $evento,
			)
		);
		$imagen = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg', $evento );
		update_post_meta( $evento, EventMetaKeys::POSTER_ID, $pdf );

		$this->assertSame( $pdf, \Evt\PublicFront\Timeline::poster_id( $evento ), 'sin destacada, el PDF, por si tiene vista previa' );
		$this->assertSame( array( '#f5f5f5', '#000000' ), \Evt\PublicFront\Timeline::colours( $evento ), 'sobre un fondo claro, tinta oscura' );

		set_post_thumbnail( $evento, $imagen );
		$this->assertSame( $imagen, \Evt\PublicFront\Timeline::poster_id( $evento ) );

		update_post_meta( $evento, EventMetaKeys::POSTER_ID, $imagen );
		$this->assertSame( $imagen, \Evt\PublicFront\Timeline::poster_id( $evento ), 'un cartel que es imagen manda' );
	}

	/**
	 * Un evento recién creado todavía no tiene área, y quien lo creó lo sigue viendo.
	 */
	public function test_a_brand_new_event_stays_in_sight_of_whoever_created_it() {
		$mia    = $this->area( 'Formación del Profesorado' );
		$yo     = $this->organiser( array( $mia ) );
		$recien = $this->event( $yo );

		$this->acting_as( $yo );
		$this->assertSame( array( $recien ), $this->ids( EventList::model() ) );

		// Pero no la organización de otro ámbito.
		$this->acting_as( $this->organiser( array( $this->area( 'Innovación' ) ) ) );
		$this->assertSame( array(), $this->ids( EventList::model() ) );
	}

	/**
	 * Las páginas satélite no son filas: son el recuento de secciones de su evento.
	 */
	public function test_the_satellite_pages_are_counted_not_listed() {
		$area   = $this->area( 'Innovación' );
		$evento = $this->event( $this->administrator(), array( $area ) );
		$this->event_page( $evento, 'programa' );
		$this->event_page( $evento, 'ponentes' );

		$this->acting_as( $this->administrator() );
		$m = EventList::model();

		$this->assertSame( array( $evento ), $this->ids( $m ) );
		$this->assertSame( 2, $m['rows'][0]['sections'] );
		$this->assertStringContainsString( 'evento=' . $evento, (string) $m['rows'][0]['url'] );
	}

	// ─── recuentos y filtros ───────────────────────────────────────────────

	/**
	 * Las fichas de recuento cuentan cada estado del mismo conjunto que la tabla.
	 */
	public function test_the_counts_add_up_by_state() {
		$area  = $this->area( 'Innovación' );
		$coord = $this->administrator();

		$this->event(
			$coord,
			array( $area ),
			array(
				EventMetaKeys::START_DATE => $this->dia( 10 ),
				EventMetaKeys::END_DATE   => $this->dia( 12 ),
			),
			array( 'post_title' => 'Próximo' )
		);
		$this->event(
			$coord,
			array( $area ),
			array(
				EventMetaKeys::START_DATE => $this->dia( -1 ),
				EventMetaKeys::END_DATE   => $this->dia( 1 ),
			),
			array( 'post_title' => 'Abierto' )
		);
		$this->event(
			$coord,
			array( $area ),
			array(
				EventMetaKeys::START_DATE => $this->dia( -20 ),
				EventMetaKeys::END_DATE   => $this->dia( -18 ),
			),
			array( 'post_title' => 'Finalizado' )
		);
		$this->event(
			$coord,
			array( $area ),
			array(),
			array(
				'post_title'  => 'En borrador',
				'post_status' => 'draft',
			)
		);

		$this->acting_as( $coord );
		$m = EventList::model();
		$this->assertSame( 4, $m['total'], 'por defecto, «Todos»: también el borrador' );
		$this->assertSame( EventList::FILTER_DEFAULT, $m['selection']['state'] );

		$_GET[ EventList::VAR_STATE ] = EventList::FILTER_ACTIVE;
		$this->assertSame( 3, EventList::model()['total'], '«Activos»: sin el borrador' );
		$this->assertSame( 3, $m['counts'][ EventList::FILTER_ACTIVE ] );

		$_GET[ EventList::VAR_STATE ] = 'all';
		$m                            = EventList::model();

		$this->assertSame( 4, $m['total'] );
		$this->assertSame( 4, $m['counts']['all'] );
		// El borrador todavía no tiene fechas: se está preparando.
		$this->assertSame( 2, $m['counts'][ EventMetaKeys::STATE_UPCOMING ] );
		$this->assertSame( 1, $m['counts'][ EventMetaKeys::STATE_OPEN ] );
		$this->assertSame( 1, $m['counts'][ EventMetaKeys::STATE_FINISHED ] );
		$this->assertSame( 1, $m['counts'][ EventList::FILTER_DRAFT ] );

		$_GET[ EventList::VAR_STATE ] = EventMetaKeys::STATE_OPEN;
		$this->assertSame( array( 'Abierto' ), $this->titulos( EventList::model() ) );

		$_GET[ EventList::VAR_STATE ] = EventList::FILTER_DRAFT;
		$m                            = EventList::model();
		$this->assertSame( array( 'En borrador' ), $this->titulos( $m ) );
		$this->assertSame( 'draft', $m['rows'][0]['status'] );

		// Un estado inventado se cae al de por defecto: «Todos».
		$_GET[ EventList::VAR_STATE ] = 'lo-que-sea';
		$this->assertSame( EventList::FILTER_DEFAULT, EventList::model()['selection']['state'] );
		$this->assertSame( 4, EventList::model()['total'] );
	}

	/**
	 * Los desplegables acotan por área, tipología y curso, y la búsqueda por título.
	 */
	public function test_the_dropdowns_and_the_search_narrow_the_list() {
		$area   = $this->area( 'Innovación' );
		$coord  = $this->administrator();
		$taller = (int) self::factory()->term->create(
			array(
				'taxonomy' => EventTaxonomies::TYPE,
				'name'     => 'Taller',
			)
		);
		$curso  = (int) self::factory()->term->create(
			array(
				'taxonomy' => EventTaxonomies::COURSE,
				'name'     => '2025-2026',
			)
		);

		$con = $this->event( $coord, array( $area ), array(), array( 'post_title' => 'Jornadas de Innovación' ) );
		$sin = $this->event( $coord, array( $area ), array(), array( 'post_title' => 'Encuentro de centros' ) );
		wp_set_object_terms( $con, array( $taller ), EventTaxonomies::TYPE );
		wp_set_object_terms( $con, array( $curso ), EventTaxonomies::COURSE );

		$this->acting_as( $coord );

		$m = EventList::model();
		$this->assertSame( array( $taller => 'Taller' ), $m['options']['type'] );
		$this->assertSame( array( $curso => '2025-2026' ), $m['options']['course'] );

		$_GET[ EventList::VAR_TYPE ] = (string) $taller;
		$this->assertSame( array( $con ), $this->ids( EventList::model() ) );

		$_GET[ EventList::VAR_TYPE ]   = '';
		$_GET[ EventList::VAR_COURSE ] = (string) $curso;
		$this->assertSame( array( $con ), $this->ids( EventList::model() ) );

		// Ni los acentos ni las mayúsculas deciden una búsqueda.
		$_GET[ EventList::VAR_COURSE ] = '';
		$_GET[ EventList::VAR_SEARCH ] = 'innovacion';
		$this->assertSame( array( $con ), $this->ids( EventList::model() ) );

		$_GET[ EventList::VAR_SEARCH ] = 'centros';
		$this->assertSame( array( $sin ), $this->ids( EventList::model() ) );

		// Nada coincide: se dice por qué y se ofrece quitar los filtros.
		$_GET[ EventList::VAR_SEARCH ] = 'congreso mundial';
		$m                             = EventList::model();
		$this->assertSame( array(), $m['rows'] );
		$this->assertStringContainsString( 'Ningún evento coincide', $m['empty_text'] );
		$this->assertNotSame( '', $m['reset_url'] );
	}

	/**
	 * Un filtro que ya no está entre las opciones se descarta en vez de vaciar la pantalla.
	 */
	public function test_a_filter_that_is_no_longer_an_option_is_dropped() {
		$area  = $this->area( 'Innovación' );
		$coord = $this->administrator();
		$this->event( $coord, array( $area ) );
		$fantasma = (int) self::factory()->term->create(
			array(
				'taxonomy' => EventTaxonomies::TYPE,
				'name'     => 'Congreso',
			)
		);

		$this->acting_as( $coord );
		$_GET[ EventList::VAR_TYPE ] = (string) $fantasma;

		$m = EventList::model();

		$this->assertSame( 0, $m['selection']['type'] );
		$this->assertSame( 1, $m['total'], 'el filtro imposible no deja la pantalla vacía' );
	}

	/**
	 * El desplegable de área solo se ofrece cuando hay algo que elegir.
	 */
	public function test_the_area_dropdown_only_shows_when_there_is_a_choice() {
		$una  = $this->area( 'Formación del Profesorado' );
		$otra = $this->area( 'Subámbito A' );
		$dos  = $this->area( 'Subámbito B' );
		wp_update_term( $otra, 'evt_area', array( 'parent' => $una ) );
		wp_update_term( $dos, 'evt_area', array( 'parent' => $una ) );
		$first  = $this->event( $this->administrator(), array( $otra ), array(), array( 'post_title' => 'Evento A' ) );
		$second = $this->event( $this->administrator(), array( $dos ), array(), array( 'post_title' => 'Evento B' ) );

		$this->acting_as( $this->organiser( array( $una ) ) );
		$this->assertTrue( EventList::model()['area_filter'] );
		$this->assertEqualSets( array( $first, $second ), $this->ids( EventList::model() ) );
		$_GET[ EventList::VAR_AREA ] = (string) $otra;
		$this->assertSame( array( $first ), $this->ids( EventList::model() ) );
		$_GET[ EventList::VAR_AREA ] = (string) $dos;
		$this->assertSame( array( $second ), $this->ids( EventList::model() ) );
		unset( $_GET[ EventList::VAR_AREA ] );

		$this->acting_as( $this->administrator() );
		$this->assertTrue( EventList::model()['area_filter'] );
	}

	// ─── paginación ────────────────────────────────────────────────────────

	/**
	 * La tabla se pagina, y una página que no existe cae en la última.
	 */
	public function test_the_table_is_paged() {
		$coord = $this->administrator();
		$area  = $this->area( 'Innovación' );
		$total = EventList::PAGE_SIZE + 2;

		for ( $i = 0; $i < $total; $i++ ) {
			$id = (int) self::factory()->post->create(
				array(
					'post_type'   => EventPostType::POST_TYPE,
					'post_status' => 'publish',
					'post_author' => $coord,
					'post_title'  => sprintf( 'Evento %02d', $i ),
				)
			);
			wp_set_object_terms( $id, array( $area ), EventTaxonomies::AREA );
		}

		$this->acting_as( $coord );

		$m = EventList::model();
		$this->assertSame( $total, $m['total'] );
		$this->assertSame( 2, $m['pages'] );
		$this->assertSame( 1, $m['page'] );
		$this->assertCount( EventList::PAGE_SIZE, $m['rows'] );
		$html = \Evt\PublicFront\View\EventListView::html( $m );
		$this->assertStringContainsString( 'Página 1 de 2 · ' . $total . ' eventos', $html );
		$this->assertStringContainsString( '>Siguiente</a>', $html );
		$this->assertStringNotContainsString( '>Anterior</a>', $html, 'en la primera no hay a dónde volver' );

		$_GET[ EventList::VAR_PAGE ] = '2';
		$m                           = EventList::model();
		$this->assertSame( 2, $m['page'] );
		$this->assertCount( 2, $m['rows'] );
		$html = \Evt\PublicFront\View\EventListView::html( $m );
		$this->assertStringContainsString( 'Página 2 de 2 · ' . $total . ' eventos', $html );
		$this->assertStringContainsString( '>Anterior</a>', $html );
		$this->assertStringNotContainsString( '>Siguiente</a>', $html, 'ni en la última, a dónde seguir' );

		// La página siete no existe: se enseña la última, no una pantalla vacía.
		$_GET[ EventList::VAR_PAGE ] = '7';
		$m                           = EventList::model();
		$this->assertSame( 2, $m['page'] );
		$this->assertCount( 2, $m['rows'] );
	}

	/**
	 * Cambiar un filtro devuelve a la primera página, y lo vacío no viaja en la URL.
	 */
	public function test_changing_a_filter_goes_back_to_the_first_page() {
		$this->acting_as( $this->administrator() );
		$seleccion = array(
			'area'   => 0,
			'type'   => 3,
			'course' => 0,
			'state'  => 'all',
			'search' => '',
			'page'   => 4,
		);

		$url = EventList::url( $seleccion, array( 'state' => EventMetaKeys::STATE_OPEN ) );

		$this->assertStringContainsString( EventList::VAR_STATE . '=' . EventMetaKeys::STATE_OPEN, $url );
		$this->assertStringContainsString( EventList::VAR_TYPE . '=3', $url );
		$this->assertStringNotContainsString( EventList::VAR_PAGE, $url, 'un filtro nuevo empieza por la primera página' );
		$this->assertStringNotContainsString( EventList::VAR_SEARCH, $url, 'lo vacío no viaja' );
	}

	// ─── lo que rodea a la tabla ───────────────────────────────────────────

	/**
	 * El botón de crear, el aviso de vuelta y el texto de la tabla vacía.
	 */
	public function test_the_chrome_around_the_table() {
		$this->acting_as( $this->organiser( array( $this->area( 'Innovación' ) ) ) );

		$m = EventList::model();
		$this->assertTrue( $m['can_create'] );
		$this->assertSame( Shell::url( 'event' ), $m['create_url'] );
		$this->assertStringContainsString( 'Todavía no hay ningún evento de su ámbito', $m['empty_text'] );
		$this->assertSame( '', $m['reset_url'], 'sin filtros no hay nada que quitar' );

		$_GET[ EventList::VAR_NOTICE ] = 'creado';
		$aviso                         = EventList::model()['notice'];
		$this->assertSame( 'ok', $aviso['type'] );
		$this->assertStringContainsString( 'Evento creado', $aviso['text'] );

		$_GET[ EventList::VAR_NOTICE ] = 'permiso';
		$this->assertSame( 'error', EventList::model()['notice']['type'] );

		$_GET[ EventList::VAR_NOTICE ] = 'lo-que-sea';
		$this->assertSame( '', EventList::model()['notice']['type'] );
	}

	/**
	 * La pantalla pintada enseña las filas y el botón, y nada de otro ámbito.
	 */
	public function test_the_screen_is_painted_from_its_model() {
		$mia  = $this->area( 'Formación del Profesorado' );
		$otra = $this->area( 'Innovación' );
		$this->event( $this->administrator(), array( $mia ), array(), array( 'post_title' => 'Jornadas de mi área' ) );
		$this->event( $this->administrator(), array( $otra ), array(), array( 'post_title' => 'Jornadas ajenas' ) );

		$this->acting_as( $this->organiser( array( $mia ) ) );
		$html = EventList::render();

		$this->assertStringContainsString( 'Jornadas de mi área', $html );
		$this->assertStringNotContainsString( 'Jornadas ajenas', $html );
		$this->assertStringContainsString( 'Crear evento', $html );
	}

	// ─── la papelera ───────────────────────────────────────────────────────

	/**
	 * Mandar el «Restaurar» de una fila y devolver por dónde salió.
	 *
	 * @param int         $uid      Who submits.
	 * @param int         $event_id Event.
	 * @param string|null $nonce    Null for the good one, a string to forge it, '' for none.
	 * @return string|null
	 */
	private function restaurar( int $uid, int $event_id, ?string $nonce = null ) {
		$this->acting_as( $uid );
		$campos = array(
			EventList::FIELD_DO    => 'restore',
			EventList::FIELD_EVENT => (string) $event_id,
		);
		if ( null === $nonce ) {
			$this->post( $campos, EventList::NONCE_ACTION, EventList::nonce_name( $event_id ) );
		} else {
			$campos[ EventList::nonce_name( $event_id ) ] = $nonce;
			$this->post( $campos );
		}
		return $this->exit_url( array( EventList::class, 'handle' ) );
	}

	/**
	 * El listado normal no enseña lo que está en la papelera; el filtro sí.
	 */
	public function test_the_normal_list_leaves_out_what_is_in_the_trash() {
		$area = $this->area( 'Innovación' );
		$uid  = $this->administrator();
		$viva = $this->event( $uid, array( $area ), array(), array( 'post_title' => 'Jornadas vivas' ) );
		$rota = $this->event( $uid, array( $area ), array(), array( 'post_title' => 'Jornadas borradas' ) );

		wp_trash_post( $rota );
		$this->acting_as( $uid );

		$m = EventList::model();
		$this->assertSame( array( $viva ), $this->ids( $m ), 'la papelera no sale en el listado' );
		$this->assertSame( 1, $m['counts'][ EventList::FILTER_TRASH ], 'pero se cuenta' );
		$this->assertSame( 1, $m['counts']['all'], 'y no infla las demás cifras' );

		$_GET[ EventList::VAR_STATE ] = EventList::FILTER_TRASH;
		$m                            = EventList::model();
		$this->assertSame( array( $rota ), $this->ids( $m ) );
		$this->assertSame( 'trash', (string) $m['rows'][0]['status'] );
		$this->assertSame( '', (string) $m['rows'][0]['url'], 'lo de la papelera no enlaza a su taller' );
	}

	/**
	 * Restaurar devuelve el evento, en borrador, y no lo destruye nunca.
	 */
	public function test_restoring_brings_the_event_back_as_a_draft() {
		$area   = $this->area( 'Innovación' );
		$uid    = $this->administrator();
		$evento = $this->event( $uid, array( $area ), array(), array( 'post_title' => 'Jornadas de otoño' ) );

		wp_trash_post( $evento );
		$this->assertInstanceOf( WP_Post::class, get_post( $evento ), 'la entrada sigue existiendo' );
		$this->assertSame( 'Jornadas de otoño', get_the_title( $evento ) );

		$url = $this->restaurar( $uid, $evento );

		$this->assertSame( 'draft', get_post_status( $evento ) );
		$this->assertSame( 'restaurado', $this->query_arg( (string) $url, EventList::VAR_NOTICE ) );

		$this->acting_as( $uid );
		$_GET[ EventList::VAR_STATE ] = EventList::FILTER_DRAFT;
		$m                            = EventList::model();
		$this->assertSame( array( $evento ), $this->ids( $m ), 'y vuelve al listado normal, entre los borradores' );
		$this->assertSame( 0, $m['counts'][ EventList::FILTER_TRASH ] );
	}

	/**
	 * Sin permiso —o sin nonce— no se restaura nada: se mira el estado después.
	 */
	public function test_without_permission_or_nonce_nothing_is_restored() {
		$mia    = $this->area( 'Formación del Profesorado' );
		$otra   = $this->area( 'Innovación' );
		$dueno  = $this->organiser( array( $mia ) );
		$ajena  = $this->organiser( array( $otra ) );
		$evento = $this->event( $dueno, array( $mia ) );

		wp_trash_post( $evento );

		$url = $this->restaurar( $ajena, $evento );
		$this->assertSame( 'trash', get_post_status( $evento ), 'el área ajena no lo saca' );
		$this->assertSame( 'permiso', $this->query_arg( (string) $url, EventList::VAR_NOTICE ) );

		$this->assertNull( $this->restaurar( $dueno, $evento, 'basura' ) );
		$this->assertSame( 'trash', get_post_status( $evento ), 'con el nonce mal, tampoco' );

		$this->assertNull( $this->restaurar( $dueno, $evento, '' ) );
		$this->assertSame( 'trash', get_post_status( $evento ) );

		// Y quien sí puede, sí.
		$this->restaurar( $dueno, $evento );
		$this->assertSame( 'draft', get_post_status( $evento ) );
	}

	/**
	 * Una sección satélite no se restaura desde aquí: se hace en su taller.
	 */
	public function test_a_satellite_page_is_not_restored_from_the_list() {
		$area    = $this->area( 'Innovación' );
		$uid     = $this->administrator();
		$evento  = $this->event( $uid, array( $area ) );
		$seccion = $this->event_page( $evento, 'programa' );

		wp_trash_post( $seccion );
		$this->restaurar( $uid, $seccion );

		$this->assertSame( 'trash', get_post_status( $seccion ) );
	}

	/**
	 * La pantalla pintada enseña «Papelera (N)» y el botón de restaurar.
	 */
	public function test_the_trash_is_painted_with_its_restore_button() {
		$area   = $this->area( 'Innovación' );
		$uid    = $this->administrator();
		$evento = $this->event( $uid, array( $area ), array(), array( 'post_title' => 'Jornadas borradas' ) );

		wp_trash_post( $evento );
		$this->acting_as( $uid );

		$html = EventList::render();
		$this->assertStringContainsString( 'Papelera (1)', $html );
		$this->assertStringNotContainsString( 'Jornadas borradas', $html, 'el listado normal no la enseña' );

		$_GET[ EventList::VAR_STATE ] = EventList::FILTER_TRASH;
		$html                         = EventList::render();
		$this->assertStringContainsString( 'Jornadas borradas', $html );
		$this->assertStringContainsString( 'Restaurar', $html );
		$this->assertStringContainsString( EventList::nonce_name( $evento ), $html, 'cada fila lleva su nonce' );
		$this->assertStringContainsString( 'escritorio de WordPress', $html, 'el borrado definitivo se remite al escritorio' );
	}

	/**
	 * El arranque engancha el shortcode y el «Restaurar».
	 */
	public function test_register_hooks_the_shortcode() {
		EventList::register();

		$this->assertTrue( shortcode_exists( EventList::SHORTCODE ) );
		$this->assertNotFalse( has_action( 'init', array( EventList::class, 'handle' ) ) );
	}

	// ─── cuadrícula y lista ────────────────────────────────────────────────

	/**
	 * Por defecto, tarjetas con el cartel —o su color y su nombre— y las
	 * chapas de borrador e histórico; cada una lleva su nombre para filtrar.
	 */
	public function test_the_grid_is_the_default_and_carries_badges() {
		$area = $this->area( 'Innovación' );
		$yo   = $this->administrator();
		$this->event(
			$yo,
			array( $area ),
			array(),
			array(
				'post_title'  => 'Jornada en borrador',
				'post_status' => 'draft',
			)
		);
		$this->event( $yo, array( $area ), array( \Evt\Meta\EventMetaKeys::ARCHIVED => '1' ), array( 'post_title' => 'Congreso cerrado' ) );

		$this->acting_as( $yo );
		$_GET[ EventList::VAR_STATE ] = 'all';
		$m                            = EventList::model();
		$html                         = \Evt\PublicFront\View\EventListView::html( $m );

		$this->assertSame( EventList::VIEW_GRID, $m['selection']['view'] );
		$this->assertStringContainsString( '>Activos', $html, 'los cuatro filtros de estado, en la barra' );
		$this->assertStringContainsString( '>Borradores', $html );
		$this->assertStringContainsString( '>Históricos', $html );
		$this->assertStringContainsString( 'class="evt-rejilla"', $html );
		$this->assertStringContainsString( 'evt-ficha__cartel--vacio', $html );
		$this->assertStringContainsString( 'evt-ficha evt-ficha--borrador', $html, 'el borrador, más claro' );
		$this->assertStringContainsString( '<span class="evt-ficha__banda">Borrador</span>', $html, 'con su banda en la esquina' );
		$this->assertStringContainsString( '<span class="evt-ficha__banda">Histórico</span>', $html );
		$this->assertStringContainsString( 'data-evt-buscar="jornada en borrador"', $html );
		$this->assertStringContainsString( 'data-evt-filtro', $html );
		$this->assertStringNotContainsString( 'evt_filter_type', $html, 'ni tipología ni curso en la barra' );

		// Cada tarjeta lleva su pie: el interruptor, ver y editar.
		$this->assertStringContainsString( 'class="evt-ficha__pie"', $html );
		$this->assertStringContainsString( 'data-evt-switch', $html, 'también en cuadrícula se publica' );
		$this->assertStringContainsString( 'title="Editar este evento"', $html );
		$this->assertStringContainsString( 'title="Previsualizar el evento, que está en borrador"', $html );
		$this->assertStringContainsString( 'evt-switch--fijo', $html, 'el del histórico, apagado' );
	}

	/**
	 * Con `?evt_vista=lista`, la tabla con el interruptor de publicar, y los
	 * enlaces conservan la vista elegida.
	 */
	public function test_the_list_view_is_a_table_and_links_keep_it() {
		$area = $this->area( 'Innovación' );
		$yo   = $this->administrator();
		$this->event( $yo, array( $area ), array(), array( 'post_title' => 'Encuentro' ) );

		$this->acting_as( $yo );
		$_GET[ EventList::VAR_VIEW ] = EventList::VIEW_LIST;
		$m                           = EventList::model();
		$html                        = \Evt\PublicFront\View\EventListView::html( $m );
		unset( $_GET[ EventList::VAR_VIEW ] );

		$this->assertStringContainsString( 'class="evt-tabla"', $html );
		$this->assertStringContainsString( 'data-evt-switch', $html );
		$this->assertStringContainsString( EventList::VAR_VIEW . '=' . EventList::VIEW_LIST, EventList::url( $m['selection'], array( 'page' => 2 ) ) );
	}
}
