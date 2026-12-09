<?php
/**
 * Tests for the rules of choosing workshops.
 *
 * @package Evt
 */

use Evt\Domain\WorkshopChoice;

/**
 * Las reglas de elegir taller, sin WordPress (ADR-0050).
 */
class Test_Workshop_Choice extends WP_UnitTestCase {

	/**
	 * Un taller que se repite: dos sesiones con el mismo título.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function talleres(): array {
		return array(
			10 => array(
				'title' => 'Primeros auxilios',
				'date'  => '2027-02-06',
				'start' => '15:00',
				'end'   => '16:15',
			),
			11 => array(
				'title' => 'primeros  Auxilios',
				'date'  => '2027-02-06',
				'start' => '16:30',
				'end'   => '17:45',
			),
			20 => array(
				'title' => 'Juego heurístico',
				'date'  => '2027-02-06',
				'start' => '15:00',
				'end'   => '16:15',
			),
			21 => array(
				'title' => 'Juego heurístico',
				'date'  => '2027-02-13',
				'start' => '16:30',
				'end'   => '17:45',
			),
			30 => array(
				'title' => 'Música',
				'date'  => '2027-02-06',
				'start' => '16:30',
				'end'   => '17:45',
			),
		);
	}

	/**
	 * Lo guardado antes —un número— y lo de ahora —una lista— se leen igual.
	 */
	public function test_ids_read_the_old_and_the_new_shape() {
		$this->assertSame( array( 12 ), WorkshopChoice::ids( 12 ) );
		$this->assertSame( array( 12 ), WorkshopChoice::ids( '12' ) );
		$this->assertSame( array( 12, 34 ), WorkshopChoice::ids( '12,34,12' ) );
		$this->assertSame( array( 12, 34 ), WorkshopChoice::ids( array( '12', 0, '34', 'x' ) ) );
		$this->assertSame( array(), WorkshopChoice::ids( '0' ), 'el 0 de «ninguno» no es un taller' );
		$this->assertSame( array(), WorkshopChoice::ids( '' ) );
		$this->assertSame( '12,34', WorkshopChoice::store( array( 12, 34 ) ) );
	}

	/**
	 * Sin ajuste se elige uno, que es lo que había antes.
	 */
	public function test_max_is_one_unless_set() {
		$this->assertSame( 1, WorkshopChoice::max( '' ) );
		$this->assertSame( 1, WorkshopChoice::max( 0 ) );
		$this->assertSame( 2, WorkshopChoice::max( '2' ) );
	}

	/**
	 * Dos talleres distintos en franjas distintas: se puede.
	 */
	public function test_two_different_workshops_at_different_times_pass() {
		$this->assertSame( '', WorkshopChoice::check( $this->talleres(), array( 10, 30 ), 2 ) );
		$this->assertSame( '', WorkshopChoice::check( $this->talleres(), array(), 2 ), 'no elegir ninguno vale' );
	}

	/**
	 * Las dos sesiones del mismo taller no, aunque el título cambie de mayúsculas o espacios.
	 */
	public function test_two_sessions_of_the_same_workshop_are_refused() {
		$this->assertSame( WorkshopChoice::REPEATED, WorkshopChoice::check( $this->talleres(), array( 10, 11 ), 2 ) );
		$this->assertSame( WorkshopChoice::REPEATED, WorkshopChoice::check( $this->talleres(), array( 20, 21 ), 2 ), 'aunque sea otro día' );
	}

	/**
	 * Dos talleres a la vez no.
	 */
	public function test_two_workshops_at_the_same_time_are_refused() {
		$this->assertSame( WorkshopChoice::CLASH, WorkshopChoice::check( $this->talleres(), array( 10, 20 ), 2 ) );
		$this->assertSame( WorkshopChoice::CLASH, WorkshopChoice::check( $this->talleres(), array( 11, 30 ), 2 ) );
	}

	/**
	 * Más de los que deja el evento, no; y lo que no es un taller del evento, tampoco.
	 */
	public function test_too_many_and_foreign_are_refused() {
		$this->assertSame( WorkshopChoice::TOO_MANY, WorkshopChoice::check( $this->talleres(), array( 10, 30 ), 1 ) );
		$this->assertSame( WorkshopChoice::NOT_HERE, WorkshopChoice::check( $this->talleres(), array( 99 ), 2 ) );
	}

	/**
	 * Solapar: pisarse las horas el mismo día; sin hora no se prohíbe.
	 */
	public function test_clash_needs_the_same_day_and_overlapping_hours() {
		$a = array(
			'date'  => '2027-02-06',
			'start' => '15:00',
			'end'   => '16:15',
		);
		$this->assertTrue(
			WorkshopChoice::clash(
				$a,
				array_merge(
					$a,
					array(
						'start' => '16:00',
						'end'   => '17:00',
					)
				)
			)
		);
		$this->assertFalse(
			WorkshopChoice::clash(
				$a,
				array_merge(
					$a,
					array(
						'start' => '16:15',
						'end'   => '17:00',
					)
				)
			),
			'uno acaba cuando empieza el otro'
		);
		$this->assertFalse( WorkshopChoice::clash( $a, array_merge( $a, array( 'date' => '2027-02-13' ) ) ) );
		$this->assertFalse( WorkshopChoice::clash( $a, array_merge( $a, array( 'start' => '' ) ) ), 'sin hora no se sabe' );
		$this->assertTrue( WorkshopChoice::clash( $a, array_merge( $a, array( 'end' => '' ) ) ), 'empiezan a la vez' );
	}

