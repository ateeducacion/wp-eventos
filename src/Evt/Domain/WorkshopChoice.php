<?php
/**
 * The rules of choosing workshops: how many, never the same twice, never at once.
 *
 * @package Evt
 */

namespace Evt\Domain;

/**
 * Las reglas de elegir taller, sin WordPress (ADR-0050).
 *
 * Un evento dice **cuántos** talleres puede elegir cada persona —uno, si no
 * dice nada—. Y hay dos cosas que no se pueden hacer nunca, se elijan los que
 * se elijan:
 *
 * - **Repetir taller.** Un taller que se da dos veces son dos actividades con
 *   el **mismo título** y distinta hora. Nadie entra en las dos sesiones:
 *   se apunta a una y deja la plaza de la otra a quien no la tiene.
 * - **Estar en dos sitios a la vez.** Dos talleres del mismo día cuyas horas se
 *   pisan no se eligen juntos.
 *
 * Y una que el evento puede pedir (ADR-0060): **asistir un solo día**. Una
 * jornada que se repite en dos sedes, cada una en su fecha, no quiere a nadie
 * con un taller en cada una.
 *
 * Y otra que es del evento salvo que diga lo contrario (ADR-0062): **elegir es
 * obligatorio** mientras se pueda. {@see self::missing()} dice si a una
 * elección le falta un taller que la persona todavía podía coger.
 *
 * {@see self::slots()} ordena los talleres por día y franja horaria, que es
 * como se enseñan para elegir cuando el evento lo pide; no añade ninguna regla:
 * dos talleres de la misma franja ya chocaban por la hora.
 *
 * Que el mismo taller se reconozca por el título y no por un campo «es otra
 * sesión de» es la decisión: no hay nada nuevo que rellenar, y el título es lo
 * que la persona ve y lo que la organización ya escribe igual.
 *
 * El aforo no está aquí: contar plazas pide la base de datos y un candado, y
 * es de {@see \Evt\PublicFront\Registrations::seat()}.
 */
final class WorkshopChoice {

	/**
	 * Too many workshops for this event.
	 */
	public const TOO_MANY = 'demasiados';

	/**
	 * Two sessions of the same workshop.
	 */
	public const REPEATED = 'repetido';

	/**
	 * Two workshops at the same time.
	 */
	public const CLASH = 'solapa';

	/**
	 * Workshops of two days, in an event where people come one day only.
	 */
	public const OTHER_DAY = 'otro_dia';

	/**
	 * Not a workshop of this event.
	 */
	public const NOT_HERE = 'no_es_un_taller_del_evento';

	/**
	 * Fewer workshops than this person had to choose, and could.
	 */
	public const MISSING = 'falta';

	/**
	 * The workshop IDs a stored or submitted value holds, in order, without repeats.
	 *
	 * Admite lo que se guardaba antes —un solo número— y lo que se guarda ahora
	 * —una lista separada por comas—, y lo que llega de un formulario: un
	 * número, o una lista de ellos. El 0 de «ninguno» no es un taller.
	 *
	 * @param mixed $value Stored or submitted value.
	 * @return int[]
	 */
	public static function ids( $value ): array {
		if ( is_array( $value ) ) {
			$trozos = $value;
		} elseif ( is_scalar( $value ) ) {
			$trozos = explode( ',', (string) $value );
		} else {
			$trozos = array();
		}

		$out = array();
		foreach ( $trozos as $trozo ) {
			$id = is_scalar( $trozo ) ? (int) trim( (string) $trozo ) : 0;
			if ( $id > 0 && ! in_array( $id, $out, true ) ) {
				$out[] = $id;
			}
		}
		return $out;
	}

	/**
	 * A list of workshop IDs as it is stored.
	 *
	 * @param int[] $ids Workshop IDs.
	 * @return string
	 */
	public static function store( array $ids ): string {
		return implode( ',', self::ids( $ids ) );
	}

	/**
	 * How many workshops one person may choose, from the stored setting.
	 *
	 * Sin ajuste, uno: es lo que había antes de que se pudiera elegir más.
	 *
	 * @param mixed $value Stored value.
	 * @return int At least 1.
	 */
	public static function max( $value ): int {
		$n = is_scalar( $value ) ? (int) $value : 0;
		return max( 1, $n );
	}

