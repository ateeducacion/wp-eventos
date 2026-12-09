<?php
/**
 * The parrilla of the programme page, read by time slots.
 *
 * @package Evt
 */

namespace Evt\PublicFront\Block;

use Evt\Domain\DateRange;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\Assets;
use Evt\PublicFront\Programme;

/**
 * La parrilla del programa, por franjas: la hora delante y lo que va a la vez, junto (ADR-0064).
 *
 * No es un bloque de la página: es la parte de {@see ProgrammeBlock} que pinta
 * la sección `programa`, y solo pinta. Cada panel es un día y una sede, como
 * decidió ADR-0024, en pestañas o en acordeón; dentro, una fila por franja con
 * la hora a la izquierda. Los talleres que empiezan y acaban a la vez son una
 * sola fila, «Talleres simultáneos», con su lista dentro: diez talleres a la
 * misma hora dejan de ser diez filas iguales.
 *
 * La descripción de cada actividad va plegada en un `<details>`, que no
 * necesita guion. La barra de arriba —filtro por tipo, plegar o desplegar todo
 * y el buscador— sí lo necesita: nace oculta y la enseña él.
 */
final class ProgrammeGrid {

	/**
	 * Sessions a programme needs before a search box is worth its place.
	 */
	private const SEARCH_FROM = 8;

	/**
	 * Words of a description behind «Info»; the rest is in the detail page.
	 */
	private const INFO_WORDS = 60;

	/**
	 * The parrilla: one panel per day and sede, in tabs or in an accordion.
	 *
	 * Sin guion las pestañas son los días uno debajo de otro, que se leen
	 * igual; el acordeón es `<details>` y no necesita ninguno. Lo que no tiene
	 * fecha no sale: no hay pestaña donde ponerlo.
	 *
	 * La clase `programa-estandar` es la que tenía la parrilla del sistema
	 * anterior. El CSS a medida de los eventos que escribieron su programa a
	 * mano la esconde, y tiene que seguir haciéndolo.
	 *
	 * @param int $evento Event.
	 * @return string
	 */
	public static function html( int $evento ): string {
		$dias = self::days( $evento );
		if ( array() === $dias ) {
			return '';
		}
		$acordeon = EventMetaKeys::LAYOUT_ACCORDION === (string) get_post_meta( $evento, EventMetaKeys::PROGRAMME_LAYOUT, true );
		$barra    = self::toolbar( $dias );
		$c        = array(
			'evento'   => $evento,
			'fichas'   => ProgrammeBlock::section( $evento, 'actividades' ),
			'acordeon' => $acordeon,
			'barra'    => '' !== $barra,
		);

		$html    = '<div class="evt-ev__programa' . ( $acordeon ? ' evt-ev__programa--acordeon' : '' ) . ' programa-estandar" data-evt-programa'
			. ( $acordeon ? '' : ' data-evt-pestanas' ) . '>' . $barra;
		$primero = true;
		foreach ( $dias as $dia ) {
			foreach ( (array) $dia['venues'] as $sede ) {
				$html   .= self::panel( $c, (string) $dia['date'], $sede, $primero );
				$primero = false;
			}
		}

		// El guion monta las pestañas y mueve la barra: en acordeón y sin
		// barra no tiene nada que hacer, y no viaja.
		$js = $acordeon && '' === $barra ? '' : Assets::contents( 'js/evt-evento.js' );
		return $html . '</div>' . ( '' !== $js ? '<script>' . $js . '</script>' : '' );
	}

	/**
	 * The days with something published in them, each with its sedes.
	 *
	 * @param int $evento Event.
	 * @return array<int, array<string, mixed>>
	 */
	private static function days( int $evento ): array {
		$out = array();
		foreach ( Programme::grid( $evento ) as $dia ) {
			$sedes = array();
			foreach ( '' === (string) $dia['date'] ? array() : (array) $dia['venues'] as $sede ) {
				$sede['rows'] = array_values(
					array_filter(
						(array) $sede['rows'],
						static function ( array $fila ): bool {
							return 'publish' === get_post_status( (int) $fila['id'] );
						}
					)
				);
				if ( array() !== $sede['rows'] ) {
					$sedes[] = $sede;
				}
			}
			if ( array() !== $sedes ) {
				$dia['venues'] = $sedes;
				$out[]         = $dia;
			}
		}
		return $out;
	}

