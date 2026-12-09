<?php
/**
 * Tests for the public speakers and programme of an event.
 *
 * @package Evt
 */

use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\Block\ProgrammeBlock;
use Evt\PublicFront\EventView;
use Evt\PublicFront\Programme;

/**
 * Cada tipo de sección pinta lo suyo con los datos del evento (ADR-0042).
 */
class Test_Programme_Block extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * The event.
	 *
	 * @var int
	 */
	private $evento;

	/**
	 * Un evento con una ponente, una actividad y sus páginas.
	 */
	public function set_up() {
		parent::set_up();
		$this->evento = $this->event( $this->administrator(), array( $this->area() ), array(), array( 'post_title' => 'Congreso de prueba' ) );
		$this->acting_as( 0 );
		$prop = new ReflectionProperty( ProgrammeBlock::class, 'sections' );
		$prop->setAccessible( true );
		$prop->setValue( null, array() );
		set_query_var( EventPostType::ENTRY_VAR, 0 );
	}

	/**
	 * A speaker of the event.
	 *
	 * @param array<string, mixed> $extra Fields.
	 * @return int
	 */
	private function ponente( array $extra = array() ): int {
		return Programme::save_speaker(
			$this->evento,
			0,
			array_merge(
				array(
					'name'     => 'Ana Pérez',
					'role'     => 'Asesora',
					'org'      => 'Centro de formación',
					'bio'      => 'Treinta años en el aula.',
					'featured' => false,
				),
				$extra
			)
		);
	}

	/**
	 * An activity of the event.
	 *
	 * @param array<string, mixed> $extra Fields.
	 * @return int
	 */
	private function actividad( array $extra = array() ): int {
		return Programme::save_activity(
			$this->evento,
			0,
			array_merge(
				array(
					'title'    => 'Aulas del futuro',
					'kind'     => 'conferencia',
					'date'     => '2026-11-26',
					'start'    => '17:00',
					'end'      => '18:00',
					'venue'    => 'Agüimes',
					'room'     => 'Auditorio',
					'seats'    => 0,
					'summary'  => 'La escuela cambia.',
					'speakers' => array(),
					'video'    => '',
					'guests'   => '',
				),
				$extra
			)
		);
	}

	/**
	 * The model of one section page.
	 *
	 * @param int $pagina Section.
	 * @return array<string, mixed>
	 */
	private function modelo( int $pagina ): array {
		return EventView::model( $pagina );
	}

	/**
	 * The parrilla without its script, which names every attribute it reads.
	 *
	 * @param string $html Block output.
	 * @return string
	 */
	private function marcado( string $html ): string {
		$corte = strpos( $html, '<script>' );
		return false === $corte ? $html : substr( $html, 0, $corte );
	}

	/**
	 * La página de ponentes los lista, con su enlace a la ficha de siempre.
	 */
	public function test_the_speakers_page_lists_them_with_a_link_to_each_entry() {
		$ponente = $this->ponente();
		$pagina  = $this->event_page( $this->evento, 'ponentes' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertStringContainsString( 'Ana Pérez', $html );
		$this->assertStringContainsString( 'Asesora – Centro de formación', $html );
		$this->assertStringContainsString( esc_url( EventPostType::entry_url( $pagina, $ponente ) ), $html );
		$this->set_permalink_structure( '/%postname%/' );
		$this->assertStringEndsWith( '/entry/' . $ponente . '/', EventPostType::entry_url( $pagina, $ponente ), 'la forma de hoy' );
		$this->set_permalink_structure( '' );
		$this->assertStringContainsString( 'evt-ev__retrato--vacio', $html, 'sin foto sale la silueta' );
	}

	/**
	 * Con `/entry/<N>/` sale la ficha, también por el número antiguo.
	 */
	public function test_an_entry_shows_the_detail_also_by_its_old_number() {
		$ponente = $this->ponente( array( 'bio' => 'Biografía completa y larga.' ) );
		update_post_meta( $ponente, ProgrammeMetaKeys::LEGACY_ENTRY, '4408' );
		$pagina = $this->event_page( $this->evento, 'ponentes' );

		set_query_var( EventPostType::ENTRY_VAR, $ponente );
		$this->assertStringContainsString( 'Biografía completa y larga.', ProgrammeBlock::html( $this->modelo( $pagina ) ) );

		set_query_var( EventPostType::ENTRY_VAR, 4408 );
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'evt-ev__ficha', $html );
		$this->assertStringContainsString( 'Todos los ponentes', $html );
	}

	/**
	 * Una ficha de otro evento no se enseña aquí: sale la lista.
	 */
	public function test_an_entry_of_another_event_is_not_shown() {
		$otro   = $this->event( $this->administrator(), array( $this->area() ) );
		$ajeno  = Programme::save_speaker(
			$otro,
			0,
			array(
				'name' => 'De fuera',
				'role' => '',
				'org'  => '',
				'bio'  => 'Secreto.',
			)
		);
		$pagina = $this->event_page( $this->evento, 'ponentes' );
		$this->ponente();

		set_query_var( EventPostType::ENTRY_VAR, $ajeno );
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertStringNotContainsString( 'Secreto.', $html );
		$this->assertStringContainsString( 'Ana Pérez', $html );
	}

	/**
	 * El programa agrupa por sede y día, con su tipo y sus ponentes.
	 */
	public function test_the_programme_page_paints_the_grid() {
		$ponente = $this->ponente();
		$this->actividad(
			array(
				'speakers' => array( $ponente ),
				'guests'   => 'Luis Gil (moderador)',
			)
		);
		$pagina = $this->event_page( $this->evento, 'programa' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertStringContainsString( 'Agüimes – 26 de ', $html );
		$this->assertStringContainsString( 'Conferencia', $html );
		$this->assertStringContainsString( '17:00–18:00', $html );
		$this->assertStringContainsString( 'Ana Pérez', $html );
		$this->assertStringContainsString( 'Luis Gil (moderador)', $html );
	}

	/**
	 * Con el PDF incrustado, la página del programa enseña el PDF y no la parrilla.
	 */
	public function test_the_embedded_pdf_takes_the_place_of_the_grid() {
		$this->actividad();
		$pagina = $this->event_page( $this->evento, 'programa' );
		$pdf    = self::factory()->attachment->create(
			array(
				'post_mime_type' => 'application/pdf',
				'file'           => 'programa.pdf',
				'post_parent'    => $this->evento,
			)
		);
		update_post_meta( $this->evento, EventMetaKeys::PROGRAMME_FILE_ID, $pdf );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'programa-estandar', $html, 'sin marcar, la parrilla de siempre' );
		$this->assertStringNotContainsString( 'evt-ev__visor', $html );

		update_post_meta( $this->evento, EventMetaKeys::PROGRAMME_EMBED, true );
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( '<object class="evt-ev__visor"', $html );
		$this->assertStringContainsString( 'programa.pdf#view=FitH" type="application/pdf"', $html );
		$this->assertStringContainsString( 'Descargar programa', $html, 'el botón se queda' );
		$this->assertStringNotContainsString( 'programa-estandar', $html, 'incrustado, la parrilla no sale' );
		$this->assertStringContainsString( 'ábralo con «Descargar programa»', $html, 'sin vista previa, lo de dentro es un texto' );

		// Donde WordPress sacó la primera página del PDF, eso es lo que ve quien no tiene visor.
		$previa = static function (): string {
			return '<img src="programa-pdf.jpg" alt="Primera página del programa">';
		};
		add_filter( 'wp_get_attachment_image', $previa );
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		remove_filter( 'wp_get_attachment_image', $previa );
		$this->assertMatchesRegularExpression( '~<a href="[^"]*programa\.pdf"><img src="programa-pdf\.jpg"~', $html );
		$this->assertStringNotContainsString( 'ábralo con «Descargar programa»', $html );

		// La marca sin PDF no deja la página vacía: vuelve la parrilla.
		delete_post_meta( $this->evento, EventMetaKeys::PROGRAMME_FILE_ID );
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'programa-estandar', $html );
		$this->assertStringNotContainsString( 'evt-ev__visor', $html );
	}

	/**
	 * Un panel por día y sede, con la clase de siempre y el guion de las pestañas.
	 *
	 * La clase `programa-estandar` es la que esconde el CSS a medida de los
	 * eventos que escribieron su programa a mano: si se pierde, sale dos veces.
	 */
	public function test_the_programme_is_one_tab_per_day_and_keeps_its_old_class() {
		$this->actividad();
		$this->actividad( array( 'date' => '2026-11-27' ) );
		$pagina = $this->event_page( $this->evento, 'programa' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertStringContainsString( 'programa-estandar', $html );
		$this->assertStringContainsString( 'data-evt-pestanas', $html );
		$this->assertSame( 2, substr_count( $html, 'class="evt-ev__dia-panel"' ) );
		$this->assertStringContainsString( '<script>', $html, 'el guion de las pestañas va con la parrilla' );
		$this->assertStringContainsString( 'evt-ev__hueco--conferencia', $html, 'el color va por tipo' );
	}

	/**
	 * En acordeón, un desplegable por día, el primero abierto y sin guion.
	 */
	public function test_the_accordion_layout_is_one_details_per_day() {
		update_post_meta( $this->evento, EventMetaKeys::PROGRAMME_LAYOUT, EventMetaKeys::LAYOUT_ACCORDION );
		$this->actividad( array( 'summary' => '' ) );
		$otra   = $this->actividad(
			array(
				'summary' => '',
				'date'    => '2026-11-27',
			)
		);
		$pagina = $this->event_page( $this->evento, 'programa' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertSame( 2, substr_count( $html, '<details class="evt-ev__dia-panel" name="evt-programa"' ) );
		$this->assertSame( 1, substr_count( $html, ' open>' ), 'solo el primero abierto' );
		$this->assertStringNotContainsString( 'data-evt-pestanas', $html );
		$this->assertStringNotContainsString( '<script>', $html, 'sin barra, el acordeón no necesita guion' );

		// Con algo que plegar hay barra, y la barra sí lo necesita.
		wp_update_post(
			array(
				'ID'           => $otra,
				'post_content' => 'La escuela cambia.',
			)
		);
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'data-evt-programa-barra hidden', $html );
		$this->assertStringContainsString( '<script>', $html );
		$this->assertStringNotContainsString( 'data-evt-pestanas', $this->marcado( $html ) );
	}

	/**
	 * Cada franja se lee por la hora: va delante, y luego qué es, dónde y quién (ADR-0064).
	 */
	public function test_each_slot_reads_hour_first_and_folds_its_description() {
		$ponente   = $this->ponente();
		$actividad = $this->actividad( array( 'speakers' => array( $ponente ) ) );
		$pagina    = $this->event_page( $this->evento, 'programa' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertStringContainsString( 'data-evt-programa-franja data-evt-tipo="sesion"><span class="evt-ev__hora">17:00–18:00</span>', $html, 'la hora, lo primero' );
		$this->assertStringContainsString( '<span class="evt-ev__tipo">Conferencia<span class="evt-ev__sala">Auditorio</span></span>', $html );
		$this->assertStringContainsString( '1 franja horaria · 1 sesión', $html );
		$this->assertStringContainsString( '<details class="evt-prog__info"><summary>Info<span class="screen-reader-text"> de «Aulas del futuro»</span></summary>', $html, 'la descripción, plegada y sin guion' );
		$this->assertStringContainsString( '<p class="evt-prog__texto">La escuela cambia.</p>', $html );
		$this->assertStringContainsString( '<a href="' . esc_url( EventPostType::entry_url( $pagina, $actividad ) ) . '">Abrir la ficha completa', $html );
		$this->assertStringContainsString( 'Ana Pérez', $html );
		$this->assertStringNotContainsString( 'data-evt-filtro', $this->marcado( $html ), 'sin talleres no hay qué filtrar' );
		$this->assertStringNotContainsString( 'data-evt-programa-buscar', $this->marcado( $html ), 'ni qué buscar entre tan poco' );
		$this->assertStringContainsString( 'data-evt-detalles="1"', $html, 'pero sí qué desplegar' );
	}

	/**
	 * Los talleres que van a la vez son una sola franja, con su lista dentro.
	 */
	public function test_workshops_at_the_same_time_are_one_slot() {
		$taller = array(
			'kind'    => ProgrammeMetaKeys::KIND_WORKSHOP,
			'summary' => '',
		);
		$this->actividad( array( 'summary' => '' ) );
		foreach ( array( 'Aula 1', 'Aula 2', 'Aula 3' ) as $n => $aula ) {
			$this->actividad(
				array_merge(
					$taller,
					array(
						'title' => 'Taller ' . ( $n + 1 ),
						'room'  => $aula,
					)
				)
			);
		}
		$this->actividad(
			array_merge(
				$taller,
				array(
					'title' => 'Taller de la tarde',
					'start' => '18:30',
					'end'   => '19:30',
				)
			)
		);
		$pagina = $this->event_page( $this->evento, 'programa' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertSame( 1, substr_count( $html, 'evt-prog__grupo' ), 'los tres de las 17:00, juntos; la conferencia de esa hora, no' );
		$this->assertStringContainsString( '<h3>3 talleres a la vez</h3>', $html );
		$this->assertSame( 3, substr_count( $html, '<li class="evt-prog__taller" data-evt-programa-sesion>' ) );
		$this->assertStringContainsString( '<p class="evt-ev__sala">Aula 2</p>', $html, 'cada uno en su aula, y se dice en cada uno' );
		$this->assertStringContainsString( '3 franjas horarias · 5 sesiones', $html );
		$this->assertSame( 2, substr_count( $html, 'data-evt-tipo="taller"' ), 'el grupo y el taller suelto' );
		$this->assertStringContainsString( 'data-evt-filtro="taller"', $html, 'hay talleres y hay otra cosa: se puede filtrar' );
		$this->assertStringNotContainsString( 'data-evt-detalles', $this->marcado( $html ), 'nadie tiene descripción: nada que desplegar' );
		$this->assertStringNotContainsString( 'data-evt-programa-buscar', $this->marcado( $html ) );
		$this->assertStringContainsString( 'data-evt-programa-vacio hidden', $html );

		// Tres más y ya compensa un buscador; con la misma aula, se dice una vez arriba.
		foreach ( array( 4, 5, 6 ) as $n ) {
			$this->actividad(
				array_merge(
					$taller,
					array(
						'title' => 'Taller ' . $n,
						'start' => '18:30',
						'end'   => '19:30',
					)
				)
			);
		}
		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'data-evt-programa-buscar', $html );
		$this->assertStringContainsString( '<span class="evt-prog__etiqueta">Talleres simultáneos</span><span class="evt-ev__sala">Auditorio</span>', $html );
	}

	/**
	 * Lo que no tiene fecha no sale en el programa: no hay pestaña donde ponerlo.
	 */
	public function test_an_activity_without_a_date_is_not_in_the_programme() {
		$this->actividad(
			array(
				'title' => 'Taller suelto',
				'date'  => '',
			)
		);
		$pagina = $this->event_page( $this->evento, 'programa' );

		$this->assertSame( '', ProgrammeBlock::html( $this->modelo( $pagina ) ) );
	}

	/**
	 * Multimedia solo enseña las actividades que tienen vídeo.
	 */
	public function test_the_multimedia_page_only_lists_activities_with_video() {
		$this->actividad(
			array(
				'title' => 'Con grabación',
				'video' => 'https://example.org/video.mp4',
			)
		);
		$this->actividad( array( 'title' => 'Sin grabación' ) );
		$pagina = $this->event_page( $this->evento, 'multimedia' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );

		$this->assertStringContainsString( 'Con grabación', $html );
		$this->assertStringNotContainsString( 'Sin grabación', $html );
	}

	/**
	 * La portada enseña a los destacados, y a nadie más.
	 */
	public function test_the_front_page_shows_the_featured_speakers() {
		$this->ponente(
			array(
				'name'     => 'Destacada',
				'featured' => true,
			)
		);
		$this->ponente( array( 'name' => 'Del montón' ) );
		$this->event_page( $this->evento, 'ponentes' );

		$html = ProgrammeBlock::featured( $this->modelo( $this->evento ) );

		$this->assertStringContainsString( 'Personas comunicadoras', $html );
		$this->assertStringContainsString( 'Destacada', $html );
		$this->assertStringNotContainsString( 'Del montón', $html );
		$this->assertSame( '', ProgrammeBlock::html( $this->modelo( $this->evento ) ), 'en la portada no va la lista' );
	}

	/**
	 * La página de actividades las lista, y con `/entry/<N>/` enseña una entera.
	 */
	public function test_the_activities_page_lists_them_and_opens_one() {
		$ponente   = $this->ponente();
		$actividad = $this->actividad(
			array(
				'speakers' => array( $ponente ),
				'summary'  => 'Una descripción entera que en la lista va recortada.',
				'video'    => 'https://example.org/grabacion.mp4',
			)
		);
		$this->actividad(
			array(
				'title' => 'Sin fecha',
				'date'  => '',
			)
		);
		$pagina = $this->event_page( $this->evento, 'actividades' );
		$fichas = $this->event_page( $this->evento, 'ponentes' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'Aulas del futuro', $html );
		$this->assertStringContainsString( '(Asesora)', $html, 'en la lista, cada ponente con su cargo' );
		$this->assertStringContainsString( esc_url( EventPostType::entry_url( $fichas, $ponente ) ), $html );

		set_query_var( EventPostType::ENTRY_VAR, $actividad );
		$ficha = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'evt-ev__ficha--actividad', $ficha );
		$this->assertStringContainsString( '<video', $ficha, 'un mp4 se reproduce aquí mismo' );
		$this->assertStringContainsString( 'Volver', $ficha );

		// La ficha del ponente dice en qué participa.
		set_query_var( EventPostType::ENTRY_VAR, $ponente );
		$this->assertStringContainsString( 'Participa en', ProgrammeBlock::html( $this->modelo( $fichas ) ) );
	}

	/**
	 * Sin página de actividades, las fichas cuelgan del programa; y el vídeo se enseña como se puede.
	 */
	public function test_without_an_activities_page_entries_hang_from_the_programme() {
		$actividad = $this->actividad( array( 'video' => 'https://example.org/podcast.mp3' ) );
		$this->actividad(
			array(
				'title' => 'Otra',
				'video' => 'https://example.org/no-es-un-video',
			)
		);
		$programa = $this->event_page( $this->evento, 'programa' );
		$media    = $this->event_page( $this->evento, 'multimedia' );

		$this->assertStringContainsString( esc_url( EventPostType::entry_url( $programa, $actividad ) ), ProgrammeBlock::html( $this->modelo( $programa ) ) );

		add_filter( 'pre_oembed_result', '__return_false' );
		$html = ProgrammeBlock::html( $this->modelo( $media ) );
		remove_filter( 'pre_oembed_result', '__return_false' );
		$this->assertStringContainsString( '<audio', $html );
		$this->assertStringContainsString( 'Ver el vídeo', $html, 'lo que no se sabe incrustar, como enlace' );

		set_query_var( EventPostType::ENTRY_VAR, $actividad );
		$this->assertStringContainsString( 'evt-ev__ficha--actividad', ProgrammeBlock::html( $this->modelo( $media ) ) );
	}

	/**
	 * Lo que no es una sección con datos, o no hay datos, no pinta nada.
	 */
	public function test_nothing_to_paint_paints_nothing() {
		$this->assertSame( '', ProgrammeBlock::html( $this->modelo( $this->event_page( $this->evento, 'contacto' ) ) ) );
		foreach ( array( 'ponentes', 'programa', 'actividades', 'multimedia' ) as $tipo ) {
			$this->assertSame( '', ProgrammeBlock::html( $this->modelo( $this->event_page( $this->evento, $tipo ) ) ), $tipo );
		}
		$this->assertSame( '', ProgrammeBlock::featured( $this->modelo( $this->evento ) ), 'sin destacados, sin bloque' );
		$this->assertSame( '', ProgrammeBlock::featured( EventView::model( 0 ) ) );
	}

	/**
	 * Un borrador no sale en la web.
	 */
	public function test_drafts_are_not_public() {
		$ponente = $this->ponente();
		wp_update_post(
			array(
				'ID'          => $ponente,
				'post_status' => 'draft',
			)
		);
		$pagina = $this->event_page( $this->evento, 'ponentes' );

		$this->assertStringNotContainsString( 'Ana Pérez', ProgrammeBlock::html( $this->modelo( $pagina ) ) );
	}

	/**
	 * Un ponente en la papelera tampoco sale por su nombre en el programa.
	 */
	public function test_a_trashed_speaker_is_not_named_in_the_programme() {
		$ponente = $this->ponente();
		$this->actividad( array( 'speakers' => array( $ponente ) ) );
		wp_trash_post( $ponente );
		$pagina = $this->event_page( $this->evento, 'programa' );

		$html = ProgrammeBlock::html( $this->modelo( $pagina ) );
		$this->assertStringContainsString( 'Aulas del futuro', $html );
		$this->assertStringNotContainsString( 'Ana Pérez', $html );
	}

	/**
	 * El vídeo tiene que ser una dirección.
	 */
	public function test_the_video_has_to_be_a_url() {
		$mal = \Evt\Domain\ActivityInput::activity(
			array(
				'title' => 'X',
				'kind'  => 'ponencia',
				'date'  => '2026-11-26',
				'video' => 'javascript:alert(1)',
			)
		);
		$this->assertContains( 'video', $mal['errors'] );
		$this->assertSame( 'Conferencia', ProgrammeMetaKeys::kind_label( 'conferencia' ) );
		unset( $mal );
		$this->assertArrayHasKey( 'encuentro', ProgrammeMetaKeys::activity_kinds() );
		$this->assertArrayHasKey( 'nosifer', EventMetaKeys::fonts() );
	}
}