	/**
	 * Whether a choice is allowed, and if not, why.
	 *
	 * @param array<int, array<string, string>> $workshops Workshops of the event: id => {title, date, start, end}.
	 * @param int[]                             $chosen    Workshop IDs chosen.
	 * @param int                               $max       How many may be chosen.
	 * @param bool                              $one_day   Whether every workshop has to be on the same day.
	 * @return string '' when allowed; one of the error constants otherwise.
	 */
	public static function check( array $workshops, array $chosen, int $max, bool $one_day = false ): string {
		$chosen = self::ids( $chosen );

		foreach ( $chosen as $id ) {
			if ( ! isset( $workshops[ $id ] ) ) {
				return self::NOT_HERE;
			}
		}
		if ( count( $chosen ) > max( 1, $max ) ) {
			return self::TOO_MANY;
		}

		$n = count( $chosen );
		for ( $i = 0; $i < $n; $i++ ) {
			for ( $j = $i + 1; $j < $n; $j++ ) {
				$a = $workshops[ $chosen[ $i ] ];
				$b = $workshops[ $chosen[ $j ] ];
				// El día va primero: es el error que explica los demás.
				if ( $one_day && (string) ( $a['date'] ?? '' ) !== (string) ( $b['date'] ?? '' ) ) {
					return self::OTHER_DAY;
				}
				if ( self::key( (string) ( $a['title'] ?? '' ) ) === self::key( (string) ( $b['title'] ?? '' ) ) ) {
					return self::REPEATED;
				}
				if ( self::clash( $a, $b ) ) {
					return self::CLASH;
				}
			}
		}
		return '';
	}