	/**
	 * The bar above the parrilla: filter by kind, fold or unfold, and search.
	 *
	 * Cada pieza sale solo si sirve: el filtro, si hay talleres y algo que no
	 * lo es; plegar y desplegar, si alguna actividad tiene descripción; el
	 * buscador, a partir de unas cuantas sesiones. Sin ninguna no hay barra.
	 *
	 * @param array<int, array<string, mixed>> $dias Days from days().
	 * @return string
	 */
	private static function toolbar( array $dias ): string {
		$filas    = array_merge( ...array_column( array_merge( ...array_column( $dias, 'venues' ) ), 'rows' ) );
		$talleres = count( array_keys( array_column( $filas, 'kind' ), ProgrammeMetaKeys::KIND_WORKSHOP, true ) );
		$con_info = array_filter( array_map( array( self::class, 'text' ), $filas ), 'strlen' );

		$html = '';
		if ( $talleres > 0 && $talleres < count( $filas ) ) {
			$html .= '<div class="evt-prog__botones" role="group" aria-label="Filtrar por tipo">'
				. self::button( 'data-evt-filtro', '', 'Todo', true )
				. self::button( 'data-evt-filtro', 'sesion', 'Ponencias y sesiones', false )
				. self::button( 'data-evt-filtro', 'taller', 'Talleres', false ) . '</div>';
		}
		if ( array() !== $con_info ) {
			$html .= '<div class="evt-prog__botones" role="group" aria-label="Descripciones">'
				. self::button( 'data-evt-detalles', '0', 'Vista compacta', true )
				. self::button( 'data-evt-detalles', '1', 'Mostrar todos los detalles', false ) . '</div>';
		}
		if ( count( $filas ) >= self::SEARCH_FROM ) {
			$html .= '<p class="evt-prog__buscar"><label class="screen-reader-text" for="evt-prog-buscar">Buscar en el programa</label>'
				. '<input type="search" id="evt-prog-buscar" data-evt-programa-buscar placeholder="Buscar por título o por ponente" /></p>';
		}
		// Sin guion la barra no haría nada: nace oculta y la enseña él.
		return '' === $html ? '' : '<div class="evt-prog__barra" data-evt-programa-barra hidden>' . $html . '</div>';
	}

	/**
	 * One button of the bar; the pressed one says which view is on.
	 *
	 * @param string $atributo What the script reads it by.
	 * @param string $valor    Its value.
	 * @param string $rotulo   Label.
	 * @param bool   $pulsado  Whether it starts pressed.
	 * @return string
	 */
	private static function button( string $atributo, string $valor, string $rotulo, bool $pulsado ): string {
		return '<button type="button" class="evt-prog__boton" ' . $atributo . '="' . esc_attr( $valor ) . '" aria-pressed="' . ( $pulsado ? 'true' : 'false' ) . '">'
			. esc_html( $rotulo ) . '</button>';
	}

