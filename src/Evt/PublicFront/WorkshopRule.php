<?php
/**
 * Whether choosing a workshop is compulsory in an event, and when a choice falls short.
 *
 * @package Evt
 */

namespace Evt\PublicFront;

use Evt\Domain\WorkshopChoice;
use Evt\Meta\RegistrationMetaKeys;

/**
 * «Elegir taller es obligatorio» (ADR-0062), con lo que hay que leer del
 * evento para aplicarlo.
 *
 * La cuenta en sí es pura y está en {@see WorkshopChoice::missing()}. Aquí se
 * juntan las piezas: si el evento lo exige, cuántos pide según cómo los
 * enseña y qué talleres tienen plaza para esa persona.
 */
final class WorkshopRule {

	/**
	 * Whether choosing a workshop is compulsory in this event.
	 *
	 * Lo es salvo que el evento diga que es opcional. «Obligatorio» llega
	 * hasta donde se puede: sin plazas, nadie se queda sin inscribirse.
	 *
	 * @param int $event_id Event post ID.
	 * @return bool
	 */
	public static function required( int $event_id ): bool {
		return ! get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
	}

	/**
	 * Why a choice cannot be sent, or an empty string.
	 *
	 * Primero las reglas de siempre —tope, repetidos, solapes, un solo día— y
	 * después, si pasan, que no falte ninguno de los que había que elegir: en
	 * lista basta con uno; por franjas y en cuadrante, uno por franja hasta
	 * «Talleres por persona».
	 *
	 * La organización no pasa por aquí: inscribe y corrige con los talleres
	 * que haga falta, o con ninguno.
	 *
	 * @param int   $event_id        Event post ID.
	 * @param int   $registration_id Who is choosing, 0 for a new signup.
	 * @param int[] $chosen          Workshop IDs chosen.
	 * @param bool  $choosing        Whether workshops are being chosen in this submission.
	 * @return string One of the {@see WorkshopChoice} error codes, or ''.
	 */
	public static function error( int $event_id, int $registration_id, array $chosen, bool $choosing = true ): string {
		$maximo = Registrations::max_workshops( $event_id );
		$mapa   = Registrations::workshop_map( $event_id );
		$un_dia = Registrations::one_day( $event_id );
		$regla  = WorkshopChoice::check( $mapa, $chosen, $maximo, $un_dia );
		if ( '' !== $regla || ! $choosing || ! self::required( $event_id ) ) {
			return $regla;
		}
		$lista  = RegistrationMetaKeys::VIEW_LIST === SignupForm::workshop_view( $event_id );
		$libres = wp_list_pluck( Registrations::choices( $event_id, $registration_id ), 'id' );

		return WorkshopChoice::missing( $mapa, $chosen, $lista ? 1 : $maximo, $maximo, $un_dia, $libres ) ? WorkshopChoice::MISSING : '';
	}
}