	/**
	 * Whether a choice is short of a workshop this person still could take.
	 *
	 * «Obligatorio» no puede ser «imposible»: a quien ya no le cabe ninguno más
	 * —porque no quedan plazas, o porque lo que queda choca con lo que tiene o
	 * es de otro día— no le falta nada. Por eso no se cuenta: se prueba a
	 * añadir cada taller con plaza y se mira si las reglas lo dejarían.
	 *
	 * @param array<int, array<string, string>> $workshops Workshops of the event: id => {title, date, start, end}.
	 * @param int[]                             $chosen    Workshop IDs chosen.
	 * @param int                               $needed    How many this person has to choose.
	 * @param int                               $max       How many may be chosen.
	 * @param bool                              $one_day   Whether every workshop has to be on the same day.
	 * @param int[]                             $open      Workshops with a seat for this person.
	 * @return bool
	 */
	public static function missing( array $workshops, array $chosen, int $needed, int $max, bool $one_day, array $open ): bool {
		$chosen = self::ids( $chosen );
		if ( count( $chosen ) >= min( $needed, max( 1, $max ) ) ) {
			return false;
		}
		foreach ( array_diff( self::ids( $open ), $chosen ) as $id ) {
			if ( '' === self::check( $workshops, array_merge( $chosen, array( $id ) ), $max, $one_day ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * The workshops laid out as a timetable: day, then time slot, then workshops.
	 *
	 * Una franja es un inicio y un fin **iguales**: los talleres de las 15:15 a
	 * las 16:30 son una, y los de las 16:45 a las 18:00, otra. No se guarda en
	 * ningún sitio: sale del día y de las horas que cada taller ya tiene. Los
	 * días van en orden y, dentro, las franjas por su hora; lo que no tiene día
	 * queda al final.
	 *
	 * @param array<int, array<string, mixed>> $workshops Workshops: id => {date, start, end}.
	 * @return array<string, array<string, int[]>> Day (Y-m-d, or '') => slot («15:15-16:30») => workshop IDs.
	 */
	public static function slots( array $workshops ): array {
		$out = array();
		foreach ( $workshops as $id => $taller ) {
			$dia    = (string) ( $taller['date'] ?? '' );
			$franja = (string) ( $taller['start'] ?? '' ) . '-' . (string) ( $taller['end'] ?? '' );

			$out[ $dia ][ $franja ][] = (int) $id;
		}
		ksort( $out );
		if ( isset( $out[''] ) ) {
			$sin_dia = $out[''];
			unset( $out[''] );
			$out[''] = $sin_dia;
		}
		foreach ( $out as $dia => $franjas ) {
			ksort( $franjas );
			$out[ $dia ] = $franjas;
		}
		return $out;
	}

	/**
	 * A time slot as people read it: «15:15–16:30».
	 *
	 * @param string $slot Slot key of {@see self::slots()}.
	 * @return string
	 */
	public static function slot_label( string $slot ): string {
		$horas = array_values( array_filter( explode( '-', $slot ), 'strlen' ) );
		return array() === $horas ? 'Sin hora' : implode( '–', $horas );
	}

	/**
	 * Whether two workshops happen at the same time.
	 *
	 * El mismo día y con las horas pisándose. Sin hora de fin, el taller dura
	 * un instante: solo choca con otro que empiece a la vez o lo contenga. Sin
	 * hora de inicio no se sabe, y lo que no se sabe no se prohíbe.
	 *
	 * @param array<string, string> $a One workshop: date, start, end.
	 * @param array<string, string> $b The other.
	 * @return bool
	 */
	public static function clash( array $a, array $b ): bool {
		if ( (string) ( $a['date'] ?? '' ) !== (string) ( $b['date'] ?? '' ) ) {
			return false;
		}
		$a_desde = self::minutes( (string) ( $a['start'] ?? '' ) );
		$b_desde = self::minutes( (string) ( $b['start'] ?? '' ) );
		if ( null === $a_desde || null === $b_desde ) {
			return false;
		}
		$a_hasta = self::minutes( (string) ( $a['end'] ?? '' ) ) ?? $a_desde;
		$b_hasta = self::minutes( (string) ( $b['end'] ?? '' ) ) ?? $b_desde;

		if ( $a_desde === $b_desde ) {
			return true;
		}
		return $a_desde < $b_hasta && $b_desde < $a_hasta;
	}

	/**
	 * The title of a workshop, folded so that two sessions compare equal.
	 *
	 * Sin mayúsculas, sin tildes y con los espacios en uno: «Primeros
	 * auxilios» y «primeros  Auxilios» son el mismo taller.
	 *
	 * @param string $title Title.
	 * @return string
	 */
	public static function key( string $title ): string {
		$title = strtr(
			$title,
			array(
				'á' => 'a',
				'é' => 'e',
				'í' => 'i',
				'ó' => 'o',
				'ú' => 'u',
				'ü' => 'u',
				'ñ' => 'n',
				'Á' => 'a',
				'É' => 'e',
				'Í' => 'i',
				'Ó' => 'o',
				'Ú' => 'u',
				'Ü' => 'u',
				'Ñ' => 'n',
			)
		);
		$title = function_exists( 'mb_strtolower' ) ? mb_strtolower( $title, 'UTF-8' ) : strtolower( $title );
		return trim( (string) preg_replace( '/\s+/u', ' ', $title ) );
	}

	/**
	 * Why a choice was refused, in Spanish, for the person choosing.
	 *
	 * @param string $error Error code.
	 * @param int    $max   How many may be chosen.
	 * @return string
	 */
	public static function why( string $error, int $max ): string {
		$textos = array(
			self::TOO_MANY  => 1 === $max
				? 'En este evento solo se elige un taller.'
				: sprintf( 'En este evento se eligen como mucho %d talleres.', $max ),
			self::REPEATED  => 'Ha elegido dos sesiones del mismo taller. Elija solo una: la otra plaza es para quien todavía no lo tiene.',
			self::CLASH     => 'Ha elegido dos talleres que coinciden en hora. Elija uno de los dos.',
			self::OTHER_DAY => 'Ha elegido talleres de dos días distintos, y a este evento se asiste un solo día. Elija todos sus talleres del mismo día.',
			self::NOT_HERE  => 'Ese taller no es de este evento.',
			self::MISSING   => 'Le falta algún taller por elegir: en este evento es obligatorio elegir taller mientras queden plazas.',
		);
		return $textos[ $error ] ?? '';
	}

	/**
	 * The instructions every choice of workshops shows, from the settings.
	 *
	 * Por franjas se dicen de otra manera: ahí un taller completo no
	 * desaparece, sale apagado, y «a la vez» es «en la misma franja».
	 *
	 * @param int  $max      How many may be chosen.
	 * @param bool $one_day  Whether every workshop has to be on the same day.
	 * @param bool $by_slots Whether they are shown by time slot.
	 * @param bool $required Whether choosing is compulsory (ADR-0062).
	 * @return string
	 */
	public static function rules_text( int $max, bool $one_day = false, bool $by_slots = false, bool $required = false ): string {
		$cuantos = $required ? self::how_many( $max, $by_slots ) : sprintf( 'Puede elegir hasta %d talleres.', $max );
		if ( 1 === $max ) {
			$cuantos = $required ? 'Tiene que elegir un taller.' : 'Puede elegir un taller.';
		}
		if ( $one_day ) {
			$cuantos .= ' Se asiste un solo día: todos sus talleres tienen que ser del mismo.';
		}
		if ( $by_slots ) {
			return $cuantos . ' En cada franja se elige uno como mucho, y un taller que se repite en dos franjas se hace solo en una.'
				. ' Mientras el plazo esté abierto puede cambiar su elección; en un taller completo ya no quedan plazas.';
		}
		return $cuantos . ' Si un taller se repite en dos horarios, apúntese solo a una sesión;'
			. ' y no puede elegir dos talleres que coincidan en hora.'
			. ' Mientras el plazo esté abierto puede cambiar su elección; un taller lleno deja de aparecer.';
	}

	/**
	 * How many workshops have to be chosen, said for somebody choosing several.
	 *
	 * En lista basta con uno: ahí «Talleres por persona» es un tope. Por
	 * franjas es la cuenta: uno en cada una, mientras quepa.
	 *
	 * @param int  $max      How many may be chosen.
	 * @param bool $by_slots Whether they are shown by time slot.
	 * @return string
	 */
	private static function how_many( int $max, bool $by_slots ): string {
		return $by_slots
			? sprintf( 'Tiene que elegir %d talleres, uno por franja, mientras queden plazas.', $max )
			: sprintf( 'Tiene que elegir al menos un taller, y puede elegir hasta %d.', $max );
	}

	/**
	 * A time «H:i» as minutes since midnight, or null.
	 *
	 * @param string $hhmm Time.
	 * @return int|null
	 */
	private static function minutes( string $hhmm ): ?int {
		if ( ! preg_match( '/^(\d{1,2}):(\d{2})/', trim( $hhmm ), $m ) ) {
			return null;
		}
		return (int) $m[1] * 60 + (int) $m[2];
	}
}