	/**
	 * One day in one sede: its heading, how much it holds and its slots.
	 *
	 * @param array<string, mixed> $c       Event, detail section and how it is laid out.
	 * @param string               $fecha   Day.
	 * @param array<string, mixed> $sede    Sede and its rows.
	 * @param bool                 $abierto Whether an accordion panel starts open.
	 * @return string
	 */
	private static function panel( array $c, string $fecha, array $sede, bool $abierto ): string {
		$rotulo  = esc_html( implode( ' – ', array_filter( array( (string) $sede['venue'], DateRange::of( $fecha, $fecha ) ) ) ) );
		$franjas = self::slots( (array) $sede['rows'] );
		$cuenta  = '<p class="evt-prog__cuenta" data-evt-programa-cuenta aria-live="polite">' . esc_html( self::count_text( count( $franjas ), count( (array) $sede['rows'] ) ) ) . '</p>';

		$html = $c['acordeon']
			? '<details class="evt-ev__dia-panel" name="evt-programa"' . ( $abierto ? ' open' : '' ) . '><summary class="evt-ev__dia">' . $rotulo . '</summary>' . $cuenta
			: '<section class="evt-ev__dia-panel"><div class="evt-prog__cab"><h2 class="evt-ev__dia">' . $rotulo . '</h2>' . $cuenta . '</div>';

		$html .= '<ol class="evt-ev__parrilla">';
		foreach ( $franjas as $franja ) {
			$html .= 1 === count( $franja ) ? self::single( $c, $franja[0] ) : self::group( $c, $franja );
		}
		$html .= '</ol>';
		if ( $c['barra'] ) {
			$html .= '<p class="evt-prog__vacio" data-evt-programa-vacio hidden>No hay ninguna actividad con ese criterio. '
				. '<button type="button" class="evt-prog__boton" data-evt-programa-todo>Quitar los filtros</button></p>';
		}
		return $html . ( $c['acordeon'] ? '</details>' : '</section>' );
	}

	/**
	 * The rows of a panel as slots: workshops running at the same time go together.
	 *
	 * Solo los talleres, y solo con hora: lo que no la tiene no se sabe si va
	 * a la vez que nada. La franja se queda donde estaba su primer taller.
	 *
	 * @param array<int, array<string, mixed>> $filas Rows, already in order.
	 * @return array<int, array<int, array<string, mixed>>>
	 */
	private static function slots( array $filas ): array {
		$franjas = array();
		foreach ( $filas as $fila ) {
			$junto = ProgrammeMetaKeys::KIND_WORKSHOP === (string) $fila['kind'] && '' !== (string) $fila['start'];
			$clave = $junto ? 'a la vez ' . $fila['start'] . '-' . $fila['end'] : 'sola ' . $fila['id'];

			$franjas[ $clave ][] = $fila;
		}
		return array_values( $franjas );
	}

	/**
	 * «6 franjas horarias · 15 sesiones». The script writes it again after filtering.
	 *
	 * @param int $franjas  Slots.
	 * @param int $sesiones Sessions.
	 * @return string
	 */
	private static function count_text( int $franjas, int $sesiones ): string {
		return ( 1 === $franjas ? '1 franja horaria' : $franjas . ' franjas horarias' )
			. ' · ' . ( 1 === $sesiones ? '1 sesión' : $sesiones . ' sesiones' );
	}

	/**
	 * A slot with one activity: when, what kind and where, and the activity.
	 *
	 * @param array<string, mixed> $c    Event, detail section and how it is laid out.
	 * @param array<string, mixed> $fila Activity row.
	 * @return string
	 */
	private static function single( array $c, array $fila ): string {
		$taller = ProgrammeMetaKeys::KIND_WORKSHOP === (string) $fila['kind'];
		return '<li class="' . esc_attr( 'evt-ev__hueco evt-ev__hueco--' . sanitize_html_class( (string) $fila['kind'] ) ) . '" data-evt-programa-franja data-evt-tipo="' . ( $taller ? 'taller' : 'sesion' ) . '">'
			. '<span class="evt-ev__hora">' . esc_html( ProgrammeBlock::hours( $fila ) ) . '</span>'
			. '<div class="evt-ev__que" data-evt-programa-sesion>'
			. '<span class="evt-ev__tipo">' . esc_html( (string) $fila['kind_label'] ) . self::room( (string) $fila['room'] ) . '</span>'
			. self::session( $c, $fila, 'h3', '' )
			. '</div></li>';
	}

