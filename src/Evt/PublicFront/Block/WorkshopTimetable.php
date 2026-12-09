<?php
/**
 * The workshops of the signup block, laid out as a timetable.
 *
 * @package Evt
 */

namespace Evt\PublicFront\Block;

use Evt\Domain\DateRange;
use Evt\Domain\WorkshopChoice;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\SignupForm;
use Evt\PublicFront\WorkshopRule;

/**
 * Los talleres por día y por franja: una lista bajo cada franja o un cuadrante (ADR-0060).
 *
 * No es un bloque de la página: es la parte del de inscripción
 * ({@see SignupBlock}) que dibuja el horario, y solo pinta. Cada franja es un
 * grupo de botones de radio con su «ninguno»: que se elija uno por franja lo
 * hace el propio formulario, sin regla nueva. El mismo armazón sirve a los dos
 * dibujos.
 *
 * Por franjas, cada taller es una tarjeta que se pulsa entera, con sus plazas
 * a la derecha, y debajo va «Su elección», que escribe el guion (ADR-0060,
 * adenda). Los pasos los numera la hoja de estilos, que solo cuenta lo que se
 * ve: con la pregunta del día delante, las franjas empiezan en el 2.
 */
final class WorkshopTimetable {

	/**
	 * The workshops of an event as a timetable, for one person choosing.
	 *
	 * Con «un solo día» y talleres en más de uno, se pregunta primero cuál. La
	 * pregunta **nace oculta** y la enseña el guion, porque sin él no haría
	 * nada: entonces salen todos los días, uno debajo de otro, y quien rechaza
	 * lo que no vale es el servidor, que es quien manda siempre.
	 *
	 * Si elegir es obligatorio (ADR-0062), el día cuyas franjas caben en lo
	 * que cada persona puede elegir lo lleva marcado, y el guion quita ahí el
	 * «ninguno» y pide un taller en cada franja. Sin guion el «ninguno» sigue
	 * a la vista y quien dice que falta un taller es el servidor.
	 *
	 * @param int $evento Event post ID.
	 * @param int $mia    Registration choosing, 0 for a new signup.
	 * @return string
	 */
	public static function html( int $evento, int $mia ): string {
		$opciones = array();
		foreach ( Registrations::choices( $evento, $mia, true ) as $taller ) {
			$opciones[ $taller['id'] ] = $taller;
		}
		// Un horario entero apagado no le sirve a nadie: se dice y ya.
		if ( ! in_array( false, array_column( $opciones, 'full' ), true ) ) {
			return '<p class="evt-ins__sin-talleres alert alert-warning">Ahora mismo no queda ningún taller con plazas libres.</p>';
		}

		$un_dia  = Registrations::one_day( $evento );
		$rejilla = RegistrationMetaKeys::VIEW_GRID === SignupForm::workshop_view( $evento );
		$dias    = WorkshopChoice::slots( $opciones );
		$rotulos = self::day_labels( $dias, $opciones );
		$varios  = count( $dias ) > 1;
		$caben   = self::one_in_each( $evento, $dias, $un_dia );
		$obliga  = WorkshopRule::required( $evento );

		$html = '<fieldset class="evt-ins__talleres evt-tall mb-3" data-evt-talleres><legend class="h5">Talleres</legend>'
			. self::instructions( $evento, $un_dia );
		if ( $un_dia && $varios ) {
			$html .= self::day_question( $rotulos, $opciones );
		}

		$n = 0;
		foreach ( $dias as $dia => $franjas ) {
			$rotulo = implode( ' – ', array_filter( $rotulos[ $dia ], 'strlen' ) );
			$html  .= '<section class="evt-tall__dia" data-evt-talleres-dia="' . esc_attr( (string) $dia ) . '"' . ( $obliga && $caben[ $dia ] ? ' data-evt-talleres-obligatorio' : '' ) . '>';
			if ( $varios ) {
				$html .= '<h3 class="evt-tall__fecha h6">' . esc_html( $rotulo ) . '</h3>';
			}
			$html .= $rejilla
				? self::slots_grid( $franjas, $opciones, $n, $rotulos[ $dia ][0], $rotulo )
				: self::slots_lists( $franjas, $opciones, $n, $rotulos[ $dia ][0], $caben[ $dia ] );
			$html .= '</section>';
			$n    += count( $franjas );
		}
		// «Su elección» la escribe el guion; sin él no hay nada que resumir.
		if ( ! $rejilla ) {
			$html .= '<div class="evt-tall__resumen" data-evt-talleres-resumen hidden><p class="evt-tall__resumen-titulo">Su elección</p><dl></dl>'
				. '<p class="evt-tall__estado" data-evt-talleres-estado role="status"></p></div>';
		}

		$js = Assets::contents( 'js/evt-talleres.js' );
		return $html . '</fieldset>' . ( '' !== $js ? '<script>' . $js . '</script>' : '' );
	}

