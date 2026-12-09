<?php
/**
 * The kinds of centre an event admits.
 *
 * @package Evt
 */

namespace Evt\PublicFront;

use Evt\Meta\RegistrationMetaKeys;
use Evt\Meta\RegistrationMetaRegistration;

/**
 * Qué tipos de centro pueden inscribirse en un evento (ADR-0061).
 *
 * Los tipos no son una lista de aquí: son los que traiga el catálogo —«CEIP»,
 * «IES»…—. De qué tipo es cada centro se pregunta con el filtro
 * `evt_centre_types`, igual que los centros con `evt_centres`: quien da los
 * centros es quien sabe de qué tipo son.
 */
final class CentreTypes {

	/**
	 * The kinds of centre an event admits; none means any.
	 *
	 * @param int $event_id Event post ID.
	 * @return string[]
	 */
	public static function of_event( int $event_id ): array {
		$tipos = RegistrationMetaRegistration::sanitize_centre_types( get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, true ) );
		return '' === $tipos ? array() : explode( ',', $tipos );
	}

	/**
	 * The kinds an event can choose from: those of the centres on offer, in alphabetical order.
	 *
	 * @return string[]
	 */
	public static function options(): array {
		$tipos = array_values( array_unique( array_intersect_key( self::map(), Registrations::centres() ) ) );
		sort( $tipos );
		return $tipos;
	}

	/**
	 * The centres of a catalogue this event admits.
	 *
	 * @param int                   $event_id Event post ID.
	 * @param array<string, string> $centres  Map of centre code => name.
	 * @return array<string, string>
	 */
	public static function admitted( int $event_id, array $centres ): array {
		$tipos = self::of_event( $event_id );
		if ( array() === $tipos ) {
			return $centres;
		}
		// Un centro del que nadie dice el tipo no es de ninguno de los admitidos.
		$de_tipo = self::map();
		foreach ( array_keys( $centres ) as $codigo ) {
			if ( ! in_array( $de_tipo[ $codigo ] ?? '', $tipos, true ) ) {
				unset( $centres[ $codigo ] );
			}
		}
		return $centres;
	}

	/**
	 * «Este evento es solo para centros de tipo CEIP y CEO.», or nothing when any centre may come.
	 *
	 * @param int $event_id Event post ID.
	 * @return string
	 */
	public static function text( int $event_id ): string {
		$tipos = self::of_event( $event_id );
		if ( array() === $tipos ) {
			return '';
		}
		$ultimo = array_pop( $tipos );
		return 'Este evento es solo para centros de tipo ' . ( array() === $tipos ? $ultimo : implode( ', ', $tipos ) . ' y ' . $ultimo ) . '.';
	}

	/**
	 * Why a centre of the catalogue cannot sign up for this event; '' when it can.
	 *
	 * Solo contesta por los centros que el catálogo conoce: un código que no
	 * es de ningún centro es otro error, y lo dice la validación de siempre.
	 *
	 * @param int    $event_id Event post ID.
	 * @param string $code     Centre code.
	 * @return string
	 */
	public static function refusal( int $event_id, string $code ): string {
		$todos = Registrations::centres();
		if ( ! isset( $todos[ $code ] ) || isset( self::admitted( $event_id, $todos )[ $code ] ) ) {
			return '';
		}
		return self::text( $event_id ) . ' El centro ' . $todos[ $code ] . ' no lo es, así que no puede inscribirse.';
	}

	/**
	 * What kind of centre each one is: «CEIP», «IES»…
	 *
	 * @return array<string, string> Map of centre code => kind, without the blank ones.
	 */
	private static function map(): array {
		/**
		 * Filter the kind of each centre of the catalogue.
		 *
		 * @param array<string, string> $types Map of 8-digit code => kind.
		 */
		$tipos = apply_filters( 'evt_centre_types', array() );
		$out   = array();
		foreach ( is_array( $tipos ) ? $tipos : array() as $codigo => $tipo ) {
			// Igual que se guardan en el evento: sin comas, que es lo que los separa.
			$tipo = is_scalar( $tipo ) ? trim( str_replace( ',', ' ', sanitize_text_field( (string) $tipo ) ) ) : '';
			if ( '' !== $tipo ) {
				$out[ trim( (string) $codigo ) ] = $tipo;
			}
		}
		return $out;
	}
}
