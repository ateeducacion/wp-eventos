<?php
/**
 * Read-only REST export of the application's data, taken before each deploy.
 *
 * @package Evt
 */

namespace Evt\Admin;

use Evt\App;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\RegistrationPostType;
use Evt\PostType\SpeakerPostType;
use Evt\Taxonomy\EventTaxonomies;

defined( 'ABSPATH' ) || exit;

/**
 * `GET /evt/v1/backup`: every option, term, post and user meta of the app.
 *
 * Se llama desde `npm run backup` antes de cada despliegue: el `pull` del
 * snippet guarda el código, y esto guarda los datos. Los valores salen tal
 * como están en la base de datos —serializados incluidos—, para que restaurar
 * sea copiar y no reinterpretar.
 */
final class Backup {

	/**
	 * REST namespace of the application.
	 */
	public const REST_NAMESPACE = 'evt/v1';

	/**
	 * Route of the export.
	 */
	public const REST_ROUTE = '/backup';

	/**
	 * Hook registration.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * Register the admin-only route.
	 *
	 * @return void
	 */
	public static function register_route(): void {
		register_rest_route(
			self::REST_NAMESPACE,
			self::REST_ROUTE,
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'rest_backup' ),
				// Lleva las inscripciones enteras, con datos personales.
				'permission_callback' => static function (): bool {
					return current_user_can( 'manage_options' );
				},
			)
		);
	}

	/**
	 * REST callback: the export, never cached.
	 *
	 * @return \WP_REST_Response
	 */
	public static function rest_backup(): \WP_REST_Response {
		$respuesta = new \WP_REST_Response( self::data() );
		$respuesta->header( 'Cache-Control', 'no-store, max-age=0' );
		return $respuesta;
	}

	/**
	 * Everything the application stores, as raw database values.
	 *
	 * @return array<string, mixed>
	 */
	public static function data(): array {
		global $wpdb;
		$prefijo = $wpdb->esc_like( 'evt_' ) . '%';

		// Los candados (`evt_seat_lock_*`, `evt_centres_sync_lock`) son de un
		// instante y no se restauran. Los transitorios empiezan por
		// `_transient_` y ya no casan con el prefijo.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- copia de seguridad: se lee de la tabla, no de la caché.
		$options = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT option_name, option_value, autoload FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name NOT LIKE %s ORDER BY option_name",
				$prefijo,
				'%' . $wpdb->esc_like( '_lock' ) . '%'
			),
			ARRAY_A
		);

		// Las opciones de usuario por sitio llevan delante el prefijo de las
		// tablas del sitio (`update_user_option()`, ADR-0054).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- copia de seguridad: se lee de la tabla, no de la caché.
		$user_meta = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT user_id, meta_key, meta_value FROM {$wpdb->usermeta} WHERE meta_key LIKE %s OR meta_key LIKE %s ORDER BY user_id, meta_key",
				$prefijo,
				$wpdb->esc_like( $wpdb->get_blog_prefix() . 'evt_' ) . '%'
			),
			ARRAY_A
		);

		$taxonomies = array( EventTaxonomies::AREA, EventTaxonomies::TYPE, EventTaxonomies::COURSE );
		$terms      = array();
		foreach ( get_terms(
			array(
				'taxonomy'   => $taxonomies,
				'hide_empty' => false,
			)
		) as $term ) {
			$terms[] = get_object_vars( $term ) + array( 'meta' => get_term_meta( $term->term_id ) );
		}

		$posts  = get_posts(
			array(
				'post_type'        => array( EventPostType::POST_TYPE, SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE, RegistrationPostType::POST_TYPE ),
				'post_status'      => array_values( get_post_stati() ),
				'numberposts'      => -1,
				'orderby'          => 'ID',
				'order'            => 'ASC',
				'suppress_filters' => true,
			)
		);
		$ids    = wp_list_pluck( $posts, 'ID' );
		$by_obj = array();
		if ( $ids ) {
			update_meta_cache( 'post', $ids );
			foreach ( wp_get_object_terms( $ids, $taxonomies, array( 'fields' => 'all_with_object_id' ) ) as $term ) {
				$by_obj[ $term->object_id ][] = $term->term_id;
			}
		}
		$items = array();
		foreach ( $posts as $post ) {
			$items[] = get_object_vars( $post ) + array(
				'meta'  => get_post_meta( $post->ID ),
				'terms' => $by_obj[ $post->ID ] ?? array(),
			);
		}

		return array(
			'version'   => App::VERSION,
			'generated' => gmdate( 'c' ),
			'site'      => home_url( '/' ),
			'options'   => $options,
			'user_meta' => $user_meta,
			'terms'     => $terms,
			'posts'     => $items,
		);
	}
}
