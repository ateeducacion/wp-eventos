<?php
/**
 * A range of days written the way Spanish writes it.
 *
 * @package Evt
 */

namespace Evt\Domain;

/**
 * Escribe las fechas de un evento en castellano.
 *
 * Hasta ahora la cabecera pública pegaba dos fechas sueltas con un «al» y las
 * pintaba con el formato del ajuste `date_format` del sitio, que por defecto es
 * el inglés `F j, Y`. El resultado, verificado en la portada de un evento, era
 * «Del septiembre 12, 2026 al septiembre 14, 2026». Y no se arregla cambiando
 * el ajuste: un intervalo en castellano no es dos fechas sueltas, porque el mes
 * y el año se dicen una sola vez cuando los dos días los comparten.
 *
 *   un solo día ............. «12 de septiembre de 2026»
 *   mismo mes y año ......... «Del 12 al 14 de septiembre de 2026»
 *   mismo año, otro mes ..... «Del 30 de septiembre al 2 de octubre de 2026»
 *   otro año ................ «Del 30 de diciembre de 2026 al 2 de enero de 2027»
 *   solo el primer día ...... «Desde el 12 de septiembre de 2026»
 *   fecha que no es fecha ... cadena vacía, y quien la pinta se calla la línea
 *
 * Pura salvo por los nombres de mes, que salen de `WP_Locale` y nunca de un
 * array escrito a mano: traducirlos aquí sería tener dos veces lo que
 * WordPress ya tiene traducido.
 */
final class DateRange {

	/**
	 * A range of days, written out.
	 *
	 * @param string $start First day, Y-m-d.
	 * @param string $end   Last day, Y-m-d ('' when there is none yet).
	 * @return string Empty when the first day is missing or is not a real date.
	 */
	public static function of( string $start, string $end = '' ): string {
		$desde = self::parts( $start );
		if ( array() === $desde ) {
			return '';
		}

		$hasta = self::parts( $end );
		if ( array() === $hasta ) {
			return 'Desde el ' . self::day( $desde );
		}

		// Un último día anterior al primero es una errata: el intervalo no se
		// invierte, se escribe el primer día y ya. Igual que hace EventState.
		if ( $hasta['n'] <= $desde['n'] ) {
			return self::day( $desde );
		}
		if ( $hasta['y'] !== $desde['y'] ) {
			return sprintf( 'Del %s al %s', self::day( $desde ), self::day( $hasta ) );
		}
		if ( $hasta['m'] !== $desde['m'] ) {
			return sprintf( 'Del %d de %s al %s', $desde['d'], self::month( $desde['m'] ), self::day( $hasta ) );
		}
		return sprintf( 'Del %d al %s', $desde['d'], self::day( $hasta ) );
	}

	/**
	 * The dates of an event: its loose days when it has them, its range when not.
	 *
	 * Un evento con días sueltos —dos viernes, dos sedes— los trae en su lista.
	 * Uno anterior, o uno importado, solo tiene inicio y fin, y se sigue
	 * escribiendo como el intervalo que era (ADR-0057).
	 *
	 * @param string|string[] $days  The days: a list, or comma-separated.
	 * @param string          $start First day, Y-m-d.
	 * @param string          $end   Last day, Y-m-d ('' when there is none yet).
	 * @return string
	 */
	public static function text( $days, string $start, string $end = '' ): string {
		$lista = self::days( $days );
		return array() === $lista ? self::of( $start, $end ) : self::of_days( $lista );
	}

	/**
	 * A list of days, written out.
	 *
	 * Seguidos son un intervalo; sueltos, se enumeran, y el mes y el año se
	 * dicen una vez:
	 *
	 *   seguidos ................ el intervalo de siempre: «Del 12 al 14 de septiembre de 2026»
	 *   sueltos, mismo mes ...... «6 y 13 de febrero de 2027»
	 *   sueltos, otro mes ....... «27 de febrero y 6 de marzo de 2027»
	 *   sueltos, otro año ....... «30 de diciembre de 2026 y 8 de enero de 2027»
	 *
	 * @param string[] $days Days, in any order.
	 * @return string Empty when none is a real date.
	 */
	public static function of_days( array $days ): string {
		$days = self::days( $days );
		if ( array() === $days ) {
			return '';
		}
		$primero = self::parts( (string) reset( $days ) );
		$ultimo  = self::parts( (string) end( $days ) );
		// Sin repetidos y en orden, son seguidos si entre el primero y el
		// último caben justo los que hay. Un solo día también lo es.
		if ( count( $days ) === 1 + (int) round( ( self::stamp( $ultimo ) - self::stamp( $primero ) ) / 86400 ) ) {
			return self::of( (string) reset( $days ), (string) end( $days ) );
		}

		$un_anio = $primero['y'] === $ultimo['y'];
		$meses   = array();
		foreach ( $days as $dia ) {
			$trozo                                      = self::parts( $dia );
			$meses[ $trozo['y'] * 100 + $trozo['m'] ][] = (string) $trozo['d'];
		}
		$frases = array();
		foreach ( $meses as $clave => $dias ) {
			$frases[] = self::enumerate( $dias ) . ' de ' . self::month( $clave % 100 ) . ( $un_anio ? '' : ' de ' . intdiv( $clave, 100 ) );
		}
		return self::enumerate( $frases ) . ( $un_anio ? ' de ' . $primero['y'] : '' );
	}

