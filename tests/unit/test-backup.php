<?php
/**
 * La copia de los datos que se toma antes de cada despliegue.
 *
 * @package Evt
 */

use Evt\Access\EventAccess;
use Evt\Admin\Backup;
use Evt\PostType\SpeakerPostType;

/**
 * `GET /evt/v1/backup`: solo para quien administra, y solo lo del aplicativo.
 */
class Test_Evt_Backup extends WP_UnitTestCase {

	use Evt_Fixtures;

	/**
	 * Register the app and rebuild the REST routes for this test.
	 */
	public function set_up() {
		parent::set_up();
		$this->app();
		global $wp_rest_server;
		$wp_rest_server = null;
		rest_get_server();
	}

	/**
	 * Ask for the backup as whoever is logged in.
	 *
	 * @return WP_REST_Response
	 */
	private function backup(): WP_REST_Response {
		return rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/' . Backup::REST_NAMESPACE . Backup::REST_ROUTE ) );
	}

	/** Nadie más que quien administra: lleva las inscripciones enteras. */
	public function test_only_administrators_get_it() {
		wp_set_current_user( 0 );
		$this->assertSame( 401, $this->backup()->get_status() );

		$this->acting_as( $this->organiser( array( $this->area() ) ) );
		$this->assertSame( 403, $this->backup()->get_status() );
	}

	/** Las opciones, los tipos y las opciones de usuario propios; lo ajeno, no. */
	public function test_administrators_get_the_app_data_and_nothing_else() {
		$area      = $this->area( 'Área de la copia' );
		$organiser = $this->organiser( array( $area ) );
		$evento    = $this->event( $organiser, array( $area ) );
		$papelera  = (int) self::factory()->post->create(
			array(
				'post_type'   => SpeakerPostType::POST_TYPE,
				'post_status' => 'trash',
			)
		);
		$ajeno     = (int) self::factory()->post->create();
		update_user_option( $organiser, EventAccess::USER_AREA_META, array( $area ) );
		update_post_meta( $evento, 'evt_backup_probe', 'sí' );
		update_option( 'evt_backup_probe', array( 'zonas' => array( 'Norte', 'Sur' ) ) );
		update_option( 'evt_seat_lock_' . $evento, 'x' );
		update_option( 'other_backup_probe', 'no' );

		$this->acting_as( $this->administrator() );
		$respuesta = $this->backup();
		$this->assertSame( 200, $respuesta->get_status() );
		$datos = $respuesta->get_data();

		$this->assertSame( '0.0.0-dev', $datos['version'] );
		$opciones = array_column( $datos['options'], 'option_value', 'option_name' );
		$this->assertSame( maybe_serialize( array( 'zonas' => array( 'Norte', 'Sur' ) ) ), $opciones['evt_backup_probe'] );
		$this->assertArrayNotHasKey( 'other_backup_probe', $opciones );
		$this->assertArrayNotHasKey( 'evt_seat_lock_' . $evento, $opciones );

		$posts = array_column( $datos['posts'], null, 'ID' );
		$this->assertArrayHasKey( $papelera, $posts, 'lo que está en la papelera también se copia' );
		$this->assertArrayNotHasKey( $ajeno, $posts );
		$this->assertSame( array( 'sí' ), $posts[ $evento ]['meta']['evt_backup_probe'] );
		$this->assertContains( $area, $posts[ $evento ]['terms'] );
		$this->assertContains( $area, array_column( $datos['terms'], 'term_id' ) );

		$claves = array_column( $datos['user_meta'], 'meta_key' );
		$this->assertContains( EventAccess::user_area_key(), $claves );
		$this->assertContains( EventAccess::USER_AREA_META, $claves );
	}
}