	/**
	 * The days where a person can take a workshop in every slot.
	 *
	 * Es así cuando las franjas caben en lo que cada persona puede elegir: a
	 * quien asiste un solo día le cuentan las de ese día; si no, las de todos.
	 * Esos son los días que piden un taller en cada franja cuando elegir es
	 * obligatorio (ADR-0062) —con más franjas que el tope no se puede pedir
	 * «una en cada»—, y en los que una franja es «el primer taller» o «el
	 * segundo».
	 *
	 * @param int                                 $evento Event post ID.
	 * @param array<string, array<string, int[]>> $dias   Day => time slot => workshop IDs.
	 * @param bool                                $un_dia Whether each person comes one day only.
	 * @return array<string, bool> Day => whether it fits.
	 */
	private static function one_in_each( int $evento, array $dias, bool $un_dia ): array {
		$tope  = Registrations::max_workshops( $evento );
		$todas = array_sum( array_map( 'count', $dias ) );
		$caben = array();
		foreach ( $dias as $dia => $franjas ) {
			$caben[ $dia ] = ( $un_dia ? count( $franjas ) : $todas ) <= $tope;
		}
		return $caben;
	}

	/**
	 * What the event says about choosing, and then the rules, which add themselves.
	 *
	 * @param int  $evento Event post ID.
	 * @param bool $un_dia Whether each person comes one day only.
	 * @return string
	 */
	private static function instructions( int $evento, bool $un_dia ): string {
		$ayuda = trim( (string) get_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, true ) );
		return '<div class="evt-ins__instrucciones form-text mb-2">'
			. ( '' !== $ayuda ? wp_kses_post( wpautop( esc_html( $ayuda ) ) ) : '' )
			. '<p>' . esc_html( WorkshopChoice::rules_text( Registrations::max_workshops( $evento ), $un_dia, true, WorkshopRule::required( $evento ) ) ) . '</p></div>';
	}

	/**
	 * How each day is called: its venue, when all its workshops share one, and its date.
	 *
	 * Como en la página del programa: el sitio se dice una vez, arriba, y no
	 * en cada taller.
	 *
	 * @param array<string, array<string, int[]>> $dias     Day => slot => workshop IDs.
	 * @param array<int, array<string, mixed>>    $opciones Workshops by ID.
	 * @return array<string, array{0:string, 1:string}> Day => venue ('' when they differ) and date.
	 */
	private static function day_labels( array $dias, array $opciones ): array {
		$rotulos = array();
		foreach ( $dias as $dia => $franjas ) {
			$sitios = array();
			foreach ( array_merge( ...array_values( $franjas ) ) as $id ) {
				$sitios[ $opciones[ $id ]['venue'] ] = true;
			}
			$rotulos[ $dia ] = array(
				1 === count( $sitios ) ? (string) key( $sitios ) : '',
				'' === (string) $dia ? 'Sin día asignado' : DateRange::of( (string) $dia, (string) $dia ),
			);
		}
		return $rotulos;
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

		$html = '<fieldset class="evt-tall__dias mb-3" data-evt-talleres-dias hidden><legend class="evt-tall__paso h6">¿Qué día viene?</legend><div class="evt-tall__tarjetas">';
		$i    = 0;
		foreach ( $rotulos as $dia => $rotulo ) {
			// La sede, si el día tiene una sola, y debajo la fecha.
			$lineas = array_values( array_filter( $rotulo, 'strlen' ) );
			$html  .= sprintf(
				'<label class="evt-opcion evt-tall__opcion"><input class="form-check-input" type="radio" id="evt-tall-dia-%1$d" name="evt_workshop_day" value="%2$s"%4$s data-evt-rotulo="%3$s"> <span class="evt-tall__texto"><strong class="evt-tall__titulo">%5$s</strong>%6$s</span></label>',
				$i,
				esc_attr( (string) $dia ),
				esc_attr( implode( ' – ', $lineas ) ),
				(string) $dia === $suyo ? ' checked' : '',
				esc_html( $lineas[0] ),
				isset( $lineas[1] ) ? '<span class="evt-tall__sub">' . esc_html( $lineas[1] ) . '</span>' : ''
			);
			++$i;
		}
		return $html . '</div></fieldset>';
	}

	/**
	 * One day by slots: under each time slot, its workshops as cards.
	 *
	 * La tarjeta entera es la etiqueta del botón de radio: se pulsa en cualquier
	 * sitio, que en un móvil el círculo solo es poco blanco. El hueco del
	 * motivo lo rellena el guion cuando apaga un taller ya elegido en otra
	 * franja.
	 *
	 * @param array<string, int[]>             $franjas  Slot => workshop IDs.
	 * @param array<int, array<string, mixed>> $opciones Workshops by ID.
	 * @param int                              $n        Number of the first slot, for the field names.
	 * @param string                           $sitio    Venue all of them share, not to repeat it.
	 * @param bool                             $una_cada Whether a person can take one in every slot of this day.
	 * @return string
	 */
	private static function slots_lists( array $franjas, array $opciones, int $n, string $sitio, bool $una_cada ): string {
		$html = '';
		$i    = 0;
		foreach ( $franjas as $franja => $ids ) {
			$html .= '<fieldset class="evt-tall__franja mb-3"><legend class="evt-tall__paso h6">'
				. esc_html( $una_cada ? self::slot_title( $i, count( $franjas ) ) : 'Franja' )
				. ' <span class="evt-tall__hora">' . esc_html( WorkshopChoice::slot_label( (string) $franja ) ) . '</span></legend>';
			$html .= sprintf(
				'<label class="evt-opcion evt-tall__opcion"><input class="form-check-input" type="radio" id="evt-taller-%1$d-0" name="%2$s" value="0"%3$s> <span class="evt-tall__texto"><span class="evt-tall__titulo">Ninguno en esta franja</span></span></label>',
				$n,
				esc_attr( self::slot_name( $n ) ),
				self::none_chosen( $ids, $opciones ) ? ' checked' : ''
			);
			foreach ( $ids as $id ) {
				$taller = $opciones[ $id ];
				$html  .= sprintf(
					'<label class="evt-opcion evt-tall__opcion"><input class="form-check-input" type="radio" id="evt-taller-%1$d" name="%2$s" value="%1$d"%3$s> <span class="evt-tall__texto"><span class="evt-tall__titulo">%4$s</span>%5$s<span class="evt-tall__motivo" hidden></span></span> %6$s</label>',
					$id,
					esc_attr( self::slot_name( $n ) ),
					self::slot_state( $taller ),
					esc_html( $taller['title'] ),
					'' !== $taller['venue'] && $taller['venue'] !== $sitio ? '<span class="evt-taller__cuando">' . esc_html( $taller['venue'] ) . '</span>' : '',
					SignupBlock::seats( $taller )
				);
			}
			$html .= '</fieldset>';
			++$n;
			++$i;
		}
		return $html;
	}

	/**
	 * «Primer taller», «Segundo taller»: what a slot is called when one is taken in each.
	 *
	 * Solo vale donde a cada persona le cabe un taller por franja: si hay más
	 * franjas que talleres puede elegir, la franja no es «su segundo taller» y
	 * se queda en «Franja».
	 *
	 * @param int $i     Position of the slot in its day, from 0.
	 * @param int $total Slots of that day.
	 * @return string
	 */
	private static function slot_title( int $i, int $total ): string {
		$ordinales = array( 'Primer', 'Segundo', 'Tercer', 'Cuarto', 'Quinto', 'Sexto' );
		if ( 1 === $total ) {
			return 'Taller';
		}
		return isset( $ordinales[ $i ] ) ? $ordinales[ $i ] . ' taller' : 'Taller ' . ( $i + 1 );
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
	 * sesiones del taller que se acaba de elegir, y con `data-evt-hora` dice a
	 * qué hora es la que ya se tiene.
	 *
	 * @param array<string, mixed> $taller One of Registrations::choices().
	 * @return string
	 */
	private static function slot_state( array $taller ): string {
		return ' data-evt-taller="' . esc_attr( WorkshopChoice::key( (string) $taller['title'] ) ) . '"'
			. ( $taller['mine'] ? ' checked' : '' )
			. ( $taller['full'] ? ' disabled data-evt-completo' : '' )
			. ' data-evt-hora="' . esc_attr( (string) $taller['start'] ) . '"';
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
}