	/**
	 * A list of days, clean: Y-m-d, in calendar order, without repeats.
	 *
	 * @param string|string[] $days A list, or comma-separated; each typed the Spanish way or as Y-m-d.
	 * @return string[] What is not a real date is dropped.
	 */
	public static function days( $days ): array {
		$out = array();
		foreach ( is_array( $days ) ? $days : explode( ',', (string) $days ) as $dia ) {
			$trozo = self::parts( self::iso( (string) $dia ) );
			if ( array() !== $trozo ) {
				$out[ $trozo['n'] ] = sprintf( '%04d-%02d-%02d', $trozo['y'], $trozo['m'], $trozo['d'] );
			}
		}
		ksort( $out );
		return array_values( $out );
	}

	/**
	 * Every day from the first to the last, both included.
	 *
	 * Es como se enseña, día a día, un evento que solo tiene inicio y fin.
	 *
	 * ponytail: un intervalo de más de dos meses se queda en su primer y su
	 * último día, para no abrir cien casillas; si llega a hacer falta, que el
	 * formulario admita también intervalos.
	 *
	 * @param string $start First day, Y-m-d.
	 * @param string $end   Last day, Y-m-d ('' or earlier than the first: just the first).
	 * @return string[]
	 */
	public static function between( string $start, string $end ): array {
		$primero = self::parts( $start );
		$ultimo  = self::parts( $end );
		if ( array() === $primero ) {
			return array();
		}
		if ( array() === $ultimo || $ultimo['n'] <= $primero['n'] ) {
			return self::days( array( $start ) );
		}
		$desde = self::stamp( $primero );
		$hasta = self::stamp( $ultimo );
		if ( $hasta - $desde > 62 * 86400 ) {
			return self::days( array( $start, $end ) );
		}
		$todos = array();
		for ( $t = $desde; $t <= $hasta; $t += 86400 ) {
			$todos[] = gmdate( 'Y-m-d', $t );
		}
		return $todos;
	}

	/**
	 * A day typed the Spanish way —«6/2/2027»—, as Y-m-d.
	 *
	 * Los campos de fecha del taller son `<input type="date">` y mandan
	 * AAAA-MM-DD (ADR-0058); esta es la red para el navegador que lo degrade a
	 * un campo de texto, donde la fecha llega como la teclee cada cual.
	 *
	 * @param string $typed Day, month and year with `/`, `-` or `.`; or already Y-m-d.
	 * @return string Y-m-d, or the same text when it is not a day: whoever validates rejects it.
	 */
	public static function iso( string $typed ): string {
		$typed = trim( $typed );
		if ( 1 !== preg_match( '/^(\d{1,2})\s*[\/.\-]\s*(\d{1,2})\s*[\/.\-]\s*(\d{2}|\d{4})$/', $typed, $trozos ) ) {
			return $typed;
		}
		$anio = (int) $trozos[3] + ( 2 === strlen( $trozos[3] ) ? 2000 : 0 );
		if ( ! checkdate( (int) $trozos[2], (int) $trozos[1], $anio ) ) {
			return $typed;
		}
		return sprintf( '%04d-%02d-%02d', $anio, $trozos[2], $trozos[1] );
	}

	/**
	 * «a», «a y b», «a, b y c».
	 *
	 * @param string[] $cosas Things to list.
	 * @return string
	 */
	private static function enumerate( array $cosas ): string {
		$ultima = (string) array_pop( $cosas );
		return array() === $cosas ? $ultima : implode( ', ', $cosas ) . ' y ' . $ultima;
	}

	/**
	 * A day as a number of seconds, to count the days between two.
	 *
	 * @param array{n:int,y:int,m:int,d:int} $day What parts() returned.
	 * @return int
	 */
	private static function stamp( array $day ): int {
		return (int) gmmktime( 0, 0, 0, $day['m'], $day['d'], $day['y'] );
	}

	/**
	 * One day, written in full.
	 *
	 * @param array{n:int,y:int,m:int,d:int} $day What parts() returned.
	 * @return string
	 */
	private static function day( array $day ): string {
		return sprintf( '%d de %s de %d', $day['d'], self::month( $day['m'] ), $day['y'] );
	}

	/**
	 * Year, month and day of a Y-m-d string.
	 *
	 * `n` es la fecha como número comparable (20260912): las que llegan de la
	 * migración no siempre traen el cero de relleno, así que comparar cadenas
	 * pondría el 9 después del 10.
	 *
	 * @param string $ymd Day, Y-m-d.
	 * @return array{n:int,y:int,m:int,d:int}|array{} Empty when it is not a real date.
	 */
	private static function parts( string $ymd ): array {
		if ( 1 !== preg_match( '/^(\d{4})-(\d{1,2})-(\d{1,2})$/', trim( $ymd ), $trozos ) ) {
			return array();
		}

		$anio = (int) $trozos[1];
		$mes  = (int) $trozos[2];
		$dia  = (int) $trozos[3];
		if ( ! checkdate( $mes, $dia, $anio ) ) {
			return array();
		}

		return array(
			'n' => $anio * 10000 + $mes * 100 + $dia,
			'y' => $anio,
			'm' => $mes,
			'd' => $dia,
		);
	}

	/**
	 * The name of a month, as the locale writes it.
	 *
	 * En castellano los meses van en minúscula, y el resto de la frase —«Del»,
	 * «al», «de»— ya está en castellano, así que se pasa a minúscula lo que
	 * devuelva la locale.
	 *
	 * @param int $month Month, 1-12.
	 * @return string
	 */
	private static function month( int $month ): string {
		global $wp_locale;
		return mb_strtolower( (string) $wp_locale->get_month( $month ), 'UTF-8' );
	}
}