	/**
	 * Lo que se lee, en castellano y con el número del evento.
	 */
	public function test_the_texts_say_the_rules() {
		$this->assertStringContainsString( 'hasta 2 talleres', WorkshopChoice::rules_text( 2 ) );
		$this->assertStringContainsString( 'un taller', WorkshopChoice::rules_text( 1 ) );
		$this->assertStringContainsString( 'mismo taller', WorkshopChoice::why( WorkshopChoice::REPEATED, 2 ) );
		$this->assertStringContainsString( '2 talleres', WorkshopChoice::why( WorkshopChoice::TOO_MANY, 2 ) );
		$this->assertSame( '', WorkshopChoice::why( 'sin_plazas', 2 ) );

		// «Un solo día» se añade a lo que ya se decía; por franjas se dice de otra manera.
		$this->assertStringContainsString( 'un solo día', WorkshopChoice::rules_text( 2, true ) );
		$this->assertStringContainsString( 'deja de aparecer', WorkshopChoice::rules_text( 2, true ), 'en la lista, el lleno no sale' );
		$this->assertStringContainsString( 'En cada franja', WorkshopChoice::rules_text( 2, false, true ) );
		$this->assertStringNotContainsString( 'deja de aparecer', WorkshopChoice::rules_text( 2, false, true ), 'por franjas, el lleno sale apagado' );
	}

	/**
	 * A una elección le falta un taller solo mientras quepa otro (ADR-0062).
	 */
	public function test_a_choice_is_short_only_while_another_workshop_fits() {
		$t = $this->talleres();

		$this->assertTrue( WorkshopChoice::missing( $t, array(), 1, 2, false, array( 10, 30 ) ), 'sin ninguno y con plazas, falta' );
		$this->assertFalse( WorkshopChoice::missing( $t, array( 10 ), 1, 2, false, array( 10, 30 ) ), 'en lista basta con uno' );
		$this->assertTrue( WorkshopChoice::missing( $t, array( 10 ), 2, 2, false, array( 10, 30 ) ), 'por franjas se piden los dos' );
		$this->assertFalse( WorkshopChoice::missing( $t, array( 10, 30 ), 2, 2, false, array( 10, 30 ) ) );

		// Lo que queda es otra sesión del suyo (11) o coincide en hora (20): no le falta nada.
		$this->assertFalse( WorkshopChoice::missing( $t, array( 10 ), 2, 2, false, array( 10, 11, 20 ) ) );
		// Con «un solo día», el que queda es de otro día; sin esa regla, sí cabe.
		$this->assertFalse( WorkshopChoice::missing( $t, array( 10 ), 2, 2, true, array( 10, 21 ) ) );
		$this->assertTrue( WorkshopChoice::missing( $t, array( 10 ), 2, 2, false, array( 10, 21 ) ) );

		$this->assertFalse( WorkshopChoice::missing( $t, array(), 2, 2, false, array() ), 'sin plazas en ninguno, a nadie le falta nada' );
		$this->assertFalse( WorkshopChoice::missing( $t, array( 10 ), 5, 1, false, array( 10, 30 ) ), 'nunca se pide más de lo que se puede elegir' );

		$this->assertStringStartsWith( 'Tiene que elegir un taller.', WorkshopChoice::rules_text( 1, false, false, true ) );
		$this->assertStringStartsWith( 'Tiene que elegir al menos un taller, y puede elegir hasta 2.', WorkshopChoice::rules_text( 2, false, false, true ) );
		$this->assertStringStartsWith( 'Tiene que elegir 2 talleres, uno por franja', WorkshopChoice::rules_text( 2, false, true, true ) );
		$this->assertStringContainsString( 'obligatorio', WorkshopChoice::why( WorkshopChoice::MISSING, 2 ) );
	}

	/**
	 * Con «un solo día», dos talleres de dos días no se eligen juntos; sin ella, sí (ADR-0060).
	 */
	public function test_one_day_refuses_workshops_of_two_days() {
		$talleres = $this->talleres();

		$this->assertSame( '', WorkshopChoice::check( $talleres, array( 10, 21 ), 2 ), 'sin la regla, dos días valen' );
		$this->assertSame( WorkshopChoice::OTHER_DAY, WorkshopChoice::check( $talleres, array( 10, 21 ), 2, true ) );
		$this->assertSame( '', WorkshopChoice::check( $talleres, array( 10, 30 ), 2, true ), 'el mismo día, en dos franjas' );
		$this->assertStringContainsString( 'un solo día', WorkshopChoice::why( WorkshopChoice::OTHER_DAY, 2 ) );
	}

	/**
	 * Los talleres, como un horario: los días en orden y, dentro, las franjas por su hora.
	 */
	public function test_slots_lay_the_workshops_out_by_day_and_time() {
		$sin_dia = array(
			40 => array(
				'title' => 'Sin fecha todavía',
				'date'  => '',
				'start' => '',
				'end'   => '',
			),
		);
		$franjas = WorkshopChoice::slots( $sin_dia + $this->talleres() );

		$this->assertSame( array( '2027-02-06', '2027-02-13', '' ), array_keys( $franjas ), 'lo que no tiene día, al final' );
		$this->assertSame(
			array(
				'15:00-16:15' => array( 10, 20 ),
				'16:30-17:45' => array( 11, 30 ),
			),
			$franjas['2027-02-06']
		);
		$this->assertSame( '15:00–16:15', WorkshopChoice::slot_label( '15:00-16:15' ) );
		$this->assertSame( '15:00', WorkshopChoice::slot_label( '15:00-' ) );
		$this->assertSame( 'Sin hora', WorkshopChoice::slot_label( '-' ) );
	}
}
