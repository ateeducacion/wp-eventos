<?php
/**
 * Catalog adapter providing centres from local cache to evt_centres filter.
 *
 * @package Evt
 */

namespace Evt\Centre;

/**
 * Conecta el catálogo local cacheado de centros con el filtro evt_centres.
 *
 * Mantiene el desacoplamiento: las pantallas del formulario de inscripción
 * solo consultan el filtro evt_centres y reciben un mapa [ codigo => denominacion ]
 * con los centros activos. De qué tipo es cada uno se pregunta igual, con el
 * filtro evt_centre_types (ADR-0061).
 */
final class CentreCatalog {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_filter( 'evt_centres', array( self::class, 'provide_centres' ), 5, 1 );
		add_filter( 'evt_centre_types', array( self::class, 'provide_types' ), 5, 1 );
	}

	/**
	 * Provide centres from the local cached catalogue if no other provider has answered.
	 *
	 * @param array<string|int, string> $centres Centres provided so far.
	 * @return array<string|int, string>
	 */
	public static function provide_centres( array $centres ): array {
		if ( array() !== $centres ) {
			return $centres;
		}

		return CentreCatalogue::active_options();
	}

	/**
	 * Say what kind of centre each active one is, if no other provider has answered.
	 *
	 * @param array<string|int, string> $types Kinds provided so far, by centre code.
	 * @return array<string|int, string> Map of 8-digit code => kind («CEIP», «IES»…).
	 */
	public static function provide_types( array $types ): array {
		if ( array() !== $types ) {
			return $types;
		}

		return array_map(
			static function ( array $centre ): string {
				return (string) ( $centre['type'] ?? '' );
			},
			CentreCatalogue::all_active()
		);
	}
}