	/**
	 * A slot with several workshops at once: one row, and the list inside.
	 *
	 * La sala se dice arriba si es la misma para todos; si no, en cada uno.
	 *
	 * @param array<string, mixed>             $c     Event, detail section and how it is laid out.
	 * @param array<int, array<string, mixed>> $filas The workshops of the slot.
	 * @return string
	 */
	private static function group( array $c, array $filas ): string {
		$salas = array_unique( array_column( $filas, 'room' ) );
		$comun = 1 === count( $salas );
		$html  = '<li class="evt-ev__hueco evt-ev__hueco--taller evt-prog__grupo" data-evt-programa-franja data-evt-tipo="taller">'
			. '<span class="evt-ev__hora">' . esc_html( ProgrammeBlock::hours( $filas[0] ) ) . '</span>'
			. '<div class="evt-ev__que">'
			. '<span class="evt-ev__tipo"><span class="evt-prog__etiqueta">Talleres simultáneos</span>' . ( $comun ? self::room( (string) reset( $salas ) ) : '' ) . '</span>'
			. '<h3>' . esc_html( sprintf( '%d talleres a la vez', count( $filas ) ) ) . '</h3>'
			. '<p class="evt-prog__nota">Se desarrollan al mismo tiempo: cada persona asiste a uno.</p>'
			. '<ol class="evt-prog__talleres">';
		foreach ( $filas as $fila ) {
			$html .= '<li class="evt-prog__taller" data-evt-programa-sesion>' . self::session( $c, $fila, 'h4', $comun ? '' : (string) $fila['room'] ) . '</li>';
		}
		return $html . '</ol></div></li>';
	}

	/**
	 * One activity: its title, where when it has to be said, who, and «Info».
	 *
	 * El título enlaza a la ficha, como siempre, si el evento tiene dónde
	 * colgarla.
	 *
	 * @param array<string, mixed> $c      Event, detail section and how it is laid out.
	 * @param array<string, mixed> $fila   Activity row.
	 * @param string               $titulo Heading element: h3 on its own, h4 inside a slot.
	 * @param string               $sala   Room, when the slot does not say it for all.
	 * @return string
	 */
	private static function session( array $c, array $fila, string $titulo, string $sala ): string {
		$url  = $c['fichas'] > 0 ? EventPostType::entry_url( (int) $c['fichas'], (int) $fila['id'] ) : '';
		$info = self::info( $fila, $url );
		return '<div class="evt-prog__sesion' . ( '' !== $info ? ' evt-prog__sesion--info' : '' ) . '">'
			. '<' . $titulo . ' class="evt-prog__titulo">' . ProgrammeBlock::link( (string) $fila['title'], $url ) . '</' . $titulo . '>'
			. ( '' !== $sala ? '<p class="evt-ev__sala">' . esc_html( $sala ) . '</p>' : '' )
			. ProgrammeBlock::people( (int) $c['evento'], $fila, false )
			. $info . '</div>';
	}

	/**
	 * «Info»: the description of an activity, folded, and the way to its page.
	 *
	 * Un `<details>`: se abre sin guion, y el buscador del navegador encuentra
	 * lo que hay dentro. El rótulo lleva el título para quien no ve: veinte
	 * botones «Info» seguidos no dicen de qué.
	 *
	 * @param array<string, mixed> $fila Activity row.
	 * @param string               $url  Detail page, '' when there is none.
	 * @return string Empty when there is nothing to say.
	 */
	private static function info( array $fila, string $url ): string {
		$texto = self::text( $fila );
		if ( '' === $texto ) {
			return '';
		}
		$de = '<span class="screen-reader-text"> de «' . esc_html( (string) $fila['title'] ) . '»</span>';
		return '<details class="evt-prog__info"><summary>Info' . $de . '</summary><div class="evt-prog__panel">'
			. '<p class="evt-prog__texto">' . esc_html( wp_trim_words( $texto, self::INFO_WORDS, '…' ) ) . '</p>'
			. ( '' !== $url ? '<p class="evt-prog__ficha"><a href="' . esc_url( $url ) . '">Abrir la ficha completa' . $de . '</a></p>' : '' )
			. '</div></details>';
	}

	/**
	 * The description of an activity as plain text.
	 *
	 * @param array<string, mixed> $fila Activity row.
	 * @return string
	 */
	private static function text( array $fila ): string {
		return trim( wp_strip_all_tags( (string) $fila['summary'] ) );
	}

	/**
	 * The room, next to the kind.
	 *
	 * @param string $sala Room.
	 * @return string
	 */
	private static function room( string $sala ): string {
		return '' !== $sala ? '<span class="evt-ev__sala">' . esc_html( $sala ) . '</span>' : '';
	}
}
