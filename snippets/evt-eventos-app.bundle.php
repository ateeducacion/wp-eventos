<?php
/**
 * Snippet Name: EVT — Aplicativo de eventos (CPT)
 * Description: CPT evt_event jerárquico (el evento y sus páginas satélite), evt_speaker y evt_activity, taxonomías evt_area / evt_type / evt_course, el acotado por área y las pantallas propias del aplicativo (portada, listado, taller del evento, formulario de sección y vista pública). Código generado desde src/Evt — no editar a mano; ejecutar make bundle.
 * Scope: global
 * Priority: 15
 *
 * @package Evt
 * @version 0.3.7
 */

// phpcs:disable








namespace Evt\Meta;





defined( 'ABSPATH' ) || exit;




if ( \defined( 'EVT_BUNDLE_LOADED' ) ) {
	return;
}
\define( 'EVT_BUNDLE_LOADED', true );

















if ( ! class_exists( 'Evt\Meta\EventMetaKeys', false ) ) {
final class EventMetaKeys {




	public const SECTION_TYPE = 'evt_section_type';




	public const START_DATE = 'evt_start_date';




	public const END_DATE = 'evt_end_date';











	public const DAYS = 'evt_days';




	public const VENUE = 'evt_venue';




	public const TAGLINE = 'evt_tagline';




	public const HASHTAG = 'evt_hashtag';




	public const INTRO = 'evt_intro';




	public const SIGNUP_SHOW = 'evt_signup_show';




	public const SIGNUP_LABEL = 'evt_signup_label';




	public const SIGNUP_URL = 'evt_signup_url';














	public const SIGNUP_FORM_ID = 'evt_signup_form_id';




	public const HEADER_BG = 'evt_header_bg';




	public const HEADER_TEXT = 'evt_header_text';




	public const ACCENT = 'evt_accent';








	public const HEADER_BG_IMAGE_ID = 'evt_header_bg_image_id';




	public const TITLE_FONT = 'evt_title_font';




	public const BODY_FONT = 'evt_body_font';




	public const LOGO_ID = 'evt_logo_id';







	public const HEADER_BANNER_ID = 'evt_header_banner_id';




	public const POSTER_ID = 'evt_poster_id';




	public const IMAGE_SHAPE = 'evt_image_shape';




	public const SEPARATOR = 'evt_separator';




	public const PROGRAMME_LAYOUT = 'evt_programme_layout';




	public const LAYOUT_ACCORDION = 'accordion';




	public const PROGRAMME_FILE_ID = 'evt_programme_file_id';







	public const PROGRAMME_EMBED = 'evt_programme_embed';







	public const SPONSORS = 'evt_sponsors';




	public const CONTACT_ADDRESS = 'evt_contact_address';




	public const CONTACT_PHONE = 'evt_contact_phone';




	public const CONTACT_EMAIL = 'evt_contact_email';




	public const CONTACT_MAP = 'evt_contact_map';







	public const CONTACT_POINTS = 'evt_contact_points';









	public const HOME_HIDDEN = 'evt_home_hidden';









	public const MENU_HIDDEN = 'evt_menu_hidden';







	public const MENU_ICONS = 'evt_menu_icons';




	public const SECTION_ICON = 'evt_section_icon';








	public const CUSTOM_CSS = 'evt_custom_css';








	public const CUSTOM_JS = 'evt_custom_js';















	public const ARCHIVED = 'evt_archived';




	public const SECTION_OTHER = 'otra';




	public const STATE_UPCOMING = 'proximo';




	public const STATE_OPEN = 'abierto';




	public const STATE_FINISHED = 'finalizado';




	public const SHAPE_SQUARE = 'square';




	public const SHAPE_CIRCLE = 'circle';




	public const FONT_DEFAULT = '';






	public static function all(): array {
		return array(
			self::SECTION_TYPE,
			self::START_DATE,
			self::END_DATE,
			self::DAYS,
			self::VENUE,
			self::TAGLINE,
			self::HASHTAG,
			self::INTRO,
			self::SIGNUP_SHOW,
			self::SIGNUP_LABEL,
			self::SIGNUP_URL,
			self::SIGNUP_FORM_ID,
			self::HEADER_BG,
			self::HEADER_TEXT,
			self::ACCENT,
			self::HEADER_BG_IMAGE_ID,
			self::TITLE_FONT,
			self::BODY_FONT,
			self::LOGO_ID,
			self::HEADER_BANNER_ID,
			self::POSTER_ID,
			self::IMAGE_SHAPE,
			self::SEPARATOR,
			self::PROGRAMME_LAYOUT,
			self::PROGRAMME_FILE_ID,
			self::PROGRAMME_EMBED,
			self::SPONSORS,
			self::CONTACT_ADDRESS,
			self::CONTACT_PHONE,
			self::CONTACT_EMAIL,
			self::CONTACT_MAP,
			self::CONTACT_POINTS,
			self::HOME_HIDDEN,
			self::MENU_HIDDEN,
			self::MENU_ICONS,
			self::SECTION_ICON,
			self::CUSTOM_CSS,
			self::CUSTOM_JS,
			self::ARCHIVED,
		);
	}










	public static function code_keys(): array {
		return array( self::CUSTOM_CSS, self::CUSTOM_JS );
	}






	public static function section_types(): array {
		return array(
			'programa'          => 'Programa',
			'ponentes'          => 'Ponentes',
			'inscripcion'       => 'Inscripción',
			'multimedia'        => 'Multimedia',
			'contacto'          => 'Contacto',
			'actividades'       => 'Actividades',
			'encuesta'          => 'Encuesta',
			'participacion'     => 'Participación',
			'preguntas'         => 'Preguntas',
			'directo'           => 'Emisión en directo',
			self::SECTION_OTHER => 'Otra',
		);
	}









	public static function section_icons(): array {
		return array(
			'calendar'  => 'Calendario',
			'people'    => 'Personas',
			'form'      => 'Formulario',
			'image'     => 'Imagen',
			'mail'      => 'Sobre',
			'bulb'      => 'Bombilla',
			'chart'     => 'Gráfica',
			'megaphone' => 'Megáfono',
			'chat'      => 'Bocadillo',
			'play'      => 'Vídeo',
			'pin'       => 'Ubicación',
			'star'      => 'Estrella',
			'info'      => 'Información',
			'page'      => 'Página',
		);
	}







	public static function default_icon( string $type ): string {
		$por_tipo = array(
			'programa'      => 'calendar',
			'ponentes'      => 'people',
			'inscripcion'   => 'form',
			'multimedia'    => 'image',
			'contacto'      => 'mail',
			'actividades'   => 'bulb',
			'encuesta'      => 'chart',
			'participacion' => 'megaphone',
			'preguntas'     => 'chat',
			'directo'       => 'play',
		);
		return $por_tipo[ $type ] ?? 'page';
	}






	public static function states(): array {
		return array(
			self::STATE_UPCOMING => 'Próximo',
			self::STATE_OPEN     => 'Abierto',
			self::STATE_FINISHED => 'Finalizado',
		);
	}













	public static function fonts(): array {
		return array(
			self::FONT_DEFAULT   => 'La del tema',
			'open-sans'          => 'Open Sans',
			'lato'               => 'Lato',
			'montserrat'         => 'Montserrat',
			'source-serif'       => 'Source Serif 4',
			'merriweather'       => 'Merriweather',
			'roboto'             => 'Roboto',
			'nunito'             => 'Nunito',
			'cantarell'          => 'Cantarell',
			'dosis'              => 'Dosis',
			'oxanium'            => 'Oxanium',
			'cormorant-garamond' => 'Cormorant Garamond',
			'alata'              => 'Alata',
			'aboreto'            => 'Aboreto',
			'aldrich'            => 'Aldrich',
			'dela-gothic-one'    => 'Dela Gothic One',
			'fredoka-one'        => 'Fredoka One',
			'new-tegomin'        => 'New Tegomin',
			'nosifer'            => 'Nosifer',
			'oi'                 => 'Oi',
			'patrick-hand'       => 'Patrick Hand',
			'patua-one'          => 'Patua One',
			'times'              => 'Times New Roman',
		);
	}






	public static function image_shapes(): array {
		return array(
			self::SHAPE_SQUARE => 'Cuadrada',
			self::SHAPE_CIRCLE => 'Redonda',
		);
	}












	public static function separators(): array {
		return array(
			''          => 'Sin separador',
			'slant'     => 'Diagonal',
			'ramp'      => 'Rampa',
			'curve'     => 'Curva',
			'wave'      => 'Onda',
			'triangle'  => 'Triángulo',
			'waves'     => 'Ondas',
			'clouds'    => 'Nubes',
			'mountains' => 'Montañas',
			'graph'     => 'Gráfica',
			'arrow'     => 'Flecha',
		);
	}









	public static function programme_layouts(): array {
		return array(
			''                     => 'Pestañas por día',
			self::LAYOUT_ACCORDION => 'Acordeón',
		);
	}









	public static function in_list( $value, array $allowed, string $fallback = '' ): string {
		$value = trim( (string) $value );
		return isset( $allowed[ $value ] ) ? $value : $fallback;
	}
}
}








namespace Evt\Meta;

use Evt\Access\EventAccess;
use Evt\Domain\DateRange;
use Evt\PostType\EventPostType;








if ( ! class_exists( 'Evt\Meta\EventMetaRegistration', false ) ) {
final class EventMetaRegistration {






	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ), 12 );
	}










	public static function schema(): array {
		return array(
			EventMetaKeys::SECTION_TYPE       => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_section_type' ),
			),
			EventMetaKeys::START_DATE         => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_date' ),
			),
			EventMetaKeys::END_DATE           => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_date' ),
			),
			EventMetaKeys::DAYS               => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_days' ),
			),
			EventMetaKeys::VENUE              => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			EventMetaKeys::TAGLINE            => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			EventMetaKeys::HASHTAG            => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_hashtag' ),
			),
			EventMetaKeys::INTRO              => array(
				'type'     => 'string',
				'sanitize' => 'wp_kses_post',
			),
			EventMetaKeys::SIGNUP_SHOW        => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			EventMetaKeys::SIGNUP_LABEL       => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			EventMetaKeys::SIGNUP_URL         => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_url' ),
			),
			EventMetaKeys::SIGNUP_FORM_ID     => array(
				'type'     => 'integer',
				'sanitize' => array( self::class, 'sanitize_id' ),
			),
			EventMetaKeys::HEADER_BG          => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_color' ),
			),
			EventMetaKeys::HEADER_TEXT        => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_color' ),
			),
			EventMetaKeys::ACCENT             => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_color' ),
			),
			EventMetaKeys::HEADER_BG_IMAGE_ID => array(
				'type'     => 'integer',
				'sanitize' => array( self::class, 'sanitize_id' ),
			),
			EventMetaKeys::TITLE_FONT         => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_font' ),
			),
			EventMetaKeys::BODY_FONT          => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_font' ),
			),
			EventMetaKeys::LOGO_ID            => array(
				'type'     => 'integer',
				'sanitize' => array( self::class, 'sanitize_id' ),
			),
			EventMetaKeys::HEADER_BANNER_ID   => array(
				'type'     => 'integer',
				'sanitize' => array( self::class, 'sanitize_id' ),
			),
			EventMetaKeys::POSTER_ID          => array(
				'type'     => 'integer',
				'sanitize' => array( self::class, 'sanitize_id' ),
			),
			EventMetaKeys::IMAGE_SHAPE        => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_image_shape' ),
			),
			EventMetaKeys::SEPARATOR          => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_separator' ),
			),
			EventMetaKeys::PROGRAMME_LAYOUT   => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_programme_layout' ),
			),
			EventMetaKeys::PROGRAMME_FILE_ID  => array(
				'type'     => 'integer',
				'sanitize' => array( self::class, 'sanitize_id' ),
			),
			EventMetaKeys::PROGRAMME_EMBED    => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			EventMetaKeys::SPONSORS           => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_sponsors' ),
			),
			EventMetaKeys::CONTACT_ADDRESS    => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_textarea_field',
			),
			EventMetaKeys::CONTACT_PHONE      => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_textarea_field',
			),
			EventMetaKeys::CONTACT_EMAIL      => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_email',
			),
			EventMetaKeys::CONTACT_MAP        => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_url' ),
			),
			EventMetaKeys::CONTACT_POINTS     => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_contact_points' ),
			),
			EventMetaKeys::MENU_HIDDEN        => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			EventMetaKeys::HOME_HIDDEN        => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			EventMetaKeys::MENU_ICONS         => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			EventMetaKeys::SECTION_ICON       => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_section_icon' ),
			),
			EventMetaKeys::CUSTOM_CSS         => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_custom_css' ),
				'auth'     => array( self::class, 'auth_custom_css' ),
			),
			EventMetaKeys::CUSTOM_JS          => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_custom_js' ),
				'auth'     => array( self::class, 'auth_custom_js' ),
			),
			EventMetaKeys::ARCHIVED           => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
				'auth'     => array( self::class, 'auth_archived' ),
			),
		);
	}






	public static function register_meta(): void {
		$defaults = array(
			'string'  => '',
			'boolean' => false,
			'integer' => 0,
		);

		foreach ( self::schema() as $key => $spec ) {
			register_post_meta(
				EventPostType::POST_TYPE,
				$key,
				array(
					'type'              => $spec['type'],
					'single'            => true,
					'default'           => $defaults[ $spec['type'] ],
					'sanitize_callback' => $spec['sanitize'],
					'auth_callback'     => $spec['auth'] ?? array( self::class, 'auth_edit_event' ),
					'show_in_rest'      => false,
				)
			);
		}
	}










	public static function auth_edit_event( bool $allowed, string $meta_key, int $post_id, int $user_id ): bool {
		unset( $allowed, $meta_key );
		return user_can( $user_id, 'edit_post', $post_id );
	}










	public static function auth_custom_css( bool $allowed, string $meta_key, int $post_id, int $user_id ): bool {
		unset( $allowed, $meta_key );
		return EventAccess::can_edit_custom_css( $user_id, $post_id );
	}














	public static function auth_custom_js( bool $allowed, string $meta_key, int $post_id, int $user_id ): bool {
		unset( $allowed, $meta_key );
		return EventAccess::can_edit_custom_js( $user_id, $post_id );
	}
















	public static function auth_archived( bool $allowed, string $meta_key, int $post_id, int $user_id ): bool {
		unset( $allowed, $meta_key );
		return EventAccess::can_toggle_archived( $user_id, $post_id );
	}













	public static function sanitize_custom_css( $value ): string {



		$css = wp_strip_all_tags( (string) $value );
		return (string) preg_replace( '#</\s*style#i', '', $css );
	}














	public static function sanitize_custom_js( $value ): string {
		return (string) preg_replace( '#</(?=script)#i', '<\\\\/', (string) $value );
	}







	public static function sanitize_date( $value ): string {
		$value = trim( (string) $value );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			return '';
		}
		$parts = array_map( 'intval', explode( '-', $value ) );
		return checkdate( $parts[1], $parts[2], $parts[0] ) ? $value : '';
	}







	public static function sanitize_days( $value ): string {
		return implode( ',', DateRange::days( is_array( $value ) ? $value : (string) $value ) );
	}







	public static function sanitize_section_type( $value ): string {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}
		return isset( EventMetaKeys::section_types()[ $value ] ) ? $value : EventMetaKeys::SECTION_OTHER;
	}










	public static function sanitize_hashtag( $value ): string {
		$value = sanitize_text_field( (string) $value );
		$value = ltrim( trim( $value ), '#' );
		return (string) preg_replace( '/\s+/u', '', $value );
	}







	public static function sanitize_bool( $value ): bool {
		if ( is_string( $value ) ) {
			return in_array( strtolower( trim( $value ) ), array( '1', 'on', 'true', 'si', 'sí', 'yes' ), true );
		}
		return (bool) $value;
	}







	public static function sanitize_id( $value ): int {
		$id = (int) $value;
		return $id > 0 ? $id : 0;
	}







	public static function sanitize_url( $value ): string {
		$url = esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) );
		return is_string( $url ) ? $url : '';
	}







	public static function sanitize_color( $value ): string {
		$color = sanitize_hex_color( trim( (string) $value ) );
		return is_string( $color ) ? $color : '';
	}







	public static function sanitize_font( $value ): string {
		return EventMetaKeys::in_list( $value, EventMetaKeys::fonts(), EventMetaKeys::FONT_DEFAULT );
	}







	public static function sanitize_image_shape( $value ): string {
		return EventMetaKeys::in_list( $value, EventMetaKeys::image_shapes(), EventMetaKeys::SHAPE_SQUARE );
	}







	public static function sanitize_separator( $value ): string {
		return EventMetaKeys::in_list( $value, EventMetaKeys::separators(), '' );
	}







	public static function sanitize_sponsors( $value ): string {
		$lista  = is_array( $value ) ? $value : json_decode( (string) $value, true );
		$limpia = array();
		foreach ( is_array( $lista ) ? $lista : array() as $logo ) {
			$id = is_array( $logo ) ? absint( $logo['id'] ?? 0 ) : 0;
			if ( $id > 0 ) {
				$limpia[] = array(
					'id'  => $id,
					'url' => esc_url_raw( (string) ( $logo['url'] ?? '' ) ),
				);
			}
		}
		return (string) wp_json_encode( array_slice( $limpia, 0, 40 ) );
	}







	public static function sanitize_contact_points( $value ): string {
		return (string) wp_json_encode( \Evt\PublicFront\ContactMap::clean( $value ) );
	}







	public static function sanitize_section_icon( $value ): string {
		return EventMetaKeys::in_list( $value, EventMetaKeys::section_icons(), '' );
	}







	public static function sanitize_programme_layout( $value ): string {
		return EventMetaKeys::in_list( $value, EventMetaKeys::programme_layouts(), '' );
	}
}
}








namespace Evt\Meta;













if ( ! class_exists( 'Evt\Meta\ProgrammeMetaKeys', false ) ) {
final class ProgrammeMetaKeys {




	public const SPEAKER_ROLE = 'evt_speaker_role';




	public const SPEAKER_ORG = 'evt_speaker_org';




	public const ACTIVITY_KIND = 'evt_activity_kind';




	public const ACTIVITY_DATE = 'evt_activity_date';




	public const ACTIVITY_START = 'evt_activity_start';




	public const ACTIVITY_END = 'evt_activity_end';









	public const ACTIVITY_VENUE = 'evt_activity_venue';




	public const ACTIVITY_ROOM = 'evt_activity_room';




	public const ACTIVITY_SEATS = 'evt_activity_seats';








	public const ACTIVITY_SPEAKERS = 'evt_activity_speakers';







	public const SPEAKER_FEATURED = 'evt_speaker_featured';






	public const ACTIVITY_VIDEO = 'evt_activity_video';







	public const ACTIVITY_GUESTS = 'evt_activity_guests';










	public const LEGACY_ENTRY = 'evt_legacy_entry';




	public const KIND_WORKSHOP = 'taller';











	public static function activity_kinds(): array {
		return array(
			'ponencia'     => 'Ponencia',
			'conferencia'  => 'Conferencia',
			'taller'       => 'Taller',
			'mesa'         => 'Mesa redonda',
			'comunicacion' => 'Comunicación',
			'panel'        => 'Panel de experiencias',
			'practicas'    => 'Buenas prácticas',
			'experiencia'  => 'Experiencia',
			'encuentro'    => 'Encuentro',
			'actuacion'    => 'Actuación',
			'proyeccion'   => 'Proyección audiovisual',
			'inauguracion' => 'Inauguración',
			'clausura'     => 'Clausura',
			'descanso'     => 'Descanso',
			'otra'         => 'Otra',
		);
	}







	public static function kind_label( string $kind ): string {
		$lista = self::activity_kinds();
		return $lista[ $kind ] ?? $lista['otra'];
	}
}
}








namespace Evt\Meta;

use Evt\PostType\ActivityPostType;
use Evt\PostType\SpeakerPostType;











if ( ! class_exists( 'Evt\Meta\ProgrammeMetaRegistration', false ) ) {
final class ProgrammeMetaRegistration {






	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ), 12 );
	}






	public static function speaker_schema(): array {
		return array(
			ProgrammeMetaKeys::SPEAKER_ROLE     => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			ProgrammeMetaKeys::SPEAKER_ORG      => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			ProgrammeMetaKeys::SPEAKER_FEATURED => array(
				'type'     => 'boolean',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_bool' ),
			),
		);
	}






	public static function activity_schema(): array {
		return array(
			ProgrammeMetaKeys::ACTIVITY_KIND     => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_kind' ),
			),
			ProgrammeMetaKeys::ACTIVITY_DATE     => array(
				'type'     => 'string',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_date' ),
			),
			ProgrammeMetaKeys::ACTIVITY_START    => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_time' ),
			),
			ProgrammeMetaKeys::ACTIVITY_END      => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_time' ),
			),
			ProgrammeMetaKeys::ACTIVITY_VENUE    => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			ProgrammeMetaKeys::ACTIVITY_ROOM     => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			ProgrammeMetaKeys::ACTIVITY_SEATS    => array(
				'type'     => 'integer',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_id' ),
			),
			ProgrammeMetaKeys::ACTIVITY_SPEAKERS => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_id_list' ),
			),
			ProgrammeMetaKeys::ACTIVITY_VIDEO    => array(
				'type'     => 'string',
				'sanitize' => 'esc_url_raw',
			),
			ProgrammeMetaKeys::ACTIVITY_GUESTS   => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_textarea_field',
			),
		);
	}






	public static function register_meta(): void {
		$defaults = array(
			'string'  => '',
			'integer' => 0,
			'boolean' => false,
		);
		$mapa     = array(
			SpeakerPostType::POST_TYPE  => self::speaker_schema(),
			ActivityPostType::POST_TYPE => self::activity_schema(),
		);

		foreach ( $mapa as $post_type => $schema ) {
			foreach ( $schema as $key => $spec ) {
				register_post_meta(
					$post_type,
					$key,
					array(
						'type'              => $spec['type'],
						'single'            => true,
						'default'           => $defaults[ $spec['type'] ],
						'sanitize_callback' => $spec['sanitize'],
						'auth_callback'     => array( EventMetaRegistration::class, 'auth_edit_event' ),
						'show_in_rest'      => false,
					)
				);
			}
		}
	}







	public static function sanitize_kind( $value ): string {



		return EventMetaKeys::in_list(
			is_scalar( $value ) ? (string) $value : '',
			ProgrammeMetaKeys::activity_kinds(),
			'otra'
		);
	}












	public static function sanitize_time( $value ): string {
		$texto = is_scalar( $value ) ? trim( (string) $value ) : '';
		if ( ! preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', $texto ) ) {
			return '';
		}
		return $texto;
	}







	public static function sanitize_id_list( $value ): string {
		if ( is_array( $value ) ) {
			$partes = $value;
		} else {
			$partes = explode( ',', is_scalar( $value ) ? (string) $value : '' );
		}
		$ids = array();
		foreach ( $partes as $uno ) {
			$id = absint( $uno );
			if ( $id > 0 && ! in_array( $id, $ids, true ) ) {
				$ids[] = $id;
			}
		}
		return implode( ',', $ids );
	}
}
}








namespace Evt\Meta;
















if ( ! class_exists( 'Evt\Meta\RegistrationMetaKeys', false ) ) {
final class RegistrationMetaKeys {



	public const REG_TAX_ID      = 'evt_reg_tax_id';
	public const REG_NAME        = 'evt_reg_name';
	public const REG_SURNAME     = 'evt_reg_surname';
	public const REG_EMAIL       = 'evt_reg_email';
	public const REG_PHONE       = 'evt_reg_phone';
	public const REG_CENTRE      = 'evt_reg_centre';
	public const REG_CENTRE_CODE = 'evt_reg_centre_code';








	public const USER_CENTRE_CODE = 'codigo';







	public const REG_CONSENT_VERSION = 'evt_reg_consent_version';
	public const REG_CONSENT_AT      = 'evt_reg_consent_at';









	public const REG_WORKSHOP = 'evt_reg_workshop';







	public const REG_USER = 'evt_reg_user';







	public const REG_BY = 'evt_reg_by';






	public const REG_ATTENDANCE = 'evt_reg_attendance';







	public const REG_ANSWERS = 'evt_reg_answers';










	public const REG_FILES = 'evt_reg_files';






	public const REG_TOKEN = 'evt_reg_token';






	public const SIGNUP_OPEN = 'evt_signup_open';




	public const SIGNUP_START = 'evt_signup_start';
	public const SIGNUP_END   = 'evt_signup_end';







	public const SIGNUP_PUBLIC = 'evt_signup_public';




	public const SIGNUP_QUESTIONS = 'evt_signup_questions';







	public const WORKSHOP_OPEN  = 'evt_workshop_open';
	public const WORKSHOP_START = 'evt_workshop_start';
	public const WORKSHOP_END   = 'evt_workshop_end';




	public const WORKSHOP_MAX = 'evt_workshop_max';




	public const WORKSHOP_HELP = 'evt_workshop_help';








	public const WORKSHOP_WHERE = 'evt_workshop_where';




	public const WHERE_SIGNUP = 'inscripcion';
	public const WHERE_APART  = 'aparte';






	public static function workshop_places(): array {
		return array(
			self::WHERE_SIGNUP => 'En el formulario de inscripción',
			self::WHERE_APART  => 'Aparte, después de inscribirse',
		);
	}








	public const WORKSHOP_VIEW = 'evt_workshop_view';




	public const VIEW_LIST  = 'lista';
	public const VIEW_SLOTS = 'franjas';
	public const VIEW_GRID  = 'cuadrante';






	public static function workshop_views(): array {
		return array(
			self::VIEW_LIST  => 'En una lista, todos seguidos',
			self::VIEW_SLOTS => 'Por franjas: una lista de talleres en cada franja horaria',
			self::VIEW_GRID  => 'En cuadrante: una fila por taller y una columna por franja',
		);
	}




	public const WORKSHOP_ONE_DAY = 'evt_workshop_one_day';







	public const WORKSHOP_OPTIONAL = 'evt_workshop_optional';







	public const SIGNUP_CENTRE_TYPES = 'evt_signup_centre_types';








	public const ATTENDANCE_POINTS = 'evt_attendance_points';







	public const CONSENT_PRIVACY = 'evt_consent_privacy';
	public const CONSENT_IMAGE   = 'evt_consent_image';
	public const CONSENT_VERSION = 'evt_consent_version';






	public static function registration_keys(): array {
		return array(
			self::REG_TAX_ID,
			self::REG_NAME,
			self::REG_SURNAME,
			self::REG_EMAIL,
			self::REG_PHONE,
			self::REG_CENTRE,
			self::REG_CENTRE_CODE,
			self::REG_CONSENT_VERSION,
			self::REG_CONSENT_AT,
			self::REG_WORKSHOP,
			self::REG_ANSWERS,
			self::REG_FILES,
			self::REG_TOKEN,
			self::REG_USER,
			self::REG_BY,
			self::REG_ATTENDANCE,
		);
	}






	public static function signup_keys(): array {
		return array(
			self::SIGNUP_OPEN,
			self::SIGNUP_START,
			self::SIGNUP_END,
			self::SIGNUP_PUBLIC,
			self::SIGNUP_QUESTIONS,
			self::WORKSHOP_OPEN,
			self::WORKSHOP_START,
			self::WORKSHOP_END,
			self::WORKSHOP_MAX,
			self::WORKSHOP_HELP,
			self::WORKSHOP_WHERE,
			self::WORKSHOP_VIEW,
			self::WORKSHOP_ONE_DAY,
			self::WORKSHOP_OPTIONAL,
			self::SIGNUP_CENTRE_TYPES,
			self::ATTENDANCE_POINTS,
			self::CONSENT_PRIVACY,
			self::CONSENT_IMAGE,
			self::CONSENT_VERSION,
		);
	}














	public static function question_types(): array {
		return array(
			'check' => 'Casilla',
			'one'   => 'Una opción',
			'many'  => 'Varias opciones',
			'text'  => 'Texto corto',
			'file'  => 'Archivo',
		);
	}







	public static function has_options( string $type ): bool {
		return 'one' === $type || 'many' === $type;
	}
}
}








namespace Evt\Domain;






















if ( ! class_exists( 'Evt\Domain\DateRange', false ) ) {
final class DateRange {








	public static function of( string $start, string $end = '' ): string {
		$desde = self::parts( $start );
		if ( array() === $desde ) {
			return '';
		}

		$hasta = self::parts( $end );
		if ( array() === $hasta ) {
			return 'Desde el ' . self::day( $desde );
		}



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













	public static function text( $days, string $start, string $end = '' ): string {
		$lista = self::days( $days );
		return array() === $lista ? self::of( $start, $end ) : self::of_days( $lista );
	}















	public static function of_days( array $days ): string {
		$days = self::days( $days );
		if ( array() === $days ) {
			return '';
		}
		$primero = self::parts( (string) reset( $days ) );
		$ultimo  = self::parts( (string) end( $days ) );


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







	private static function enumerate( array $cosas ): string {
		$ultima = (string) array_pop( $cosas );
		return array() === $cosas ? $ultima : implode( ', ', $cosas ) . ' y ' . $ultima;
	}







	private static function stamp( array $day ): int {
		return (int) gmmktime( 0, 0, 0, $day['m'], $day['d'], $day['y'] );
	}







	private static function day( array $day ): string {
		return sprintf( '%d de %s de %d', $day['d'], self::month( $day['m'] ), $day['y'] );
	}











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











	private static function month( int $month ): string {
		global $wp_locale;
		return mb_strtolower( (string) $wp_locale->get_month( $month ), 'UTF-8' );
	}
}
}








namespace Evt\Domain;

use Evt\Meta\ProgrammeMetaKeys;







if ( ! class_exists( 'Evt\Domain\ActivityInput', false ) ) {
final class ActivityInput {










	public static function speaker( array $raw ): array {
		$name   = self::text( $raw, 'name' );
		$errors = '' === $name ? array( 'name' ) : array();

		return array(
			'ok'     => array() === $errors,
			'errors' => $errors,
			'data'   => array(
				'name'     => $name,
				'role'     => self::text( $raw, 'role' ),
				'org'      => self::text( $raw, 'org' ),
				'bio'      => isset( $raw['bio'] ) ? trim( (string) $raw['bio'] ) : '',
				'featured' => ! empty( $raw['featured'] ),
			),
		);
	}












	public static function activity( array $raw ): array {
		$errors = array();

		$title = self::text( $raw, 'title' );
		$kind  = self::text( $raw, 'kind' );


		$date  = DateRange::iso( self::text( $raw, 'date' ) );
		$start = self::hour( self::text( $raw, 'start' ) );
		$end   = self::hour( self::text( $raw, 'end' ) );
		$seats = isset( $raw['seats'] ) ? (int) $raw['seats'] : 0;

		if ( '' === $title ) {
			$errors[] = 'title';
		}
		if ( '' === $kind || ! isset( ProgrammeMetaKeys::activity_kinds()[ $kind ] ) ) {
			$errors[] = 'kind';
		}
		if ( ! self::is_date( $date ) ) {
			$errors[] = 'date';
		}
		if ( '' !== $start && ! self::is_time( $start ) ) {
			$errors[] = 'start';
		}
		if ( '' !== $end && ! self::is_time( $end ) ) {
			$errors[] = 'end';
		}


		if ( self::is_time( $start ) && self::is_time( $end ) && $end < $start ) {
			$errors[] = 'time_order';
		}
		if ( $seats < 0 ) {
			$errors[] = 'seats';
		}
		$video = self::text( $raw, 'video' );
		if ( '' !== $video && ! preg_match( '~^https?://[^\s]+$~i', $video ) ) {
			$errors[] = 'video';
		}

		return array(
			'ok'     => array() === $errors,
			'errors' => $errors,
			'data'   => array(
				'title'    => $title,
				'kind'     => isset( ProgrammeMetaKeys::activity_kinds()[ $kind ] ) ? $kind : 'otra',
				'date'     => self::is_date( $date ) ? $date : '',
				'start'    => self::is_time( $start ) ? $start : '',
				'end'      => self::is_time( $end ) ? $end : '',
				'venue'    => self::text( $raw, 'venue' ),
				'room'     => self::text( $raw, 'room' ),
				'seats'    => max( 0, $seats ),
				'summary'  => isset( $raw['summary'] ) ? trim( (string) $raw['summary'] ) : '',
				'speakers' => self::ids( $raw['speakers'] ?? array() ),
				'video'    => $video,
				'guests'   => isset( $raw['guests'] ) ? trim( (string) $raw['guests'] ) : '',
			),
		);
	}







	public static function why( array $errors ): string {
		$textos = array(
			'name'       => 'el nombre',
			'title'      => 'el título',
			'kind'       => 'el tipo de actividad',
			'date'       => 'el día',
			'start'      => 'la hora de inicio',
			'end'        => 'la hora de fin',
			'time_order' => 'la hora de fin, que es anterior a la de inicio',
			'seats'      => 'el aforo, que no puede ser negativo',
			'video'      => 'la dirección del vídeo, que tiene que empezar por https://',
		);
		$faltan = array();
		foreach ( $errors as $codigo ) {
			if ( isset( $textos[ $codigo ] ) ) {
				$faltan[] = $textos[ $codigo ];
			}
		}
		if ( array() === $faltan ) {
			return 'No se ha podido guardar: revise lo escrito.';
		}
		return 'No se ha podido guardar. Revise ' . implode( ', ', $faltan ) . '.';
	}








	private static function text( array $raw, string $clave ): string {
		return isset( $raw[ $clave ] ) ? trim( (string) $raw[ $clave ] ) : '';
	}







	private static function ids( $valor ): array {
		if ( is_string( $valor ) ) {
			$valor = explode( ',', $valor );
		}
		if ( ! is_array( $valor ) ) {
			return array();
		}
		$out = array();
		foreach ( $valor as $uno ) {
			$id = (int) $uno;
			if ( $id > 0 && ! in_array( $id, $out, true ) ) {
				$out[] = $id;
			}
		}
		return $out;
	}







	private static function is_date( string $date ): bool {
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			return false;
		}
		$parts = array_map( 'intval', explode( '-', $date ) );
		return checkdate( $parts[1], $parts[2], $parts[0] );
	}







	private static function hour( string $typed ): string {
		if ( 1 !== preg_match( '/^(\d{1,2})\s*[:.h]?\s*(\d{2})$/i', $typed, $trozos ) ) {
			return $typed;
		}
		return sprintf( '%02d:%02d', $trozos[1], $trozos[2] );
	}







	private static function is_time( string $time ): bool {
		if ( ! preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', $time ) ) {
			return false;
		}
		return true;
	}
}
}








namespace Evt\Domain;

use Evt\Meta\RegistrationMetaKeys;



















if ( ! class_exists( 'Evt\Domain\SignupQuestions', false ) ) {
final class SignupQuestions {







	public const MAX_OPTIONS = 50;










	public static function read( $stored ): array {
		if ( is_string( $stored ) ) {
			$stored = '' === trim( $stored ) ? array() : json_decode( $stored, true );
		}
		if ( ! is_array( $stored ) ) {
			return array();
		}

		$out    = array();
		$vistos = array();
		foreach ( $stored as $raw ) {
			if ( ! is_array( $raw ) ) {
				continue;
			}
			$pregunta = self::one( $raw );
			if ( '' === $pregunta['label'] ) {
				continue;
			}



			if ( '' !== $pregunta['id'] ) {
				if ( isset( $vistos[ $pregunta['id'] ] ) ) {
					continue;
				}
				$vistos[ $pregunta['id'] ] = true;
			}
			$out[] = $pregunta;
		}
		return $out;
	}







	private static function one( array $raw ): array {
		$type = isset( $raw['type'] ) ? (string) $raw['type'] : '';
		if ( ! isset( RegistrationMetaKeys::question_types()[ $type ] ) ) {
			$type = 'text';
		}

		$label = isset( $raw['label'] ) ? trim( (string) $raw['label'] ) : '';

		return array(
			'id'       => self::clean_id( isset( $raw['id'] ) ? (string) $raw['id'] : '' ),
			'label'    => $label,
			'type'     => $type,
			'options'  => RegistrationMetaKeys::has_options( $type ) ? self::options( $raw['options'] ?? array() ) : array(),
			'required' => ! empty( $raw['required'] ),
		);
	}







	public static function options( $raw ): array {
		if ( is_string( $raw ) ) {
			$raw = preg_split( '/\r\n|\r|\n/', $raw );
		}
		if ( ! is_array( $raw ) ) {
			return array();
		}

		$out = array();
		foreach ( $raw as $opcion ) {
			if ( ! is_scalar( $opcion ) ) {
				continue;
			}
			$opcion = trim( (string) $opcion );
			if ( '' === $opcion || in_array( $opcion, $out, true ) ) {
				continue;
			}
			$out[] = $opcion;
			if ( count( $out ) >= self::MAX_OPTIONS ) {
				break;
			}
		}
		return $out;
	}







	private static function clean_id( string $id ): string {
		$id = strtolower( trim( $id ) );
		return (bool) preg_match( '/^q[a-z0-9]{6,32}$/', $id ) ? $id : '';
	}







	public static function is_id( string $id ): bool {
		return '' !== self::clean_id( $id );
	}











	public static function with_ids( array $preguntas, callable $entropy ): array {
		$vistos = array();
		foreach ( $preguntas as $i => $pregunta ) {
			$id = isset( $pregunta['id'] ) ? (string) $pregunta['id'] : '';
			while ( '' === $id || isset( $vistos[ $id ] ) ) {
				$id = 'q' . substr( strtolower( preg_replace( '/[^a-zA-Z0-9]/', '', (string) $entropy() ) ), 0, 12 );
				$id = self::is_id( $id ) ? $id : '';
			}
			$vistos[ $id ]         = true;
			$preguntas[ $i ]['id'] = $id;
		}
		return $preguntas;
	}















	public static function refuse( array $antes, array $ahora, bool $locked ): array {
		if ( ! $locked ) {
			return array();
		}

		$previas = array();
		foreach ( $antes as $pregunta ) {
			$previas[ (string) $pregunta['id'] ] = $pregunta;
		}

		$errores = array();
		foreach ( $ahora as $pregunta ) {
			$id = isset( $pregunta['id'] ) ? (string) $pregunta['id'] : '';
			if ( ! isset( $previas[ $id ] ) ) {
				continue;
			}
			$previa = $previas[ $id ];

			if ( $previa['type'] !== $pregunta['type'] ) {
				$errores[] = 'type_changed:' . $id;
			}
			$perdidas = array_diff( (array) $previa['options'], (array) $pregunta['options'] );
			if ( array() !== $perdidas ) {
				$errores[] = 'option_removed:' . $id;
			}
		}
		return $errores;
	}


















	public static function answers( array $preguntas, array $raw ): array {
		$errores = array();
		$datos   = array();

		foreach ( $preguntas as $pregunta ) {
			$id    = (string) $pregunta['id'];
			$valor = $raw[ $id ] ?? null;

			if ( 'file' === $pregunta['type'] ) {
				continue;
			}

			switch ( $pregunta['type'] ) {
				case 'check':
					$datos[ $id ] = ! empty( $valor );
					if ( $pregunta['required'] && ! $datos[ $id ] ) {
						$errores[] = $id;
					}
					break;

				case 'one':
					$elegida      = is_scalar( $valor ) ? trim( (string) $valor ) : '';
					$datos[ $id ] = in_array( $elegida, (array) $pregunta['options'], true ) ? $elegida : '';
					if ( $pregunta['required'] && '' === $datos[ $id ] ) {
						$errores[] = $id;
					}
					break;

				case 'many':
					$elegidas = is_array( $valor ) ? $valor : array();
					$limpias  = array();
					foreach ( $elegidas as $una ) {
						$una = is_scalar( $una ) ? trim( (string) $una ) : '';
						if ( in_array( $una, (array) $pregunta['options'], true ) && ! in_array( $una, $limpias, true ) ) {
							$limpias[] = $una;
						}
					}
					$datos[ $id ] = $limpias;
					if ( $pregunta['required'] && array() === $limpias ) {
						$errores[] = $id;
					}
					break;

				default:
					$texto        = is_scalar( $valor ) ? trim( (string) $valor ) : '';
					$datos[ $id ] = mb_substr( $texto, 0, 250 );
					if ( $pregunta['required'] && '' === $datos[ $id ] ) {
						$errores[] = $id;
					}
			}
		}

		return array(
			'ok'     => array() === $errores,
			'errors' => $errores,
			'data'   => $datos,
		);
	}








	public static function as_text( array $pregunta, $respuesta ): string {
		if ( 'check' === $pregunta['type'] ) {
			return $respuesta ? 'Sí' : 'No';
		}
		if ( is_array( $respuesta ) ) {
			return implode( ', ', array_map( 'strval', $respuesta ) );
		}
		return is_scalar( $respuesta ) ? (string) $respuesta : '';
	}
}
}








namespace Evt\Domain;












if ( ! class_exists( 'Evt\Domain\RegistrationInput', false ) ) {
final class RegistrationInput {












	public static function core( array $raw, array $centres = array() ): array {
		$errors = array();

		$tax_id      = self::tax_id( self::text( $raw, 'tax_id' ) );
		$name        = self::text( $raw, 'name' );
		$surname     = self::text( $raw, 'surname' );
		$email       = strtolower( self::text( $raw, 'email' ) );
		$phone       = self::phone( self::text( $raw, 'phone' ) );
		$centre      = self::text( $raw, 'centre' );
		$centre_code = '';
		$centre_name = '';
		$consent     = ! empty( $raw['consent'] );

		if ( ! self::is_tax_id( $tax_id ) ) {
			$errors[] = 'tax_id';
		}
		if ( '' === $name ) {
			$errors[] = 'name';
		}
		if ( '' === $surname ) {
			$errors[] = 'surname';
		}
		if ( ! self::is_email( $email ) ) {
			$errors[] = 'email';
		}



		if (
			'' !== $centre &&
			self::is_centre_code( $centre ) &&
			! empty( $centres ) &&
			isset( $centres[ $centre ] )
		) {
			$centre_code = $centre;
			$centre_name = (string) $centres[ $centre ];
		} else {
			$errors[] = 'centre';
		}
		if ( ! $consent ) {
			$errors[] = 'consent';
		}

		return array(
			'ok'     => array() === $errors,
			'errors' => $errors,
			'data'   => array(
				'tax_id'      => $tax_id,
				'name'        => $name,
				'surname'     => $surname,
				'email'       => $email,
				'phone'       => $phone,
				'centre'      => $centre_name,
				'centre_code' => $centre_code,
				'consent'     => $consent,
			),
		);
	}







	public static function why( array $errors ): string {
		$textos = array(
			'tax_id'  => 'el documento de identidad',
			'name'    => 'el nombre',
			'surname' => 'los apellidos',
			'email'   => 'el correo electrónico',
			'centre'  => 'el centro',
			'consent' => 'la aceptación del tratamiento de datos',
		);

		$faltan = array();
		foreach ( $errors as $error ) {
			if ( isset( $textos[ $error ] ) && ! in_array( $textos[ $error ], $faltan, true ) ) {
				$faltan[] = $textos[ $error ];
			}
		}

		if ( array() === $faltan ) {
			return 'No se ha podido completar la inscripción.';
		}
		if ( 1 === count( $faltan ) ) {
			return 'Revise ' . $faltan[0] . '.';
		}

		$ultimo = array_pop( $faltan );
		return 'Revise ' . implode( ', ', $faltan ) . ' y ' . $ultimo . '.';
	}













	public static function tax_id( string $value ): string {
		$valor = strtoupper( (string) preg_replace( '/[\s.\-]/', '', $value ) );
		if ( preg_match( '/^(\d{1,7})([A-Z])$/', $valor, $m ) ) {
			$completo = str_pad( $m[1], 8, '0', STR_PAD_LEFT );
			return self::dni_letter( $completo ) === $m[2] ? $completo . $m[2] : $valor;
		}
		if ( preg_match( '/^([XYZ])(\d{1,6})([A-Z])$/', $valor, $m ) ) {
			$completo = str_pad( $m[2], 7, '0', STR_PAD_LEFT );
			$numero   = (string) strpos( 'XYZ', $m[1] ) . $completo;
			return self::dni_letter( $numero ) === $m[3] ? $m[1] . $completo . $m[3] : $valor;
		}
		return $valor;
	}







	private static function dni_letter( string $digits ): string {
		return substr( 'TRWAGMYFPDXBNJZSQVHLCKE', (int) $digits % 23, 1 );
	}













	public static function is_tax_id( string $value ): bool {
		return (bool) preg_match( '/^[A-Z0-9]{6,15}$/', $value );
	}









	public static function is_centre_code( string $value ): bool {
		return (bool) preg_match( '/^\d{8}$/', trim( $value ) );
	}














	public static function is_email( string $value ): bool {
		return (bool) preg_match( '/^[^@\s\x80-\xFF]+@[^@\s.\x80-\xFF]+(\.[^@\s.\x80-\xFF]+)+$/', $value );
	}







	public static function phone( string $value ): string {
		return trim( (string) preg_replace( '/[^\d+ ]/', '', $value ) );
	}








	private static function text( array $raw, string $key ): string {
		$value = $raw[ $key ] ?? '';
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
}








namespace Evt\Domain;

































if ( ! class_exists( 'Evt\Domain\WorkshopChoice', false ) ) {
final class WorkshopChoice {




	public const TOO_MANY = 'demasiados';




	public const REPEATED = 'repetido';




	public const CLASH = 'solapa';




	public const OTHER_DAY = 'otro_dia';




	public const NOT_HERE = 'no_es_un_taller_del_evento';




	public const MISSING = 'falta';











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







	public static function store( array $ids ): string {
		return implode( ',', self::ids( $ids ) );
	}









	public static function max( $value ): int {
		$n = is_scalar( $value ) ? (int) $value : 0;
		return max( 1, $n );
	}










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







	public static function slot_label( string $slot ): string {
		$horas = array_values( array_filter( explode( '-', $slot ), 'strlen' ) );
		return array() === $horas ? 'Sin hora' : implode( '–', $horas );
	}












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











	private static function how_many( int $max, bool $by_slots ): string {
		return $by_slots
			? sprintf( 'Tiene que elegir %d talleres, uno por franja, mientras queden plazas.', $max )
			: sprintf( 'Tiene que elegir al menos un taller, y puede elegir hasta %d.', $max );
	}







	private static function minutes( string $hhmm ): ?int {
		if ( ! preg_match( '/^(\d{1,2}):(\d{2})/', trim( $hhmm ), $m ) ) {
			return null;
		}
		return (int) $m[1] * 60 + (int) $m[2];
	}
}
}








namespace Evt\Domain;

use Evt\Meta\EventMetaKeys;






if ( ! class_exists( 'Evt\Domain\EventInput', false ) ) {
final class EventInput {










	public static function validate( array $raw ): array {
		$errors = array();

		$title   = isset( $raw['title'] ) ? trim( (string) $raw['title'] ) : '';
		$start   = isset( $raw['start_date'] ) ? DateRange::iso( (string) $raw['start_date'] ) : '';
		$end     = isset( $raw['end_date'] ) ? DateRange::iso( (string) $raw['end_date'] ) : '';
		$venue   = isset( $raw['venue'] ) ? trim( (string) $raw['venue'] ) : '';
		$section = isset( $raw['section_type'] ) ? trim( (string) $raw['section_type'] ) : '';
		$parent  = isset( $raw['parent'] ) ? (int) $raw['parent'] : 0;

		if ( '' === $title ) {
			$errors[] = 'title';
		}





		$days = array();
		if ( isset( $raw['days'] ) ) {
			$typed = array_filter( array_map( array( DateRange::class, 'iso' ), array_map( 'strval', (array) $raw['days'] ) ), 'strlen' );
			$days  = DateRange::days( $typed );
			if ( count( $days ) < count( array_unique( $typed ) ) ) {
				$errors[] = 'days';
			}
			$start = array() !== $days ? $days[0] : '';
			$end   = array() !== $days ? $days[ count( $days ) - 1 ] : '';
		}



		$is_root = $parent <= 0;

		if ( $is_root && ! self::is_valid_date( $start ) ) {
			$errors[] = 'start_date';
		}
		if ( '' !== $end && ! self::is_valid_date( $end ) ) {
			$errors[] = 'end_date';
		}
		if ( self::is_valid_date( $start ) && self::is_valid_date( $end ) && $end < $start ) {
			$errors[] = 'date_order';
		}

		if ( '' !== $section && ! isset( EventMetaKeys::section_types()[ $section ] ) ) {
			$errors[] = 'section_type';
		}
		if ( ! $is_root && '' === $section ) {
			$errors[] = 'section_type';
		}

		return array(
			'ok'     => array() === $errors,
			'errors' => $errors,
			'data'   => array(
				'title'        => $title,
				'start_date'   => self::is_valid_date( $start ) ? $start : '',
				'end_date'     => self::is_valid_date( $end ) ? $end : '',
				'days'         => $days,
				'venue'        => $venue,
				'section_type' => $is_root ? '' : $section,
				'parent'       => max( 0, $parent ),
			),
		);
	}







	private static function is_valid_date( string $date ): bool {
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			return false;
		}
		$parts = array_map( 'intval', explode( '-', $date ) );
		return checkdate( $parts[1], $parts[2], $parts[0] );
	}
}
}








namespace Evt\Domain;

use Evt\Meta\EventMetaKeys;












if ( ! class_exists( 'Evt\Domain\EventState', false ) ) {
final class EventState {










	public static function of( string $start, string $end, string $today = '' ): string {
		$start = trim( $start );
		$end   = trim( $end );
		$today = '' !== trim( $today ) ? trim( $today ) : gmdate( 'Y-m-d' );


		if ( '' === $start ) {
			return EventMetaKeys::STATE_UPCOMING;
		}
		if ( '' === $end || $end < $start ) {
			$end = $start;
		}
		if ( $today < $start ) {
			return EventMetaKeys::STATE_UPCOMING;
		}
		if ( $today > $end ) {
			return EventMetaKeys::STATE_FINISHED;
		}
		return EventMetaKeys::STATE_OPEN;
	}







	public static function label( string $state ): string {
		return (string) ( EventMetaKeys::states()[ $state ] ?? '' );
	}
}
}








namespace Evt\Access;

use Evt\Meta\EventMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\RegistrationPostType;
use Evt\PostType\SpeakerPostType;
use Evt\Taxonomy\EventTaxonomies;








if ( ! class_exists( 'Evt\Access\EventAccess', false ) ) {
final class EventAccess {









	public const USER_AREA_META = 'evt_area';




	public const CAP_MANAGE = 'evt_manage_app';




	public const CAP_ALL_AREAS = 'evt_edit_all_areas';








	public const CAP_CUSTOM_CSS = 'evt_edit_custom_css';









	public const CAP_CUSTOM_JS = 'evt_edit_custom_js';






	public static function register(): void {
		add_filter( 'map_meta_cap', array( self::class, 'map_meta_cap' ), 10, 4 );
		add_filter( 'rest_request_before_callbacks', array( self::class, 'guard_rest_routes' ), 10, 3 );
		add_filter( 'rest_pre_insert_evt_event', array( self::class, 'validate_rest_areas' ), 10, 2 );
		add_action( 'admin_init', array( self::class, 'validate_admin_areas' ) );
		add_filter( 'wp_insert_post_data', array( self::class, 'guard_parent' ), 10, 2 );
		add_action( 'save_post_' . EventPostType::POST_TYPE, array( self::class, 'stamp_area' ), 20 );
		add_action( 'save_post_' . SpeakerPostType::POST_TYPE, array( self::class, 'stamp_area' ) );
		add_action( 'save_post_' . ActivityPostType::POST_TYPE, array( self::class, 'stamp_area' ) );
	}















	public static function scoped_types(): array {
		return array(
			EventPostType::POST_TYPE        => 'edit_evt_events',
			SpeakerPostType::POST_TYPE      => 'edit_evt_speakers',
			ActivityPostType::POST_TYPE     => 'edit_evt_activities',
			RegistrationPostType::POST_TYPE => 'edit_evt_registrations',
		);
	}







	public static function is_manager( int $user_id = 0 ): bool {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		return user_can( $user_id, self::CAP_MANAGE ) || user_can( $user_id, 'manage_options' );
	}







	public static function can_edit_all_areas( int $user_id = 0 ): bool {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		return user_can( $user_id, self::CAP_ALL_AREAS ) || self::is_manager( $user_id );
	}







	public static function user_areas( int $user_id = 0 ): array {
		$assignment = self::scope_assignment_state( $user_id );
		return 'resolved' === $assignment['state'] ? $assignment['ids'] : array();
	}










	public static function user_area_key(): string {
		global $wpdb;
		return $wpdb->get_blog_prefix() . self::USER_AREA_META;
	}













	public static function set_user_areas( int $user_id, array $areas ): void {
		if ( $user_id <= 0 ) {
			return;
		}
		update_user_option( $user_id, self::USER_AREA_META, array_values( array_map( 'intval', $areas ) ) );
		delete_user_meta( $user_id, self::USER_AREA_META );
	}










	public static function scope_assignment_state( int $user_id = 0 ): array {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		if ( $user_id <= 0 ) {
			return array(
				'state'   => 'empty',
				'ids'     => array(),
				'invalid' => array(),
				'legacy'  => false,
				'network' => false,
			);
		}
		$local   = metadata_exists( 'user', $user_id, self::user_area_key() );
		$raw     = $local
			? get_user_meta( $user_id, self::user_area_key(), true )
			: get_user_meta( $user_id, self::USER_AREA_META, true );
		$network = ! $local && metadata_exists( 'user', $user_id, self::USER_AREA_META );
		$scalar  = is_scalar( $raw ) ? trim( (string) $raw ) : '';
		$legacy  = ! is_array( $raw ) && '' !== $scalar;
		$values  = is_array( $raw ) ? $raw : ( '' === $scalar ? array() : explode( ',', $scalar ) );
		$ids     = array();
		$invalid = array();
		foreach ( $values as $value ) {
			$value = is_scalar( $value ) ? trim( (string) $value ) : '';
			$id    = ctype_digit( $value ) ? absint( $value ) : 0;
			if ( $id > 0 && get_term( $id, EventTaxonomies::AREA ) instanceof \WP_Term ) {
				$ids[] = $id;
			} else {
				$invalid[] = $value;
			}
		}
		$ids   = array_values( array_unique( $ids ) );
		$state = $invalid ? 'invalid' : ( count( $ids ) > 1 ? 'ambiguous' : ( $ids ? 'resolved' : 'empty' ) );
		return compact( 'state', 'ids', 'invalid', 'legacy', 'network' );
	}







	public static function scope_assignment_message( int $user_id ): string {
		$state = self::scope_assignment_state( $user_id )['state'];
		if ( 'ambiguous' === $state ) {
			return 'Su perfil conserva varios ámbitos y necesita que administración elija uno.';
		}
		if ( 'invalid' === $state ) {
			return 'Su perfil contiene un ámbito inválido y necesita que administración lo revise.';
		}
		return 'No tiene ningún ámbito asignado en su perfil. El ámbito lo pone quien administra el aplicativo.';
	}






	public static function scope_diagnostics(): array {
		$rows = array();
		foreach ( get_users() as $user ) {
			if ( ! ( $user instanceof \WP_User ) || self::can_edit_all_areas( $user->ID ) ) {
				continue;
			}
			if ( ! user_can( $user, 'edit_evt_events' ) && ! array_intersect( array( 'editor', 'evt_organiser' ), $user->roles ) ) {
				continue;
			}
			$rows[] = array_merge(
				array(
					'user_id' => $user->ID,
					'login'   => $user->user_login,
				),
				self::scope_assignment_state( $user->ID )
			);
		}
		return $rows;
	}







	public static function scope_areas( int $user_id = 0 ): array {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		static $cache = array();
		$assigned     = self::user_areas( $user_id );
		$key          = $user_id . ':' . implode( ',', $assigned ) . ':' . wp_cache_get_last_changed( 'terms' );
		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}
		$areas = array();
		foreach ( $assigned as $id ) {
			$children = get_term_children( $id, EventTaxonomies::AREA );
			if ( is_wp_error( $children ) ) {
				return array();
			}
			$areas = array_merge( $areas, array( $id ), $children );
		}
		$cache[ $key ] = self::clean_ids( $areas );
		return $cache[ $key ];
	}
















	public static function guard_rest_routes( $response, $handler, $request ) {
		unset( $handler );
		if ( is_wp_error( $response ) || ! preg_match( '#^/wp/v2/(evt_[^/]+)#i', $request->get_route(), $ruta ) ) {
			return $response;
		}
		$tipo  = strtolower( $ruta[1] );
		$tipos = self::scoped_types();
		$id    = isset( $tipos[ $tipo ] ) ? absint( $request->get_url_params()['id'] ?? 0 ) : 0;
		$abre  = current_user_can( $tipos[ $tipo ] ?? 'edit_evt_events' ) || self::is_manager();
		if ( $abre && ( 0 === $id || array() !== EventPostType::hide_unpublished_sections( array( get_post( $id ) ) ) ) ) {
			return $response;
		}
		return new \WP_Error( 'evt_rest_forbidden', 'Entre con una cuenta que gestione eventos.', array( 'status' => rest_authorization_required_code() ) );
	}








	public static function validate_rest_areas( $prepared, $request ) {
		if ( is_wp_error( $prepared ) ) {
			return $prepared;
		}
		$post_id = absint( $request->get_url_params()['id'] ?? 0 );
		if ( ! $request->has_param( EventTaxonomies::AREA ) ) {
			if ( $post_id > 0 || self::can_edit_all_areas() ) {
				return $prepared;
			}
			$assigned = self::user_areas();
			if ( array() === $assigned ) {
				return new \WP_Error( 'evt_area_forbidden', self::scope_assignment_message( get_current_user_id() ), array( 'status' => 403 ) );
			}
			$requested = $assigned;
		} else {
			$requested = (array) $request->get_param( EventTaxonomies::AREA );
		}
		$final = self::resolve_area_assignment( $post_id, $requested );
		if ( is_wp_error( $final ) ) {
			return $final;
		}
		if ( 0 === $post_id && ! self::can_edit_all_areas() && in_array( $request->get_param( 'status' ), array( 'publish', 'future', 'private' ), true ) ) {
			return new \WP_Error( 'evt_scope_draft_first', 'Cree el evento como borrador antes de publicarlo, para que tenga ámbito desde el principio.', array( 'status' => 400 ) );
		}
		$request->set_param( EventTaxonomies::AREA, $final );
		return $prepared;
	}









	public static function resolve_area_assignment( int $post_id, array $requested, int $user_id = 0 ) {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();
		$ids     = array();
		foreach ( $requested as $value ) {
			if ( ! is_scalar( $value ) ) {
				return new \WP_Error( 'evt_area_invalid', 'El ámbito solicitado no existe.', array( 'status' => 400 ) );
			}
			$value = trim( (string) $value );
			$id    = ctype_digit( $value ) ? absint( $value ) : 0;
			if ( $id <= 0 || ! ( get_term( $id, EventTaxonomies::AREA ) instanceof \WP_Term ) ) {
				return new \WP_Error( 'evt_area_invalid', 'El ámbito solicitado no existe.', array( 'status' => 400 ) );
			}
			$ids[] = $id;
		}
		$ids = array_values( array_unique( $ids ) );
		if ( self::can_edit_all_areas( $user_id ) ) {
			return $ids;
		}
		$allowed = self::scope_areas( $user_id );
		if ( array() === $allowed ) {
			return new \WP_Error( 'evt_area_forbidden', self::scope_assignment_message( $user_id ), array( 'status' => 403 ) );
		}
		if ( array_diff( $ids, $allowed ) ) {
			return new \WP_Error( 'evt_area_forbidden', 'No puede asignar un ámbito de otra rama.', array( 'status' => 403 ) );
		}
		$foreign = $post_id > 0 ? array_diff( self::post_areas( $post_id ), $allowed ) : array();
		$final   = array_values( array_unique( array_merge( $ids, $foreign ) ) );
		if ( array() === $final ) {
			return new \WP_Error( 'evt_area_required', 'El contenido debe conservar al menos un ámbito organizador.', array( 'status' => 400 ) );
		}
		return $final;
	}








	public static function may_assign_areas( array $requested, int $user_id = 0 ): bool {
		if ( self::can_edit_all_areas( $user_id ) ) {
			return true;
		}
		$allowed = self::scope_areas( $user_id );
		if ( array() === $requested || array() === $allowed ) {
			return false;
		}
		foreach ( $requested as $term_id ) {
			$id = absint( $term_id );
			if ( ! in_array( $id, $allowed, true ) || ! ( get_term( $id, EventTaxonomies::AREA ) instanceof \WP_Term ) ) {
				return false;
			}
		}
		return true;
	}






	public static function validate_admin_areas(): void {
		global $pagenow;


		$action = isset( $_POST['action'] ) ? (string) $_POST['action'] : '';
		if ( ! ( 'post.php' === $pagenow && 'editpost' === $action ) && ! ( 'admin-ajax.php' === $pagenow && 'inline-save' === $action ) && ! ( 'edit.php' === $pagenow && in_array( $action, array( 'edit', 'bulk_edit' ), true ) ) ) {
			return;
		}
		$request = wp_unslash( $_POST );
		if ( EventPostType::POST_TYPE !== ( $request['post_type'] ?? '' ) || ( ! isset( $request['tax_input'][ EventTaxonomies::AREA ] ) && empty( $request['evt_area_present'] ) ) ) {
			return;
		}
		$requested = $request['tax_input'][ EventTaxonomies::AREA ] ?? array();
		$requested = is_array( $requested ) ? $requested : explode( ',', (string) $requested );
		$final     = self::resolve_area_assignment( absint( $request['post_ID'] ?? 0 ), $requested );
		if ( is_wp_error( $final ) ) {
			wp_die( esc_html( $final->get_error_message() ), 'Ámbito no permitido', array( 'response' => absint( $final->get_error_data()['status'] ?? 403 ) ) );
		}
		$_POST['tax_input'][ EventTaxonomies::AREA ] = $final;

	}


















	public static function guard_parent( array $data, array $postarr ): array {
		$tipo    = (string) ( $data['post_type'] ?? '' );
		$user_id = get_current_user_id();

		if ( $user_id <= 0 || ! isset( self::scoped_types()[ $tipo ] ) ) {
			return $data;
		}
		$post_id = absint( $postarr['ID'] ?? 0 );
		$antes   = $post_id > 0 ? (int) get_post_field( 'post_parent', $post_id ) : 0;
		$pedido  = (int) ( $data['post_parent'] ?? 0 );
		if ( $pedido === $antes ) {
			return $data;
		}
		if ( RegistrationPostType::POST_TYPE === $tipo ) {
			if ( $post_id > 0 ) {
				$data['post_parent'] = $antes;
			}
			return $data;
		}
		if ( $pedido > 0 && ! self::can_edit( $user_id, $pedido ) ) {
			$data['post_parent'] = $antes;
		}



		if ( 0 === $pedido && $antes > 0 && ! self::can_edit_all_areas( $user_id ) ) {
			$data['post_parent'] = $antes;
		}
		return $data;
	}







	public static function admin_area_error( array $request ) {
		if ( EventPostType::POST_TYPE !== ( $request['post_type'] ?? '' ) || ( ! isset( $request['tax_input'][ EventTaxonomies::AREA ] ) && empty( $request['evt_area_present'] ) ) ) {
			return null;
		}
		$requested = $request['tax_input'][ EventTaxonomies::AREA ] ?? array();
		$requested = is_array( $requested ) ? $requested : explode( ',', (string) $requested );
		$result    = self::resolve_area_assignment( absint( $request['post_ID'] ?? 0 ), $requested );
		return is_wp_error( $result ) ? $result : null;
	}














	public static function post_areas( int $post_id ): array {
		$terms = get_the_terms( self::root_id( $post_id ), EventTaxonomies::AREA );
		if ( ! is_array( $terms ) ) {
			return array();
		}
		return self::clean_ids( wp_list_pluck( $terms, 'term_id' ) );
	}







	public static function root_id( int $post_id ): int {
		$guard = 0;
		while ( $post_id > 0 && $guard < 10 ) {
			$parent = (int) get_post_field( 'post_parent', $post_id );
			if ( $parent <= 0 ) {
				break;
			}
			$post_id = $parent;
			++$guard;
		}
		return $post_id;
	}














	public static function is_archived( int $post_id ): bool {
		if ( $post_id <= 0 ) {
			return false;
		}
		return (bool) get_post_meta( self::root_id( $post_id ), EventMetaKeys::ARCHIVED, true );
	}





















	public static function can_archive( int $user_id, int $post_id ): bool {
		return self::can_open( $user_id, $post_id );
	}












	public static function can_unarchive( int $user_id = 0 ): bool {
		return self::is_manager( $user_id );
	}















	public static function can_toggle_archived( int $user_id, int $post_id ): bool {
		return self::is_archived( $post_id )
			? self::can_unarchive( $user_id )
			: self::can_archive( $user_id, $post_id );
	}














	public static function can_open( int $user_id, int $post_id ): bool {
		if ( $user_id <= 0 || $post_id <= 0 ) {
			return false;
		}
		$cap = self::scoped_cap( $post_id );
		if ( '' === $cap ) {
			return false;
		}
		if ( self::can_edit_all_areas( $user_id ) ) {
			return true;
		}
		if ( ! user_can( $user_id, $cap ) ) {
			return false;
		}

		$mine = self::scope_areas( $user_id );
		if ( array() === $mine ) {
			return false;
		}

		$theirs = self::post_areas( $post_id );
		if ( array() === $theirs ) {



			return 'auto-draft' === get_post_status( self::root_id( $post_id ) )
				&& (int) get_post_field( 'post_author', self::root_id( $post_id ) ) === $user_id;
		}

		return array() !== array_intersect( $mine, $theirs );
	}























	public static function can_edit( int $user_id, int $post_id ): bool {
		if ( ! self::can_open( $user_id, $post_id ) ) {
			return false;
		}
		return ! self::is_archived( $post_id ) || self::is_manager( $user_id );
	}







	private static function scoped_cap( int $post_id ): string {
		$tipos = self::scoped_types();
		$tipo  = (string) get_post_type( $post_id );
		return isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ] : '';
	}











	public static function stamp_area( int $post_id ): void {
		if ( array() !== self::post_areas( $post_id ) ) {
			return;
		}
		$areas = self::user_areas( (int) get_post_field( 'post_author', $post_id ) );
		if ( array() === $areas ) {
			return;
		}
		wp_set_object_terms( $post_id, $areas, EventTaxonomies::AREA );
	}








	public static function can_publish( int $user_id, int $post_id = 0 ): bool {
		if ( $user_id <= 0 || ! user_can( $user_id, 'publish_evt_events' ) ) {
			return false;
		}
		if ( $post_id <= 0 ) {
			return true;
		}
		return self::can_edit( $user_id, $post_id );
	}











	public static function can_edit_custom_css( int $user_id, int $post_id ): bool {
		return self::can_edit_code( $user_id, $post_id, self::CAP_CUSTOM_CSS );
	}













	public static function can_edit_custom_js( int $user_id, int $post_id ): bool {
		if ( ! self::can_edit_code( $user_id, $post_id, self::CAP_CUSTOM_JS ) ) {
			return false;
		}

		$suelto = ! is_multisite() || user_can( $user_id, 'unfiltered_html' );

















		return (bool) apply_filters( 'evt_allow_custom_js', $suelto, $user_id, $post_id );
	}









	private static function can_edit_code( int $user_id, int $post_id, string $cap ): bool {
		if ( $user_id <= 0 || ! user_can( $user_id, $cap ) ) {
			return false;
		}
		return self::can_edit( $user_id, $post_id );
	}










	public static function why_not_editable( int $user_id, int $post_id ): string {
		if ( self::can_edit( $user_id, $post_id ) ) {
			return '';
		}


		if ( self::can_open( $user_id, $post_id ) ) {
			return 'Este evento está marcado como histórico: se puede consultar y exportar, pero ya no se edita. Para volver a abrirlo, pídalo a quien administre el aplicativo.';
		}
		$cap = self::scoped_cap( $post_id );
		if ( '' === $cap || ! user_can( $user_id, $cap ) ) {
			return 'Su perfil no organiza eventos. Si debería hacerlo, pídalo a quien administre el aplicativo.';
		}
		if ( array() === self::user_areas( $user_id ) ) {
			return self::scope_assignment_message( $user_id );
		}
		$nombres = array(
			EventPostType::POST_TYPE    => 'Este evento',
			SpeakerPostType::POST_TYPE  => 'Este ponente',
			ActivityPostType::POST_TYPE => 'Esta actividad',
		);
		$que     = $nombres[ (string) get_post_type( $post_id ) ] ?? 'Esto';
		return $que . ' es de otro ámbito. Solo lo edita el ámbito que lo organiza o quien administra el aplicativo.';
	}



















	public static function map_meta_cap( array $caps, string $cap, int $user_id, array $args ): array {
		if ( 'assign_term' === $cap ) {
			$term = isset( $args[0] ) ? get_term( (int) $args[0] ) : null;
			if ( $term instanceof \WP_Term && EventTaxonomies::AREA === $term->taxonomy && ! self::may_assign_areas( array( (int) $term->term_id ), $user_id ) ) {
				return array( 'do_not_allow' );
			}
			return $caps;
		}
		if ( ! in_array( $cap, array( 'edit_post', 'delete_post', 'publish_post', 'read_post' ), true ) ) {
			return $caps;
		}
		$post_id = isset( $args[0] ) ? (int) $args[0] : 0;
		if ( $post_id <= 0 || ! isset( self::scoped_types()[ (string) get_post_type( $post_id ) ] ) ) {
			return $caps;
		}
		if ( 'read_post' === $cap ) {
			return self::map_read_post( $caps, $user_id, $post_id );
		}
		if ( ! self::can_edit( $user_id, $post_id ) ) {
			return array( 'do_not_allow' );
		}
		return $caps;
	}


















	private static function map_read_post( array $caps, int $user_id, int $post_id ): array {
		$status = get_post_status_object( (string) get_post_status( $post_id ) );
		if ( null !== $status && $status->public ) {
			return $caps;
		}
		return self::can_open( $user_id, $post_id ) ? $caps : array( 'do_not_allow' );
	}







	private static function clean_ids( array $values ): array {
		$out = array();
		foreach ( $values as $value ) {
			$id = (int) $value;
			if ( $id > 0 ) {
				$out[] = $id;
			}
		}
		return array_values( array_unique( $out ) );
	}
}
}








namespace Evt\Access;

use Evt\PostType\EventPostType;








if ( ! class_exists( 'Evt\Access\SiteRest', false ) ) {
final class SiteRest {






	public static function register(): void {
		add_filter( 'rest_user_query', array( self::class, 'users' ) );
		add_filter( 'wp_sitemaps_users_query_args', array( self::class, 'users' ) );
		add_filter( 'rest_request_before_callbacks', array( self::class, 'user' ), 10, 3 );
		add_filter( 'rest_term_search_query', array( self::class, 'terms' ) );
		add_filter( 'oembed_request_post_id', array( self::class, 'oembed_post' ) );
		add_filter( 'oembed_response_data', array( self::class, 'oembed_author' ), 10, 2 );
	}









	public static function users( $args ) {
		if ( empty( $args['has_published_posts'] ) || ! is_array( $args['has_published_posts'] ) || self::sees_all() ) {
			return $args;
		}
		$args['has_published_posts'] = self::not_ours( $args['has_published_posts'] );
		if ( array() === $args['has_published_posts'] ) {

			$args['include'] = array( 0 );
		}
		return $args;
	}









	public static function user( $response, $handler, $request ) {
		unset( $handler );
		if ( is_wp_error( $response ) || ! preg_match( '#^/wp/v2/users/(\d+)$#i', $request->get_route(), $ruta ) ) {
			return $response;
		}
		$user_id = (int) $ruta[1];
		if ( get_current_user_id() === $user_id || self::sees_all() || current_user_can( 'edit_user', $user_id ) ) {
			return $response;
		}
		$types = self::not_ours( get_post_types( array( 'show_in_rest' => true ) ) );
		if ( count_user_posts( $user_id, $types ) > 0 ) {
			return $response;
		}
		return new \WP_Error( 'evt_rest_user_forbidden', 'No puede ver esta cuenta.', array( 'status' => rest_authorization_required_code() ) );
	}







	public static function terms( $args ) {
		if ( ! self::sees_all() ) {
			$args['taxonomy'] = self::not_ours( (array) ( $args['taxonomy'] ?? array() ) );
			if ( array() === $args['taxonomy'] ) {
				$args['include'] = array( 0 );
			}
		}
		return $args;
	}










	public static function oembed_post( $post_id ) {
		$post = $post_id > 0 ? get_post( $post_id ) : null;
		return null === $post || array() !== EventPostType::hide_unpublished_sections( array( $post ) ) ? $post_id : 0;
	}








	public static function oembed_author( $data, $post ) {
		if ( array() === self::not_ours( array( $post->post_type ) ) ) {
			$data['author_name'] = get_bloginfo( 'name' );
			$data['author_url']  = get_home_url();
		}
		return $data;
	}






	private static function sees_all(): bool {
		return array() !== array_filter( EventAccess::scoped_types(), 'current_user_can' ) || EventAccess::is_manager() || current_user_can( 'list_users' );
	}







	private static function not_ours( array $names ): array {
		return array_values( (array) preg_grep( '/^evt_/', $names, PREG_GREP_INVERT ) );
	}
}
}








namespace Evt\PostType;

use Evt\Access\EventAccess;








if ( ! class_exists( 'Evt\PostType\EventPostType', false ) ) {
final class EventPostType {

	public const POST_TYPE = 'evt_event';




	public const TEMPLATE_META = '_wp_page_template';




	public const TEMPLATE_DEFAULT = 'default';




	public const OPTION_ROOT_URLS = 'evt_root_urls';




	public const ENTRY_VAR = 'evt_entry';






	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'               => 'Eventos',
					'singular_name'      => 'Evento',
					'add_new'            => 'Añadir evento',
					'add_new_item'       => 'Añadir evento',
					'edit_item'          => 'Editar evento',
					'new_item'           => 'Nuevo evento',
					'view_item'          => 'Ver evento',
					'search_items'       => 'Buscar eventos',
					'not_found'          => 'No se encontraron eventos',
					'not_found_in_trash' => 'No hay eventos en la papelera',
					'parent_item_colon'  => 'Página del evento:',
					'menu_name'          => 'Eventos',
				),
				'public'          => true,
				'hierarchical'    => true,
				'show_in_menu'    => true,
				'menu_position'   => 21,
				'menu_icon'       => 'dashicons-calendar-alt',
				'supports'        => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'page-attributes' ),
				'has_archive'     => false,


				'rewrite'         => array(
					'slug'       => 'evento',
					'with_front' => false,
				),
				'capability_type' => array( 'evt_event', 'evt_events' ),
				'map_meta_cap'    => true,
				'capabilities'    => self::capabilities(),
				'show_in_rest'    => true,
			)
		);





		add_filter( 'theme_' . self::POST_TYPE . '_templates', array( self::class, 'theme_templates' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( self::class, 'set_blank_template' ) );

		add_filter( 'request', array( self::class, 'resolve_request' ) );
		add_filter( 'post_type_link', array( self::class, 'root_link' ), 10, 2 );

		add_filter( 'post_type_link', array( self::class, 'draft_link' ), 20, 2 );
		add_filter( 'redirect_canonical', array( self::class, 'keep_entry_url' ) );
		add_filter( 'query_vars', array( self::class, 'query_vars' ) );
		add_filter( 'the_posts', array( self::class, 'hide_unpublished_sections' ) );
		add_action( 'before_delete_post', array( self::class, 'delete_what_hangs' ), 10, 2 );
	}




















	public static function delete_what_hangs( $post_id, $post = null ): void {
		$post = $post instanceof \WP_Post ? $post : get_post( (int) $post_id );
		if ( ! $post instanceof \WP_Post || self::POST_TYPE !== $post->post_type ) {
			return;
		}
		$hijos = get_posts(
			array(
				'post_type'        => array( self::POST_TYPE, SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE, RegistrationPostType::POST_TYPE ),
				'post_parent'      => (int) $post->ID,
				'post_status'      => 'any',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);

		$en_papelera = get_posts(
			array(
				'post_type'        => array( self::POST_TYPE, SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE, RegistrationPostType::POST_TYPE ),
				'post_parent'      => (int) $post->ID,
				'post_status'      => 'trash',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		foreach ( array_merge( $hijos, $en_papelera ) as $hijo ) {

			wp_delete_post( (int) $hijo, true );
		}
	}










	private static function event_of( \WP_Post $post ): int {
		$padre = (int) $post->post_parent;
		if ( $padre <= 0 ) {
			return 0;
		}
		if ( self::POST_TYPE === $post->post_type ) {
			return EventAccess::root_id( (int) $post->ID );
		}
		if ( in_array( $post->post_type, array( SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE ), true ) ) {
			return EventAccess::root_id( $padre );
		}
		return 0;
	}

















	public static function hide_unpublished_sections( $posts ) {
		if ( ! is_array( $posts ) || array() === $posts || is_admin() ) {
			return $posts;
		}
		$estado = array();
		$out    = array();
		foreach ( $posts as $post ) {
			$raiz = $post instanceof \WP_Post ? self::event_of( $post ) : 0;
			if ( $raiz <= 0 ) {
				$out[] = $post;
				continue;
			}
			if ( ! isset( $estado[ $raiz ] ) ) {
				$estado[ $raiz ] = 'publish' === get_post_status( $raiz )
					|| EventAccess::can_open( get_current_user_id(), $raiz );
			}
			if ( $estado[ $raiz ] ) {
				$out[] = $post;
			}
		}
		return $out;
	}






	public static function root_urls(): bool {





		return (bool) apply_filters( 'evt_root_urls', '1' === get_option( self::OPTION_ROOT_URLS, '' ) );
	}















	public static function resolve_request( $vars ) {
		if ( ! is_array( $vars ) ) {
			return $vars;
		}

		foreach ( array( 'page_id', 'p' ) as $clave ) {
			$id = isset( $vars[ $clave ] ) ? absint( $vars[ $clave ] ) : 0;
			if ( $id > 0 && self::POST_TYPE === get_post_type( $id ) ) {
				unset( $vars['page_id'] );
				$vars['p']         = $id;
				$vars['post_type'] = self::POST_TYPE;
				return $vars;
			}
		}




		if ( isset( $vars[ self::POST_TYPE ], $vars['page'] ) && preg_match( '~^(.+)/entry$~', (string) $vars[ self::POST_TYPE ], $m ) ) {
			$vars[ self::POST_TYPE ] = $m[1];
			$vars['name']            = $m[1];
			$vars[ self::ENTRY_VAR ] = absint( trim( (string) $vars['page'], '/' ) );
			unset( $vars['page'] );
			return $vars;
		}

		if ( ! self::root_urls() ) {
			return $vars;
		}


		$como = array_intersect_key( $vars, array_flip( array( 'pagename', 'name', 'attachment', 'error' ) ) );
		if ( array() === $como || isset( $vars['post_type'] ) || ! isset( $GLOBALS['wp'] ) ) {
			return $vars;
		}
		$ruta  = trim( (string) $GLOBALS['wp']->request, '/' );
		$ficha = 0;
		if ( preg_match( '~^(.+)/entry/(\d+)$~', $ruta, $m ) ) {
			$ruta  = $m[1];
			$ficha = absint( $m[2] );
		}
		if ( '' === $ruta || get_page_by_path( $ruta ) || get_page_by_path( $ruta, OBJECT, 'post' ) ) {
			return $vars;
		}
		$evento = get_page_by_path( $ruta, OBJECT, self::POST_TYPE );
		if ( ! $evento instanceof \WP_Post ) {
			return $vars;
		}
		return array_filter(
			array(
				self::POST_TYPE => $ruta,
				'post_type'     => self::POST_TYPE,
				'name'          => $ruta,
				self::ENTRY_VAR => $ficha,
			)
		);
	}










	public static function keep_entry_url( $url ) {
		return absint( get_query_var( self::ENTRY_VAR ) ) > 0 ? false : $url;
	}








	public static function entry_url( int $section_id, int $entry_id ): string {
		$url = (string) get_permalink( $section_id );



		if ( ! get_option( 'permalink_structure' ) || false !== strpos( $url, '?' ) ) {
			return add_query_arg( self::ENTRY_VAR, $entry_id, $url );
		}
		return user_trailingslashit( trailingslashit( $url ) . 'entry/' . $entry_id );
	}







	public static function query_vars( $vars ) {
		if ( is_array( $vars ) ) {
			$vars[] = self::ENTRY_VAR;
		}
		return $vars;
	}








	public static function root_link( $url, $post ) {
		if ( ! $post instanceof \WP_Post || self::POST_TYPE !== $post->post_type || ! self::root_urls() ) {
			return $url;
		}
		if ( ! get_option( 'permalink_structure' ) || in_array( $post->post_status, array( 'draft', 'pending', 'auto-draft' ), true ) ) {
			return $url;
		}
		return user_trailingslashit( home_url( '/' . get_page_uri( $post ) ) );
	}
















	public static function draft_link( $url, $post ) {
		if ( ! $post instanceof \WP_Post || self::POST_TYPE !== $post->post_type || ! get_option( 'permalink_structure' ) ) {
			return $url;
		}
		foreach ( get_post_ancestors( $post ) as $ancestro ) {
			if ( '' === (string) get_post_field( 'post_name', $ancestro ) ) {
				return add_query_arg(
					array(
						'post_type' => self::POST_TYPE,
						'p'         => (int) $post->ID,
					),
					home_url( '/' )
				);
			}
		}
		return $url;
	}












	public static function theme_templates( $templates ): array {
		$propias = is_array( $templates ) ? $templates : array();

		return array_merge( wp_get_theme()->get_page_templates( null, 'page' ), $propias );
	}






	public static function page_templates(): array {
		return array_merge(
			array( self::TEMPLATE_DEFAULT => 'La del tema' ),
			wp_get_theme()->get_page_templates( null, self::POST_TYPE )
		);
	}











	public static function blank_template(): string {
		$plantillas = wp_get_theme()->get_page_templates( null, self::POST_TYPE );
		$encontrada = '';

		foreach ( $plantillas as $fichero => $rotulo ) {
			if ( preg_match( '/blank|en\s*blanco|vac[ií]a/iu', (string) $fichero . ' ' . (string) $rotulo ) ) {
				$encontrada = (string) $fichero;
				break;
			}
		}










		return (string) apply_filters( 'evt_blank_page_template', $encontrada, $plantillas );
	}












	public static function set_blank_template( int $post_id ): void {
		if ( metadata_exists( 'post', $post_id, self::TEMPLATE_META ) ) {
			return;
		}

		$plantilla = self::blank_template();
		if ( '' === $plantilla ) {
			return;
		}

		update_post_meta( $post_id, self::TEMPLATE_META, $plantilla );
	}











	public static function capabilities(): array {
		return self::cap_map( 'evt_event', 'evt_events' );
	}








	public static function cap_map( string $one, string $many ): array {
		return array(
			'edit_post'              => 'edit_' . $one,
			'read_post'              => 'read_' . $one,
			'delete_post'            => 'delete_' . $one,
			'edit_posts'             => 'edit_' . $many,
			'edit_others_posts'      => 'edit_others_' . $many,
			'publish_posts'          => 'publish_' . $many,
			'read_private_posts'     => 'read_private_' . $many,
			'delete_posts'           => 'delete_' . $many,
			'delete_private_posts'   => 'delete_private_' . $many,
			'delete_published_posts' => 'delete_published_' . $many,
			'delete_others_posts'    => 'delete_others_' . $many,
			'edit_private_posts'     => 'edit_private_' . $many,
			'edit_published_posts'   => 'edit_published_' . $many,
		);
	}









	public static function grant_caps_to_roles(): void {
		$maps = array(
			self::POST_TYPE                 => self::capabilities(),
			SpeakerPostType::POST_TYPE      => SpeakerPostType::capabilities(),
			ActivityPostType::POST_TYPE     => ActivityPostType::capabilities(),
			RegistrationPostType::POST_TYPE => RegistrationPostType::capabilities(),
		);

		$every = array_keys( self::capabilities() );





		$organiser_events = array(
			'edit_post',
			'read_post',
			'delete_post',
			'edit_posts',
			'edit_others_posts',
			'publish_posts',
			'read_private_posts',
			'delete_posts',
			'delete_published_posts',
			'edit_published_posts',
		);









		$organiser_registrations = array(
			'edit_post',
			'read_post',
			'delete_post',
			'edit_posts',
			'edit_others_posts',
			'read_private_posts',
			'delete_posts',
			'delete_others_posts',
			'delete_private_posts',
			'edit_private_posts',
		);

		$by_role = array(
			'editor'        => array(
				self::POST_TYPE                 => $organiser_events,
				SpeakerPostType::POST_TYPE      => $every,
				ActivityPostType::POST_TYPE     => $every,
				RegistrationPostType::POST_TYPE => $organiser_registrations,
			),
			'evt_organiser' => array(
				self::POST_TYPE                 => $organiser_events,
				SpeakerPostType::POST_TYPE      => $every,
				ActivityPostType::POST_TYPE     => $every,
				RegistrationPostType::POST_TYPE => $organiser_registrations,
			),
			'administrator' => array_fill_keys( array_keys( $maps ), $every ),
		);

		foreach ( $by_role as $slug => $por_tipo ) {
			$role = get_role( $slug );
			if ( ! $role ) {
				continue;
			}
			foreach ( $maps as $tipo => $map ) {
				foreach ( $por_tipo[ $tipo ] as $key ) {
					if ( isset( $map[ $key ] ) && ! $role->has_cap( $map[ $key ] ) ) {
						$role->add_cap( $map[ $key ] );
					}
				}
			}
		}

		self::grant_code_caps();
	}





















	public static function grant_code_caps(): void {
		$por_rol = array(
			'editor'        => array( EventAccess::CAP_CUSTOM_CSS ),
			'evt_organiser' => array( EventAccess::CAP_CUSTOM_CSS ),
			'administrator' => self::code_caps(),
		);

		foreach ( $por_rol as $slug => $caps ) {
			$role = get_role( $slug );
			if ( ! $role ) {
				continue;
			}
			foreach ( $caps as $cap ) {
				if ( ! $role->has_cap( $cap ) ) {
					$role->add_cap( $cap );
				}
			}
		}
	}






	public static function code_caps(): array {
		return array( EventAccess::CAP_CUSTOM_CSS, EventAccess::CAP_CUSTOM_JS );
	}









	public static function admin_only_code_caps(): array {
		return array( EventAccess::CAP_CUSTOM_JS );
	}







	public static function is_root( int $post_id ): bool {
		return $post_id > 0
			&& self::POST_TYPE === get_post_type( $post_id )
			&& 0 === (int) get_post_field( 'post_parent', $post_id );
	}
}
}








namespace Evt\PostType;

use Evt\Taxonomy\EventTaxonomies;








if ( ! class_exists( 'Evt\PostType\SpeakerPostType', false ) ) {
final class SpeakerPostType {

	public const POST_TYPE = 'evt_speaker';






	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'               => 'Ponentes',
					'singular_name'      => 'Ponente',
					'add_new'            => 'Añadir ponente',
					'add_new_item'       => 'Añadir ponente',
					'edit_item'          => 'Editar ponente',
					'new_item'           => 'Nuevo ponente',
					'view_item'          => 'Ver ponente',
					'search_items'       => 'Buscar ponentes',
					'not_found'          => 'No se encontraron ponentes',
					'not_found_in_trash' => 'No hay ponentes en la papelera',
					'menu_name'          => 'Ponentes',
				),


				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'edit.php?post_type=' . EventPostType::POST_TYPE,
				'supports'        => array( 'title', 'editor', 'thumbnail', 'author' ),
				'has_archive'     => false,



				'taxonomies'      => array( EventTaxonomies::AREA ),
				'rewrite'         => false,
				'query_var'       => false,
				'capability_type' => array( 'evt_speaker', 'evt_speakers' ),
				'map_meta_cap'    => true,
				'capabilities'    => self::capabilities(),
				'show_in_rest'    => true,
			)
		);
	}






	public static function capabilities(): array {
		return EventPostType::cap_map( 'evt_speaker', 'evt_speakers' );
	}
}
}








namespace Evt\PostType;

use Evt\Taxonomy\EventTaxonomies;








if ( ! class_exists( 'Evt\PostType\ActivityPostType', false ) ) {
final class ActivityPostType {

	public const POST_TYPE = 'evt_activity';






	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'               => 'Actividades',
					'singular_name'      => 'Actividad',
					'add_new'            => 'Añadir actividad',
					'add_new_item'       => 'Añadir actividad',
					'edit_item'          => 'Editar actividad',
					'new_item'           => 'Nueva actividad',
					'view_item'          => 'Ver actividad',
					'search_items'       => 'Buscar actividades',
					'not_found'          => 'No se encontraron actividades',
					'not_found_in_trash' => 'No hay actividades en la papelera',
					'menu_name'          => 'Actividades',
				),

				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'edit.php?post_type=' . EventPostType::POST_TYPE,
				'supports'        => array( 'title', 'editor', 'author' ),
				'has_archive'     => false,



				'taxonomies'      => array( EventTaxonomies::AREA ),
				'rewrite'         => false,
				'query_var'       => false,
				'capability_type' => array( 'evt_activity', 'evt_activities' ),
				'map_meta_cap'    => true,
				'capabilities'    => self::capabilities(),
				'show_in_rest'    => true,
			)
		);
	}






	public static function capabilities(): array {
		return EventPostType::cap_map( 'evt_activity', 'evt_activities' );
	}
}
}








namespace Evt\PostType;



















if ( ! class_exists( 'Evt\PostType\RegistrationPostType', false ) ) {
final class RegistrationPostType {

	public const POST_TYPE = 'evt_registration';






	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'          => 'Inscripciones',
					'singular_name' => 'Inscripción',
					'menu_name'     => 'Inscripciones',
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => false,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => false,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'supports'            => array( 'title' ),
				'capability_type'     => array( 'evt_registration', 'evt_registrations' ),
				'map_meta_cap'        => true,
				'capabilities'        => self::capabilities(),
				'delete_with_user'    => false,
			)
		);
	}






	public static function capabilities(): array {
		return EventPostType::cap_map( 'evt_registration', 'evt_registrations' );
	}
}
}








namespace Evt\PublicFront;






if ( ! class_exists( 'Evt\PublicFront\ExitSignal', false ) ) {
final class ExitSignal extends \RuntimeException {






	public $url = '';






	public function __construct( string $url = '' ) {
		parent::__construct( '' === $url ? 'Salida sin redirección' : 'Redirección a ' . $url );
		$this->url = $url;
	}
}
}








namespace Evt\Centre;








if ( ! class_exists( 'Evt\Centre\CentreCatalogue', false ) ) {
final class CentreCatalogue {

	public const OPTION_CATALOGUE = 'evt_centres_catalogue';

	public const OPTION_STATUS = 'evt_centres_catalogue_status';






	public static function all(): array {
		$raw = get_option( self::OPTION_CATALOGUE, array() );
		return is_array( $raw ) ? $raw : array();
	}






	public static function all_active(): array {
		$all = self::all();
		$out = array();
		foreach ( $all as $code => $centre ) {
			if ( ! empty( $centre['active'] ) ) {
				$out[ $code ] = $centre;
			}
		}
		return $out;
	}






	public static function active_options(): array {
		$active = self::all_active();
		$out    = array();
		foreach ( $active as $code => $centre ) {
			$name = isset( $centre['name'] ) ? trim( (string) $centre['name'] ) : '';
			if ( '' !== $name ) {
				$out[ (string) $code ] = $name;
			}
		}

		uasort(
			$out,
			static function ( string $a, string $b ): int {
				return strcoll( $a, $b );
			}
		);

		return $out;
	}







	public static function find( string $code ): ?array {
		$code = trim( $code );
		if ( '' === $code ) {
			return null;
		}
		$all = self::all();
		return isset( $all[ $code ] ) && is_array( $all[ $code ] ) ? $all[ $code ] : null;
	}







	public static function is_active( string $code ): bool {
		$centre = self::find( $code );
		return null !== $centre && ! empty( $centre['active'] );
	}






	public static function status(): array {
		$defaults = array(
			'schema_version'       => 0,
			'sha256'               => '',
			'catalogue_updated_at' => '',
			'last_checked_at'      => '',
			'last_success_at'      => '',
			'last_error'           => '',
			'record_count'         => 0,
			'active_count'         => 0,
		);

		$raw = get_option( self::OPTION_STATUS, array() );
		if ( ! is_array( $raw ) ) {
			return $defaults;
		}

		return array_merge( $defaults, $raw );
	}






	public static function count(): int {
		return count( self::all() );
	}






	public static function active_count(): int {
		return count( self::all_active() );
	}
}
}








namespace Evt\Centre;

use RuntimeException;








if ( ! class_exists( 'Evt\Centre\CentreCatalogueSync', false ) ) {
final class CentreCatalogueSync {

	public const OPTION_MANIFEST_URL = 'evt_centres_manifest_url';

	public const OPTION_CATALOGUE_URL = 'evt_centres_catalogue_url';

	public const OPTION_LOCK = 'evt_centres_sync_lock';

	public const LOCK_TTL = 300;

	public const CRON_HOOK = 'evt_centres_cron_sync';

	public const HTTP_TIMEOUT = 30;






	public static function register_cron(): void {
		add_action( self::CRON_HOOK, array( self::class, 'cron_sync' ) );

		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + 3600, 'daily', self::CRON_HOOK );
		}
	}






	public static function cron_sync(): void {
		try {
			self::sync( false );
		} catch ( RuntimeException $e ) {

			unset( $e );
		}
	}







	public static function is_valid_https_url( string $url ): bool {
		$url = trim( $url );
		if ( '' === $url ) {
			return false;
		}
		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
		$host   = wp_parse_url( $url, PHP_URL_HOST );
		return 'https' === strtolower( (string) $scheme ) && '' !== trim( (string) $host );
	}






	public static function manifest_url(): string {
		$url = '';
		if ( defined( 'EVT_CENTRES_MANIFEST_URL' ) ) {
			$url = (string) EVT_CENTRES_MANIFEST_URL;
		}
		if ( '' === $url ) {
			$url = (string) get_option( self::OPTION_MANIFEST_URL, '' );
		}





		$filtered = apply_filters( 'evt_centres_manifest_url', $url );
		return is_string( $filtered ) ? trim( $filtered ) : '';
	}







	public static function catalogue_url( string $manifest_url = '' ): string {
		$url = '';
		if ( defined( 'EVT_CENTRES_CATALOGUE_URL' ) ) {
			$url = (string) EVT_CENTRES_CATALOGUE_URL;
		}
		if ( '' === $url ) {
			$url = (string) get_option( self::OPTION_CATALOGUE_URL, '' );
		}
		if ( '' === $url && '' !== $manifest_url ) {
			$dir = dirname( $manifest_url );
			if ( 'http:' === $dir || 'https:' === $dir ) {
				$dir = $manifest_url;
			}
			$url = trailingslashit( $dir ) . 'centros.min.json';
		}





		$filtered = apply_filters( 'evt_centres_catalogue_url', $url );
		return is_string( $filtered ) ? trim( $filtered ) : '';
	}










	public static function acquire_lock() {
		$token   = wp_generate_password( 32, false );
		$payload = array(
			'token' => $token,
			'time'  => time(),
		);

		wp_cache_delete( self::OPTION_LOCK, 'options' );
		wp_cache_delete( 'notoptions', 'options' );

		if ( add_option( self::OPTION_LOCK, $payload, '', 'no' ) ) {
			return $token;
		}

		$current = get_option( self::OPTION_LOCK );
		if ( is_array( $current ) && isset( $current['time'] ) ) {
			$elapsed = time() - (int) $current['time'];
			if ( $elapsed > self::LOCK_TTL ) {
				global $wpdb;

				$deleted = $wpdb->query(
					$wpdb->prepare(
						"DELETE FROM $wpdb->options WHERE option_name = %s AND option_value = %s",
						self::OPTION_LOCK,
						maybe_serialize( $current )
					)
				);

				if ( $deleted ) {
					wp_cache_delete( self::OPTION_LOCK, 'options' );
					wp_cache_delete( 'notoptions', 'options' );

					if ( add_option( self::OPTION_LOCK, $payload, '', 'no' ) ) {
						return $token;
					}
				}
			}
		}

		return false;
	}







	public static function release_lock( string $token ): bool {
		wp_cache_delete( self::OPTION_LOCK, 'options' );
		$current = get_option( self::OPTION_LOCK );
		if ( is_array( $current ) && isset( $current['token'] ) && hash_equals( (string) $current['token'], $token ) ) {
			global $wpdb;

			$deleted = $wpdb->query(
				$wpdb->prepare(
					"DELETE FROM $wpdb->options WHERE option_name = %s AND option_value = %s",
					self::OPTION_LOCK,
					maybe_serialize( $current )
				)
			);
			if ( $deleted ) {
				wp_cache_delete( self::OPTION_LOCK, 'options' );
				wp_cache_delete( 'notoptions', 'options' );
				return true;
			}
		}
		return false;
	}








	public static function sync( bool $force = false ): array {
		$token = self::acquire_lock();
		if ( false === $token ) {
			throw new RuntimeException( 'Hay otra sincronización de centros en curso. Espere a que finalice.' );
		}

		$status = CentreCatalogue::status();

		try {
			$manifest_url = self::manifest_url();
			if ( ! self::is_valid_https_url( $manifest_url ) ) {
				throw new RuntimeException( 'URL de manifest de centros inválida o no utiliza HTTPS.' );
			}


			$manifest_response = wp_safe_remote_get(
				$manifest_url,
				array(
					'timeout'    => self::HTTP_TIMEOUT,
					'sslverify'  => true,
					'user-agent' => 'WordPress/Evt',
				)
			);

			if ( is_wp_error( $manifest_response ) ) {

				throw new RuntimeException( 'Error al descargar manifest.json: ' . $manifest_response->get_error_message() );
			}

			$code = wp_remote_retrieve_response_code( $manifest_response );
			if ( 200 !== $code ) {

				throw new RuntimeException( sprintf( 'El servidor devolvió HTTP %d al solicitar manifest.json.', $code ) );
			}

			$manifest_body = wp_remote_retrieve_body( $manifest_response );
			$manifest      = json_decode( $manifest_body, true );

			if ( ! is_array( $manifest ) ) {
				throw new RuntimeException( 'El archivo manifest.json no contiene un JSON válido.' );
			}


			if ( empty( $manifest['schema_version'] ) || 1 !== (int) $manifest['schema_version'] ) {
				throw new RuntimeException( 'Versión de esquema incompatible en manifest.json.' );
			}

			if ( empty( $manifest['files']['centros.min.json']['sha256'] ) ) {
				throw new RuntimeException( 'El manifest.json no declara la entrada de centros.min.json con su sha256.' );
			}

			$remote_sha256 = trim( (string) $manifest['files']['centros.min.json']['sha256'] );
			$remote_count  = isset( $manifest['files']['centros.min.json']['records'] )
				? (int) $manifest['files']['centros.min.json']['records']
				: 0;
			$updated_at    = isset( $manifest['catalogue_updated_at'] ) && is_scalar( $manifest['catalogue_updated_at'] )
				? trim( (string) $manifest['catalogue_updated_at'] )
				: '';


			if ( ! $force && $remote_sha256 === $status['sha256'] && ! empty( $status['sha256'] ) && CentreCatalogue::count() > 0 ) {
				$status['last_checked_at'] = current_time( 'mysql' );
				$status['last_error']      = '';
				update_option( CentreCatalogue::OPTION_STATUS, $status, false );

				return array(
					'status'  => 'unchanged',
					'sha256'  => $remote_sha256,
					'records' => $status['record_count'],
					'active'  => $status['active_count'],
				);
			}


			$catalogue_url = self::catalogue_url( $manifest_url );
			if ( ! self::is_valid_https_url( $catalogue_url ) ) {
				throw new RuntimeException( 'URL del catálogo de centros inválida o no utiliza HTTPS.' );
			}

			$cat_response = wp_safe_remote_get(
				$catalogue_url,
				array(
					'timeout'    => 45,
					'sslverify'  => true,
					'user-agent' => 'WordPress/Evt',
				)
			);

			if ( is_wp_error( $cat_response ) ) {

				throw new RuntimeException( 'Error al descargar centros.min.json: ' . $cat_response->get_error_message() );
			}

			$cat_code = wp_remote_retrieve_response_code( $cat_response );
			if ( 200 !== $cat_code ) {

				throw new RuntimeException( sprintf( 'El servidor devolvió HTTP %d al solicitar centros.min.json.', $cat_code ) );
			}

			$cat_body = wp_remote_retrieve_body( $cat_response );


			$computed_sha256 = hash( 'sha256', $cat_body );
			if ( ! hash_equals( $remote_sha256, $computed_sha256 ) ) {
				throw new RuntimeException( 'El hash SHA-256 del archivo descargado no coincide con el declarado en manifest.json.' );
			}


			$items = json_decode( $cat_body, true );
			if ( ! is_array( $items ) ) {
				throw new RuntimeException( 'El archivo centros.min.json no contiene un array JSON válido.' );
			}

			if ( $remote_count > 0 && count( $items ) !== $remote_count ) {
				$msg = sprintf( 'El número de registros (%d) no coincide con el declarado en el manifest (%d).', count( $items ), $remote_count );

				throw new RuntimeException( $msg );
			}

			$indexed      = array();
			$active_count = 0;

			foreach ( $items as $idx => $item ) {
				if ( ! is_array( $item ) ) {
					$msg = sprintf( 'Registro en posición %d no es un objeto válido.', $idx );

					throw new RuntimeException( $msg );
				}

				$code = isset( $item['code'] ) && is_scalar( $item['code'] ) ? trim( (string) $item['code'] ) : '';
				if ( 1 !== preg_match( '/^\d{8}$/', $code ) ) {
					$msg = sprintf( 'Código de centro inválido en registro %d (debe tener exactamente 8 dígitos): "%s".', $idx, $code );

					throw new RuntimeException( $msg );
				}

				if ( isset( $indexed[ $code ] ) ) {
					$msg = sprintf( 'Código oficial duplicado en centros.min.json: "%s".', $code );

					throw new RuntimeException( $msg );
				}

				$name = isset( $item['name'] ) && is_scalar( $item['name'] ) ? trim( (string) $item['name'] ) : '';
				if ( '' === $name ) {
					$msg = sprintf( 'Denominación vacía para el centro con código "%s".', $code );

					throw new RuntimeException( $msg );
				}

				if ( ! isset( $item['active'] ) || ! is_bool( $item['active'] ) ) {
					$msg = sprintf( 'El campo "active" debe ser booleano para el centro con código "%s".', $code );

					throw new RuntimeException( $msg );
				}

				$is_active = (bool) $item['active'];
				if ( $is_active ) {
					++$active_count;
				}

				$indexed[ $code ] = array(
					'code'         => $code,
					'name'         => $name,
					'island'       => isset( $item['island'] ) && is_scalar( $item['island'] ) ? trim( (string) $item['island'] ) : '',
					'municipality' => isset( $item['municipality'] ) && is_scalar( $item['municipality'] ) ? trim( (string) $item['municipality'] ) : '',
					'type'         => isset( $item['type'] ) && is_scalar( $item['type'] ) ? trim( (string) $item['type'] ) : '',
					'active'       => $is_active,
				);
			}


			update_option( CentreCatalogue::OPTION_CATALOGUE, $indexed, false );

			$status = array(
				'schema_version'       => 1,
				'sha256'               => $remote_sha256,
				'catalogue_updated_at' => $updated_at,
				'last_checked_at'      => current_time( 'mysql' ),
				'last_success_at'      => current_time( 'mysql' ),
				'last_error'           => '',
				'record_count'         => count( $indexed ),
				'active_count'         => $active_count,
			);
			update_option( CentreCatalogue::OPTION_STATUS, $status, false );

			return array(
				'status'  => 'updated',
				'sha256'  => $remote_sha256,
				'records' => count( $indexed ),
				'active'  => $active_count,
			);
		} catch ( RuntimeException $e ) {
			$status['last_checked_at'] = current_time( 'mysql' );
			$status['last_error']      = $e->getMessage();
			update_option( CentreCatalogue::OPTION_STATUS, $status, false );

			throw $e;
		} finally {
			self::release_lock( $token );
		}
	}
}
}








namespace Evt\Centre;









if ( ! class_exists( 'Evt\Centre\CentreCatalog', false ) ) {
final class CentreCatalog {






	public static function register(): void {
		add_filter( 'evt_centres', array( self::class, 'provide_centres' ), 5, 1 );
		add_filter( 'evt_centre_types', array( self::class, 'provide_types' ), 5, 1 );
	}







	public static function provide_centres( array $centres ): array {
		if ( array() !== $centres ) {
			return $centres;
		}

		return CentreCatalogue::active_options();
	}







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
}








namespace Evt\Meta;

use Evt\Domain\SignupQuestions;
use Evt\PostType\RegistrationPostType;
use Evt\PostType\EventPostType;













if ( ! class_exists( 'Evt\Meta\RegistrationMetaRegistration', false ) ) {
final class RegistrationMetaRegistration {






	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ), 12 );
	}






	public static function registration_schema(): array {
		return array(
			RegistrationMetaKeys::REG_TAX_ID          => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_tax_id' ),
			),
			RegistrationMetaKeys::REG_NAME            => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			RegistrationMetaKeys::REG_SURNAME         => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			RegistrationMetaKeys::REG_EMAIL           => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_email',
			),
			RegistrationMetaKeys::REG_PHONE           => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			RegistrationMetaKeys::REG_CENTRE          => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			RegistrationMetaKeys::REG_CENTRE_CODE     => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			RegistrationMetaKeys::REG_CONSENT_VERSION => array(
				'type'     => 'integer',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_id' ),
			),
			RegistrationMetaKeys::REG_CONSENT_AT      => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_text_field',
			),
			RegistrationMetaKeys::REG_WORKSHOP        => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_workshops' ),
			),
			RegistrationMetaKeys::REG_ANSWERS         => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_answers' ),
			),
			RegistrationMetaKeys::REG_FILES           => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_files' ),
			),
			RegistrationMetaKeys::REG_TOKEN           => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_token' ),
			),
			RegistrationMetaKeys::REG_USER            => array(
				'type'     => 'integer',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_id' ),
			),
			RegistrationMetaKeys::REG_BY              => array(
				'type'     => 'integer',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_id' ),
			),
			RegistrationMetaKeys::REG_ATTENDANCE      => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_attendance' ),
			),
		);
	}






	public static function signup_schema(): array {
		return array(
			RegistrationMetaKeys::SIGNUP_OPEN         => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			RegistrationMetaKeys::SIGNUP_START        => array(
				'type'     => 'string',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_date' ),
			),
			RegistrationMetaKeys::SIGNUP_END          => array(
				'type'     => 'string',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_date' ),
			),
			RegistrationMetaKeys::SIGNUP_PUBLIC       => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			RegistrationMetaKeys::SIGNUP_QUESTIONS    => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_questions' ),
			),
			RegistrationMetaKeys::WORKSHOP_OPEN       => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			RegistrationMetaKeys::WORKSHOP_START      => array(
				'type'     => 'string',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_date' ),
			),
			RegistrationMetaKeys::WORKSHOP_END        => array(
				'type'     => 'string',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_date' ),
			),
			RegistrationMetaKeys::WORKSHOP_MAX        => array(
				'type'     => 'integer',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_id' ),
			),
			RegistrationMetaKeys::WORKSHOP_HELP       => array(
				'type'     => 'string',
				'sanitize' => 'sanitize_textarea_field',
			),
			RegistrationMetaKeys::WORKSHOP_WHERE      => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_workshop_where' ),
			),
			RegistrationMetaKeys::WORKSHOP_VIEW       => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_workshop_view' ),
			),
			RegistrationMetaKeys::WORKSHOP_ONE_DAY    => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			RegistrationMetaKeys::WORKSHOP_OPTIONAL   => array(
				'type'     => 'boolean',
				'sanitize' => array( self::class, 'sanitize_bool' ),
			),
			RegistrationMetaKeys::SIGNUP_CENTRE_TYPES => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_centre_types' ),
			),
			RegistrationMetaKeys::ATTENDANCE_POINTS   => array(
				'type'     => 'string',
				'sanitize' => array( self::class, 'sanitize_points' ),
			),
			RegistrationMetaKeys::CONSENT_PRIVACY     => array(
				'type'     => 'string',
				'sanitize' => 'wp_kses_post',
			),
			RegistrationMetaKeys::CONSENT_IMAGE       => array(
				'type'     => 'string',
				'sanitize' => 'wp_kses_post',
			),
			RegistrationMetaKeys::CONSENT_VERSION     => array(
				'type'     => 'integer',
				'sanitize' => array( EventMetaRegistration::class, 'sanitize_id' ),
			),
		);
	}






	public static function register_meta(): void {
		$defaults = array(
			'string'  => '',
			'integer' => 0,
			'boolean' => false,
		);

		foreach ( self::registration_schema() as $key => $spec ) {
			register_post_meta(
				RegistrationPostType::POST_TYPE,
				$key,
				array(
					'type'              => $spec['type'],
					'single'            => true,
					'default'           => $defaults[ $spec['type'] ],
					'sanitize_callback' => $spec['sanitize'],
					'auth_callback'     => '__return_false',
					'show_in_rest'      => false,
				)
			);
		}

		foreach ( self::signup_schema() as $key => $spec ) {
			register_post_meta(
				EventPostType::POST_TYPE,
				$key,
				array(
					'type'              => $spec['type'],
					'single'            => true,
					'default'           => $defaults[ $spec['type'] ],
					'sanitize_callback' => $spec['sanitize'],
					'auth_callback'     => array( EventMetaRegistration::class, 'auth_edit_event' ),
					'show_in_rest'      => false,
				)
			);
		}
	}







	public static function sanitize_tax_id( $value ): string {
		return \Evt\Domain\RegistrationInput::tax_id( is_scalar( $value ) ? (string) $value : '' );
	}







	public static function sanitize_token( $value ): string {
		$token = is_scalar( $value ) ? strtolower( trim( (string) $value ) ) : '';
		return (bool) preg_match( '/^[a-f0-9]{40}$/', $token ) ? $token : '';
	}







	public static function sanitize_workshops( $value ): string {
		return \Evt\Domain\WorkshopChoice::store( \Evt\Domain\WorkshopChoice::ids( $value ) );
	}







	public static function sanitize_attendance( $value ): string {
		return (string) wp_json_encode( \Evt\PublicFront\Attendance::read_marks( $value ) );
	}







	public static function sanitize_points( $value ): string {
		return (string) wp_json_encode( \Evt\PublicFront\Attendance::read_points( $value ) );
	}







	public static function sanitize_answers( $value ): string {
		if ( is_string( $value ) ) {
			$value = '' === trim( $value ) ? array() : json_decode( $value, true );
		}
		if ( ! is_array( $value ) ) {
			return '';
		}

		$out = array();
		foreach ( $value as $id => $respuesta ) {
			$id = (string) $id;
			if ( ! SignupQuestions::is_id( $id ) ) {
				continue;
			}
			if ( is_bool( $respuesta ) ) {
				$out[ $id ] = $respuesta;
			} elseif ( is_array( $respuesta ) ) {
				$out[ $id ] = array_values( array_map( 'sanitize_text_field', array_filter( $respuesta, 'is_scalar' ) ) );
			} elseif ( is_scalar( $respuesta ) ) {
				$out[ $id ] = sanitize_text_field( (string) $respuesta );
			}
		}

		return (string) wp_json_encode( $out );
	}













	public static function sanitize_files( $value ): string {
		if ( is_string( $value ) ) {
			$value = '' === trim( $value ) ? array() : json_decode( $value, true );
		}
		if ( ! is_array( $value ) ) {
			return '';
		}

		$out = array();
		foreach ( $value as $id => $descriptor ) {
			$id = (string) $id;
			if ( ! SignupQuestions::is_id( $id ) || ! is_array( $descriptor ) ) {
				continue;
			}
			$opaco  = isset( $descriptor['id'] ) ? strtolower( (string) $descriptor['id'] ) : '';
			$stored = isset( $descriptor['stored'] ) ? (string) $descriptor['stored'] : '';
			$sha    = isset( $descriptor['sha256'] ) ? strtolower( (string) $descriptor['sha256'] ) : '';
			if ( ! preg_match( '/^[a-f0-9]{32}$/', $opaco )
				|| ! preg_match( '#^[a-f0-9]{2}/[a-f0-9]{2}/[a-f0-9]{32}\.[a-z0-9]{1,8}$#', $stored )
				|| ! preg_match( '/^[a-f0-9]{64}$/', $sha ) ) {
				continue;
			}

			$out[ $id ] = array(
				'id'     => $opaco,
				'name'   => sanitize_file_name( (string) ( $descriptor['name'] ?? '' ) ),
				'mime'   => sanitize_mime_type( (string) ( $descriptor['mime'] ?? '' ) ),
				'size'   => max( 0, (int) ( $descriptor['size'] ?? 0 ) ),
				'sha256' => $sha,
				'stored' => $stored,
			);
		}

		return (string) wp_json_encode( $out );
	}







	public static function sanitize_questions( $value ): string {
		$preguntas = SignupQuestions::read( $value );
		foreach ( $preguntas as $i => $pregunta ) {
			$preguntas[ $i ]['label']   = sanitize_text_field( (string) $pregunta['label'] );
			$preguntas[ $i ]['options'] = array_map( 'sanitize_text_field', (array) $pregunta['options'] );
		}
		return (string) wp_json_encode( $preguntas );
	}







	public static function sanitize_bool( $value ): bool {
		return (bool) $value;
	}







	public static function sanitize_workshop_where( $value ): string {
		$value = is_scalar( $value ) ? (string) $value : '';
		return isset( RegistrationMetaKeys::workshop_places()[ $value ] ) ? $value : RegistrationMetaKeys::WHERE_SIGNUP;
	}







	public static function sanitize_workshop_view( $value ): string {
		$value = is_scalar( $value ) ? (string) $value : '';
		return isset( RegistrationMetaKeys::workshop_views()[ $value ] ) ? $value : RegistrationMetaKeys::VIEW_LIST;
	}







	public static function sanitize_centre_types( $value ): string {
		$tipos = is_array( $value ) ? $value : explode( ',', is_scalar( $value ) ? (string) $value : '' );
		$tipos = array_map(
			static function ( $tipo ): string {
				return is_scalar( $tipo ) ? trim( str_replace( ',', ' ', sanitize_text_field( (string) $tipo ) ) ) : '';
			},
			$tipos
		);
		return implode( ',', array_values( array_unique( array_filter( $tipos, 'strlen' ) ) ) );
	}
}
}








namespace Evt\Taxonomy;

use Evt\Access\EventAccess;
use Evt\PostType\EventPostType;














if ( ! class_exists( 'Evt\Taxonomy\EventTaxonomies', false ) ) {
final class EventTaxonomies {




	public const AREA = 'evt_area';




	public const TYPE = 'evt_type';




	public const COURSE = 'evt_course';


	public const EMAIL    = 'evt_scope_email';
	public const IMAGE_ID = 'evt_scope_image_id';






	public static function register(): void {
		$area_args                = self::args( 'Ámbitos organizativos', 'Ámbito organizativo' );
		$area_args['meta_box_cb'] = array( self::class, 'area_meta_box' );
		register_taxonomy( self::AREA, EventPostType::POST_TYPE, $area_args );
		register_taxonomy( self::TYPE, EventPostType::POST_TYPE, self::args( 'Tipologías', 'Tipología' ) );
		register_taxonomy( self::COURSE, EventPostType::POST_TYPE, self::args( 'Cursos escolares', 'Curso escolar' ) );
		register_term_meta(
			self::AREA,
			self::EMAIL,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => 'sanitize_email',
				'auth_callback'     => array( self::class, 'can_edit_meta' ),
			)
		);
		register_term_meta(
			self::AREA,
			self::IMAGE_ID,
			array(
				'type'              => 'integer',
				'single'            => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => array( self::class, 'can_edit_meta' ),
			)
		);
		add_action( self::AREA . '_add_form_fields', array( self::class, 'add_fields' ) );
		add_action( self::AREA . '_edit_form_fields', array( self::class, 'edit_fields' ) );
		add_action( 'created_' . self::AREA, array( self::class, 'save_fields' ) );
		add_action( 'edited_' . self::AREA, array( self::class, 'save_fields' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_media' ) );
		add_action( 'admin_notices', array( self::class, 'scope_notice' ) );
		add_filter( 'rest_' . self::AREA . '_query', array( self::class, 'rest_area_query' ) );
	}







	public static function rest_area_query( array $args ): array {
		$user_id = get_current_user_id();
		if ( $user_id > 0 && user_can( $user_id, 'edit_evt_events' ) && ! EventAccess::can_edit_all_areas( $user_id ) ) {
			$allowed         = EventAccess::scope_areas( $user_id );
			$args['include'] = array() === $allowed ? array( 0 ) : $allowed;
		}
		return $args;
	}








	public static function area_options( int $user_id = 0, bool $all = false ): array {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();
		$allowed = $all || EventAccess::can_edit_all_areas( $user_id ) ? null : EventAccess::scope_areas( $user_id );
		$terms   = get_terms(
			array(
				'taxonomy'   => self::AREA,
				'hide_empty' => false,
			)
		);
		if ( ! is_array( $terms ) ) {
			return array();
		}
		$names   = wp_list_pluck( $terms, 'name', 'term_id' );
		$options = array();
		foreach ( $terms as $term ) {
			$id = (int) $term->term_id;
			if ( null !== $allowed && ! in_array( $id, $allowed, true ) ) {
				continue;
			}
			$path           = array_reverse( get_ancestors( $id, self::AREA, 'taxonomy' ) );
			$path[]         = $id;
			$options[ $id ] = implode(
				' › ',
				array_map(
					static function ( $part ) use ( $names ) {
						return $names[ $part ] ?? '';
					},
					$path
				)
			);
		}
		return $options;
	}











	public static function area_tree(): array {
		$terminos = get_terms(
			array(
				'taxonomy'   => self::AREA,
				'hide_empty' => false,
				'orderby'    => 'name',
			)
		);
		if ( ! is_array( $terminos ) ) {
			return array();
		}
		$hijos = array();
		foreach ( $terminos as $t ) {
			$hijos[ (int) $t->parent ][] = $t;
		}
		$lista = array();
		$baja  = static function ( int $padre, int $nivel, string $ruta ) use ( &$baja, &$lista, $hijos ): void {
			foreach ( $hijos[ $padre ] ?? array() as $t ) {
				$aqui    = '' === $ruta ? (string) $t->name : $ruta . ' › ' . $t->name;
				$lista[] = array(
					'id'    => (int) $t->term_id,
					'name'  => (string) $t->name,
					'depth' => $nivel,
					'path'  => $aqui,
				);
				$baja( (int) $t->term_id, $nivel + 1, $aqui );
			}
		};
		$baja( 0, 0, '' );
		return $lista;
	}











	public static function area_tree_for( int $user_id = 0 ): array {
		$elegibles = array_map( 'intval', array_keys( self::area_options( $user_id ) ) );
		$arbol     = self::area_tree();


		$sale  = array();
		$pila  = array();
		$total = count( $arbol );
		for ( $i = $total - 1; $i >= 0; $i-- ) {
			$nodo       = $arbol[ $i ];
			$debajo     = ! empty( $pila[ $nodo['depth'] + 1 ] );
			$elegible   = in_array( $nodo['id'], $elegibles, true );
			$sale[ $i ] = $elegible || $debajo;

			$pila[ $nodo['depth'] + 1 ] = false;
			$pila[ $nodo['depth'] ]     = ! empty( $pila[ $nodo['depth'] ] ) || $sale[ $i ];

			$arbol[ $i ]['selectable'] = $elegible;
		}

		return array_values(
			array_filter(
				$arbol,
				static function ( $i ) use ( $sale ): bool {
					return $sale[ $i ];
				},
				ARRAY_FILTER_USE_KEY
			)
		);
	}







	public static function area_meta_box( $post ): void {
		$selected = $post instanceof \WP_Post ? EventAccess::post_areas( $post->ID ) : array();
		$allowed  = EventAccess::can_edit_all_areas() ? $selected : EventAccess::scope_areas();
		echo '<div class="inside"><p>Seleccione los ámbitos que organiza su perfil.</p><input type="hidden" name="evt_area_present" value="1" />';
		foreach ( self::area_options() as $id => $label ) {
			printf( '<label><input type="checkbox" name="tax_input[%1$s][]" value="%2$d"%3$s /> %4$s</label><br />', esc_attr( self::AREA ), (int) $id, in_array( $id, $selected, true ) ? ' checked="checked"' : '', esc_html( $label ) );
		}
		$foreign = array_diff( $selected, $allowed );
		if ( $foreign ) {
			$labels = self::area_options( 0, true );
			echo '<p>Otros ámbitos organizadores (solo lectura):</p><ul>';
			foreach ( $foreign as $id ) {
				printf( '<li>%s</li>', esc_html( $labels[ $id ] ?? '' ) );
			}
			echo '</ul><p>Se conservarán al guardar. Solo administración o una persona de ese ámbito puede modificar su participación.</p>';
		}
		echo '</div>';
	}






	public static function can_edit_meta(): bool {
		return current_user_can( EventAccess::CAP_MANAGE ) || current_user_can( 'manage_options' );
	}


	public static function add_fields(): void {
		wp_nonce_field( 'evt_scope_meta', 'evt_scope_meta_nonce' );
		echo '<div class="form-field"><label for="evt_scope_email">Correo del ámbito</label><input type="email" id="evt_scope_email" name="evt_scope_email" value="" /></div>';
		echo '<div class="form-field"><label for="evt_scope_image_id">Imagen del ámbito</label><input type="hidden" id="evt_scope_image_id" name="evt_scope_image_id" value="0" /><button type="button" class="button evt-scope-choose-image">Elegir imagen</button> <button type="button" class="button evt-scope-remove-image">Quitar imagen</button><span class="evt-scope-image-name"></span></div>';
	}






	public static function edit_fields( $term ): void {
		if ( ! ( $term instanceof \WP_Term ) || self::AREA !== $term->taxonomy ) {
			return;
		}
		wp_nonce_field( 'evt_scope_meta', 'evt_scope_meta_nonce' );
		printf( '<tr class="form-field"><th><label for="evt_scope_email">Correo del ámbito</label></th><td><input type="email" id="evt_scope_email" name="evt_scope_email" value="%s" /></td></tr>', esc_attr( (string) get_term_meta( $term->term_id, self::EMAIL, true ) ) );
		$image_id = absint( get_term_meta( $term->term_id, self::IMAGE_ID, true ) );
		printf( '<tr class="form-field"><th><label for="evt_scope_image_id">Imagen del ámbito</label></th><td><input type="hidden" id="evt_scope_image_id" name="evt_scope_image_id" value="%1$s" /><button type="button" class="button evt-scope-choose-image">Elegir imagen</button> <button type="button" class="button evt-scope-remove-image">Quitar imagen</button> <span class="evt-scope-image-name">%2$s</span></td></tr>', esc_attr( (string) $image_id ), $image_id ? esc_html( get_the_title( $image_id ) . ' (ID ' . $image_id . ')' ) : 'Sin imagen' );
	}


	public static function enqueue_media(): void {
		$screen = get_current_screen();
		if ( ! $screen || self::AREA !== $screen->taxonomy ) {
			return;
		}
		wp_enqueue_media();
		wp_add_inline_script(
			'media-views',
			'document.addEventListener("click", function (event) { const choose = event.target.closest(".evt-scope-choose-image"); const remove = event.target.closest(".evt-scope-remove-image"); if (!choose && !remove) return; const field = document.getElementById("evt_scope_image_id"); const name = document.querySelector(".evt-scope-image-name"); if (remove) { field.value = "0"; name.textContent = ""; return; } const frame = wp.media({ title: "Imagen del ámbito", library: { type: "image" }, multiple: false }); frame.on("select", function () { const attachment = frame.state().get("selection").first().toJSON(); field.value = attachment.id; name.textContent = attachment.filename; }); frame.open(); });'
		);
	}






	public static function save_fields( int $term_id ): void {
		$term = get_term( $term_id, self::AREA );
		if ( ! ( $term instanceof \WP_Term ) || ! self::can_edit_meta() || ! isset( $_POST['evt_scope_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['evt_scope_meta_nonce'] ) ), 'evt_scope_meta' ) ) {
			return;
		}
		$errors = array();
		if ( isset( $_POST[ self::EMAIL ] ) ) {
			$raw_email = trim( sanitize_text_field( wp_unslash( $_POST[ self::EMAIL ] ) ) );
			$email     = sanitize_email( $raw_email );
			if ( '' === $raw_email ) {
				delete_term_meta( $term_id, self::EMAIL );
			} elseif ( is_email( $email ) ) {
				update_term_meta( $term_id, self::EMAIL, $email );
			} else {
				$errors[] = 'El correo del ámbito no es válido; se ha conservado el anterior.';
			}
		}
		if ( isset( $_POST[ self::IMAGE_ID ] ) ) {
			$raw_image = sanitize_text_field( wp_unslash( $_POST[ self::IMAGE_ID ] ) );
			$image_id  = absint( $raw_image );
			if ( '0' === $raw_image ) {
				delete_term_meta( $term_id, self::IMAGE_ID );
			} elseif ( wp_attachment_is_image( $image_id ) ) {
				update_term_meta( $term_id, self::IMAGE_ID, $image_id );
			} else {
				$errors[] = 'La imagen del ámbito no es válida; se ha conservado la anterior.';
			}
		}
		if ( $errors ) {
			set_transient( 'evt_scope_error_' . get_current_user_id(), implode( ' ', $errors ), 60 );
		}
	}


	public static function scope_notice(): void {
		$screen = get_current_screen();
		if ( ! $screen || self::AREA !== $screen->taxonomy || ! self::can_edit_meta() ) {
			return;
		}
		$key     = 'evt_scope_error_' . get_current_user_id();
		$message = get_transient( $key );
		if ( ! is_string( $message ) ) {
			return;
		}
		delete_transient( $key );
		printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
	}











	private static function args( string $plural, string $singular ): array {
		return array(
			'labels'             => array(
				'name'          => $plural,
				'singular_name' => $singular,
				'search_items'  => 'Buscar en ' . $plural,
				'all_items'     => 'Todas: ' . $plural,
				'edit_item'     => 'Editar ' . $singular,
				'update_item'   => 'Actualizar ' . $singular,
				'add_new_item'  => 'Añadir ' . $singular,
				'new_item_name' => 'Nombre de ' . $singular,
				'not_found'     => 'No se encontró ninguna coincidencia',
				'menu_name'     => $plural,
			),
			'public'             => true,
			'hierarchical'       => true,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'show_in_quick_edit' => false,
			'capabilities'       => array(
				'manage_terms' => EventAccess::CAP_MANAGE,
				'edit_terms'   => EventAccess::CAP_MANAGE,
				'delete_terms' => EventAccess::CAP_MANAGE,
				'assign_terms' => 'edit_evt_events',
			),
		);
	}
}
}








namespace Evt\PublicFront;









if ( ! class_exists( 'Evt\PublicFront\Assets', false ) ) {
final class Assets {






	private static $inline = array();







	public static function set_inline( array $assets ): void {
		self::$inline = $assets;
	}






	public static function register(): void {

		add_action( 'init', array( self::class, 'register_assets' ), 20 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'register_assets' ), 5 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_app' ), 100 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}






	public static function register_assets(): void {
		if ( wp_style_is( 'evt-app', 'registered' ) ) {
			return;
		}


		wp_register_style( 'evt-app', false, array(), null );
		wp_add_inline_style( 'evt-app', self::contents( 'css/evt-app.css' ) );

		wp_register_script( 'evt-app', false, array(), null, true );
		wp_add_inline_script( 'evt-app', self::contents( 'js/evt-app.js' ) );

	}










	public static function enqueue_app(): void {
		if ( Shell::is_app_page() ) {
			self::enqueue();
		}
	}






	public static function enqueue(): void {
		self::register_assets();
		wp_enqueue_style( 'evt-app' );
		wp_enqueue_script( 'evt-app' );
	}

















	public static function has_bootstrap(): bool {





		return (bool) apply_filters( 'evt_has_bootstrap', false );
	}










	public static function body_class( array $classes ): array {
		if ( ! self::has_bootstrap() ) {
			$classes[] = 'evt-sin-bootstrap';
		}
		return $classes;
	}







	public static function alert_class( string $tono = 'info' ): string {
		$tonos = array( 'info', 'warning', 'success', 'danger' );
		$tono  = in_array( $tono, $tonos, true ) ? $tono : 'info';
		return sprintf( 'evt-aviso evt-aviso-%1$s alert alert-%1$s', $tono );
	}











	public static function button_class( bool $primary = false ): string {
		return $primary
			? 'evt-btn evt-btn-primary btn btn-primary'
			: 'evt-btn btn btn-light';
	}










	public static function state_class( string $estado ): string {
		return sprintf(
			'evt-state evt-state-%s',
			sanitize_html_class( '' !== $estado ? $estado : 'na' )
		);
	}












	public static function contents( string $rel ): string {
		if ( isset( self::$inline[ $rel ] ) ) {
			return self::$inline[ $rel ];
		}

		$path = dirname( __DIR__, 3 ) . '/assets/' . $rel;
		if ( ! is_readable( $path ) ) {
			return '';
		}


		return (string) file_get_contents( $path );
	}
}
}








namespace Evt\PublicFront;

use Evt\Meta\EventMetaKeys;













if ( ! class_exists( 'Evt\PublicFront\Fonts', false ) ) {
final class Fonts {




	public const VERSION = '5.3.1';







	public const FILES = array(
		'open-sans'          => array(
			400 => 'sha384-iCbKvpR5A60/NS//7SB6FzVw0fJ34nxQdHMf36GZO9d2zYjLquC+gb/v2wO1S9sx',
			700 => 'sha384-wlxPc3ysysl4f7PNCFAB7q9aAhL3oOVyKNTmz7mvkb84YWAE774cpURVm3Fk/9HS',
		),
		'lato'               => array(
			400 => 'sha384-EaujSazvWAx+u1yLfcczolJEwfFibbIaUkuF4Bc9WgtVVtSIjTDTdyCHSh33Ld32',
			700 => 'sha384-LiO4ka88Z0/5dvuFGaDYviATzARaBcekjRhb0XIqdU2uOXMwo9BFs33m6bVWfxtZ',
		),
		'montserrat'         => array(
			400 => 'sha384-mn1OBOBK7ZfEdVTUvNRqUMCzfQ5i72/9STsbyKZfo84NCVTFn/QovqL5ozS882ux',
			700 => 'sha384-n+ukm2naeA9fWlaEeVoWDoSikLqyOvCDD5dA1cM8D5sg8m50ePn9tTHD8uCrqGQ3',
		),
		'source-serif-4'     => array(
			400 => 'sha384-Yhk5mLEkzKx29CSpJXzN4aMeXVEwyxBjv8GUrGqzfiYavqiHx6NrHs6jVkV6g0Zm',
			700 => 'sha384-cDIigMi+qIrJ9lZodeX8m/bxGSB6CGe2kzztQzlJmOPV1eAj9NAkvzBroQ4u0l+L',
		),
		'merriweather'       => array(
			400 => 'sha384-2+ULC2JeQ/mR5wT2tOuluI7YBLHqsfRzrpzd82ckQr+xOWUYnyBYBtsKHZZ60r8H',
			700 => 'sha384-kwlpJxNKEX1xllIBM384Oy4fLKrgFKpwTCF9woylWpqnldayzyxdX/uxnS5NeNPW',
		),
		'roboto'             => array(
			400 => 'sha384-PD1suwqU3uRAdjtf2uU7xLqFrAlKnev1il3ZXubKemhqyVRIaT7PVXNBAYeGu3+S',
			700 => 'sha384-C3a4//Qmer1umX7TCPDnkFGQXDRi4tfufFF+VyE0UpefaIrdKAFqsq2p57Bsy1r4',
		),
		'nunito'             => array(
			400 => 'sha384-jreD+rEyhWKSlZIOowvLj1tmy6gxhsvP3aXq5KHxykIr5hdfIYy9Sd0sy+h7uM14',
			700 => 'sha384-+Ygvr/KhFV8xPATC9iKazLXGnQz6R9PA1p3biwWVQ/cG/3tzv5I4n3vaLjWkZrWJ',
		),
		'cantarell'          => array(
			400 => 'sha384-eL6khcPbeTL1tpnGXFs655u0dhYlkDLmjTdBl44Q4xAQ0THyAvIwAcVsm/p1QVCv',
			700 => 'sha384-FG2yRzTFgufBEq4rYMR7+a32jbBLOz/oMJ7NJj+fknNeCQW4p9tOn/hr8UqI1wgw',
		),
		'dosis'              => array(
			400 => 'sha384-I2X7GNUWrqsvfyoj8sTEeHtta6xw2/E6VkP4dAF6xsELaPcCIfn/OBQCJYGKc6WF',
			700 => 'sha384-g7JSNrfftSeWUEx9EGB4t1rwkDBPcrn7X1Hu8HERpXFN3h59LVlVsg49avhDTgPH',
		),
		'oxanium'            => array(
			400 => 'sha384-EpSITMa1tmQZsqG8TwGKkZnJDh4dWw0MSH16kHuppnZOsz/o9t/i4mOAZa4JiVJl',
			700 => 'sha384-LuVs+5uf3I/9fhdRi1hcD4Bppm9QA1TrSz8AK+4RoePpLJ6JGeKOYU6yBvXfu5V5',
		),
		'cormorant-garamond' => array(
			400 => 'sha384-20o9vAMzu8LFmfep2AJ/twrjvl9mhxDeanzRrV7KpAGFXKp/a1QqIk//ttkdXioc',
			700 => 'sha384-q+3zdrb5PTuvZjOORmkjJ0b/m3RMaAIoNM562erkXAcC/aAOHTwP/pR+8WFjxiy/',
		),
		'alata'              => array(
			400 => 'sha384-ap+JGFOrkF2FMNLgopQqYEzQ3+vFLHWSxW8oczvpWnH2k0FEWygEc8eK0pZlFQPq',
		),
		'aboreto'            => array(
			400 => 'sha384-6e5ixGCYwRHVro6bH2FgfnsE7FQBTFoogPEUmXeIhf5uzIgzNXqplyqt6Rn+Ugp6',
		),
		'aldrich'            => array(
			400 => 'sha384-4+BeVf6PFtvHxt7oe5SQglP3XHzsQxZK9+L8ALFif/N2fTD3rr4oR4X+5q5BeT7N',
		),
		'dela-gothic-one'    => array(
			400 => 'sha384-5QQvdRDbvbu/vUDzqxYM9ckKYnBhMqU5LYc02xWeFWKLEUMjStKGPOSMBF5GLkET',
		),
		'fredoka-one'        => array(
			400 => 'sha384-xQIyJ+XxwlqWftTPfwlMXgDLQ9RfqxQXBKL1fNKKBV3z14Nhdr1/toXskgW5ykMI',
		),
		'new-tegomin'        => array(
			400 => 'sha384-zlT32DNBnSj9mP+vL+a3v5njKZJIB89iUPc5Pf/d7M2So78QjMmlL6t/yFFFYF1y',
		),
		'nosifer'            => array(
			400 => 'sha384-PjsTIqCWE24cW2MeP+RbhnFG68fkxd3oMP2yHDW14TxXf0TnOk58FPHqPRxrzLw7',
		),
		'oi'                 => array(
			400 => 'sha384-AjKStabBzNCXIwF2pD9sIn01vtDPX8TzHBbi+S0WLDo2OCTkLr/MGWWm2ays/HpG',
		),
		'patrick-hand'       => array(
			400 => 'sha384-bRv4Og6LOuoVz7IEU6hF9pVk7wTVhKPRODGWOxDww6VELTsApNMantCE1dpI9z8V',
		),
		'patua-one'          => array(
			400 => 'sha384-W2kSA0H/1aSxTNIhBfdCRC39nq0bPdBD1DxMusdkERjX3UXRlcZ8i5sdsJGrp8+n',
		),
	);




	private const HANDLE = 'evt-font-';






	public static function register(): void {
		add_filter( 'style_loader_tag', array( self::class, 'integrity' ), 10, 3 );
	}







	public static function package( string $slug ): string {
		return 'source-serif' === $slug ? 'source-serif-4' : $slug;
	}








	public static function url( string $slug, int $weight ): string {
		return sprintf( 'https://cdn.jsdelivr.net/npm/@fontsource/%s@%s/latin-%d.css', self::package( $slug ), self::VERSION, $weight );
	}







	public static function enqueue( array $slugs ): void {
		foreach ( array_unique( $slugs ) as $slug ) {
			$paquete = self::package( (string) EventMetaKeys::in_list( $slug, EventMetaKeys::fonts() ) );
			foreach ( self::FILES[ $paquete ] ?? array() as $peso => $sri ) {
				unset( $sri );

				wp_enqueue_style( self::HANDLE . $paquete . '-' . $peso, self::url( $paquete, (int) $peso ), array(), null );
			}
		}
	}











	public static function integrity( $tag, $handle, $href ): string {
		$tag = (string) $tag;
		if ( 0 !== strpos( (string) $handle, self::HANDLE ) || 0 !== strpos( (string) $href, 'https://cdn.jsdelivr.net/' ) ) {
			return $tag;
		}
		if ( ! preg_match( '~@fontsource/([a-z0-9-]+)@[^/]+/latin-(\d+)\.css~', (string) $href, $m ) || ! isset( self::FILES[ $m[1] ][ (int) $m[2] ] ) ) {
			return $tag;
		}
		$sri = self::FILES[ $m[1] ][ (int) $m[2] ];
		return (string) preg_replace( '~<link ~', '<link integrity="' . esc_attr( $sri ) . '" crossorigin="anonymous" ', $tag, 1 );
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Admin\Settings;
use Evt\PostType\EventPostType;
use Evt\Taxonomy\EventTaxonomies;













if ( ! class_exists( 'Evt\PublicFront\Shell', false ) ) {
final class Shell {









	public const ARG_FRAME = 'evt_marco';

	public const SLUGS = array(
		'home'     => 'eventos-gestion',
		'events'   => 'mis-eventos',
		'event'    => 'evento',
		'section'  => 'seccion',
		'speakers' => 'ponentes-evento',
	);











	public const SHORTCODES = array(
		'home'     => 'evt_home',
		'events'   => 'evt_event_list',
		'event'    => 'evt_event_workspace',
		'section'  => 'evt_page_form',
		'speakers' => 'evt_speaker_list',
	);






	private const CORE_ASSETS = array(
		'wp-block-library',
		'wp-block-library-theme',
		'global-styles',
		'classic-theme-styles',
		'wp-emoji-styles',
	);






	public static function register(): void {
		add_filter( 'body_class', array( self::class, 'body_class' ) );
		add_filter( 'show_admin_bar', array( self::class, 'show_admin_bar' ), 100 );


		add_action( 'template_redirect', array( self::class, 'require_login' ) );


		add_action( 'template_redirect', array( self::class, 'render_standalone' ), 20 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'drop_theme_assets' ), 100 );


		add_filter( 'style_loader_tag', array( self::class, 'drop_theme_tag' ), 10, 3 );
		add_filter( 'script_loader_tag', array( self::class, 'drop_theme_tag' ), 10, 3 );
	}












	public static function require_login(): void {
		if ( is_user_logged_in() || ! self::is_app_page() ) {
			return;
		}


		$destino = (string) get_permalink();
		self::leave( wp_login_url( '' !== $destino ? $destino : home_url( '/' ) ) );
	}














	public static function render_standalone(): void {





		if ( ! apply_filters( 'evt_standalone_page', true ) || ! self::is_app_page() ) {
			return;
		}


		$post = get_post();

		status_header( 200 );
		nocache_headers();
		self::send_header( 'Content-Type: text/html; charset=' . get_bloginfo( 'charset' ) );

		ob_start();
		?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
		<?php


		if ( ! current_theme_supports( 'title-tag' ) ) {
			echo '<title>' . esc_html( wp_get_document_title() ) . '</title>';
		}
		wp_head();
		?>
</head>
<body <?php body_class(); ?>>
		<?php
		wp_body_open();
		echo apply_filters( 'the_content', $post->post_content );
		wp_footer();
		?>
</body>
</html>
		<?php
		echo ob_get_clean();
		self::leave();
	}









	public static function drop_theme_tag( string $tag, string $handle, string $src ): string {
		unset( $handle );
		if ( ! apply_filters( 'evt_standalone_page', true ) || ! self::is_app_page() ) {
			return $tag;
		}
		return self::is_theme_asset( $src ) ? '' : $tag;
	}






	public static function drop_theme_assets(): void {
		if ( ! apply_filters( 'evt_standalone_page', true ) || ! self::is_app_page() ) {
			return;
		}

		foreach ( array( wp_styles(), wp_scripts() ) as $cola ) {
			foreach ( (array) $cola->queue as $handle ) {
				$src = isset( $cola->registered[ $handle ] ) ? (string) $cola->registered[ $handle ]->src : '';
				if ( '' !== $src && self::is_theme_asset( $src ) ) {
					$cola->dequeue( $handle );
				}
			}
		}




		foreach ( self::CORE_ASSETS as $handle ) {
			wp_dequeue_style( $handle );
		}


		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
	}










	private static function is_theme_asset( string $src ): bool {
		return '' !== $src
			&& ( false !== strpos( $src, '/themes/' ) || false !== strpos( $src, '/et-cache/' ) );
	}




















	public static function show_admin_bar(): bool {


		if ( self::framed() || self::in_frame() ) {
			return false;
		}
		if ( current_user_can( 'manage_options' ) ) {
			return true;
		}
		if ( ! is_user_logged_in() || ! class_exists( '\WPFront\URE\WPFront_User_Role_Editor_Utils' ) ) {
			return false;
		}

		$clave = 'wpfront_ure_user_switching_stack_' . COOKIEHASH;
		if ( ! isset( $_COOKIE[ $clave ] ) || ! is_string( $_COOKIE[ $clave ] ) ) {
			return false;
		}
		$cookie = sanitize_text_field( wp_unslash( $_COOKIE[ $clave ] ) );


		$sesion = explode( '-', (string) \WPFront\URE\WPFront_User_Role_Editor_Utils::decrypt( $cookie ), 4 );
		if ( count( $sesion ) < 3 || COOKIEHASH !== $sesion[0] || ! ctype_digit( $sesion[1] ) ) {
			return false;
		}
		$edad = time() - (int) $sesion[1];
		if ( $edad < 0 || $edad > 12 * HOUR_IN_SECONDS ) {
			return false;
		}

		$usuarios = explode( ',', $sesion[2] );
		return ctype_digit( $usuarios[0] ) && user_can( (int) $usuarios[0], 'manage_options' );
	}







	public static function body_class( array $classes ): array {
		if ( self::is_app_page() ) {
			$classes[] = 'evt-app';
		}
		if ( self::framed() ) {
			$classes[] = 'evt-marco';
		}
		return $classes;
	}











	public static function in_frame(): bool {
		return isset( $_SERVER['HTTP_SEC_FETCH_DEST'] ) && 'iframe' === sanitize_key( wp_unslash( (string) $_SERVER['HTTP_SEC_FETCH_DEST'] ) );
	}










	public static function framed(): bool {

		return isset( $_GET[ self::ARG_FRAME ] ) && '1' === $_GET[ self::ARG_FRAME ];
	}






	public static function is_app_page(): bool {
		return '' !== self::current_section();
	}






	public static function current_section(): string {
		if ( is_admin() || ! is_singular() ) {
			return '';
		}
		$post = get_post();
		if ( ! $post instanceof \WP_Post ) {
			return '';
		}



		static $memo = array();
		$contenido   = (string) $post->post_content;
		$clave       = md5( $contenido );
		if ( ! isset( $memo[ $clave ] ) ) {
			$memo[ $clave ] = '';
			foreach ( self::SHORTCODES as $seccion => $codigo ) {
				if ( has_shortcode( $contenido, $codigo ) ) {
					$memo[ $clave ] = $seccion;
					break;
				}
			}
		}
		return $memo[ $clave ];
	}








	public static function url( string $section, array $args = array() ): string {
		$slug = self::SLUGS[ $section ] ?? '';
		if ( '' === $slug ) {
			return '';
		}











		$slug = (string) apply_filters( 'evt_page_slug', $slug, $section );

		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			return '';
		}
		$url = (string) get_permalink( $page );
		return array() === $args ? $url : add_query_arg( $args, $url );
	}
















	public static function sections( int $user_id = 0 ): array {






		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		if ( $user_id <= 0 ) {
			return array();
		}

		$out = array();

		if ( self::can_use( $user_id ) ) {
			$out['events'] = array(
				'label' => 'Eventos',
				'url'   => self::url( 'events' ),
				'badge' => null,
			);
		}



		foreach ( $out as $clave => $seccion ) {
			if ( '' === $seccion['url'] ) {
				unset( $out[ $clave ] );
			}
		}

		return $out;
	}










	public static function can_use( int $user_id = 0 ): bool {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		if ( $user_id <= 0 ) {
			return false;
		}
		if ( EventAccess::can_edit_all_areas( $user_id ) ) {
			return true;
		}
		return user_can( $user_id, 'edit_evt_events' ) && array() !== EventAccess::user_areas( $user_id );
	}













	public static function profile( int $user_id = 0 ): array {
		if ( $user_id <= 0 ) {
			$user_id = get_current_user_id();
		}
		$user = $user_id > 0 ? get_userdata( $user_id ) : false;
		if ( ! $user instanceof \WP_User ) {
			return array(
				'name'  => '',
				'email' => '',
				'area'  => '',
			);
		}

		$nombre = trim( $user->first_name . ' ' . $user->last_name );
		if ( EventAccess::is_manager( $user_id ) ) {
			$area = 'Todos los ámbitos';
		} elseif ( user_can( $user_id, 'edit_evt_events' ) ) {
			$area = self::area_names( $user_id );
		} else {
			$area = '';
		}

		return array(
			'name'  => '' !== $nombre ? $nombre : $user->display_name,
			'email' => $user->user_email,
			'area'  => $area,
		);
	}












	public static function account( string $back ): string {
		$perfil = self::profile();
		if ( '' === $perfil['name'] ) {
			return '';
		}
		$avatar = get_option( 'show_avatars' ) ? (string) get_avatar_url( get_current_user_id(), array( 'size' => 72 ) ) : '';

		ob_start();
		?>
		<details class="evt-yo">
			<summary>
				<?php if ( '' !== $avatar ) : ?>
					<img class="evt-yo-ava" src="<?php echo esc_url( $avatar ); ?>" alt="" width="36" height="36" />
				<?php else : ?>
					<span class="evt-yo-ava"><?php echo esc_html( self::initials( $perfil['name'] ) ); ?></span>
				<?php endif; ?>
				<span class="evt-yo-txt">
					<span class="evt-yo-n"><?php echo esc_html( $perfil['name'] ); ?> <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></span>
					<span class="evt-yo-r"><?php echo esc_html( $perfil['email'] ); ?></span>
					<?php if ( '' !== $perfil['area'] ) : ?>
						<span class="evt-yo-r evt-yo-a"><?php echo esc_html( $perfil['area'] ); ?></span>
					<?php endif; ?>
				</span>
			</summary>
			<div class="evt-yo-menu">
				<?php if ( self::can_use() && '' !== self::url( 'home' ) ) : ?>
					<a href="<?php echo esc_url( self::url( 'home' ) ); ?>">Mis eventos</a>
				<?php endif; ?>
				<?php if ( EventAccess::is_manager() ) : ?>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . EventPostType::POST_TYPE . '&page=' . Settings::PAGE ) ); ?>">Ajustes del aplicativo</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( wp_logout_url( $back ) ); ?>">Salir</a>
			</div>
		</details>
		<?php
		return (string) ob_get_clean();
	}







	private static function area_names( int $user_id ): string {
		$nombres = array();
		foreach ( EventAccess::user_areas( $user_id ) as $term_id ) {
			$term = get_term( $term_id, EventTaxonomies::AREA );
			if ( $term instanceof \WP_Term ) {
				$nombres[] = $term->name;
			}
		}
		return array() === $nombres ? 'Sin ámbito asignado' : implode( ' · ', $nombres );
	}











	private static function initials( string $nombre ): string {
		$partes = preg_split( '/[^\p{L}\p{N}]+/u', trim( $nombre ), -1, PREG_SPLIT_NO_EMPTY );
		$partes = is_array( $partes ) ? $partes : array();
		$letras = '';
		foreach ( array_slice( $partes, 0, 2 ) as $parte ) {
			$letras .= mb_strtoupper( mb_substr( $parte, 0, 1 ) );
		}
		return $letras;
	}









	public static function render( string $title, string $subtitle, string $body ): string {





		if ( ! apply_filters( 'evt_show_chrome', true ) || self::framed() ) {
			return '<div class="evt-hoja">' . $body . '</div>';
		}

		ob_start();
		?>
		<div class="evt-hoja">
			<?php if ( '' !== $title ) : ?>
				<h1 class="evt-h1"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>
			<?php if ( '' !== $subtitle ) : ?>
				<p class="evt-sub"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
			<?php echo $body;?>
		</div>
		<?php
		return self::top() . self::tabs() . (string) ob_get_clean() . self::bottom();
	}










	private static function top(): string {
		$inicio = self::home_url();
		$chrome = \Evt\PublicFront\View\EventChrome::chrome();
		$duenio = (string) $chrome['owner'];
		$rotulo = (string) $chrome['org'];

		ob_start();
		?>
		<div class="evt-top">
			<div class="evt-top-fila">
				<?php if ( '' !== $duenio ) : ?>
					<span class="evt-logo" role="img" aria-label="<?php echo esc_attr( $duenio ); ?>"></span>
				<?php endif; ?>
				<?php if ( '' !== $rotulo ) : ?>
					<span class="evt-marca">
						<small><?php echo implode( '<br />', array_map( 'esc_html', self::lines( $rotulo ) ) );?></small>
					</span>
				<?php endif; ?>
				<a class="evt-marca-app" href="<?php echo esc_url( $inicio ); ?>">Eventos</a>
				<?php echo self::account( $inicio );?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}










	public static function lines( string $label ): array {
		return array_values( array_filter( array_map( 'trim', explode( '|', $label ) ), 'strlen' ) );
	}






	private static function tabs(): string {
		$secciones = self::sections();
		if ( count( $secciones ) < 2 ) {
			return '';
		}
		$activa = self::current_section();

		ob_start();
		?>
		<nav class="evt-tabs" aria-label="Secciones">
			<div class="evt-tabs-fila">
				<?php foreach ( $secciones as $clave => $s ) : ?>
					<a class="evt-tab<?php echo $clave === $activa ? ' evt-tab-on' : ''; ?>"
						<?php echo $clave === $activa ? ' aria-current="page"' : ''; ?>
						href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['label'] ); ?>
						<?php if ( null !== $s['badge'] && $s['badge'] > 0 ) : ?>
							<span class="evt-tab-n"><?php echo esc_html( (string) $s['badge'] ); ?></span>
						<?php endif; ?></a>
				<?php endforeach; ?>
			</div>
		</nav>
		<?php
		return (string) ob_get_clean();
	}






	private static function bottom(): string {








		$chrome  = \Evt\PublicFront\View\EventChrome::chrome();
		$enlaces = array();
		foreach ( (array) $chrome['footer_links'] as $enlace ) {
			if ( isset( $enlace['label'], $enlace['url'] ) ) {
				$enlaces[ (string) $enlace['label'] ] = (string) $enlace['url'];
			}
		}
		$enlaces = (array) apply_filters( 'evt_footer_links', $enlaces );
		$duenio  = (string) $chrome['owner'];
		$hecho   = (string) $chrome['credit'];

		ob_start();
		?>
		<div class="evt-pie"><div>
			<span class="evt-pie-quien">
				<?php if ( '' !== $duenio ) : ?>
					<a href="<?php echo esc_url( self::home_url() ); ?>">&copy; <?php echo esc_html( $duenio ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== $hecho ) : ?>
					<span class="evt-pie-ate"><?php echo esc_html( $hecho ); ?></span>
				<?php endif; ?>
			</span>
			<span class="evt-pie-enlaces">
				<?php foreach ( $enlaces as $rotulo => $url ) : ?>
					<a href="<?php echo esc_url( (string) $url ); ?>" rel="noopener"><?php echo esc_html( (string) $rotulo ); ?></a>
				<?php endforeach; ?>
			</span>
		</div></div>
		<?php
		return (string) ob_get_clean();
	}






	private static function home_url(): string {
		$inicio = self::url( 'home' );
		return '' !== $inicio ? $inicio : home_url( '/' );
	}








	public static function notice( string $type, string $text ): string {
		if ( '' === $text ) {
			return '';
		}
		$tonos = array(
			'ok'    => 'success',
			'aviso' => 'warning',
			'error' => 'danger',
		);
		$tono  = $tonos[ $type ] ?? 'info';
		return '<p class="' . esc_attr( Assets::alert_class( $tono ) ) . '">' . esc_html( $text ) . '</p>';
	}




	public const ADMIN_BOX_WHY = 'Este recuadro solo lo ve quien administra el aplicativo. Ningún otro perfil lo ve ni puede cambiar lo que hay dentro.';




	private const ADMIN_SHIELD = '<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 1 3 5v6c0 5 3.8 9.7 9 11 5.2-1.3 9-6 9-11V5l-9-4Zm0 6a2 2 0 0 1 2 2v1h.5a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 .5-.5H10V9a2 2 0 0 1 2-2Zm0 1.2A.8.8 0 0 0 11.2 9v1h1.6V9a.8.8 0 0 0-.8-.8Z"/></svg>';













	public static function admin_note( string $texto ): string {
		return '<p class="evt-solo-admin evt-solo-admin--nota"><span class="evt-solo-admin-marca">'
			. self::ADMIN_SHIELD . ' Solo administración</span> ' . esc_html( $texto ) . '</p>';
	}




















	public static function admin_box( string $titulo, string $cuerpo, string $explicacion = '' ): string {
		$porque = '' !== $explicacion ? $explicacion : self::ADMIN_BOX_WHY;

		ob_start();
		?>
		<section class="evt-solo-admin">
			<p class="evt-solo-admin-marca">
				<?php echo self::ADMIN_SHIELD;?>
				Solo administración
			</p>
			<?php if ( '' !== $titulo ) : ?>
				<h3 class="evt-solo-admin-titulo"><?php echo esc_html( $titulo ); ?></h3>
			<?php endif; ?>
			<p class="evt-solo-admin-porque"><?php echo esc_html( $porque ); ?></p>
			<div class="evt-solo-admin-cuerpo">
				<?php echo $cuerpo;?>
			</div>
		</section>
		<?php
		return (string) ob_get_clean();
	}












	public static function back_url( string $section = 'events' ): string {
		$destino = wp_validate_redirect( (string) wp_get_raw_referer(), '' );
		if ( '' !== $destino ) {
			return $destino;
		}
		$url = self::url( $section );
		return '' !== $url ? $url : home_url( '/' );
	}











	public static function send_header( string $linea ): void {
		if ( ! headers_sent() ) {
			header( $linea );
		}
	}












	public static function leave( string $url = '' ): void {
		if ( apply_filters( 'evt_exit_throws', false, $url ) ) {
			throw new ExitSignal( $url );
		}
		if ( '' !== $url ) {
			wp_safe_redirect( $url );
		}
		exit;
	}















	public static function icon( string $nombre ): string {
		$caminos = array(

			'lapiz'      => '<path fill="currentColor" d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8.4 17.6l-3.9.9.9-3.9L16.5 3.5Z"/>',

			'ojo'        => '<path fill="currentColor" d="M12 5c-5 0-9 4.5-9 7s4 7 9 7 9-4.5 9-7-4-7-9-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm0-2a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/>',

			'papelera'   => '<path fill="currentColor" d="M9 3h6l1 2h4v2H4V5h4l1-2Zm-3 6h12l-1 11a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L6 9Zm4 2v9h1.5v-9H10Zm3.5 0v9H15v-9h-1.5Z"/>',

			'subir'      => '<path fill="currentColor" d="M12 4.5 18.5 11H14v8.5h-4V11H5.5L12 4.5Z"/>',
			'bajar'      => '<path fill="currentColor" d="M12 19.5 5.5 13H10V4.5h4V13h4.5L12 19.5Z"/>',

			'cuadricula' => '<path fill="currentColor" d="M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z"/>',
			'lista'      => '<path fill="currentColor" d="M4 5h3v3H4V5Zm5 0h11v3H9V5Zm-5 5.5h3v3H4v-3Zm5 0h11v3H9v-3ZM4 16h3v3H4v-3Zm5 0h11v3H9v-3Z"/>',

			'restaurar'  => '<path fill="currentColor" d="M12 5a7 7 0 1 1-6.7 9h2.2A4.8 4.8 0 1 0 12 7.2V10L7.5 6 12 2v3Z"/>',

			'cerrar'     => '<path fill="currentColor" d="M6.4 5 12 10.6 17.6 5 19 6.4 13.4 12 19 17.6 17.6 19 12 13.4 6.4 19 5 17.6 10.6 12 5 6.4 6.4 5Z"/>',

			'reemplazar' => '<path fill="currentColor" d="M17 3l4 4-4 4V8H8a3 3 0 0 0-3 3H3a5 5 0 0 1 5-5h9V3ZM7 21l-4-4 4-4v3h9a3 3 0 0 0 3-3h2a5 5 0 0 1-5 5H7v3Z"/>',

			'duplicar'   => '<path fill="currentColor" d="M8 3h11a2 2 0 0 1 2 2v11h-2V5H8V3ZM5 7h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z"/>',

			'cargar'     => '<path fill="currentColor" d="M12 3l5 5h-3.5v6h-3V8H7l5-5ZM4 15h2v4h12v-4h2v6H4v-6Z"/>',
		);
		if ( ! isset( $caminos[ $nombre ] ) ) {
			return '';
		}
		return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">'
			. $caminos[ $nombre ] . '</svg>';
	}






	public static function icon_plus(): string {
		return '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">'
			. '<path fill="currentColor" d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1Z"/>'
			. '</svg>';
	}
}
}








namespace Evt\PublicFront;

use Evt\Meta\EventMetaKeys;











if ( ! class_exists( 'Evt\PublicFront\SectionIcons', false ) ) {
final class SectionIcons {






	public const KSES = array(
		'svg'  => array(
			'class'       => true,
			'viewbox'     => true,
			'width'       => true,
			'height'      => true,
			'aria-hidden' => true,
			'focusable'   => true,
		),
		'path' => array(
			'fill'      => true,
			'fill-rule' => true,
			'd'         => true,
		),
	);









	private const PATHS = array(
		'calendar'  => 'M3 5h18v16H3zM5 10h14v9H5zM7 2h2v3H7zM15 2h2v3h-2zM7 12h4v4H7z',
		'people'    => 'M12.5 8a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0zM2 20a7 7 0 0 1 14 0zM19.5 9a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0zM16.5 13.6c3.3-.5 5.5 1.6 5.5 6.4H18c0-2.6-.5-4.7-1.5-6.4z',
		'form'      => 'M5 4h4v2h6V4h4v18H5zM7 8h10v12H7zM9 2h6v4H9zM9 10h6v1.8H9zM9 14h6v1.8H9z',
		'image'     => 'M3 4h18v16H3zM5 6h14v12H5zM6 17l4-5 3 3.5 2-2 3 3.5zM16.5 8a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z',
		'mail'      => 'M2 5h20v14H2zM4 7h16v10H4zM4 7l8 6 8-6v2.4l-8 6-8-6z',
		'bulb'      => 'M12 2a7 7 0 0 1 4 12.75V17H8v-2.25A7 7 0 0 1 12 2zM9 18.5h6V20H9zM10 21h4v1h-4z',
		'chart'     => 'M4 20v-9h4v9zM10 20V4h4v16zM16 20v-6h4v6z',
		'megaphone' => 'M3 9h4l10-5v16L7 15H3zM6.5 16.5h3l1.5 4.5h-3zM19 9.5a3 3 0 0 1 0 5z',
		'chat'      => 'M3 4h18v12H10l-5 4v-4H3zM5 6h14v8H5zM7.5 9h2v2h-2zM11 9h2v2h-2zM14.5 9h2v2h-2z',
		'play'      => 'M2 4h20v14H2zM4 6h16v10H4zM10 8.5l5 2.5-5 2.5zM8 20h8v1.5H8z',
		'pin'       => 'M12 2a7 7 0 0 1 7 7c0 5-7 13-7 13S5 14 5 9a7 7 0 0 1 7-7zM14.5 9a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z',
		'star'      => 'M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5-4.8-4.6 6.6-.9z',
		'info'      => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0zM11 10h2v7h-2zM11 6.5h2v2h-2z',
		'page'      => 'M6 2h8l5 5v15H6zM8 4h5v4h4v12H8zM10 12h5v1.5h-5zM10 15.5h5V17h-5z',

		'home'      => 'M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z',
	);







	public static function of( int $post_id ): string {
		$elegido = EventMetaKeys::in_list( get_post_meta( $post_id, EventMetaKeys::SECTION_ICON, true ), EventMetaKeys::section_icons() );
		if ( '' !== $elegido ) {
			return $elegido;
		}
		return EventMetaKeys::default_icon( (string) get_post_meta( $post_id, EventMetaKeys::SECTION_TYPE, true ) );
	}












	public static function svg( string $slug, int $size = 24, string $css_class = '' ): string {
		if ( ! isset( self::PATHS[ $slug ] ) ) {
			return '';
		}
		return '<svg' . ( '' !== $css_class ? ' class="' . esc_attr( $css_class ) . '"' : '' )
			. ' viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" aria-hidden="true" focusable="false">'
			. '<path fill="currentColor" fill-rule="evenodd" d="' . self::PATHS[ $slug ] . '"/></svg>';
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;



























if ( ! class_exists( 'Evt\PublicFront\EditLock', false ) ) {
final class EditLock {




	public const FIELD_DO = 'evt_lock_do';




	public const FIELD_POST = 'evt_lock_post';




	public const NONCE_FIELD = 'evt_lock_nonce';




	public const OP_TAKEOVER = 'takeover';







	public static function nonce_action( int $event_id ): string {
		return 'evt_lock_takeover_' . $event_id;
	}










	public static function owner( int $post_id ): int {
		$event_id = EventAccess::root_id( $post_id );
		if ( $event_id <= 0 ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/post.php';
		return (int) wp_check_post_lock( $event_id );
	}











	public static function require_available( int $post_id ): void {
		$owner = self::owner( $post_id );
		if ( $owner <= 0 ) {
			return;
		}
		wp_die(
			esc_html(
				sprintf(
					'%s está editando este evento ahora mismo, aquí o en el escritorio de WordPress. Vuelva atrás y tome posesión antes de guardar: así no se pisa lo que la otra persona esté escribiendo.',
					self::name( $owner )
				)
			),
			'Edición bloqueada',
			array(
				'response'  => 409,
				'back_link' => true,
			)
		);
	}

















	public static function status( int $post_id, bool $can_edit ): array {
		$event_id = EventAccess::root_id( $post_id );
		if ( $event_id <= 0 || ! $can_edit ) {
			return self::none();
		}
		$owner = self::owner( $event_id );

		return array(
			'event_id' => $event_id,
			'owner'    => $owner,
			'name'     => $owner > 0 ? self::name( $owner ) : '',


			'lock'     => '',
		);
	}










	public static function claim( array $lock ): array {
		if ( (int) $lock['event_id'] <= 0 || (int) $lock['owner'] > 0 ) {
			return $lock;
		}
		require_once ABSPATH . 'wp-admin/includes/post.php';
		$puesto       = wp_set_post_lock( (int) $lock['event_id'] );
		$lock['lock'] = is_array( $puesto ) ? implode( ':', $puesto ) : '';

		return $lock;
	}






	public static function none(): array {
		return array(
			'event_id' => 0,
			'owner'    => 0,
			'name'     => '',
			'lock'     => '',
		);
	}












	public static function release( int $post_id ): void {
		$event_id = EventAccess::root_id( $post_id );
		if ( $event_id <= 0 ) {
			return;
		}
		$lock  = (string) get_post_meta( $event_id, '_edit_lock', true );
		$trozo = explode( ':', $lock );
		if ( isset( $trozo[1] ) && get_current_user_id() === (int) $trozo[1] ) {
			delete_post_meta( $event_id, '_edit_lock', $lock );
		}
	}














	public static function handle(): void {

		$op = sanitize_key( wp_unslash( (string) ( $_POST[ self::FIELD_DO ] ?? '' ) ) );
		if ( self::OP_TAKEOVER !== $op ) {
			return;
		}
		$post_id = absint( wp_unslash( $_POST[ self::FIELD_POST ] ?? 0 ) );
		$nonce   = sanitize_text_field( wp_unslash( (string) ( $_POST[ self::NONCE_FIELD ] ?? '' ) ) );


		$event_id = EventAccess::root_id( $post_id );
		if ( $event_id <= 0 || false === wp_verify_nonce( $nonce, self::nonce_action( $event_id ) ) ) {
			return;
		}

		if ( ! EventAccess::can_edit( get_current_user_id(), $event_id ) ) {
			wp_die(
				esc_html( EventAccess::why_not_editable( get_current_user_id(), $event_id ) ),
				'Sin permiso',
				array(
					'response'  => 403,
					'back_link' => true,
				)
			);
		}

		require_once ABSPATH . 'wp-admin/includes/post.php';
		wp_set_post_lock( $event_id );




		Shell::leave( Shell::back_url( 'events' ) );
	}
















	public static function render( array $lock ): string {
		$event_id = (int) $lock['event_id'];
		if ( $event_id <= 0 ) {
			return '';
		}
		$owner = (int) $lock['owner'];



		wp_enqueue_script( 'heartbeat' );

		ob_start();
		?>
		<div id="evt-edit-lock"
			data-post-id="<?php echo esc_attr( (string) $event_id ); ?>"
			data-lock="<?php echo esc_attr( (string) $lock['lock'] ); ?>"
			data-release-nonce="<?php echo esc_attr( wp_create_nonce( 'update-post_' . $event_id ) ); ?>"
			data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
			<dialog id="evt-lock-dialog" class="evt-dialogo evt-dialogo-bloqueo" aria-labelledby="evt-lock-title"<?php echo $owner > 0 ? ' open' : ''; ?>>
				<h2 id="evt-lock-title">Lo está editando otra persona</h2>
				<p>
					<strong id="evt-lock-owner"><?php echo esc_html( $owner > 0 ? (string) $lock['name'] : 'Otra persona' ); ?></strong>
					tiene abierto este evento ahora mismo, aquí o en el escritorio de WordPress.
				</p>
				<p>
					El bloqueo es del evento entero y no de una de sus páginas: las secciones, los
					datos y la apariencia se tocan a la vez, así que dos personas al mismo tiempo se
					pisarían.
				</p>
				<p>
					Puede esperar a que termine y consultarlo mientras tanto, o tomar posesión y
					editarlo usted: la otra persona dejará de poder guardar y verá este mismo aviso.
				</p>
				<form class="evt-accion" method="post" action="">
					<?php wp_nonce_field( self::nonce_action( $event_id ), self::NONCE_FIELD ); ?>
					<input type="hidden" name="<?php echo esc_attr( self::FIELD_DO ); ?>" value="<?php echo esc_attr( self::OP_TAKEOVER ); ?>" />
					<input type="hidden" name="<?php echo esc_attr( self::FIELD_POST ); ?>" value="<?php echo esc_attr( (string) $event_id ); ?>" />
					<a class="<?php echo esc_attr( Assets::button_class() ); ?>" href="<?php echo esc_url( self::events_url() ); ?>">Dejarlo y volver a mis eventos</a>
					<button type="submit" class="<?php echo esc_attr( Assets::button_class( true ) ); ?>">Tomar posesión</button>
				</form>
			</dialog>
		</div>
		<?php
		return (string) ob_get_clean();
	}






	private static function events_url(): string {
		$url = Shell::url( 'events' );
		return '' !== $url ? $url : home_url( '/' );
	}







	private static function name( int $user_id ): string {
		$user = get_userdata( $user_id );
		if ( false === $user || '' === (string) $user->display_name ) {
			return 'Otra persona';
		}
		return (string) $user->display_name;
	}
}
}








namespace Evt\PublicFront;



















if ( ! class_exists( 'Evt\PublicFront\CodeEditor', false ) ) {
final class CodeEditor {




	public const MODE_CSS = 'css';




	public const MODE_JS = 'javascript';






	private const MIMES = array(
		self::MODE_CSS => 'text/css',
		self::MODE_JS  => 'text/javascript',
	);











	public static function enqueue( string $modo ): bool {
		return array() !== self::settings( $modo );
	}

















	public static function field( array $args ): string {
		$modo   = isset( self::MIMES[ (string) ( $args['mode'] ?? '' ) ] ) ? (string) $args['mode'] : self::MODE_CSS;
		$nombre = (string) ( $args['name'] ?? '' );
		if ( '' === $nombre ) {
			return '';
		}

		$id     = (string) ( $args['id'] ?? '' );
		$id     = '' !== $id ? $id : 'evt-code-' . str_replace( '_', '-', $nombre );
		$rotulo = (string) ( $args['label'] ?? '' );
		$ayuda  = (string) ( $args['help'] ?? '' );
		$valor  = (string) ( $args['value'] ?? '' );
		$filas  = max( 4, (int) ( $args['rows'] ?? 12 ) );



		$ajustes  = self::settings( $modo );
		$ayuda_id = $id . '-ayuda';

		ob_start();
		?>
		<div class="evt-code evt-code-<?php echo esc_attr( $modo ); ?>">
			<?php if ( '' !== $rotulo ) : ?>
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $rotulo ); ?></label>
			<?php endif; ?>
			<textarea
				id="<?php echo esc_attr( $id ); ?>"
				name="<?php echo esc_attr( $nombre ); ?>"
				class="evt-code-area"
				rows="<?php echo esc_attr( (string) $filas ); ?>"
				spellcheck="false"
				autocapitalize="off"
				autocomplete="off"
				autocorrect="off"
				<?php if ( '' !== $ayuda ) : ?>
					aria-describedby="<?php echo esc_attr( $ayuda_id ); ?>"
				<?php endif; ?>
				<?php if ( array() !== $ajustes ) : ?>
					data-evt-code="<?php echo esc_attr( $modo ); ?>"
					data-evt-code-settings="<?php echo esc_attr( (string) wp_json_encode( $ajustes ) ); ?>"
				<?php endif; ?>
			><?php echo esc_textarea( $valor ); ?></textarea>
			<?php if ( '' !== $ayuda ) : ?>
				<small id="<?php echo esc_attr( $ayuda_id ); ?>"><?php echo esc_html( $ayuda ); ?></small>
			<?php endif; ?>
			<?php if ( array() === $ajustes ) : ?>
				<small class="evt-code-plano">
					El resaltado de código está desactivado en su perfil, así que este campo es un cuadro de texto normal. Se guarda igual.
				</small>
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	private static function settings( string $modo ): array {
		if ( ! isset( self::MIMES[ $modo ] ) ) {
			return array();
		}
		$ajustes = wp_enqueue_code_editor( array( 'type' => self::MIMES[ $modo ] ) );
		return is_array( $ajustes ) ? $ajustes : array();
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\EventMetaRegistration;
use Evt\PostType\EventPostType;








































if ( ! class_exists( 'Evt\PublicFront\CustomCode', false ) ) {
final class CustomCode {




	public const CSS_PRIORITY = 999;




	public const JS_PRIORITY = 999;






	public static function register(): void {
		add_action( 'wp_head', array( self::class, 'print_css' ), self::CSS_PRIORITY );
		add_action( 'wp_footer', array( self::class, 'print_js' ), self::JS_PRIORITY );
	}






	public static function print_css(): void {
		$css = self::css( self::current_page_id() );
		if ( '' === $css ) {
			return;
		}

		printf( "<style id=\"evt-custom-css\">\n%s\n</style>\n", $css );
	}






	public static function print_js(): void {
		$js = self::js( self::current_page_id() );
		if ( '' === $js ) {
			return;
		}

		printf( "<script id=\"evt-custom-js\">\n%s\n</script>\n", $js );
	}







	public static function css( int $page_id ): string {
		return self::code(
			$page_id,
			EventMetaKeys::CUSTOM_CSS,
			array( EventMetaRegistration::class, 'sanitize_custom_css' )
		);
	}







	public static function js( int $page_id ): string {
		return self::code(
			$page_id,
			EventMetaKeys::CUSTOM_JS,
			array( EventMetaRegistration::class, 'sanitize_custom_js' )
		);
	}









	private static function code( int $page_id, string $key, callable $limpia ): string {
		$trozos = array();
		foreach ( self::chain( $page_id ) as $post_id ) {
			$trozo = trim( (string) call_user_func( $limpia, get_post_meta( $post_id, $key, true ) ) );
			if ( '' !== $trozo ) {
				$trozos[] = $trozo;
			}
		}
		return implode( "\n", $trozos );
	}











	private static function chain( int $page_id ): array {
		if ( $page_id <= 0 ) {
			return array();
		}
		$event_id = EventAccess::root_id( $page_id );
		return $event_id === $page_id ? array( $page_id ) : array( $event_id, $page_id );
	}











	private static function current_page_id(): int {
		if ( is_admin() || ! is_singular( EventPostType::POST_TYPE ) ) {
			return 0;
		}
		return (int) get_queried_object_id();
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Domain\EventState;
use Evt\Meta\EventMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\View\EventListView;
use Evt\Taxonomy\EventTaxonomies;
















if ( ! class_exists( 'Evt\PublicFront\EventList', false ) ) {
final class EventList {






	private const AXES = array(
		'area'   => 'areas',
		'type'   => 'types',
		'course' => 'courses',
	);

	public const SHORTCODE = 'evt_event_list';




	public const PAGE_SIZE = 20;








	public const FILTER_DRAFT = 'draft';




	public const FILTER_ACTIVE = 'active';







	public const FILTER_DEFAULT = 'all';






	public const SEGMENTS = array(
		self::FILTER_ACTIVE   => 'Activos',
		self::FILTER_DRAFT    => 'Borradores',
		self::FILTER_ARCHIVED => 'Históricos',
		'all'                 => 'Todos',
	);









	public const FILTER_TRASH = 'trash';









	public const FILTER_ARCHIVED = 'archived';










	public const VAR_AREA = 'evt_filter_area';




	public const VAR_TYPE = 'evt_filter_type';




	public const VAR_COURSE = 'evt_filter_course';




	public const VAR_STATE = 'evt_filter_state';




	public const VAR_SEARCH = 'evt_search';




	public const VAR_PAGE = 'evt_page';




	public const VAR_VIEW = 'evt_vista';





	public const VIEW_GRID = 'cuadricula';
	public const VIEW_LIST = 'lista';




	public const VAR_NOTICE = 'evt_notice';






	private const STATUSES = array( 'publish', 'future', 'draft', 'pending', 'private' );




	public const FIELD_DO = 'evt_list_do';




	public const FIELD_EVENT = 'evt_list_event';




	public const NONCE_ACTION = 'evt_list_restore';






	public static function register(): void {
		add_shortcode( self::SHORTCODE, array( self::class, 'render' ) );


		add_action( 'init', array( self::class, 'handle' ), 20 );
	}










	public static function nonce_name( int $event_id ): string {
		return 'evt_list_nonce_' . $event_id;
	}















	public static function handle(): void {

		$op = sanitize_key( wp_unslash( (string) ( $_POST[ self::FIELD_DO ] ?? '' ) ) );
		if ( ! in_array( $op, array( 'restore', 'publish', 'unpublish' ), true ) ) {
			return;
		}

		$event_id = absint( wp_unslash( $_POST[ self::FIELD_EVENT ] ?? 0 ) );
		$campo    = self::nonce_name( $event_id );

		$nonce = sanitize_text_field( wp_unslash( (string) ( $_POST[ $campo ] ?? '' ) ) );
		if ( false === wp_verify_nonce( $nonce, self::nonce_action( $op ) ) ) {
			return;
		}

		if ( 'restore' !== $op ) {
			self::switch_status( $op, $event_id );
			return;
		}

		if ( ! self::may_restore( get_current_user_id(), $event_id ) ) {
			Shell::leave( self::back_to( self::FILTER_TRASH, 'permiso' ) );
			return;
		}

		wp_untrash_post( $event_id );
		Shell::leave( self::back_to( 'all', 'restaurado' ) );
	}












	private static function switch_status( string $op, int $event_id ): void {
		$user_id  = get_current_user_id();
		$publicar = 'publish' === $op;


		if ( ! EventPostType::is_root( $event_id )
			|| 'trash' === get_post_status( $event_id )
			|| EventAccess::is_archived( $event_id )
			|| ! EventAccess::can_publish( $user_id, $event_id )
			|| ! EventAccess::can_edit( $user_id, $event_id ) ) {
			Shell::leave( self::back_to( 'all', 'permiso' ) );
			return;
		}

		wp_update_post(
			array(
				'ID'          => $event_id,
				'post_status' => $publicar ? 'publish' : 'draft',
			)
		);
		Shell::leave( self::back_to( 'all', $publicar ? 'publicado' : 'despublicado' ) );
	}









	public static function nonce_action( string $op = 'restore' ): string {
		return 'restore' === $op ? self::NONCE_ACTION : 'evt_list_' . $op;
	}












	private static function may_restore( int $user_id, int $post_id ): bool {
		return 'trash' === get_post_status( $post_id )
			&& EventPostType::is_root( $post_id )
			&& EventAccess::can_edit( $user_id, $post_id );
	}








	private static function back_to( string $state, string $notice ): string {
		$url = self::url( self::no_filters(), array( 'state' => $state ) );
		if ( '' === $url ) {
			$url = Shell::back_url();
		}
		return add_query_arg( self::VAR_NOTICE, $notice, $url );
	}






	public static function state_filters(): array {
		return array(
			self::FILTER_ACTIVE           => 'Activos',
			'all'                         => 'Todos',
			EventMetaKeys::STATE_UPCOMING => 'Próximos',
			EventMetaKeys::STATE_OPEN     => 'Abiertos',
			EventMetaKeys::STATE_FINISHED => 'Finalizados',
			self::FILTER_ARCHIVED         => 'Históricos',
			self::FILTER_DRAFT            => 'En borrador',
			self::FILTER_TRASH            => 'Papelera',
		);
	}






	public static function status_labels(): array {
		return array(
			'publish' => 'Publicado',
			'future'  => 'Programado',
			'draft'   => 'Borrador',
			'pending' => 'Pendiente de revisión',
			'private' => 'Privado',
			'trash'   => 'En la papelera',
		);
	}








	public static function input( string $key, string $fallback = '' ): string {

		return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] )
			? sanitize_text_field( wp_unslash( $_GET[ $key ] ) )
			: $fallback;

	}






	public static function selection(): array {
		$estado = self::input( self::VAR_STATE, self::FILTER_DEFAULT );
		$vista  = self::input( self::VAR_VIEW, self::VIEW_GRID );

		return array(
			'area'   => max( 0, (int) self::input( self::VAR_AREA ) ),
			'type'   => max( 0, (int) self::input( self::VAR_TYPE ) ),
			'course' => max( 0, (int) self::input( self::VAR_COURSE ) ),
			'state'  => isset( self::state_filters()[ $estado ] ) ? $estado : self::FILTER_DEFAULT,
			'search' => mb_substr( self::input( self::VAR_SEARCH ), 0, 120 ),
			'page'   => max( 1, (int) self::input( self::VAR_PAGE, '1' ) ),
			'view'   => self::VIEW_LIST === $vista ? self::VIEW_LIST : self::VIEW_GRID,
		);
	}








	public static function url( array $selection, array $changes = array() ): string {


		$s = array_merge( $selection, array( 'page' => 1 ), $changes );

		$args = array(
			self::VAR_AREA   => $s['area'] > 0 ? (string) $s['area'] : '',
			self::VAR_TYPE   => $s['type'] > 0 ? (string) $s['type'] : '',
			self::VAR_COURSE => $s['course'] > 0 ? (string) $s['course'] : '',
			self::VAR_STATE  => self::FILTER_DEFAULT !== $s['state'] ? (string) $s['state'] : '',
			self::VAR_SEARCH => (string) $s['search'],
			self::VAR_PAGE   => $s['page'] > 1 ? (string) $s['page'] : '',
			self::VAR_VIEW   => self::VIEW_LIST === ( $s['view'] ?? '' ) ? self::VIEW_LIST : '',
		);

		return Shell::url(
			'events',
			array_filter(
				$args,
				static function ( string $valor ): bool {
					return '' !== $valor;
				}
			)
		);
	}






	public static function model(): array {
		$m           = self::blank();
		$m['reason'] = self::why_nothing();

		if ( '' !== $m['reason'] ) {
			return $m;
		}

		$user_id = get_current_user_id();
		$todas   = EventAccess::can_edit_all_areas( $user_id );
		$m       = array_merge( $m, self::chrome( $user_id, $todas ) );

		$rows                 = self::collect( $user_id );
		$m['options']         = self::options( $rows );
		$m['options']['area'] = self::area_tree(
			$todas ? null : array_values( array_intersect( array_keys( $m['options']['area'] ), EventAccess::scope_areas( $user_id ) ) )
		);

		$s        = self::sanitise( self::selection(), $m['options'] );
		$rows     = self::narrow( $rows, $s );
		$papelera = self::by_state( $rows, self::FILTER_TRASH );
		$vivos    = self::by_state( $rows, 'vivos' );



		$m['counts']                       = self::count_states( $vivos );
		$m['counts'][ self::FILTER_TRASH ] = count( $papelera );

		$en_papelera = self::FILTER_TRASH === (string) $s['state'];
		$rows        = $en_papelera ? $papelera : self::by_state( $vivos, (string) $s['state'] );

		usort( $rows, array( self::class, 'compare' ) );

		$m['total'] = count( $rows );
		$m['pages'] = max( 1, (int) ceil( $m['total'] / self::PAGE_SIZE ) );
		$m['page']  = min( $m['pages'], (int) $s['page'] );
		$s['page']  = $m['page'];

		$m['rows']      = self::with_sections(
			array_slice( $rows, ( $m['page'] - 1 ) * self::PAGE_SIZE, self::PAGE_SIZE )
		);
		$m['selection'] = $s;

		if ( array() === $m['rows'] ) {
			$filtrando       = self::is_filtered( $s );
			$m['empty_text'] = $en_papelera
				? 'La papelera está vacía: no hay ningún evento esperando a que lo restauren.'
				: self::empty_text( $filtrando, $todas );
			$m['reset_url']  = $filtrando ? self::url( $s, self::no_filters() ) : '';
		}



		$estado = (string) $s['state'];
		if ( array() === $m['rows'] && ! $en_papelera && 'all' !== $estado && $m['counts']['all'] > 0 && '' === $s['search'] ) {
			$m['empty_text'] = sprintf( 'No hay ningún evento en «%s». Los tiene todos en «Todos».', self::state_filters()[ $estado ] );
			$m['reset_url']  = self::url( $s, array( 'state' => 'all' ) );
		}

		return $m;
	}






	private static function blank(): array {
		return array(
			'can_use'     => false,
			'reason'      => '',
			'notice'      => array(
				'type' => '',
				'text' => '',
			),
			'subtitle'    => '',
			'selection'   => self::selection(),
			'options'     => array(
				'area'   => array(),
				'type'   => array(),
				'course' => array(),
			),
			'area_filter' => false,
			'scoped'      => false,
			'counts'      => array_fill_keys( array_keys( self::state_filters() ), 0 ),
			'total'       => 0,
			'page'        => 1,
			'pages'       => 1,
			'rows'        => array(),
			'can_create'  => false,
			'create_url'  => '',
			'empty_text'  => '',
			'reset_url'   => '',
			'page_id'     => 0,
		);
	}






	private static function why_nothing(): string {
		if ( ! is_user_logged_in() ) {
			return 'Debe iniciar sesión con su usuario para gestionar eventos.';
		}

		$user_id = get_current_user_id();
		if ( Shell::can_use( $user_id ) ) {
			return '';
		}



		return user_can( $user_id, 'edit_evt_events' ) || EventAccess::is_manager( $user_id )
			? EventAccess::scope_assignment_message( $user_id )
			: 'Su usuario todavía no organiza eventos. Pídalo a quien administre el aplicativo.';
	}








	private static function chrome( int $user_id, bool $all_areas ): array {
		$crear = user_can( $user_id, 'edit_evt_events' ) ? Shell::url( 'event' ) : '';

		return array(
			'can_use'     => true,
			'notice'      => self::flash(),
			'page_id'     => self::hidden_page_id(),
			'scoped'      => ! $all_areas,
			'area_filter' => $all_areas || count( EventAccess::scope_areas( $user_id ) ) > 1,
			'subtitle'    => $all_areas
				? 'Todos los eventos, de todos los ámbitos.'
				: 'Solo los eventos de su ámbito y sus descendientes.',
			'can_create'  => '' !== $crear,
			'create_url'  => $crear,
		);
	}







	private static function collect( int $user_id ): array {
		$rows = array();
		foreach ( self::scope( $user_id ) as $post ) {





			if ( EventAccess::can_open( $user_id, (int) $post->ID ) ) {
				$rows[] = self::row( $post );
			}
		}
		return $rows;
	}











	private static function sanitise( array $s, array $options ): array {
		foreach ( array_keys( $options ) as $eje ) {
			if ( $s[ $eje ] > 0 && ! isset( $options[ $eje ][ $s[ $eje ] ] ) ) {
				$s[ $eje ] = 0;
			}
		}
		return $s;
	}








	private static function narrow( array $rows, array $s ): array {
		return array_values(
			array_filter(
				$rows,
				static function ( array $row ) use ( $s ): bool {
					return self::in_scope( $row, $s );
				}
			)
		);
	}










	private static function count_states( array $rows ): array {
		$counts = array_fill_keys( array_keys( self::state_filters() ), 0 );

		foreach ( $rows as $row ) {
			foreach ( array_keys( $counts ) as $filtro ) {
				if ( self::matches( $row, $filtro ) ) {
					++$counts[ $filtro ];
				}
			}
		}

		return $counts;
	}








	private static function by_state( array $rows, string $state ): array {
		if ( 'all' === $state ) {
			return $rows;
		}

		return array_values(
			array_filter(
				$rows,
				static function ( array $row ) use ( $state ): bool {
					return self::matches( $row, $state );
				}
			)
		);
	}











	private static function with_sections( array $rows ): array {
		$secciones = self::section_counts( array_map( 'intval', array_column( $rows, 'id' ) ) );
		$user_id   = get_current_user_id();

		$carteles = array_filter( array_map( array( Timeline::class, 'poster_id' ), array_map( 'intval', array_column( $rows, 'id' ) ) ) );
		if ( $carteles ) {
			_prime_post_caches( $carteles, false, true );
		}

		foreach ( $rows as $i => $row ) {
			$id       = (int) $row['id'];
			$papelera = self::FILTER_TRASH === $row['status'];

			$rows[ $i ]['sections'] = $secciones[ $id ] ?? 0;


			$rows[ $i ]['url'] = $papelera ? '' : Shell::url( 'event', array( 'evento' => $id ) );




			$rows[ $i ]['view_url'] = $papelera
				? ''
				: ( 'publish' === $row['status'] ? (string) get_permalink( $id ) : (string) get_preview_post_link( $id ) );
			$rows[ $i ]['can_pub']  = EventAccess::can_publish( $user_id, $id );
			$rows[ $i ]['draft']    = in_array( (string) $row['status'], array( 'draft', 'pending', 'future' ), true );
			$cartel                 = Timeline::poster_id( $id );
			$rows[ $i ]['poster']   = $cartel > 0 ? (string) wp_get_attachment_image_url( $cartel, 'medium' ) : '';
			list( $rows[ $i ]['color'], $rows[ $i ]['ink'] ) = Timeline::colours( $id );
		}

		return $rows;
	}







	public static function html( array $model ): string {
		return EventListView::html( $model );
	}







	public static function render( $atts = array() ): string {
		unset( $atts );
		Assets::enqueue();
		return self::html( self::model() );
	}







	private static function scope( int $user_id ): array {
		$base = array(
			'post_type'           => EventPostType::POST_TYPE,

			'post_parent'         => 0,



			'post_status'         => array_merge( self::STATUSES, array( self::FILTER_TRASH ) ),





			'posts_per_page'      => -1,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		);

		if ( EventAccess::can_edit_all_areas( $user_id ) ) {
			return get_posts( $base );
		}

		$areas = EventAccess::scope_areas( $user_id );
		if ( array() === $areas ) {
			return array();
		}

		return get_posts(
			array_merge(
				$base,
				array(
					'tax_query' => array(
						array(
							'taxonomy'         => EventTaxonomies::AREA,
							'field'            => 'term_id',
							'terms'            => $areas,
							'include_children' => false,
						),
					),
				)
			)
		);
	}







	private static function row( \WP_Post $post ): array {
		$id     = (int) $post->ID;
		$titulo = trim( (string) $post->post_title );
		$inicio = (string) get_post_meta( $id, EventMetaKeys::START_DATE, true );
		$fin    = (string) get_post_meta( $id, EventMetaKeys::END_DATE, true );
		$titulo = '' !== $titulo ? $titulo : 'Evento sin título';

		return array(
			'id'       => $id,
			'title'    => $titulo,
			'areas'    => self::terms( $id, EventTaxonomies::AREA ),
			'types'    => self::terms( $id, EventTaxonomies::TYPE ),
			'courses'  => self::terms( $id, EventTaxonomies::COURSE ),
			'start'    => $inicio,
			'end'      => $fin,
			'days'     => (string) get_post_meta( $id, EventMetaKeys::DAYS, true ),
			'state'    => EventState::of( $inicio, $fin, current_time( 'Y-m-d' ) ),
			'archived' => EventAccess::is_archived( $id ),
			'status'   => (string) $post->post_status,
			'sections' => 0,
			'search'   => self::normalize( $titulo ),
		);
	}








	private static function terms( int $post_id, string $taxonomy ): array {
		$terms = get_the_terms( $post_id, $taxonomy );
		return is_array( $terms ) ? wp_list_pluck( $terms, 'name', 'term_id' ) : array();
	}










	private static function options( array $rows ): array {
		$out = array(
			'area'   => array(),
			'type'   => array(),
			'course' => array(),
		);
		foreach ( $rows as $row ) {
			foreach ( self::AXES as $eje => $clave ) {
				foreach ( $row[ $clave ] as $term_id => $nombre ) {
					$out[ $eje ][ $term_id ] = $nombre;
				}
			}
		}

		foreach ( $out as &$opciones ) {
			asort( $opciones );
		}
		unset( $opciones );

		return $out;
	}













	private static function area_tree( ?array $ids ): array {
		if ( array() === $ids ) {
			return array();
		}
		$args = array(
			'taxonomy'   => EventTaxonomies::AREA,
			'hide_empty' => false,
		);
		if ( null !== $ids ) {
			$args['include'] = $ids;
		}
		$terms = get_terms( $args );
		if ( ! is_array( $terms ) ) {
			return array();
		}

		$presentes = array_map( 'intval', wp_list_pluck( $terms, 'term_id' ) );
		$hijas     = array();
		foreach ( $terms as $term ) {
			$madre             = in_array( (int) $term->parent, $presentes, true ) ? (int) $term->parent : 0;
			$hijas[ $madre ][] = $term;
		}
		foreach ( $hijas as &$grupo ) {
			usort(
				$grupo,
				static function ( \WP_Term $a, \WP_Term $b ): int {
					return strcasecmp( remove_accents( $a->name ), remove_accents( $b->name ) );
				}
			);
		}
		unset( $grupo );

		$out     = array();
		$recorre = static function ( int $madre, int $nivel ) use ( &$recorre, &$out, $hijas ): void {
			foreach ( $hijas[ $madre ] ?? array() as $term ) {
				$out[ (int) $term->term_id ] = str_repeat( '— ', $nivel ) . $term->name;
				$recorre( (int) $term->term_id, $nivel + 1 );
			}
		};
		$recorre( 0, 0 );
		return $out;
	}







	private static function area_and_below( int $term_id ): array {
		static $cache = array();
		if ( ! isset( $cache[ $term_id ] ) ) {
			$hijas             = get_term_children( $term_id, EventTaxonomies::AREA );
			$cache[ $term_id ] = array_fill_keys( array_merge( array( $term_id ), is_array( $hijas ) ? array_map( 'intval', $hijas ) : array() ), true );
		}
		return $cache[ $term_id ];
	}








	private static function in_scope( array $row, array $s ): bool {
		foreach ( self::AXES as $eje => $clave ) {
			if ( $s[ $eje ] <= 0 ) {
				continue;
			}

			$vale = 'area' === $eje
				? array() !== array_intersect_key( $row[ $clave ], self::area_and_below( (int) $s[ $eje ] ) )
				: isset( $row[ $clave ][ $s[ $eje ] ] );
			if ( ! $vale ) {
				return false;
			}
		}

		return '' === $s['search']
			|| false !== strpos( $row['search'], self::normalize( $s['search'] ) );
	}











	private static function matches( array $row, string $filter ): bool {
		if ( 'all' === $filter ) {
			return true;
		}
		if ( self::FILTER_TRASH === $filter ) {
			return self::FILTER_TRASH === $row['status'];
		}
		if ( 'vivos' === $filter ) {
			return self::FILTER_TRASH !== $row['status'];
		}
		if ( self::FILTER_ARCHIVED === $filter ) {
			return true === $row['archived'];
		}
		if ( self::FILTER_DRAFT === $filter ) {
			return 'draft' === $row['status'];
		}
		if ( self::FILTER_ACTIVE === $filter ) {
			return 'draft' !== $row['status'] && self::FILTER_TRASH !== $row['status'] && true !== $row['archived'];
		}
		return $filter === $row['state'];
	}








	private static function compare( array $a, array $b ): int {
		$ka = '' !== $a['start'] ? $a['start'] : '9999-12-31';
		$kb = '' !== $b['start'] ? $b['start'] : '9999-12-31';

		return $ka === $kb ? strnatcasecmp( $a['title'], $b['title'] ) : strcmp( $kb, $ka );
	}







	private static function section_counts( array $ids ): array {
		if ( array() === $ids ) {
			return array();
		}

		$out   = array_fill_keys( $ids, 0 );
		$hijas = get_posts(
			array(
				'post_type'           => EventPostType::POST_TYPE,
				'post_parent__in'     => $ids,
				'post_status'         => self::STATUSES,
				'posts_per_page'      => 500,
				'fields'              => 'id=>parent',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);

		foreach ( $hijas as $hija ) {

			$padre = is_object( $hija ) ? (int) $hija->post_parent : (int) $hija;
			if ( isset( $out[ $padre ] ) ) {
				++$out[ $padre ];
			}
		}

		return $out;
	}







	private static function is_filtered( array $s ): bool {
		return $s['area'] > 0 || $s['type'] > 0 || $s['course'] > 0
			|| self::FILTER_DEFAULT !== $s['state'] || '' !== $s['search'];
	}






	private static function no_filters(): array {
		return array(
			'area'   => 0,
			'type'   => 0,
			'course' => 0,
			'state'  => self::FILTER_DEFAULT,
			'search' => '',
			'page'   => 1,
		);
	}








	private static function empty_text( bool $filtered, bool $all_areas ): string {
		if ( $filtered ) {
			return 'Ningún evento coincide con lo que ha pedido. Pruebe a quitar algún filtro o a buscar otra cosa.';
		}
		return $all_areas
			? 'Todavía no hay ningún evento. Cree el primero con «Crear evento».'
			: 'Todavía no hay ningún evento de su ámbito. Cree el primero con «Crear evento».';
	}






	private static function flash(): array {
		$avisos = array(
			'creado'       => array( 'ok', 'Evento creado. Ya puede añadirle secciones.' ),
			'guardado'     => array( 'ok', 'Cambios guardados.' ),
			'retirado'     => array( 'ok', 'El evento se ha guardado. Su ámbito ya no lo organiza y dejará de tener acceso a su edición.' ),
			'borrado'      => array( 'ok', 'Evento enviado a la papelera. Nada se ha perdido: está en «Papelera» y se restaura desde ahí.' ),
			'restaurado'   => array( 'ok', 'Evento restaurado, en borrador: revíselo y publíquelo cuando esté listo.' ),
			'publicado'    => array( 'ok', 'Evento publicado: ya se ve en la web. Sus páginas se publican cada una desde el taller.' ),
			'despublicado' => array( 'ok', 'Evento devuelto a borrador: deja de verse en la web y no se pierde nada.' ),
			'permiso'      => array( 'error', 'Ese evento es de otro ámbito: solo lo edita su ámbito o quien administra el aplicativo.' ),
		);

		$aviso = $avisos[ self::input( self::VAR_NOTICE ) ] ?? array( '', '' );

		return array(
			'type' => $aviso[0],
			'text' => $aviso[1],
		);
	}










	private static function hidden_page_id(): int {
		return '' === (string) get_option( 'permalink_structure' ) ? (int) get_queried_object_id() : 0;
	}







	private static function normalize( string $text ): string {
		return mb_strtolower( remove_accents( $text ), 'UTF-8' );
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Domain\DateRange;
use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventList;
use Evt\PublicFront\Shell;




if ( ! class_exists( 'Evt\PublicFront\View\EventListView', false ) ) {
final class EventListView {







	public static function html( array $m ): string {
		if ( empty( $m['can_use'] ) ) {
			return Shell::render( 'Eventos', '', Shell::notice( 'aviso', (string) $m['reason'] ) );
		}

		ob_start();
		?>
		<?php echo Shell::notice( (string) $m['notice']['type'], (string) $m['notice']['text'] );?>
		<?php self::toolbar( $m ); ?>
		<?php self::states( $m ); ?>
		<?php self::trash_bar( $m ); ?>
		<?php if ( array() === $m['rows'] ) : ?>
			<div class="evt-vacio evt-tarjeta">
				<p><?php echo esc_html( (string) $m['empty_text'] ); ?></p>
				<?php if ( '' !== (string) $m['reset_url'] ) : ?>
					<a class="<?php echo esc_attr( Assets::button_class() ); ?>" href="<?php echo esc_url( (string) $m['reset_url'] ); ?>">Quitar el filtro</a>
				<?php endif; ?>
			</div>
		<?php elseif ( EventList::VIEW_LIST === (string) $m['selection']['view'] ) : ?>
			<?php self::table( $m ); ?>
		<?php else : ?>
			<?php self::grid( $m ); ?>
		<?php endif; ?>
		<p class="evt-vacio evt-tarjeta" data-evt-filtro-vacio hidden>Ningún evento de esta página se llama así. Pulse Intro para buscar en todos.</p>
		<?php self::pagination( $m ); ?>
		<?php
		return Shell::render( 'Eventos', (string) $m['subtitle'], (string) ob_get_clean() );
	}










	private static function states( array $m ): void {
		$s = $m['selection'];
		?>
		<nav class="evt-fichas" aria-label="Qué eventos ver">
			<?php foreach ( EventList::SEGMENTS as $clave => $rotulo ) : ?>
				<?php $activa = $clave === (string) $s['state']; ?>
				<a class="evt-fichas__una<?php echo $activa ? ' is-active' : ''; ?>"
					href="<?php echo esc_url( EventList::url( $s, array( 'state' => $clave ) ) ); ?>"
					<?php echo $activa ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $rotulo ); ?>
					<span class="evt-fichas__cifra"><?php echo esc_html( (string) (int) ( $m['counts'][ $clave ] ?? 0 ) ); ?></span></a>
			<?php endforeach; ?>
		</nav>
		<?php
	}











	private static function toolbar( array $m ): void {
		$s     = $m['selection'];
		$vista = (string) $s['view'];
		?>
		<div class="evt-herramientas">
			<form class="evt-herramientas__filtros" method="get" action="" role="search">
				<?php if ( (int) $m['page_id'] > 0 ) : ?>
					<input type="hidden" name="page_id" value="<?php echo esc_attr( (string) $m['page_id'] ); ?>" />
				<?php endif; ?>
				<?php if ( EventList::VIEW_LIST === $vista ) : ?>
					<input type="hidden" name="<?php echo esc_attr( EventList::VAR_VIEW ); ?>" value="<?php echo esc_attr( EventList::VIEW_LIST ); ?>" />
				<?php endif; ?>
				<?php if ( EventList::FILTER_ACTIVE !== (string) $s['state'] ) : ?>
					<input type="hidden" name="<?php echo esc_attr( EventList::VAR_STATE ); ?>" value="<?php echo esc_attr( (string) $s['state'] ); ?>" />
				<?php endif; ?>
				<label class="screen-reader-text" for="evt-buscar">Filtrar por nombre</label>
				<input class="form-control evt-herramientas__buscar" type="search" id="evt-buscar" name="<?php echo esc_attr( EventList::VAR_SEARCH ); ?>"
					value="<?php echo esc_attr( (string) $s['search'] ); ?>"
					placeholder="Filtrar por nombre" autocomplete="off" data-evt-filtro />
				<?php if ( ! empty( $m['area_filter'] ) ) : ?>
					<label class="screen-reader-text" for="evt-area">Ámbito</label>
					<select class="form-select evt-herramientas__ambito" id="evt-area" name="<?php echo esc_attr( EventList::VAR_AREA ); ?>" data-evt-autoenvio>
						<option value="0">Todos mis ámbitos</option>
						<?php foreach ( (array) $m['options']['area'] as $term_id => $nombre ) : ?>
							<option value="<?php echo esc_attr( (string) $term_id ); ?>" <?php selected( (int) $s['area'], (int) $term_id ); ?>><?php echo esc_html( $nombre ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php endif; ?>
				<button class="<?php echo esc_attr( Assets::button_class() ); ?> evt-herramientas__aplicar" type="submit">Buscar</button>
			</form>
			<div class="btn-group evt-segmentos" role="group" aria-label="Cómo ver los eventos">
				<?php
				foreach ( array(
					EventList::VIEW_GRID => 'Cuadrícula',
					EventList::VIEW_LIST => 'Lista',
				) as $clave => $rotulo ) :
					$activa = $clave === $vista;
					?>
					<a class="btn btn-outline-primary evt-segmento<?php echo $activa ? ' active' : ''; ?>"
						href="
						<?php
						echo esc_url(
							EventList::url(
								$s,
								array(
									'view' => $clave,
									'page' => (int) $s['page'],
								)
							)
						);
						?>
								"
						<?php echo $activa ? 'aria-current="true"' : ''; ?>><?php echo wp_kses( Shell::icon( EventList::VIEW_GRID === $clave ? 'cuadricula' : 'lista' ), PanelParts::SVG ); ?> <?php echo esc_html( $rotulo ); ?></a>
				<?php endforeach; ?>
			</div>
			<?php if ( ! empty( $m['can_create'] ) ) : ?>
				<a class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" href="<?php echo esc_url( (string) $m['create_url'] ); ?>">
					<?php echo wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?>
					Crear evento
				</a>
			<?php endif; ?>
		</div>
		<?php
	}








	private static function badges( array $row, bool $con_marca = true ): string {
		$estados = EventMetaKeys::states();
		$html    = sprintf(
			'<span class="%1$s">%2$s</span>',
			esc_attr( Assets::state_class( (string) $row['state'] ) ),
			esc_html( $estados[ $row['state'] ] ?? '—' )
		);

		if ( ! $con_marca ) {
			return $html;
		}
		if ( ! empty( $row['draft'] ) ) {
			$html .= ' <span class="' . esc_attr( Assets::state_class( EventList::FILTER_DRAFT ) ) . '">Borrador</span>';
		}
		if ( ! empty( $row['archived'] ) ) {
			$html .= ' <span class="' . esc_attr( Assets::state_class( EventList::FILTER_ARCHIVED ) ) . '" title="Cerrado a edición: se consulta y se exporta, pero no se cambia.">Histórico</span>';
		}
		if ( EventList::FILTER_TRASH === (string) $row['status'] ) {
			$html .= ' <span class="' . esc_attr( Assets::state_class( EventList::FILTER_TRASH ) ) . '">En la papelera</span>';
		}
		return $html;
	}










	private static function mark( array $row ): array {
		if ( EventList::FILTER_TRASH === (string) $row['status'] ) {
			return array( 'papelera', 'En la papelera' );
		}
		if ( ! empty( $row['draft'] ) ) {
			return array( 'borrador', 'Borrador' );
		}
		if ( ! empty( $row['archived'] ) ) {
			return array( 'historico', 'Histórico' );
		}
		return array( '', '' );
	}








	private static function poster( array $row, string $clase ): string {
		if ( '' !== (string) $row['poster'] ) {
			return sprintf( '<img class="%1$s" src="%2$s" alt="" loading="lazy">', esc_attr( $clase ), esc_url( (string) $row['poster'] ) );
		}
		return sprintf(
			'<span class="%1$s %1$s--vacio" style="--evt-cartel: %2$s; --evt-cartel-tinta: %4$s" aria-hidden="true"><span>%3$s</span></span>',
			esc_attr( $clase ),
			esc_attr( (string) $row['color'] ),
			esc_html( (string) $row['title'] ),
			esc_attr( (string) ( $row['ink'] ?? '#fff' ) )
		);
	}







	private static function grid( array $m ): void {
		$dentro = EventList::FILTER_TRASH === (string) $m['selection']['state'];
		?>
		<ul class="evt-rejilla">
			<?php foreach ( $m['rows'] as $row ) : ?>
				<?php list( $marca, $rotulo ) = self::mark( (array) $row ); ?>
				<li class="evt-ficha<?php echo '' !== $marca ? ' evt-ficha--' . esc_attr( $marca ) : ''; ?>" data-evt-buscar="<?php echo esc_attr( (string) $row['search'] ); ?>">
					<?php if ( '' !== $marca ) : ?>
						<span class="evt-ficha__banda"><?php echo esc_html( $rotulo ); ?></span>
					<?php endif; ?>
					<?php echo self::poster( (array) $row, 'evt-ficha__cartel' );?>
					<div class="evt-ficha__cuerpo">
						<div class="evt-ficha__chapas"><?php echo self::badges( (array) $row, false );?></div>
						<h2 class="evt-ficha__titulo">
							<?php if ( '' !== (string) $row['url'] ) : ?>
								<a class="evt-ficha__enlace" href="<?php echo esc_url( (string) $row['url'] ); ?>"><?php echo esc_html( (string) $row['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( (string) $row['title'] ); ?>
							<?php endif; ?>
						</h2>
						<p class="evt-ficha__dato"><?php echo esc_html( self::dates( $row ) ); ?></p>
						<p class="evt-ficha__dato"><?php echo esc_html( self::names( $row['areas'] ) ); ?></p>
						<?php if ( $dentro ) : ?>
							<?php echo self::restore_form( (int) $row['id'] );?>
						<?php else : ?>
							<div class="evt-ficha__pie">
								<?php if ( true === $row['can_pub'] ) : ?>
									<?php echo self::publish_switch( (array) $row );?>
								<?php else : ?>
									<span class="<?php echo esc_attr( Assets::state_class( (string) $row['status'] ) ); ?>"><?php echo esc_html( EventList::status_labels()[ $row['status'] ] ?? (string) $row['status'] ); ?></span>
								<?php endif; ?>
								<?php echo self::row_icons( (array) $row );?>
							</div>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}











	private static function trash_bar( array $m ): void {
		$cuantos = (int) ( $m['counts'][ EventList::FILTER_TRASH ] ?? 0 );
		$dentro  = EventList::FILTER_TRASH === (string) $m['selection']['state'];
		if ( 0 === $cuantos && ! $dentro ) {
			return;
		}
		?>
		<p class="evt-acciones">
			<?php if ( $dentro ) : ?>
				<a href="<?php echo esc_url( EventList::url( $m['selection'], array( 'state' => EventList::FILTER_ACTIVE ) ) ); ?>">Volver al listado</a>
				<span>Restaurar devuelve el evento a borrador. Borrar algo de verdad y para siempre lo hace quien administra, desde el escritorio de WordPress: desde aquí no se destruye nada.</span>
			<?php else : ?>
				<a href="<?php echo esc_url( EventList::url( $m['selection'], array( 'state' => EventList::FILTER_TRASH ) ) ); ?>">
					<?php echo esc_html( sprintf( 'Papelera (%d)', $cuantos ) ); ?>
				</a>
			<?php endif; ?>
		</p>
		<?php
	}







	private static function table( array $m ): void {
		$publica = EventList::status_labels();
		$dentro  = EventList::FILTER_TRASH === (string) $m['selection']['state'];
		?>
		<div class="evt-tabla-caja">
			<table class="evt-tabla">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text">Cartel</span></th>
						<th scope="col">Evento</th>
						<th scope="col">Fechas</th>
						<th scope="col">Ámbito</th>
						<th scope="col">Publicación</th>
						<th scope="col" class="evt-num">Páginas</th>
						<th scope="col"><span class="screen-reader-text">Acciones</span></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $m['rows'] as $row ) : ?>
						<?php list( $marca ) = self::mark( (array) $row ); ?>
						<tr<?php echo '' !== $marca ? ' class="evt-fila--' . esc_attr( $marca ) . '"' : ''; ?> data-evt-buscar="<?php echo esc_attr( (string) $row['search'] ); ?>">
							<td class="evt-tabla__cartel"><?php echo self::poster( (array) $row, 'evt-mini-cartel' );?></td>
							<td data-rotulo="Evento">
								<?php if ( '' !== (string) $row['url'] ) : ?>
									<a class="evt-tabla__titulo" href="<?php echo esc_url( (string) $row['url'] ); ?>"><?php echo esc_html( (string) $row['title'] ); ?></a>
								<?php else : ?>
									<span class="evt-tabla__titulo"><?php echo esc_html( (string) $row['title'] ); ?></span>
								<?php endif; ?>
								<div class="evt-ficha__chapas"><?php echo self::badges( (array) $row );?></div>
							</td>
							<td data-rotulo="Fechas"><?php echo esc_html( self::dates( $row ) ); ?></td>
							<td data-rotulo="Ámbito"><?php echo esc_html( self::names( $row['areas'] ) ); ?></td>
							<td data-rotulo="Publicación">
								<?php if ( $dentro || true !== $row['can_pub'] ) : ?>
									<span class="<?php echo esc_attr( Assets::state_class( (string) $row['status'] ) ); ?>">
										<?php echo esc_html( $publica[ $row['status'] ] ?? (string) $row['status'] ); ?>
									</span>
								<?php else : ?>
									<?php echo self::publish_switch( (array) $row );?>
								<?php endif; ?>
							</td>
							<td class="evt-num" data-rotulo="Páginas"><?php echo esc_html( (string) $row['sections'] ); ?></td>
							<td data-rotulo="Acciones">
								<?php if ( $dentro ) : ?>
									<?php echo self::restore_form( (int) $row['id'] );?>
								<?php else : ?>
									<?php echo self::row_icons( (array) $row );?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}







	private static function row_icons( array $row ): string {
		$mirar = 'publish' === (string) $row['status']
			? 'Ver la página del evento'
			: 'Previsualizar el evento, que está en borrador';
		return '<span class="evt-acciones">'
			. PanelParts::icon_link( (string) $row['view_url'], 'ojo', $mirar )
			. PanelParts::icon_link( (string) $row['url'], 'lapiz', 'Editar este evento' )
			. '</span>';
	}







	private static function publish_switch( array $row ): string {
		$id        = (int) $row['id'];
		$publicado = 'publish' === (string) $row['status'];
		$op        = $publicado ? 'unpublish' : 'publish';
		return PanelParts::publish_switch(
			$publicado,
			array(
				EventList::FIELD_DO    => $op,
				EventList::FIELD_EVENT => (string) $id,
			),
			EventList::nonce_action( $op ),
			EventList::nonce_name( $id ),
			true === $row['archived']
		);
	}







	private static function pagination( array $m ): void {
		if ( (int) $m['pages'] < 2 ) {
			return;
		}
		$s      = $m['selection'];
		$pagina = (int) $m['page'];
		?>
		<nav class="evt-paginas" aria-label="Páginas de eventos">
			<p class="evt-acciones">
				<?php if ( $pagina > 1 ) : ?>
					<a class="<?php echo esc_attr( Assets::button_class() ); ?>"
						href="<?php echo esc_url( EventList::url( $s, array( 'page' => $pagina - 1 ) ) ); ?>">Anterior</a>
				<?php endif; ?>
				<span>
					<?php
					echo esc_html(
						sprintf(
							'Página %1$d de %2$d · %3$d eventos',
							$pagina,
							(int) $m['pages'],
							(int) $m['total']
						)
					);
					?>
				</span>
				<?php if ( $pagina < (int) $m['pages'] ) : ?>
					<a class="<?php echo esc_attr( Assets::button_class() ); ?>"
						href="<?php echo esc_url( EventList::url( $s, array( 'page' => $pagina + 1 ) ) ); ?>">Siguiente</a>
				<?php endif; ?>
			</p>
		</nav>
		<?php
	}











	private static function restore_form( int $event_id ): string {
		ob_start();
		?>
		<form class="evt-accion" method="post" action="">
			<?php wp_nonce_field( EventList::NONCE_ACTION, EventList::nonce_name( $event_id ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventList::FIELD_DO ); ?>" value="restore" />
			<input type="hidden" name="<?php echo esc_attr( EventList::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) $event_id ); ?>" />
			<button type="submit" class="<?php echo esc_attr( Assets::button_class() ); ?>">Restaurar</button>
		</form>
		<?php
		return (string) ob_get_clean();
	}







	private static function names( array $terms ): string {
		return array() === $terms ? '—' : implode( ' · ', $terms );
	}







	private static function dates( array $row ): string {
		$texto = DateRange::text( (string) ( $row['days'] ?? '' ), (string) $row['start'], (string) $row['end'] );
		return '' !== $texto ? $texto : 'Sin fechas';
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\SpeakerPostType;














if ( ! class_exists( 'Evt\PublicFront\Programme', false ) ) {
final class Programme {








	public static function speakers( int $event_id, bool $papelera = false ): array {
		return self::children( $event_id, SpeakerPostType::POST_TYPE, $papelera );
	}














	public static function activities( int $event_id, bool $papelera = false ): array {
		$filas = self::children( $event_id, ActivityPostType::POST_TYPE, $papelera );

		usort(
			$filas,
			static function ( \WP_Post $a, \WP_Post $b ) {
				$clave = static function ( \WP_Post $p ): array {
					$dia = (string) get_post_meta( $p->ID, ProgrammeMetaKeys::ACTIVITY_DATE, true );
					return array(
						'' === $dia ? '9999-99-99' : $dia,
						(string) get_post_meta( $p->ID, ProgrammeMetaKeys::ACTIVITY_START, true ),
						(int) $p->menu_order,
						(int) $p->ID,
					);
				};
				return $clave( $a ) <=> $clave( $b );
			}
		);

		return $filas;
	}







	public static function workshops( int $event_id ): array {
		$out = array();
		foreach ( self::activities( $event_id ) as $actividad ) {
			if ( ProgrammeMetaKeys::KIND_WORKSHOP === (string) get_post_meta( $actividad->ID, ProgrammeMetaKeys::ACTIVITY_KIND, true ) ) {
				$out[] = $actividad;
			}
		}
		return $out;
	}












	public static function grid( int $event_id ): array {
		$dias = array();
		foreach ( self::activities( $event_id ) as $actividad ) {
			$fila  = self::activity_row( $actividad );
			$dia   = (string) $fila['date'];
			$sede  = (string) $fila['venue'];
			$clave = '' === $dia ? '' : $dia;

			if ( ! isset( $dias[ $clave ] ) ) {
				$dias[ $clave ] = array(
					'date'   => $dia,
					'venues' => array(),
				);
			}
			if ( ! isset( $dias[ $clave ]['venues'][ $sede ] ) ) {
				$dias[ $clave ]['venues'][ $sede ] = array(
					'venue' => $sede,
					'rows'  => array(),
				);
			}
			$dias[ $clave ]['venues'][ $sede ]['rows'][] = $fila;
		}



		$out = array();
		foreach ( $dias as $dia ) {
			$dia['venues'] = array_values( $dia['venues'] );
			$out[]         = $dia;
		}
		return $out;
	}











	public static function venues( int $event_id ): array {
		$out = array();
		foreach ( self::activities( $event_id ) as $actividad ) {
			$sede = trim( (string) get_post_meta( $actividad->ID, ProgrammeMetaKeys::ACTIVITY_VENUE, true ) );
			if ( '' !== $sede && ! in_array( $sede, $out, true ) ) {
				$out[] = $sede;
			}
		}
		sort( $out );
		return $out;
	}









	public static function save_speaker( int $event_id, int $speaker_id, array $data ): int {
		$campos = array(
			'post_type'    => SpeakerPostType::POST_TYPE,
			'post_parent'  => $event_id,
			'post_title'   => (string) $data['name'],
			'post_content' => (string) $data['bio'],
			'post_status'  => 'publish',
		);

		$id = self::write( $speaker_id, $campos, SpeakerPostType::POST_TYPE, $event_id );
		if ( $id <= 0 ) {
			return 0;
		}

		update_post_meta( $id, ProgrammeMetaKeys::SPEAKER_ROLE, (string) $data['role'] );
		update_post_meta( $id, ProgrammeMetaKeys::SPEAKER_ORG, (string) $data['org'] );
		update_post_meta( $id, ProgrammeMetaKeys::SPEAKER_FEATURED, ! empty( $data['featured'] ) );
		EventAccess::stamp_area( $id );

		return $id;
	}









	public static function save_activity( int $event_id, int $activity_id, array $data ): int {
		$campos = array(
			'post_type'    => ActivityPostType::POST_TYPE,
			'post_parent'  => $event_id,
			'post_title'   => (string) $data['title'],
			'post_content' => (string) $data['summary'],
			'post_status'  => 'publish',
		);

		$id = self::write( $activity_id, $campos, ActivityPostType::POST_TYPE, $event_id );
		if ( $id <= 0 ) {
			return 0;
		}

		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_KIND, (string) $data['kind'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_DATE, (string) $data['date'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_START, (string) $data['start'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_END, (string) $data['end'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VENUE, (string) $data['venue'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_ROOM, (string) $data['room'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_SEATS, (int) $data['seats'] );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VIDEO, (string) ( $data['video'] ?? '' ) );
		update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_GUESTS, (string) ( $data['guests'] ?? '' ) );


		update_post_meta(
			$id,
			ProgrammeMetaKeys::ACTIVITY_SPEAKERS,
			implode( ',', self::own_speakers( $event_id, (array) $data['speakers'] ) )
		);
		EventAccess::stamp_area( $id );

		return $id;
	}














	public static function set_day_venue( int $event_id, string $date, string $venue ): int {
		$cambiadas = 0;
		if ( '' === $date ) {
			return $cambiadas;
		}
		foreach ( self::activities( $event_id ) as $actividad ) {
			$id = (int) $actividad->ID;
			if ( (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_DATE, true ) === $date
				&& (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VENUE, true ) !== $venue ) {
				update_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VENUE, $venue );
				++$cambiadas;
			}
		}
		return $cambiadas;
	}








	public static function trash( int $event_id, int $post_id ): bool {
		if ( ! self::belongs( $event_id, $post_id ) ) {
			return false;
		}
		return (bool) wp_trash_post( $post_id );
	}








	public static function restore( int $event_id, int $post_id ): bool {
		if ( ! self::belongs( $event_id, $post_id, true ) ) {
			return false;
		}



		add_filter( 'wp_untrash_post_status', 'wp_untrash_post_set_previous_status', 10, 3 );
		$hecho = (bool) wp_untrash_post( $post_id );
		remove_filter( 'wp_untrash_post_status', 'wp_untrash_post_set_previous_status', 10 );
		return $hecho;
	}









	public static function reorder_speaker( int $event_id, int $speaker_id, int $delta ): bool {
		return self::move( wp_list_pluck( self::speakers( $event_id ), 'ID' ), $speaker_id, $delta );
	}














	public static function move( array $ids, int $id, int $delta ): bool {
		$ids   = array_map( 'intval', array_values( $ids ) );
		$desde = array_search( $id, $ids, true );
		if ( false === $desde ) {
			return false;
		}
		$hasta = (int) $desde + $delta;
		if ( $hasta < 0 || $hasta >= count( $ids ) ) {
			return false;
		}

		$ids[ $desde ] = $ids[ $hasta ];
		$ids[ $hasta ] = $id;

		foreach ( $ids as $posicion => $fila ) {
			wp_update_post(
				array(
					'ID'         => $fila,
					'menu_order' => ( $posicion + 1 ) * 10,
				)
			);
		}
		return true;
	}













	public static function speaker_row( \WP_Post $ponente ): array {
		$id = (int) $ponente->ID;
		return array(
			'id'       => $id,
			'name'     => (string) $ponente->post_title,
			'role'     => (string) get_post_meta( $id, ProgrammeMetaKeys::SPEAKER_ROLE, true ),
			'org'      => (string) get_post_meta( $id, ProgrammeMetaKeys::SPEAKER_ORG, true ),
			'bio'      => (string) $ponente->post_content,
			'photo'    => (string) get_the_post_thumbnail_url( $id, 'thumbnail' ),
			'photo_id' => (int) get_post_thumbnail_id( $id ),
			'featured' => (bool) get_post_meta( $id, ProgrammeMetaKeys::SPEAKER_FEATURED, true ),
		);
	}







	public static function activity_row( \WP_Post $actividad ): array {
		$id       = (int) $actividad->ID;
		$ponentes = array();
		foreach ( self::speaker_ids( $id ) as $speaker_id ) {
			$nombre = (string) get_post_field( 'post_title', $speaker_id );
			if ( '' !== $nombre ) {
				$ponentes[ $speaker_id ] = $nombre;
			}
		}

		return array(
			'id'          => $id,
			'title'       => (string) $actividad->post_title,
			'summary'     => (string) $actividad->post_content,
			'kind'        => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_KIND, true ),
			'kind_label'  => ProgrammeMetaKeys::kind_label( (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_KIND, true ) ),
			'date'        => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_DATE, true ),
			'start'       => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_START, true ),
			'end'         => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_END, true ),
			'venue'       => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VENUE, true ),
			'room'        => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_ROOM, true ),
			'seats'       => (int) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_SEATS, true ),
			'speaker_ids' => array_keys( $ponentes ),
			'speakers'    => $ponentes,
			'video'       => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VIDEO, true ),
			'guests'      => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_GUESTS, true ),
		);
	}







	public static function speaker_ids( int $activity_id ): array {
		$bruto = (string) get_post_meta( $activity_id, ProgrammeMetaKeys::ACTIVITY_SPEAKERS, true );
		if ( '' === $bruto ) {
			return array();
		}
		$ids = array();
		foreach ( explode( ',', $bruto ) as $uno ) {
			$id = absint( $uno );
			if ( $id > 0 ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}















	private static function children( int $event_id, string $post_type, bool $papelera ): array {
		if ( $event_id <= 0 ) {
			return array();
		}
		$posts = get_posts(
			array(
				'post_type'        => $post_type,
				'post_parent'      => $event_id,
				'post_status'      => $papelera ? 'trash' : array( 'publish', 'draft', 'pending', 'private' ),
				'numberposts'      => -1,
				'orderby'          => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'suppress_filters' => false,
			)
		);
		return is_array( $posts ) ? $posts : array();
	}










	private static function write( int $post_id, array $campos, string $post_type, int $event_id ): int {
		if ( $post_id > 0 ) {
			if ( ! self::belongs( $event_id, $post_id ) || get_post_type( $post_id ) !== $post_type ) {
				return 0;
			}
			$campos['ID'] = $post_id;
			$hecho        = wp_update_post( $campos, true );
		} else {
			$hecho = wp_insert_post( $campos, true );
		}

		return is_wp_error( $hecho ) ? 0 : (int) $hecho;
	}













	private static function belongs( int $event_id, int $post_id, bool $papelera = false ): bool {
		if ( $event_id <= 0 || $post_id <= 0 ) {
			return false;
		}
		$post = get_post( $post_id );
		if ( ! $post instanceof \WP_Post ) {
			return false;
		}
		if ( ! in_array( $post->post_type, array( SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE ), true ) ) {
			return false;
		}
		if ( ( 'trash' === $post->post_status ) !== $papelera ) {
			return false;
		}
		return (int) $post->post_parent === $event_id;
	}








	private static function own_speakers( int $event_id, array $ids ): array {
		$suyos = array_map( 'intval', wp_list_pluck( self::speakers( $event_id ), 'ID' ) );
		$out   = array();
		foreach ( $ids as $id ) {
			$id = (int) $id;
			if ( in_array( $id, $suyos, true ) ) {
				$out[] = $id;
			}
		}
		return $out;
	}
}
}








namespace Evt\PublicFront;




















if ( ! class_exists( 'Evt\PublicFront\Participants', false ) ) {
final class Participants {




	public const HOOK = 'evt_participants';











	public const KEY_FILES = '_files';








	public const KEY_REG = '_reg';








	public const SEPARATOR = ' | ';













	public static function columns( array $filas = array() ): array {
		$fijas = self::fixed_columns();
		foreach ( $filas as $fila ) {
			if ( ! is_array( $fila ) ) {
				continue;
			}
			foreach ( $fila as $clave => $valor ) {
				$clave = (string) $clave;
				if ( '' === $clave || '_' === $clave[0] || isset( $fijas[ $clave ] ) || ! is_scalar( $valor ) ) {
					continue;
				}
				$fijas[ $clave ] = $clave;
			}
		}
		return $fijas;
	}






	private static function fixed_columns(): array {
		return array(
			'name'        => 'Nombre',
			'email'       => 'Correo',
			'centre_code' => 'Código de centro',
			'centre'      => 'Centro',
			'workshop'    => 'Taller',
			'date'        => 'Fecha de inscripción',
			'consent'     => 'Consentimiento',
			'files'       => 'Documentos',
		);
	}







	public static function rows( int $event_id ): array {
		if ( $event_id <= 0 ) {
			return array();
		}







		$filas = apply_filters( self::HOOK, array(), $event_id );

		return self::clean( is_array( $filas ) ? $filas : array() );
	}










	public static function clean( array $filas ): array {
		$columnas = array_keys( self::columns( $filas ) );
		$out      = array();
		foreach ( $filas as $fila ) {
			if ( ! is_array( $fila ) ) {
				continue;
			}
			$limpia = array();
			foreach ( $columnas as $clave ) {
				$valor            = $fila[ $clave ] ?? '';
				$limpia[ $clave ] = is_scalar( $valor ) ? trim( (string) $valor ) : '';
			}



			if ( isset( $fila[ self::KEY_FILES ] ) && is_array( $fila[ self::KEY_FILES ] ) ) {
				$limpia[ self::KEY_FILES ] = array_values( $fila[ self::KEY_FILES ] );
			}
			if ( isset( $fila[ self::KEY_REG ] ) && absint( $fila[ self::KEY_REG ] ) > 0 ) {
				$limpia[ self::KEY_REG ] = absint( $fila[ self::KEY_REG ] );
			}
			$out[] = $limpia;
		}
		return $out;
	}













	public static function filter( array $filas, string $texto = '', string $taller = '' ): array {
		$texto  = trim( $texto );
		$taller = trim( $taller );
		if ( '' === $texto && '' === $taller ) {
			return $filas;
		}

		$buscado = self::fold( $texto );
		$out     = array();
		foreach ( $filas as $fila ) {
			if ( '' !== $taller && ! in_array( $taller, self::split( (string) ( $fila['workshop'] ?? '' ) ), true ) ) {
				continue;
			}


			$texto_fila = '';
			foreach ( array_keys( self::columns( array( $fila ) ) ) as $clave ) {
				$texto_fila .= ( $fila[ $clave ] ?? '' ) . ' ';
			}
			if ( '' !== $buscado && false === strpos( self::fold( $texto_fila ), $buscado ) ) {
				continue;
			}
			$out[] = $fila;
		}
		return $out;
	}







	public static function workshops( array $filas ): array {
		$out = array();
		foreach ( $filas as $fila ) {
			foreach ( self::split( (string) ( $fila['workshop'] ?? '' ) ) as $taller ) {
				if ( ! in_array( $taller, $out, true ) ) {
					$out[] = $taller;
				}
			}
		}
		sort( $out );
		return $out;
	}







	public static function split( string $celda ): array {
		return array_values( array_filter( array_map( 'trim', explode( trim( self::SEPARATOR ), $celda ) ), 'strlen' ) );
	}

















	public static function csv( array $filas ): string {
		$columnas = self::columns( $filas );
		$lineas   = array( self::csv_line( array_values( $columnas ) ) );

		foreach ( $filas as $fila ) {
			$campos = array();
			foreach ( array_keys( $columnas ) as $clave ) {
				$campos[] = (string) ( $fila[ $clave ] ?? '' );
			}
			$lineas[] = self::csv_line( $campos );
		}



		return "\xEF\xBB\xBF" . implode( "\r\n", $lineas ) . "\r\n";
	}








	public static function table_csv( array $cabeceras, array $filas ): string {
		$lineas = array( self::csv_line( array_map( 'strval', $cabeceras ) ) );
		foreach ( $filas as $fila ) {
			$lineas[] = self::csv_line( array_map( 'strval', array_values( (array) $fila ) ) );
		}
		return "\xEF\xBB\xBF" . implode( "\r\n", $lineas ) . "\r\n";
	}







	public static function filename( string $titulo ): string {
		$base = sanitize_title( $titulo );
		if ( '' === $base ) {
			$base = 'evento';
		}
		return 'participantes-' . $base . '-' . gmdate( 'Y-m-d' ) . '.csv';
	}







	private static function csv_line( array $campos ): string {
		$fuera = array();
		foreach ( $campos as $campo ) {
			$fuera[] = '"' . str_replace( '"', '""', self::defuse( $campo ) ) . '"';
		}
		return implode( ';', $fuera );
	}







	private static function defuse( string $campo ): string {
		if ( '' === $campo ) {
			return '';
		}
		return false === strpos( "=+-@\t\r", $campo[0] ) ? $campo : "'" . $campo;
	}







	private static function fold( string $texto ): string {
		$texto = strtr(
			$texto,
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
		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $texto, 'UTF-8' ) : strtolower( $texto );
	}
}
}








namespace Evt\PublicFront;

use Evt\Domain\RegistrationInput;
use Evt\Domain\SignupQuestions;
use Evt\Domain\WorkshopChoice;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PostType\RegistrationPostType;












if ( ! class_exists( 'Evt\PublicFront\Registrations', false ) ) {
final class Registrations {






	private static $locks = array();









	public const LOCK_TTL = 10;




	private const LOCK_WAIT = 2000000;




	private const LOCK_PREFIX = 'evt_seat_lock_';






	public static function register(): void {



		add_filter( Participants::HOOK, array( self::class, 'participants' ), 10, 2 );
	}









	public static function all( int $event_id ): array {
		if ( $event_id <= 0 ) {
			return array();
		}
		$posts = get_posts(
			array(
				'post_type'        => RegistrationPostType::POST_TYPE,
				'post_parent'      => $event_id,
				'post_status'      => array( 'publish', 'private' ),
				'numberposts'      => -1,
				'orderby'          => 'date',
				'order'            => 'ASC',
				'suppress_filters' => false,
			)
		);
		return is_array( $posts ) ? $posts : array();
	}












	public static function participants( array $filas, int $event_id ): array {
		$preguntas = self::questions( $event_id );
		$talleres  = self::workshop_labels( $event_id );

		foreach ( self::all( $event_id ) as $inscripcion ) {
			$meta    = self::meta( $inscripcion->ID );
			$elegido = array();
			foreach ( WorkshopChoice::ids( $meta[ RegistrationMetaKeys::REG_WORKSHOP ] ) as $taller ) {
				if ( isset( $talleres[ $taller ] ) ) {
					$elegido[] = $talleres[ $taller ];
				}
			}





			$documentos = array();
			foreach ( RegistrationFiles::descriptors( (int) $inscripcion->ID ) as $descriptor ) {
				$documentos[] = array(
					'reg'  => (int) $inscripcion->ID,
					'id'   => (string) $descriptor['id'],
					'name' => (string) ( $descriptor['name'] ?? '' ),
				);
			}

			$fila                            = array(
				'name'        => trim( $meta[ RegistrationMetaKeys::REG_NAME ] . ' ' . $meta[ RegistrationMetaKeys::REG_SURNAME ] ),
				'email'       => $meta[ RegistrationMetaKeys::REG_EMAIL ],
				'centre_code' => $meta[ RegistrationMetaKeys::REG_CENTRE_CODE ] ?? '',
				'centre'      => $meta[ RegistrationMetaKeys::REG_CENTRE ],
				'workshop'    => implode( Participants::SEPARATOR, $elegido ),
				'date'        => get_the_date( 'Y-m-d H:i', $inscripcion ),
				'consent'     => self::consent_text( $meta ),
				'files'       => implode( ', ', wp_list_pluck( $documentos, 'name' ) ),
			);
			$fila[ Participants::KEY_FILES ] = $documentos;
			$fila[ Participants::KEY_REG ]   = (int) $inscripcion->ID;




			$respuestas = self::answers( $inscripcion->ID );
			foreach ( $preguntas as $pregunta ) {
				$fila[ $pregunta['label'] ] = SignupQuestions::as_text(
					$pregunta,
					$respuestas[ $pregunta['id'] ] ?? null
				);
			}

			$filas[] = $fila;
		}

		return $filas;
	}







	public static function questions( int $event_id ): array {
		return SignupQuestions::read( get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_QUESTIONS, true ) );
	}







	public static function answers( int $registration_id ): array {
		$crudo = get_post_meta( $registration_id, RegistrationMetaKeys::REG_ANSWERS, true );
		$datos = is_string( $crudo ) && '' !== $crudo ? json_decode( $crudo, true ) : $crudo;
		return is_array( $datos ) ? $datos : array();
	}







	public static function meta( int $registration_id ): array {
		$out = array();
		foreach ( RegistrationMetaKeys::registration_keys() as $clave ) {
			$valor         = get_post_meta( $registration_id, $clave, true );
			$out[ $clave ] = is_scalar( $valor ) ? (string) $valor : '';
		}
		return $out;
	}







	private static function consent_text( array $meta ): string {
		$cuando = $meta[ RegistrationMetaKeys::REG_CONSENT_AT ];
		if ( '' === $cuando ) {
			return '';
		}
		$quien = (int) $meta[ RegistrationMetaKeys::REG_BY ] > 0 ? ', declarado por la organización' : '';
		return 'Sí (v' . $meta[ RegistrationMetaKeys::REG_CONSENT_VERSION ] . ', ' . $cuando . $quien . ')';
	}










	public static function has_any( int $event_id ): bool {
		if ( $event_id <= 0 ) {
			return false;
		}

		$una = get_posts(
			array(
				'post_type'        => RegistrationPostType::POST_TYPE,
				'post_parent'      => $event_id,
				'post_status'      => array( 'publish', 'private' ),
				'numberposts'      => 1,
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);
		return ! empty( $una );
	}












	public static function by_token( int $event_id, string $token ): int {
		$token = trim( $token );
		if ( ! self::is_token( $token ) ) {
			return 0;
		}
		foreach ( self::all( $event_id ) as $inscripcion ) {
			$suyo = (string) get_post_meta( $inscripcion->ID, RegistrationMetaKeys::REG_TOKEN, true );
			if ( '' !== $suyo && hash_equals( $suyo, $token ) ) {
				return (int) $inscripcion->ID;
			}
		}
		return 0;
	}







	public static function is_token( string $token ): bool {
		return (bool) preg_match( '/^[a-f0-9]{40}$/', $token );
	}













	public static function by_tax_id( int $event_id, string $tax_id, int $except = 0 ): int {
		$tax_id = RegistrationInput::tax_id( $tax_id );
		if ( '' === $tax_id ) {
			return 0;
		}
		foreach ( self::all( $event_id ) as $inscripcion ) {
			if ( (int) $inscripcion->ID === $except ) {
				continue;
			}
			$suyo = RegistrationInput::tax_id( (string) get_post_meta( $inscripcion->ID, RegistrationMetaKeys::REG_TAX_ID, true ) );
			if ( $suyo === $tax_id ) {
				return (int) $inscripcion->ID;
			}
		}
		return 0;
	}








	public static function by_email( int $event_id, string $email ): array {
		$email = strtolower( trim( $email ) );
		if ( '' === $email ) {
			return array();
		}
		$out = array();
		foreach ( self::all( $event_id ) as $inscripcion ) {
			if ( strtolower( trim( (string) get_post_meta( $inscripcion->ID, RegistrationMetaKeys::REG_EMAIL, true ) ) ) === $email ) {
				$out[] = (int) $inscripcion->ID;
			}
		}
		return $out;
	}














	public static function of_user( int $event_id, int $user_id = 0 ): int {
		$user_id = $user_id > 0 ? $user_id : get_current_user_id();
		if ( $user_id <= 0 || $event_id <= 0 ) {
			return 0;
		}
		$todas = self::all( $event_id );
		foreach ( $todas as $inscripcion ) {
			if ( (int) get_post_meta( $inscripcion->ID, RegistrationMetaKeys::REG_USER, true ) === $user_id ) {
				return (int) $inscripcion->ID;
			}
		}
		$user = get_userdata( $user_id );
		if ( ! $user instanceof \WP_User || ! is_email( $user->user_email ) ) {
			return 0;
		}
		$suyas = self::by_email( $event_id, (string) $user->user_email );
		return array() === $suyas ? 0 : $suyas[0];
	}

















	public static function add( int $event_id, array $core, array $answers, int $user_id = 0, int $by = 0 ): array {
		if ( ! self::lock( $event_id ) ) {
			return array(
				'id'    => 0,
				'error' => 'ocupado',
			);
		}
		try {
			if ( self::by_tax_id( $event_id, (string) ( $core['tax_id'] ?? '' ) ) > 0 ) {
				return array(
					'id'    => 0,
					'error' => 'repetida',
				);
			}
			$id = self::create( $event_id, $core, $answers );
			if ( $id <= 0 ) {
				return array(
					'id'    => 0,
					'error' => 'no_guardada',
				);
			}
			update_post_meta( $id, RegistrationMetaKeys::REG_USER, max( 0, $user_id ) );
			update_post_meta( $id, RegistrationMetaKeys::REG_BY, max( 0, $by ) );
			return array(
				'id'    => $id,
				'error' => '',
			);
		} finally {
			self::unlock( $event_id );
		}
	}












	public static function create( int $event_id, array $core, array $answers ): int {
		if ( $event_id <= 0 ) {
			return 0;
		}

		$id = wp_insert_post(
			array(
				'post_type'   => RegistrationPostType::POST_TYPE,
				'post_parent' => $event_id,
				'post_status' => 'private',
				'post_title'  => self::reference( $event_id ),
			),
			true
		);
		if ( is_wp_error( $id ) || ! $id ) {
			return 0;
		}
		$id = (int) $id;

		$metas = array(
			RegistrationMetaKeys::REG_TAX_ID          => $core['tax_id'] ?? '',
			RegistrationMetaKeys::REG_NAME            => $core['name'] ?? '',
			RegistrationMetaKeys::REG_SURNAME         => $core['surname'] ?? '',
			RegistrationMetaKeys::REG_EMAIL           => $core['email'] ?? '',
			RegistrationMetaKeys::REG_PHONE           => $core['phone'] ?? '',
			RegistrationMetaKeys::REG_CENTRE          => $core['centre'] ?? '',
			RegistrationMetaKeys::REG_CENTRE_CODE     => $core['centre_code'] ?? '',
			RegistrationMetaKeys::REG_CONSENT_VERSION => (int) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_VERSION, true ),
			RegistrationMetaKeys::REG_CONSENT_AT      => current_time( 'mysql' ),



			RegistrationMetaKeys::REG_ANSWERS         => wp_slash( (string) wp_json_encode( $answers ) ),
			RegistrationMetaKeys::REG_TOKEN           => self::new_token(),
		);
		foreach ( $metas as $clave => $valor ) {
			update_post_meta( $id, $clave, $valor );
		}

		return $id;
	}








	public static function belongs( int $event_id, int $registration_id ): bool {
		return $event_id > 0
			&& RegistrationPostType::POST_TYPE === get_post_type( $registration_id )
			&& (int) get_post_field( 'post_parent', $registration_id ) === $event_id
			&& in_array( get_post_status( $registration_id ), array( 'publish', 'private' ), true );
	}














	public static function update( int $event_id, int $registration_id, array $core, array $answers ): bool {
		if ( ! self::belongs( $event_id, $registration_id ) ) {
			return false;
		}
		$campos = array(
			RegistrationMetaKeys::REG_TAX_ID      => 'tax_id',
			RegistrationMetaKeys::REG_NAME        => 'name',
			RegistrationMetaKeys::REG_SURNAME     => 'surname',
			RegistrationMetaKeys::REG_EMAIL       => 'email',
			RegistrationMetaKeys::REG_PHONE       => 'phone',
			RegistrationMetaKeys::REG_CENTRE      => 'centre',
			RegistrationMetaKeys::REG_CENTRE_CODE => 'centre_code',
		);
		foreach ( $campos as $clave => $origen ) {
			update_post_meta( $registration_id, $clave, (string) ( $core[ $origen ] ?? '' ) );
		}
		$respuestas = array_merge( self::answers( $registration_id ), $answers );
		update_post_meta( $registration_id, RegistrationMetaKeys::REG_ANSWERS, wp_slash( (string) wp_json_encode( $respuestas ) ) );
		return true;
	}















	public static function delete( int $event_id, int $registration_id, string $typed ): string {
		if ( ! self::belongs( $event_id, $registration_id ) ) {
			return 'no_es_de_este_evento';
		}
		$correo = strtolower( trim( (string) get_post_meta( $registration_id, RegistrationMetaKeys::REG_EMAIL, true ) ) );
		if ( '' === $correo || strtolower( trim( $typed ) ) !== $correo ) {
			return 'correo';
		}
		wp_delete_post( $registration_id, true );
		return '';
	}






	public static function new_token(): string {
		return bin2hex( random_bytes( 20 ) );
	}







	private static function reference( int $event_id ): string {
		return sprintf( 'INS-%d-%s', $event_id, strtoupper( substr( bin2hex( random_bytes( 4 ) ), 0, 8 ) ) );
	}
























	public static function seat( int $event_id, int $registration_id, $activities ): array {
		if ( $event_id <= 0 || (int) get_post_field( 'post_parent', $registration_id ) !== $event_id ) {
			return array(
				'ok'    => false,
				'error' => 'no_es_de_este_evento',
			);
		}
		$pedidos = WorkshopChoice::ids( $activities );
		$mapa    = self::workshop_map( $event_id );
		foreach ( $pedidos as $id ) {
			if ( ! isset( $mapa[ $id ] ) ) {
				return array(
					'ok'    => false,
					'error' => WorkshopChoice::NOT_HERE,
				);
			}
		}

		if ( ! self::lock( $event_id ) ) {
			return array(
				'ok'    => false,
				'error' => 'ocupado',
			);
		}

		try {
			$actuales = self::workshops_of( $registration_id );
			$iguales  = $pedidos;
			sort( $iguales );
			$antes = $actuales;
			sort( $antes );
			if ( $iguales === $antes ) {
				return array(
					'ok'    => true,
					'error' => '',
				);
			}

			$regla = WorkshopChoice::check( $mapa, $pedidos, self::max_workshops( $event_id ), self::one_day( $event_id ) );
			if ( '' !== $regla ) {
				return array(
					'ok'    => false,
					'error' => $regla,
				);
			}



			foreach ( array_diff( $pedidos, $actuales ) as $nuevo ) {
				if ( ! self::fits( $event_id, (int) $nuevo, $registration_id ) ) {
					return array(
						'ok'    => false,
						'error' => 'sin_plazas',
					);
				}
			}



			update_post_meta( $registration_id, RegistrationMetaKeys::REG_WORKSHOP, WorkshopChoice::store( $pedidos ) );

			return array(
				'ok'    => true,
				'error' => '',
			);
		} finally {
			self::unlock( $event_id );
		}
	}







	public static function workshops_of( int $registration_id ): array {
		return WorkshopChoice::ids( get_post_meta( $registration_id, RegistrationMetaKeys::REG_WORKSHOP, true ) );
	}







	public static function max_workshops( int $event_id ): int {
		return WorkshopChoice::max( get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_MAX, true ) );
	}







	public static function one_day( int $event_id ): bool {
		return (bool) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_ONE_DAY, true );
	}












	public static function fits( int $event_id, int $activity_id, int $registration_id = 0 ): bool {
		$aforo = (int) get_post_meta( $activity_id, ProgrammeMetaKeys::ACTIVITY_SEATS, true );
		if ( $aforo <= 0 ) {
			return true;
		}
		return self::taken( $event_id, $activity_id, $registration_id ) < $aforo;
	}









	public static function taken( int $event_id, int $activity_id, int $except = 0 ): int {
		$n = 0;
		foreach ( self::all( $event_id ) as $inscripcion ) {
			if ( (int) $inscripcion->ID === $except ) {
				continue;
			}
			if ( in_array( $activity_id, self::workshops_of( (int) $inscripcion->ID ), true ) ) {
				++$n;
			}
		}
		return $n;
	}


















	public static function choices( int $event_id, int $registration_id = 0, bool $with_full = false ): array {
		$mios = $registration_id > 0 ? self::workshops_of( $registration_id ) : array();


		$ocupados = array();
		foreach ( self::all( $event_id ) as $inscripcion ) {
			foreach ( self::workshops_of( (int) $inscripcion->ID ) as $taller ) {
				$ocupados[ $taller ] = ( $ocupados[ $taller ] ?? 0 ) + 1;
			}
		}

		$rotulos = self::workshop_labels( $event_id );
		$out     = array();
		foreach ( self::workshop_map( $event_id ) as $id => $taller ) {
			$aforo   = (int) $taller['seats'];
			$ocupado = $ocupados[ $id ] ?? 0;
			$suyo    = in_array( $id, $mios, true );
			$lleno   = ! $suyo && $aforo > 0 && $ocupado >= $aforo;

			if ( $lleno && ! $with_full ) {
				continue;
			}

			$out[] = array(
				'id'    => $id,
				'title' => (string) $taller['title'],
				'label' => (string) ( $rotulos[ $id ] ?? $taller['title'] ),
				'when'  => self::when( $taller ),
				'date'  => (string) $taller['date'],
				'start' => (string) $taller['start'],
				'end'   => (string) $taller['end'],
				'venue' => (string) $taller['venue'],
				'seats' => $aforo,
				'taken' => $ocupado,
				'mine'  => $suyo,
				'full'  => $lleno,
			);
		}
		return $out;
	}







	public static function workshop_map( int $event_id ): array {
		$out = array();
		foreach ( Programme::workshops( $event_id ) as $taller ) {
			$id         = (int) $taller->ID;
			$out[ $id ] = array(
				'title' => (string) $taller->post_title,
				'date'  => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_DATE, true ),
				'start' => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_START, true ),
				'end'   => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_END, true ),
				'venue' => (string) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_VENUE, true ),
				'seats' => (int) get_post_meta( $id, ProgrammeMetaKeys::ACTIVITY_SEATS, true ),
			);
		}
		return $out;
	}











	public static function workshop_labels( int $event_id ): array {
		$mapa   = self::workshop_map( $event_id );
		$veces  = array();
		$claves = array();
		foreach ( $mapa as $id => $taller ) {
			$claves[ $id ]           = WorkshopChoice::key( $taller['title'] );
			$veces[ $claves[ $id ] ] = ( $veces[ $claves[ $id ] ] ?? 0 ) + 1;
		}
		$out = array();
		foreach ( $mapa as $id => $taller ) {
			$cuando     = self::when( $taller );
			$out[ $id ] = $veces[ $claves[ $id ] ] > 1 && '' !== $cuando
				? $taller['title'] . ' (' . $cuando . ')'
				: $taller['title'];
		}
		return $out;
	}







	public static function when( array $taller ): string {
		$partes = array();
		$fecha  = \DateTimeImmutable::createFromFormat( '!Y-m-d', (string) ( $taller['date'] ?? '' ), wp_timezone() );
		if ( false !== $fecha ) {
			$partes[] = wp_date( 'j/n/Y', $fecha->getTimestamp() );
		}
		$desde = (string) ( $taller['start'] ?? '' );
		$hasta = (string) ( $taller['end'] ?? '' );
		if ( '' !== $desde ) {
			$partes[] = '' !== $hasta ? $desde . '–' . $hasta : $desde;
		}
		return implode( ', ', $partes );
	}






















	public static function lock( int $event_id ): bool {
		global $wpdb;
		$nombre  = self::LOCK_PREFIX . $event_id;
		$valor   = time() . ':' . bin2hex( random_bytes( 8 ) );
		$esperar = 0;

		do {

			$hecho = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $wpdb->options (option_name, option_value, autoload) VALUES (%s, %s, 'off')", $nombre, $valor ) );
			if ( 1 === (int) $hecho ) {
				self::$locks[ $event_id ] = $valor;
				return true;
			}




			$puesto = (string) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM $wpdb->options WHERE option_name = %s", $nombre ) );
			if ( '' !== $puesto && ( time() - (int) $puesto ) > self::LOCK_TTL ) {

				$wpdb->query( $wpdb->prepare( "DELETE FROM $wpdb->options WHERE option_name = %s AND option_value = %s", $nombre, $puesto ) );
				continue;
			}

			usleep( 50000 );
			$esperar += 50000;
		} while ( $esperar < self::LOCK_WAIT );

		return false;
	}







	public static function unlock( int $event_id ): void {
		global $wpdb;
		if ( ! isset( self::$locks[ $event_id ] ) ) {
			return;
		}

		$wpdb->query( $wpdb->prepare( "DELETE FROM $wpdb->options WHERE option_name = %s AND option_value = %s", self::LOCK_PREFIX . $event_id, self::$locks[ $event_id ] ) );
		unset( self::$locks[ $event_id ] );
	}














	public static function from_profile( int $user_id = 0 ): array {
		$user = get_userdata( $user_id > 0 ? $user_id : get_current_user_id() );
		if ( ! $user instanceof \WP_User ) {
			return array();
		}

		$out = array(
			'name'    => trim( $user->first_name ),
			'surname' => trim( $user->last_name ),
			'email'   => is_email( $user->user_email ) ? strtolower( $user->user_email ) : '',
			'centre'  => trim( (string) get_user_meta( $user->ID, RegistrationMetaKeys::USER_CENTRE_CODE, true ) ),
		);
		if ( ! isset( self::centres()[ $out['centre'] ] ) ) {
			$out['centre'] = '';
		}
		return array_filter( $out, 'strlen' );
	}









	public static function validate( int $event_id, array $raw, array $answers ): array {
		$nucleo     = RegistrationInput::core( $raw, self::centres( $event_id ) );
		$preguntas  = self::questions( $event_id );
		$contestado = SignupQuestions::answers( $preguntas, $answers );

		return array(
			'ok'      => $nucleo['ok'] && $contestado['ok'],
			'errors'  => array_merge( $nucleo['errors'], $contestado['errors'] ),
			'core'    => $nucleo['data'],
			'answers' => $contestado['data'],
		);
	}















	public static function centres( int $event_id = 0 ): array {







		$centros = apply_filters( 'evt_centres', array() );
		if ( ! is_array( $centros ) ) {
			return array();
		}

		$out = array();
		foreach ( $centros as $codigo => $denominacion ) {
			$codigo       = trim( (string) $codigo );
			$denominacion = trim( (string) $denominacion );
			if ( 1 === preg_match( '/^\d{8}$/', $codigo ) && '' !== $denominacion ) {
				$out[ $codigo ] = $denominacion;
			}
		}

		return $event_id > 0 ? CentreTypes::admitted( $event_id, $out ) : $out;
	}
}
}








namespace Evt\PublicFront;

use Evt\Meta\RegistrationMetaKeys;
use Evt\Meta\RegistrationMetaRegistration;









if ( ! class_exists( 'Evt\PublicFront\CentreTypes', false ) ) {
final class CentreTypes {







	public static function of_event( int $event_id ): array {
		$tipos = RegistrationMetaRegistration::sanitize_centre_types( get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, true ) );
		return '' === $tipos ? array() : explode( ',', $tipos );
	}






	public static function options(): array {
		$tipos = array_values( array_unique( array_intersect_key( self::map(), Registrations::centres() ) ) );
		sort( $tipos );
		return $tipos;
	}








	public static function admitted( int $event_id, array $centres ): array {
		$tipos = self::of_event( $event_id );
		if ( array() === $tipos ) {
			return $centres;
		}

		$de_tipo = self::map();
		foreach ( array_keys( $centres ) as $codigo ) {
			if ( ! in_array( $de_tipo[ $codigo ] ?? '', $tipos, true ) ) {
				unset( $centres[ $codigo ] );
			}
		}
		return $centres;
	}







	public static function text( int $event_id ): string {
		$tipos = self::of_event( $event_id );
		if ( array() === $tipos ) {
			return '';
		}
		$ultimo = array_pop( $tipos );
		return 'Este evento es solo para centros de tipo ' . ( array() === $tipos ? $ultimo : implode( ', ', $tipos ) . ' y ' . $ultimo ) . '.';
	}











	public static function refusal( int $event_id, string $code ): string {
		$todos = Registrations::centres();
		if ( ! isset( $todos[ $code ] ) || isset( self::admitted( $event_id, $todos )[ $code ] ) ) {
			return '';
		}
		return self::text( $event_id ) . ' El centro ' . $todos[ $code ] . ' no lo es, así que no puede inscribirse.';
	}






	private static function map(): array {





		$tipos = apply_filters( 'evt_centre_types', array() );
		$out   = array();
		foreach ( is_array( $tipos ) ? $tipos : array() as $codigo => $tipo ) {

			$tipo = is_scalar( $tipo ) ? trim( str_replace( ',', ' ', sanitize_text_field( (string) $tipo ) ) ) : '';
			if ( '' !== $tipo ) {
				$out[ trim( (string) $codigo ) ] = $tipo;
			}
		}
		return $out;
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PostType\RegistrationPostType;


























if ( ! class_exists( 'Evt\PublicFront\RegistrationFiles', false ) ) {
final class RegistrationFiles {




	public const FIELD = 'evt_qf';




	public const ARG_REG = 'evt_reg';




	public const ARG_FILE = 'evt_file';




	public const DIR = 'evt-private';








	public const MAX_BYTES = 10 * MB_IN_BYTES;









	private const MODE_CLOSED = 0200;




	private const MODE_OPEN = 0400;









	private const STORED_SHAPE = '#^[a-f0-9]{2}/[a-f0-9]{2}/[a-f0-9]{32}\.[a-z0-9]{1,8}$#';






	public static function register(): void {



		add_action( 'init', array( self::class, 'handle' ), 20 );



		add_action( 'before_delete_post', array( self::class, 'on_delete' ), 10, 2 );
	}













	public static function mimes(): array {
		$mimes = array(
			'pdf'          => 'application/pdf',
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'odt'          => 'application/vnd.oasis.opendocument.text',
		);










		$mimes = apply_filters( 'evt_private_file_mimes', $mimes );
		return is_array( $mimes ) ? $mimes : array();
	}






	public static function max_bytes(): int {
		$servidor = (int) wp_max_upload_size();
		return $servidor > 0 ? min( self::MAX_BYTES, $servidor ) : self::MAX_BYTES;
	}










	public static function root(): string {
		$uploads = wp_upload_dir();
		$base    = isset( $uploads['basedir'] ) && ! $uploads['error'] ? (string) $uploads['basedir'] : '';
		$raiz    = '' === $base ? '' : $base . '/' . self::DIR;






		return rtrim( (string) apply_filters( 'evt_private_files_dir', $raiz ), '/' );
	}














	public static function submitted( array $preguntas ): array {
		$errores = array();
		$traidos = array();

		foreach ( $preguntas as $pregunta ) {
			if ( 'file' !== $pregunta['type'] ) {
				continue;
			}
			$id      = (string) $pregunta['id'];
			$fichero = self::from_request( $id );

			if ( null === $fichero ) {
				if ( ! empty( $pregunta['required'] ) ) {
					$errores[] = 'file_missing';
				}
				continue;
			}

			$porque = self::refuse( $fichero );
			if ( '' !== $porque ) {
				$errores[] = $porque;
				continue;
			}
			$traidos[ $id ] = $fichero;
		}

		return array(
			'ok'     => array() === $errores,
			'errors' => $errores,
			'files'  => $traidos,
		);
	}







	private static function from_request( string $question_id ): ?array {


		$campo = isset( $_FILES[ self::FIELD ] ) && is_array( $_FILES[ self::FIELD ] ) ? $_FILES[ self::FIELD ] : array();
		if ( ! isset( $campo['name'][ $question_id ] ) || ! is_scalar( $campo['name'][ $question_id ] ) ) {
			return null;
		}

		$nombre = sanitize_text_field( (string) $campo['name'][ $question_id ] );
		$tmp    = isset( $campo['tmp_name'][ $question_id ] ) ? (string) $campo['tmp_name'][ $question_id ] : '';
		$error  = isset( $campo['error'][ $question_id ] ) ? (int) $campo['error'][ $question_id ] : UPLOAD_ERR_NO_FILE;
		$tamano = isset( $campo['size'][ $question_id ] ) ? (int) $campo['size'][ $question_id ] : 0;


		if ( '' === $nombre && UPLOAD_ERR_NO_FILE === $error ) {
			return null;
		}










		return array(
			'name'     => basename( $nombre ),
			'tmp_name' => $tmp,
			'size'     => $tamano,
			'error'    => $error,
		);
	}












	public static function refuse( array $fichero ): string {
		if ( UPLOAD_ERR_INI_SIZE === $fichero['error'] || UPLOAD_ERR_FORM_SIZE === $fichero['error'] ) {
			return 'file_too_big';
		}
		if ( UPLOAD_ERR_OK !== $fichero['error'] || '' === $fichero['tmp_name'] ) {
			return 'file_broken';
		}
		if ( $fichero['size'] <= 0 || $fichero['size'] > self::max_bytes() ) {
			return 'file_too_big';
		}

		$mimes    = self::mimes();
		$revisado = wp_check_filetype_and_ext( $fichero['tmp_name'], $fichero['name'], $mimes );
		$tipo     = isset( $revisado['type'] ) && is_string( $revisado['type'] ) ? $revisado['type'] : '';
		$ext      = isset( $revisado['ext'] ) && is_string( $revisado['ext'] ) ? $revisado['ext'] : '';

		if ( '' === $tipo || '' === $ext || ! in_array( $tipo, array_values( $mimes ), true ) ) {
			return 'file_type';
		}
		return '';
	}















	public static function store_all( int $registration_id, array $files ): bool {
		if ( $registration_id <= 0 ) {
			return false;
		}
		if ( array() === $files ) {
			return true;
		}

		$descriptores = array();
		foreach ( $files as $question_id => $fichero ) {
			$descriptor = self::store( $fichero );
			if ( null === $descriptor ) {
				foreach ( $descriptores as $hecho ) {
					self::erase( $hecho );
				}
				return false;
			}
			$descriptores[ (string) $question_id ] = $descriptor;
		}

		update_post_meta(
			$registration_id,
			RegistrationMetaKeys::REG_FILES,
			wp_slash( (string) wp_json_encode( $descriptores ) )
		);
		return true;
	}












	private static function store( array $fichero ): ?array {
		if ( '' !== self::refuse( $fichero ) ) {
			return null;
		}

		$raiz = self::root();
		$fs   = self::filesystem();
		if ( '' === $raiz || null === $fs ) {
			return null;
		}

		$revisado = wp_check_filetype_and_ext( $fichero['tmp_name'], $fichero['name'], self::mimes() );
		$ext      = strtolower( (string) $revisado['ext'] );
		$mime     = (string) $revisado['type'];

		$bytes = $fs->get_contents( $fichero['tmp_name'] );
		if ( ! is_string( $bytes ) || '' === $bytes ) {
			return null;
		}

		$opaco  = bin2hex( random_bytes( 16 ) );
		$stored = substr( $opaco, 0, 2 ) . '/' . substr( $opaco, 2, 2 ) . '/' . $opaco . '.' . $ext;
		$camino = $raiz . '/' . $stored;

		if ( ! self::prepare_dir( dirname( $camino ) ) ) {
			return null;
		}
		if ( ! $fs->put_contents( $camino, $bytes, self::MODE_CLOSED ) ) {
			return null;
		}


		$fs->chmod( $camino, self::MODE_CLOSED );

		return array(
			'id'     => bin2hex( random_bytes( 16 ) ),
			'name'   => sanitize_file_name( $fichero['name'] ),
			'mime'   => $mime,
			'size'   => strlen( $bytes ),
			'sha256' => hash( 'sha256', $bytes ),
			'stored' => $stored,
		);
	}











	private static function prepare_dir( string $dir ): bool {
		$raiz = self::root();
		$fs   = self::filesystem();
		if ( '' === $raiz || null === $fs ) {
			return false;
		}

		if ( ! $fs->is_dir( $raiz ) && ! wp_mkdir_p( $raiz ) ) {
			return false;
		}
		if ( ! $fs->exists( $raiz . '/.htaccess' ) ) {
			$fs->put_contents(
				$raiz . '/.htaccess',
				"# Los documentos de las inscripciones no se sirven directamente (ADR-0036).\n"
					. "<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n"
					. "<IfModule !mod_authz_core.c>\n\tDeny from all\n</IfModule>\n",
				FS_CHMOD_FILE
			);
		}
		if ( ! $fs->exists( $raiz . '/index.php' ) ) {
			$fs->put_contents( $raiz . '/index.php', "<?php\n// Silence is golden.\n", FS_CHMOD_FILE );
		}

		return $fs->is_dir( $dir ) || wp_mkdir_p( $dir );
	}









	public static function descriptors( int $registration_id ): array {
		if ( $registration_id <= 0 ) {
			return array();
		}
		$crudo = get_post_meta( $registration_id, RegistrationMetaKeys::REG_FILES, true );
		$datos = is_string( $crudo ) && '' !== $crudo ? json_decode( $crudo, true ) : $crudo;
		if ( ! is_array( $datos ) ) {
			return array();
		}

		$out = array();
		foreach ( $datos as $question_id => $descriptor ) {
			if ( is_array( $descriptor ) && isset( $descriptor['id'], $descriptor['stored'] ) ) {
				$out[ (string) $question_id ] = $descriptor;
			}
		}
		return $out;
	}








	public static function find( int $registration_id, string $file_id ): ?array {
		if ( ! (bool) preg_match( '/^[a-f0-9]{32}$/', $file_id ) ) {
			return null;
		}
		foreach ( self::descriptors( $registration_id ) as $descriptor ) {
			if ( hash_equals( (string) $descriptor['id'], $file_id ) ) {
				return $descriptor;
			}
		}
		return null;
	}










	public static function read( array $descriptor ): ?string {
		$camino = self::path( $descriptor );
		$fs     = self::filesystem();
		if ( '' === $camino || null === $fs || ! $fs->exists( $camino ) ) {
			return null;
		}





		$bytes = false;
		for ( $intento = 0; $intento < 3; $intento++ ) {
			try {
				$fs->chmod( $camino, self::MODE_OPEN );
				$bytes = $fs->get_contents( $camino );
			} finally {
				$fs->chmod( $camino, self::MODE_CLOSED );
			}
			if ( is_string( $bytes ) ) {
				break;
			}
		}
		return is_string( $bytes ) ? $bytes : null;
	}











	public static function path( array $descriptor ): string {
		$stored = isset( $descriptor['stored'] ) ? (string) $descriptor['stored'] : '';
		$raiz   = self::root();
		if ( '' === $raiz || ! (bool) preg_match( self::STORED_SHAPE, $stored ) ) {
			return '';
		}
		$camino = $raiz . '/' . $stored;
		return 0 === strpos( $camino, $raiz . '/' ) ? $camino : '';
	}










	public static function on_delete( int $post_id, $post = null ): void {
		$tipo = $post instanceof \WP_Post ? (string) $post->post_type : (string) get_post_type( $post_id );
		if ( RegistrationPostType::POST_TYPE !== $tipo ) {
			return;
		}
		self::delete_all( $post_id );
	}







	public static function delete_all( int $registration_id ): void {
		foreach ( self::descriptors( $registration_id ) as $descriptor ) {
			self::erase( $descriptor );
		}
		delete_post_meta( $registration_id, RegistrationMetaKeys::REG_FILES );
	}







	private static function erase( array $descriptor ): void {
		$camino = self::path( $descriptor );
		$fs     = self::filesystem();
		if ( '' !== $camino && null !== $fs && $fs->exists( $camino ) ) {
			$fs->delete( $camino );
		}
	}














	public static function url( int $registration_id, string $file_id, string $token = '' ): string {
		$args = array(
			self::ARG_REG  => $registration_id,
			self::ARG_FILE => $file_id,
		);
		if ( '' !== $token ) {
			$args[ SignupForm::ARG_TOKEN ] = rawurlencode( $token );
		}
		return add_query_arg( $args, home_url( '/' ) );
	}












	public static function handle(): void {

		$file_id = isset( $_GET[ self::ARG_FILE ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::ARG_FILE ] ) ) : '';
		if ( '' === $file_id ) {
			return;
		}
		$registration_id = isset( $_GET[ self::ARG_REG ] ) ? absint( wp_unslash( $_GET[ self::ARG_REG ] ) ) : 0;
		$token           = isset( $_GET[ SignupForm::ARG_TOKEN ] ) ? sanitize_text_field( wp_unslash( $_GET[ SignupForm::ARG_TOKEN ] ) ) : '';


		if ( $registration_id <= 0
			|| RegistrationPostType::POST_TYPE !== (string) get_post_type( $registration_id ) ) {
			self::deny();
			return;
		}

		$event_id = (int) get_post_field( 'post_parent', $registration_id );
		if ( ! self::may_read( $registration_id, $event_id, $token ) ) {
			self::deny();
			return;
		}

		$descriptor = self::find( $registration_id, $file_id );
		$bytes      = null === $descriptor ? null : self::read( $descriptor );
		if ( null === $descriptor || null === $bytes ) {
			self::deny( 404, 'Ese documento ya no está.' );
			return;
		}

		self::send( $descriptor, $bytes );
	}

















	public static function may_read( int $registration_id, int $event_id, string $token ): bool {
		if ( $registration_id <= 0 || $event_id <= 0 ) {
			return false;
		}
		if ( '' !== $token && Registrations::by_token( $event_id, $token ) === $registration_id ) {
			return true;
		}
		return EventAccess::can_open( get_current_user_id(), $event_id );
	}












	private static function send( array $descriptor, string $bytes ): void {
		foreach ( self::headers( $descriptor, strlen( $bytes ) ) as $linea ) {
			Shell::send_header( $linea );
		}

		echo $bytes;
		Shell::leave();
	}












	public static function headers( array $descriptor, int $bytes ): array {
		$nombre = sanitize_file_name( (string) ( $descriptor['name'] ?? '' ) );
		if ( '' === $nombre ) {
			$nombre = 'documento';
		}

		return array(
			'Content-Type: ' . sanitize_mime_type( (string) ( $descriptor['mime'] ?? '' ) ),
			'Content-Disposition: attachment; filename="' . $nombre . '"',
			'Content-Length: ' . $bytes,
			'X-Content-Type-Options: nosniff',
			'Cache-Control: private, no-store',
		);
	}








	private static function deny( int $codigo = 403, string $texto = 'No puede descargar este documento.' ): void {
		status_header( $codigo );
		Shell::send_header( 'Content-Type: text/plain; charset=utf-8' );
		Shell::send_header( 'X-Content-Type-Options: nosniff' );
		Shell::send_header( 'Cache-Control: private, no-store' );
		echo esc_html( $texto );
		Shell::leave();
	}









	public static function why( array $errors ): string {
		$textos = array(
			'file_missing' => 'Falta un documento obligatorio.',
			'file_too_big' => 'El documento es demasiado grande: el máximo son ' . size_format( self::max_bytes() ) . '.',
			'file_type'    => 'Ese tipo de documento no se admite. Se aceptan PDF, JPG, PNG, DOCX y ODT.',
			'file_broken'  => 'El documento no ha llegado completo. Vuelva a adjuntarlo.',
		);

		foreach ( $errors as $error ) {
			if ( isset( $textos[ $error ] ) ) {
				return $textos[ $error ];
			}
		}
		return '';
	}






	private static function filesystem(): ?\WP_Filesystem_Base {
		global $wp_filesystem;
		if ( ! $wp_filesystem instanceof \WP_Filesystem_Base ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			WP_Filesystem();
		}
		return $wp_filesystem instanceof \WP_Filesystem_Base ? $wp_filesystem : null;
	}
}
}








namespace Evt\PublicFront;














if ( ! class_exists( 'Evt\PublicFront\Captcha', false ) ) {
final class Captcha {




	public const FIELD = 'altcha';




	public const REST_NAMESPACE = 'evt/v1';
	public const REST_ROUTE     = '/altcha';













	public const VERSION = '3.8.0';
	public const VENDOR  = array(
		'evt-altcha'    => array(
			'url' => 'https://cdn.jsdelivr.net/npm/altcha@3.8.0/dist/main/altcha.min.js',
			'sri' => 'sha384-+GO53IMWKlX9LF5/mRR/1Q2/FvuXoqiE4i4ELKmvfZSWyFsGRcDjn2Nt9c8bKquf',
		),
		'evt-altcha-es' => array(
			'url' => 'https://cdn.jsdelivr.net/npm/altcha@3.8.0/dist/i18n/es-es.js',
			'sri' => 'sha384-FPU1jg1nTZxuaSQvMs6QRGjdOXxG4rL7tnZ/tY0RdoKPRN0z/CZX7QjHEWzGW1pS',
		),
	);







	public const MAX_NUMBER = 100000;







	public const TTL = 1200;






	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
		add_filter( 'script_loader_tag', array( self::class, 'module_tag' ), 10, 3 );
	}






	public static function enabled(): bool {





		return (bool) apply_filters( 'evt_altcha_enabled', true );
	}










	public static function register_route(): void {
		register_rest_route(
			self::REST_NAMESPACE,
			self::REST_ROUTE,
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'rest_challenge' ),

				'permission_callback' => '__return_true',
			)
		);
	}






	public static function rest_challenge(): \WP_REST_Response {
		$respuesta = new \WP_REST_Response( self::challenge() );
		$respuesta->header( 'Cache-Control', 'no-store, max-age=0' );
		return $respuesta;
	}






	public static function challenge(): array {
		$salt      = bin2hex( random_bytes( 12 ) ) . '?expires=' . ( time() + self::TTL );
		$challenge = hash( 'sha256', $salt . random_int( 0, self::MAX_NUMBER ) );

		return array(
			'algorithm' => 'SHA-256',
			'challenge' => $challenge,
			'maxnumber' => self::MAX_NUMBER,
			'salt'      => $salt,
			'signature' => self::sign( $challenge ),
		);
	}











	public static function verify( string $payload ): bool {
		$datos = json_decode( (string) base64_decode( $payload, true ), true );
		if ( ! is_array( $datos ) ) {
			return false;
		}
		foreach ( array( 'algorithm', 'challenge', 'number', 'salt', 'signature' ) as $clave ) {
			if ( ! isset( $datos[ $clave ] ) || ! is_scalar( $datos[ $clave ] ) ) {
				return false;
			}
		}

		$salt      = (string) $datos['salt'];
		$challenge = (string) $datos['challenge'];
		$numero    = (string) $datos['number'];
		if ( 'SHA-256' !== $datos['algorithm'] || ! ctype_digit( $numero ) || self::expires( $salt ) < time() ) {
			return false;
		}
		if ( ! hash_equals( self::sign( $challenge ), (string) $datos['signature'] )
			|| ! hash_equals( hash( 'sha256', $salt . $numero ), $challenge ) ) {
			return false;
		}

		$usado = 'evt_altcha_' . substr( $challenge, 0, 40 );
		if ( false !== get_transient( $usado ) ) {
			return false;
		}
		set_transient( $usado, 1, self::TTL );
		return true;
	}






	public static function widget(): string {
		foreach ( self::VENDOR as $handle => $vendor ) {
			wp_enqueue_script( $handle, $vendor['url'], array(), self::VERSION, true );
		}
		return sprintf(
			'<p class="evt-campo evt-ins__robot mb-3"><altcha-widget name="%1$s" challenge="%2$s" language="es-es"></altcha-widget></p>'
				. '<noscript><p class="evt-aviso evt-aviso--aviso alert alert-warning">Para inscribirse sin iniciar sesión hace falta tener JavaScript activado.</p></noscript>',
			esc_attr( self::FIELD ),
			esc_url( rest_url( self::REST_NAMESPACE . self::REST_ROUTE ) )
		);
	}












	public static function module_tag( $tag, $handle, $src ): string {
		if ( ! isset( self::VENDOR[ $handle ] ) ) {
			return (string) $tag;
		}
		$atributos = ' type="module"';
		if ( 0 === strpos( (string) $src, 'https://cdn.jsdelivr.net/' ) ) {
			$atributos .= ' integrity="' . esc_attr( self::VENDOR[ $handle ]['sri'] ) . '" crossorigin="anonymous"';
		}
		return (string) preg_replace( '/^<script(?: type=[\'"]text\/javascript[\'"])?/', '<script' . $atributos, (string) $tag, 1 );
	}







	private static function expires( string $salt ): int {
		$pos = strpos( $salt, '?' );
		if ( false === $pos ) {
			return 0;
		}
		parse_str( substr( $salt, $pos + 1 ), $consulta );
		return isset( $consulta['expires'] ) && is_string( $consulta['expires'] ) && ctype_digit( $consulta['expires'] )
			? (int) $consulta['expires']
			: 0;
	}










	private static function sign( string $challenge ): string {
		return hash_hmac( 'sha256', $challenge, hash_hmac( 'sha256', 'evt_altcha', wp_salt( 'nonce' ) ) );
	}
}
}








namespace Evt\PublicFront;

use Evt\Domain\WorkshopChoice;
use Evt\Meta\RegistrationMetaKeys;









if ( ! class_exists( 'Evt\PublicFront\WorkshopRule', false ) ) {
final class WorkshopRule {










	public static function required( int $event_id ): bool {
		return ! get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_OPTIONAL, true );
	}


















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
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Domain\RegistrationInput;
use Evt\Domain\WorkshopChoice;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\Block\SignupBlock;


















if ( ! class_exists( 'Evt\PublicFront\SignupForm', false ) ) {
final class SignupForm {




	public const FIELD_OP = 'evt_signup_op';

	public const OP_SIGNUP   = 'inscribir';
	public const OP_WORKSHOP = 'taller';
	public const OP_RESEND   = 'recuperar';

	public const FIELD_EVENT   = 'evt_signup_event';
	public const FIELD_TOKEN   = 'evt_token';
	public const FIELD_ANSWERS = 'evt_q';

	public const NONCE_ACTION = 'evt_signup';
	public const NONCE_FIELD  = '_evt_signup_nonce';




	public const ARG_TOKEN = 'inscripcion';








	public const ARG_SEAT = 'taller_no';




	public const ARG_MAIL = 'sin_correo';




	public const FIELD_WORKSHOP = 'evt_workshop';






	private static $notice = null;






	public static function register(): void {
		add_action( 'init', array( self::class, 'maybe_handle_submit' ), 20 );

		add_action( 'template_redirect', array( self::class, 'require_login' ), EventView::PRIORITY - 1 );
	}











	public static function require_login(): void {
		if ( is_user_logged_in() || ! is_singular( EventPostType::POST_TYPE ) ) {
			return;
		}
		$seccion = get_queried_object_id();
		if ( SignupBlock::NAME !== get_post_meta( $seccion, EventMetaKeys::SECTION_TYPE, true ) ) {
			return;
		}
		$evento = EventAccess::root_id( $seccion );
		if ( '' !== self::closed_because( $evento ) || '' === self::login_needed( $evento ) ) {
			return;
		}




		if ( isset( $_GET[ self::ARG_TOKEN ] ) && Registrations::is_token( sanitize_key( wp_unslash( (string) $_GET[ self::ARG_TOKEN ] ) ) ) ) {
			return;
		}
		Shell::leave( wp_login_url( (string) get_permalink( $seccion ) ) );
	}






	public static function notice(): ?array {
		return self::$notice;
	}






	public static function maybe_handle_submit(): void {

		$op = isset( $_POST[ self::FIELD_OP ] ) ? sanitize_key( wp_unslash( $_POST[ self::FIELD_OP ] ) ) : '';
		if ( ! in_array( $op, array( self::OP_SIGNUP, self::OP_WORKSHOP, self::OP_RESEND ), true ) ) {
			return;
		}


		$nonce = isset( $_POST[ self::NONCE_FIELD ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ) : '';
		if ( '' === $nonce || false === wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => 'El formulario estuvo abierto demasiado tiempo y el envío caducó. Vuelva a enviarlo.',
			);
			return;
		}


		$raw      = (array) wp_unslash( $_POST );
		$event_id = isset( $raw[ self::FIELD_EVENT ] ) ? (int) $raw[ self::FIELD_EVENT ] : 0;

		if ( self::OP_SIGNUP === $op ) {
			self::signup( $event_id, $raw );
			return;
		}
		if ( self::OP_RESEND === $op ) {
			self::resend( $event_id, $raw );
			return;
		}
		self::workshop( $event_id, $raw );
	}








	private static function signup( int $event_id, array $raw ): void {
		$porque = self::closed_because( $event_id );
		if ( '' === $porque ) {
			$porque = self::login_needed( $event_id );
		}
		if ( '' === $porque && ! is_user_logged_in() && Captcha::enabled() && ! Captcha::verify( (string) ( $raw[ Captcha::FIELD ] ?? '' ) ) ) {
			$porque = 'Marque la casilla «No soy un robot» y espere a que diga «Verificado» antes de enviar.';
		}
		if ( '' !== $porque ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => $porque,
			);
			return;
		}

		$respuestas = isset( $raw[ self::FIELD_ANSWERS ] ) && is_array( $raw[ self::FIELD_ANSWERS ] )
			? $raw[ self::FIELD_ANSWERS ]
			: array();


		$raw = array_merge( $raw, Registrations::from_profile() );




		$rechazo = CentreTypes::refusal( $event_id, is_scalar( $raw['centre'] ?? null ) ? trim( (string) $raw['centre'] ) : '' );
		if ( '' !== $rechazo ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => $rechazo,
			);
			return;
		}

		$v = Registrations::validate( $event_id, $raw, $respuestas );





		$ficheros = RegistrationFiles::submitted( is_user_logged_in() ? Registrations::questions( $event_id ) : array() );

		if ( ! $v['ok'] || ! $ficheros['ok'] ) {
			$porque       = RegistrationFiles::why( $ficheros['errors'] );
			self::$notice = array(
				'level'   => 'error',
				'message' => '' !== $porque && $v['ok'] ? $porque : RegistrationInput::why( $v['errors'] ),
			);
			return;
		}





		$lleva    = self::workshops_open( $event_id ) && self::workshops_in_form( $event_id );
		$talleres = $lleva ? WorkshopChoice::ids( $raw[ self::FIELD_WORKSHOP ] ?? array() ) : array();
		$maximo   = Registrations::max_workshops( $event_id );


		$regla = WorkshopRule::error( $event_id, 0, $talleres, $lleva );
		if ( '' !== $regla ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => WorkshopChoice::why( $regla, $maximo ) . ' No se ha guardado la inscripción: corríjalo y vuelva a enviarla.',
			);
			return;
		}

		$alta = Registrations::add( $event_id, $v['core'], $v['answers'], get_current_user_id() );
		if ( 'repetida' === $alta['error'] ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => 'Ya hay una inscripción en este evento con ese documento de identidad. Si es la suya, '
					. 'pida más abajo que le reenviemos el enlace a su correo para consultarla o cambiar de taller.',
			);
			return;
		}
		$id = (int) $alta['id'];
		if ( $id <= 0 ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => 'ocupado' === $alta['error']
					? 'Hay muchas personas inscribiéndose a la vez. Vuelva a enviar el formulario en unos segundos.'
					: 'No se ha podido guardar la inscripción. Vuelva a intentarlo.',
			);
			return;
		}





		if ( ! RegistrationFiles::store_all( $id, $ficheros['files'] ) ) {
			wp_delete_post( $id, true );
			self::$notice = array(
				'level'   => 'error',
				'message' => 'No se ha podido guardar el documento que adjuntó, así que la inscripción no se ha registrado. Vuelva a intentarlo.',
			);
			return;
		}



		$args = array();
		if ( array() !== $talleres ) {
			$sitio = Registrations::seat( $event_id, $id, $talleres );
			if ( ! $sitio['ok'] ) {
				$args[ self::ARG_SEAT ] = $sitio['error'];
			}
		}



		if ( ! SignupMail::confirmation( $id, SignupMail::SIGNED_UP ) ) {
			$args[ self::ARG_MAIL ] = '1';
		}

		Shell::leave( add_query_arg( $args, self::link( $event_id, (string) get_post_meta( $id, RegistrationMetaKeys::REG_TOKEN, true ) ) ) );
	}












	private static function resend( int $event_id, array $raw ): void {
		$correo = strtolower( trim( sanitize_email( (string) ( $raw['email'] ?? '' ) ) ) );
		if ( ! is_email( $correo ) ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => 'Escriba el correo con el que se inscribió.',
			);
			return;
		}
		if ( EventPostType::is_root( $event_id ) ) {
			SignupMail::resend( Registrations::by_email( $event_id, $correo ) );
		}
		self::$notice = array(
			'level'   => 'success',
			'message' => 'Si hay una inscripción en este evento con ese correo, le acabamos de enviar el enlace. '
				. 'Revise también la carpeta de correo no deseado. Si no llega en unos minutos, avise a la organización.',
		);
	}








	private static function workshop( int $event_id, array $raw ): void {
		$token = isset( $raw[ self::FIELD_TOKEN ] ) ? (string) $raw[ self::FIELD_TOKEN ] : '';
		$id    = '' !== $token ? Registrations::by_token( $event_id, $token ) : Registrations::of_user( $event_id );

		if ( $id <= 0 ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => 'Este enlace ya no sirve. Pida que se lo reenviemos con el correo con el que se inscribió.',
			);
			return;
		}
		if ( ! self::workshops_open( $event_id ) ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => 'El plazo para elegir taller está cerrado.',
			);
			return;
		}

		$pedidos = WorkshopChoice::ids( $raw[ self::FIELD_WORKSHOP ] ?? array() );
		if ( WorkshopChoice::MISSING === WorkshopRule::error( $event_id, $id, $pedidos ) ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => WorkshopChoice::why( WorkshopChoice::MISSING, Registrations::max_workshops( $event_id ) ) . ' No se ha cambiado nada.',
			);
			return;
		}

		$res = Registrations::seat( $event_id, $id, $pedidos );
		if ( ! $res['ok'] ) {
			self::$notice = array(
				'level'   => 'error',
				'message' => self::why_no_seat( $res['error'], Registrations::max_workshops( $event_id ) ),
			);
			return;
		}

		Shell::leave( self::link( $event_id, $token ) );
	}








	public static function why_no_seat( string $error, int $max = 1 ): string {
		$textos = array(
			'sin_plazas' => 'Un taller de los que eligió se ha llenado mientras rellenaba la página. Elija otro de la lista, que está al día.',
			'ocupado'    => 'Hay varias personas eligiendo taller a la vez. Vuelva a intentarlo en unos segundos.',
		);
		$regla  = WorkshopChoice::why( $error, $max );
		if ( '' !== $regla ) {
			return $regla;
		}
		return $textos[ $error ] ?? 'No se ha podido guardar la elección.';
	}








	public static function link( int $event_id, string $token ): string {
		$pagina = self::page( $event_id );
		$url    = $pagina > 0 ? (string) get_permalink( $pagina ) : (string) get_permalink( $event_id );
		return '' === $token ? $url : add_query_arg( self::ARG_TOKEN, rawurlencode( $token ), $url );
	}







	public static function page( int $event_id ): int {
		$hijas = get_posts(
			array(
				'post_type'        => \Evt\PostType\EventPostType::POST_TYPE,
				'post_parent'      => $event_id,
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'meta_key'         => \Evt\Meta\EventMetaKeys::SECTION_TYPE,
				'meta_value'       => 'inscripcion',
				'suppress_filters' => false,
			)
		);
		return is_array( $hijas ) && array() !== $hijas ? (int) $hijas[0] : 0;
	}







	public static function current( int $event_id ): int {

		$token = isset( $_GET[ self::ARG_TOKEN ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::ARG_TOKEN ] ) ) : '';
		if ( '' !== $token ) {
			return Registrations::by_token( $event_id, $token );
		}

		return is_user_logged_in() ? Registrations::of_user( $event_id ) : 0;
	}











	public static function is_open( int $event_id ): bool {
		return '' === self::closed_because( $event_id );
	}







	public static function closed_because( int $event_id ): string {
		$cerrada = 'La inscripción de este evento no está abierta.';
		if ( 'publish' !== get_post_status( $event_id )
			|| EventAccess::is_archived( $event_id )
			|| ! get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_OPEN, true ) ) {
			return $cerrada;
		}

		$hoy   = current_time( 'Y-m-d' );
		$desde = (string) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_START, true );
		$hasta = (string) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_END, true );
		if ( '' !== $desde && $hoy < $desde ) {
			return 'La inscripción de este evento se abre el ' . self::day( $desde ) . '.';
		}
		if ( '' !== $hasta && $hoy > $hasta ) {
			return 'El plazo de inscripción de este evento terminó el ' . self::day( $hasta ) . '.';
		}
		return '';
	}







	public static function is_public( int $event_id ): bool {
		return (bool) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_PUBLIC, true );
	}











	public static function login_needed( int $event_id ): string {
		if ( is_user_logged_in() ) {
			return '';
		}
		if ( ! self::is_public( $event_id ) ) {
			return 'Para inscribirse en este evento hay que iniciar sesión.';
		}
		foreach ( Registrations::questions( $event_id ) as $pregunta ) {
			if ( 'file' === $pregunta['type'] && ! empty( $pregunta['required'] ) ) {
				return 'Esta inscripción pide adjuntar un documento, y para eso hay que iniciar sesión.';
			}
		}
		return '';
	}







	private static function day( string $ymd ): string {
		$fecha = \DateTimeImmutable::createFromFormat( '!Y-m-d', $ymd, wp_timezone() );
		return false === $fecha ? $ymd : wp_date( 'j/n/Y', $fecha->getTimestamp() );
	}







	public static function workshop_where( int $event_id ): string {
		$valor = (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_WHERE, true );
		return isset( RegistrationMetaKeys::workshop_places()[ $valor ] ) ? $valor : RegistrationMetaKeys::WHERE_SIGNUP;
	}







	public static function workshop_view( int $event_id ): string {
		$valor = (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_VIEW, true );
		return isset( RegistrationMetaKeys::workshop_views()[ $valor ] ) ? $valor : RegistrationMetaKeys::VIEW_LIST;
	}










	public static function workshops_in_form( int $event_id ): bool {
		return RegistrationMetaKeys::WHERE_SIGNUP === self::workshop_where( $event_id );
	}











	public static function workshops_open( int $event_id ): bool {


		if ( ! get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_OPEN, true )
			|| 'publish' !== get_post_status( $event_id )
			|| EventAccess::is_archived( $event_id ) ) {
			return false;
		}

		$hoy   = current_time( 'Y-m-d' );
		$desde = (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_START, true );
		$hasta = (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_END, true );

		return ( '' === $desde || $hoy >= $desde ) && ( '' === $hasta || $hoy <= $hasta );
	}
}
}








namespace Evt\PublicFront;

use Evt\Meta\EventMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\Domain\DateRange;



















if ( ! class_exists( 'Evt\PublicFront\SignupMail', false ) ) {
final class SignupMail {




	public const HOOK = 'evt_mail';




	public const SIGNED_UP = 'alta';
	public const BY_ORG    = 'organizacion';
	public const RESENT    = 'recordatorio';







	public const RESEND_WAIT = 600;








	public static function confirmation( int $registration_id, string $why = self::SIGNED_UP ): bool {
		$event_id = (int) get_post_field( 'post_parent', $registration_id );
		if ( $event_id <= 0 ) {
			return false;
		}
		$para = (string) get_post_meta( $registration_id, RegistrationMetaKeys::REG_EMAIL, true );
		if ( ! is_email( $para ) ) {
			return false;
		}
		$correo = self::message( $registration_id, $why );
		return self::send( $para, $correo['subject'], $correo['body'], $registration_id );
	}







	public static function resend( array $registration_ids ): void {
		foreach ( $registration_ids as $id ) {
			$clave = 'evt_resent_' . (int) $id;
			if ( false !== get_transient( $clave ) ) {
				continue;
			}
			set_transient( $clave, 1, self::RESEND_WAIT );
			self::confirmation( (int) $id, self::RESENT );
		}
	}








	public static function message( int $registration_id, string $why = self::SIGNED_UP ): array {
		$event_id = (int) get_post_field( 'post_parent', $registration_id );
		$evento   = self::plain( (string) get_the_title( $event_id ) );
		$meta     = Registrations::meta( $registration_id );
		$nombre   = trim( $meta[ RegistrationMetaKeys::REG_NAME ] );

		$lineas   = array();
		$lineas[] = '' !== $nombre ? 'Hola, ' . $nombre . ':' : 'Hola:';
		$lineas[] = '';
		if ( self::BY_ORG === $why ) {
			$lineas[] = 'La organización de «' . $evento . '» le ha inscrito en el evento.';
		} elseif ( self::RESENT === $why ) {
			$lineas[] = 'Nos ha pedido de nuevo el enlace de su inscripción en «' . $evento . '».';
		} else {
			$lineas[] = 'Su inscripción en «' . $evento . '» está registrada.';
		}
		$lineas[] = '';

		$lineas[] = 'Referencia: ' . (string) get_post_field( 'post_title', $registration_id );
		$fechas   = DateRange::text(
			(string) get_post_meta( $event_id, EventMetaKeys::DAYS, true ),
			(string) get_post_meta( $event_id, EventMetaKeys::START_DATE, true ),
			(string) get_post_meta( $event_id, EventMetaKeys::END_DATE, true )
		);
		if ( '' !== $fechas ) {
			$lineas[] = 'Fechas: ' . $fechas;
		}
		$rotulos  = Registrations::workshop_labels( $event_id );
		$talleres = array();
		foreach ( Registrations::workshops_of( $registration_id ) as $taller ) {
			if ( isset( $rotulos[ $taller ] ) ) {
				$talleres[] = self::plain( $rotulos[ $taller ] );
			}
		}
		if ( array() !== $talleres ) {
			$lineas[] = ( count( $talleres ) > 1 ? 'Talleres: ' : 'Taller: ' ) . implode( '; ', $talleres );
		}

		$lineas[] = '';
		$lineas[] = 'Para consultar su inscripción, y elegir o cambiar taller mientras el plazo esté abierto, entre en:';
		$lineas[] = SignupForm::link( $event_id, (string) get_post_meta( $registration_id, RegistrationMetaKeys::REG_TOKEN, true ) );
		$lineas[] = '';
		$lineas[] = 'El enlace es personal: quien lo tenga puede ver y cambiar su inscripción. No reenvíe este correo.';
		$lineas[] = '';
		$lineas[] = 'Este correo es un aviso automático: no hace falta responderlo.';

		return array(
			'subject' => 'Inscripción en «' . $evento . '»',
			'body'    => implode( "\n", $lineas ),
		);
	}










	private static function send( string $to, string $subject, string $body, int $registration_id ): bool {
		$correo = array(
			'to'      => $to,

			'subject' => trim( (string) preg_replace( '/[\r\n]+/', ' ', $subject ) ),
			'body'    => $body,
			'headers' => array( 'Content-Type: text/plain; charset=UTF-8' ),
		);







		$correo = apply_filters( self::HOOK, $correo, $registration_id );
		if ( ! is_array( $correo ) ) {
			return false;
		}

		try {
			return (bool) wp_mail(
				(string) ( $correo['to'] ?? '' ),
				(string) ( $correo['subject'] ?? '' ),
				(string) ( $correo['body'] ?? '' ),
				(array) ( $correo['headers'] ?? array() )
			);
		} catch ( \Throwable $e ) {

			return false;
		}
	}







	private static function plain( string $texto ): string {
		return html_entity_decode( wp_strip_all_tags( $texto ), ENT_QUOTES, 'UTF-8' );
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PostType\EventPostType;

















if ( ! class_exists( 'Evt\PublicFront\Attendance', false ) ) {
final class Attendance {




	public const BUTTON = 'Confirmar asistencia';




	public const HEADING = 'Control de asistencia: ';




	public const ARG_TOKEN = 'asistencia';




	public const ARG_SHEET = 'hoja';




	public const FIELD_OP     = 'evt_attendance_op';
	public const OP_MARK      = 'marcar';
	public const FIELD_EVENT  = 'evt_attendance_event';
	public const FIELD_TOKEN  = 'evt_attendance_token';
	public const NONCE_ACTION = 'evt_attendance';
	public const NONCE_FIELD  = '_evt_attendance_nonce';




	public const BY_QR     = 'qr';
	public const BY_MANUAL = 'manual';




	public const MAX_POINTS = 10;








	public const VENDOR = array(
		'evt-qrcode' => array(
			'url' => 'https://cdn.jsdelivr.net/npm/qrcode-generator@2.0.4/dist/qrcode.js',
			'sri' => 'sha384-e9EFD6BGC90bkW9aDV5xbbBfzwN7G8YImHao2lfLVKV/hPB0E0go+H3I64h7oHtA',
		),
	);






	public static function register(): void {
		add_action( 'init', array( self::class, 'maybe_handle_submit' ), 20 );


		add_action( 'template_redirect', array( self::class, 'require_login' ), EventView::PRIORITY - 2 );
		add_action( 'template_redirect', array( self::class, 'maybe_print_sheet' ), 15 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_qr' ), 20 );
		add_filter( 'script_loader_tag', array( self::class, 'integrity' ), 10, 3 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}











	public static function body_class( array $classes ): array {
		if ( '' !== self::token_in_request() && is_singular( EventPostType::POST_TYPE ) ) {
			$classes[] = 'evt-ev--asistencia';
		}
		return $classes;
	}









	public static function read_points( $value ): array {
		$lista = is_array( $value ) ? $value : json_decode( is_scalar( $value ) ? (string) $value : '', true );
		$out   = array();
		foreach ( is_array( $lista ) ? $lista : array() as $punto ) {
			if ( ! is_array( $punto ) ) {
				continue;
			}
			$id    = strtolower( (string) ( $punto['id'] ?? '' ) );
			$token = strtolower( (string) ( $punto['token'] ?? '' ) );
			$label = mb_substr( trim( sanitize_text_field( (string) ( $punto['label'] ?? '' ) ) ), 0, 60 );
			if ( ! preg_match( '/^[a-f0-9]{8}$/', $id ) || ! preg_match( '/^[a-f0-9]{32}$/', $token ) || '' === $label ) {
				continue;
			}
			$out[] = array(
				'id'    => $id,
				'label' => $label,
				'token' => $token,
				'open'  => ! empty( $punto['open'] ),
			);
			if ( count( $out ) >= self::MAX_POINTS ) {
				break;
			}
		}
		return $out;
	}







	public static function read_marks( $value ): array {
		$mapa = is_array( $value ) ? $value : json_decode( is_scalar( $value ) ? (string) $value : '', true );
		$out  = array();
		foreach ( is_array( $mapa ) ? $mapa : array() as $id => $marca ) {
			$id = strtolower( (string) $id );
			if ( ! preg_match( '/^[a-f0-9]{8}$/', $id ) || ! is_array( $marca ) ) {
				continue;
			}
			$cuando = (string) ( $marca['at'] ?? '' );
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $cuando ) ) {
				continue;
			}
			$out[ $id ] = array(
				'at' => $cuando,
				'by' => self::BY_MANUAL === ( $marca['by'] ?? '' ) ? self::BY_MANUAL : self::BY_QR,
			);
		}
		return $out;
	}







	public static function points( int $event_id ): array {
		return self::read_points( get_post_meta( $event_id, RegistrationMetaKeys::ATTENDANCE_POINTS, true ) );
	}







	public static function marks( int $registration_id ): array {
		return self::read_marks( get_post_meta( $registration_id, RegistrationMetaKeys::REG_ATTENDANCE, true ) );
	}








	public static function point_by_token( int $event_id, string $token ): ?array {
		$token = strtolower( trim( $token ) );
		if ( ! preg_match( '/^[a-f0-9]{32}$/', $token ) ) {
			return null;
		}
		foreach ( self::points( $event_id ) as $punto ) {
			if ( hash_equals( $punto['token'], $token ) ) {
				return $punto;
			}
		}
		return null;
	}













	public static function url( int $event_id, array $punto ): string {
		$pagina = SignupForm::page( $event_id );
		if ( $pagina <= 0 ) {
			return add_query_arg( self::ARG_TOKEN, (string) $punto['token'], SignupForm::link( $event_id, '' ) );
		}
		return add_query_arg(
			array(
				'p'             => $pagina,
				self::ARG_TOKEN => (string) $punto['token'],
			),
			home_url( '/' )
		);
	}







	public static function poster( string $label ): array {
		return array(
			'heading' => self::HEADING . $label,
			'steps'   => array(
				'1. Escanee el código con la cámara del móvil',
				'2. Inicie sesión con su cuenta',
				'3. Pulse «' . self::BUTTON . '»',
			),
		);
	}






	public static function token_in_request(): string {

		return isset( $_GET[ self::ARG_TOKEN ] ) ? sanitize_key( wp_unslash( $_GET[ self::ARG_TOKEN ] ) ) : '';
	}














	public static function mark( int $registration_id, string $point_id, string $by = self::BY_QR ): string {
		$marcas = self::marks( $registration_id );
		if ( ! isset( $marcas[ $point_id ] ) ) {
			$marcas[ $point_id ] = array(
				'at' => current_time( 'mysql' ),
				'by' => self::BY_MANUAL === $by ? self::BY_MANUAL : self::BY_QR,
			);
			update_post_meta( $registration_id, RegistrationMetaKeys::REG_ATTENDANCE, wp_slash( (string) wp_json_encode( $marcas ) ) );
		}
		return $marcas[ $point_id ]['at'];
	}













	public static function set_manual( int $registration_id, array $checked, array $all, ?array $shown = null ): void {
		$marcas = self::marks( $registration_id );
		$antes  = $marcas;
		foreach ( $all as $id ) {
			$puesto = in_array( $id, $checked, true );



			$se_veia = null === $shown || in_array( $id, $shown, true );
			if ( $puesto && ! isset( $marcas[ $id ] ) ) {
				$marcas[ $id ] = array(
					'at' => current_time( 'mysql' ),
					'by' => self::BY_MANUAL,
				);
			} elseif ( ! $puesto && $se_veia ) {
				unset( $marcas[ $id ] );
			}
		}
		if ( $marcas !== $antes ) {
			update_post_meta( $registration_id, RegistrationMetaKeys::REG_ATTENDANCE, wp_slash( (string) wp_json_encode( $marcas ) ) );
		}
	}













	public static function merge_points( array $antes, array $filas ): array {
		$por_id = array();
		foreach ( $antes as $punto ) {
			$por_id[ $punto['id'] ] = $punto;
		}
		$out = array();
		foreach ( $filas as $fila ) {
			$rotulo = trim( (string) ( $fila['label'] ?? '' ) );
			if ( '' === $rotulo ) {
				continue;
			}
			$id    = (string) ( $fila['id'] ?? '' );
			$viejo = $por_id[ $id ] ?? null;
			$out[] = array(
				'id'    => null !== $viejo ? $viejo['id'] : bin2hex( random_bytes( 4 ) ),
				'label' => $rotulo,
				'token' => null !== $viejo ? $viejo['token'] : bin2hex( random_bytes( 16 ) ),
				'open'  => ! empty( $fila['open'] ),
			);
		}
		return self::read_points( $out );
	}








	public static function require_login(): void {
		if ( is_user_logged_in() || '' === self::token_in_request() || ! is_singular( EventPostType::POST_TYPE ) ) {
			return;
		}
		$aqui = add_query_arg( self::ARG_TOKEN, self::token_in_request(), (string) get_permalink( get_queried_object_id() ) );
		Shell::leave( wp_login_url( $aqui ) );
	}






	public static function maybe_handle_submit(): void {

		if ( self::OP_MARK !== sanitize_key( wp_unslash( (string) ( $_POST[ self::FIELD_OP ] ?? '' ) ) ) ) {
			return;
		}
		$nonce    = sanitize_text_field( wp_unslash( (string) ( $_POST[ self::NONCE_FIELD ] ?? '' ) ) );
		$event_id = absint( wp_unslash( $_POST[ self::FIELD_EVENT ] ?? 0 ) );
		$token    = sanitize_key( wp_unslash( (string) ( $_POST[ self::FIELD_TOKEN ] ?? '' ) ) );

		if ( ! is_user_logged_in() || false === wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		$punto = self::point_by_token( $event_id, $token );
		$mia   = Registrations::of_user( $event_id );
		if ( null !== $punto && true === $punto['open'] && $mia > 0 ) {
			self::mark( $mia, $punto['id'], self::BY_QR );
		}


		Shell::leave( null !== $punto ? self::url( $event_id, $punto ) : SignupForm::link( $event_id, '' ) );
	}







	public static function block( int $event_id ): string {
		return '<div class="evt-asistencia">' . self::block_inner( $event_id ) . '</div>';
	}







	private static function block_inner( int $event_id ): string {
		$punto = self::point_by_token( $event_id, self::token_in_request() );
		if ( null === $punto ) {
			return self::say( 'warning', 'Este código de asistencia no es de este evento, o ya no existe. Avise a la organización.' );
		}
		$html = '<p class="evt-asistencia__evento">' . esc_html( (string) get_the_title( $event_id ) ) . '</p>'
			. '<h2 class="evt-asistencia__titulo">' . esc_html( self::HEADING . $punto['label'] ) . '</h2>';

		if ( ! is_user_logged_in() ) {
			return $html . self::say( 'info', 'Para confirmar su asistencia, inicie sesión con su cuenta.' )
				. sprintf( '<p><a class="%1$s evt-asistencia__boton" href="%2$s">Iniciar sesión</a></p>', esc_attr( Assets::button_class( true ) ), esc_url( wp_login_url( self::url( $event_id, $punto ) ) ) );
		}



		$salir = '<p class="evt-asistencia__ayuda">¿No es usted? <a href="' . esc_url( wp_logout_url( self::url( $event_id, $punto ) ) ) . '">Cierre la sesión</a> y entre con su cuenta.</p>';

		$mia = Registrations::of_user( $event_id );
		if ( $mia <= 0 ) {
			$user = wp_get_current_user();
			return $html . self::say(
				'warning',
				'No encontramos ninguna inscripción en este evento hecha con su cuenta (' . $user->user_email . '). '
					. 'Avise a la organización: le registrarán la asistencia a mano.'
			) . $salir;
		}

		$meta   = Registrations::meta( $mia );
		$nombre = trim( $meta[ RegistrationMetaKeys::REG_NAME ] . ' ' . $meta[ RegistrationMetaKeys::REG_SURNAME ] );

		$marcas = self::marks( $mia );
		if ( isset( $marcas[ $punto['id'] ] ) ) {


			return $html . sprintf(
				'<div class="%1$s evt-asistencia__hecha" role="status"><span class="evt-asistencia__tic" aria-hidden="true">✓</span>'
					. '<strong>Asistencia confirmada</strong><span class="evt-asistencia__hora">%2$s</span>'
					. '<span>%4$s</span><span>%3$s. Ya puede cerrar esta página.</span></div>',
				esc_attr( Assets::alert_class( 'success' ) ),
				esc_html( self::time( $marcas[ $punto['id'] ]['at'] ) ),
				esc_html( $punto['label'] ),
				esc_html( $nombre )
			) . $salir;
		}
		if ( true !== $punto['open'] ) {
			return $html . self::say( 'info', 'Este control de asistencia no está abierto ahora. Vuelva a escanear el código cuando la organización lo indique.' );
		}

		return $html . '<p class="evt-asistencia__nombre">' . esc_html( $nombre ) . '</p>'
			. '<p class="evt-asistencia__ayuda">Pulse el botón para dejar constancia de que está aquí. Se guardará la hora.</p>'
			. '<form method="post" class="evt-asistencia">'
			. wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD, true, false )
			. sprintf(
				'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d"><input type="hidden" name="%5$s" value="%6$s">',
				esc_attr( self::FIELD_OP ),
				esc_attr( self::OP_MARK ),
				esc_attr( self::FIELD_EVENT ),
				$event_id,
				esc_attr( self::FIELD_TOKEN ),
				esc_attr( $punto['token'] )
			)
			. '<p><button type="submit" class="' . esc_attr( Assets::button_class( true ) ) . ' btn-lg evt-asistencia__boton">' . esc_html( self::BUTTON ) . '</button></p>'
			. '</form>'
			. $salir;
	}










	public static function rows( int $event_id, int $workshop_id = 0 ): array {
		$rotulos = Registrations::workshop_labels( $event_id );
		$out     = array();
		foreach ( Registrations::all( $event_id ) as $inscripcion ) {
			$id    = (int) $inscripcion->ID;
			$suyos = Registrations::workshops_of( $id );
			if ( $workshop_id > 0 && ! in_array( $workshop_id, $suyos, true ) ) {
				continue;
			}
			$meta  = Registrations::meta( $id );
			$out[] = array(
				'id'        => $id,
				'name'      => $meta[ RegistrationMetaKeys::REG_NAME ],
				'surname'   => $meta[ RegistrationMetaKeys::REG_SURNAME ],
				'tax_id'    => $meta[ RegistrationMetaKeys::REG_TAX_ID ],
				'centre'    => $meta[ RegistrationMetaKeys::REG_CENTRE ],
				'workshops' => implode( Participants::SEPARATOR, array_values( array_intersect_key( $rotulos, array_flip( $suyos ) ) ) ),
				'marks'     => self::marks( $id ),
			);
		}

		usort(
			$out,
			static function ( array $a, array $b ): int {
				return strcoll( $a['surname'] . ' ' . $a['name'], $b['surname'] . ' ' . $b['name'] );
			}
		);
		return $out;
	}







	public static function csv( int $event_id ): string {
		$puntos    = self::points( $event_id );
		$cabeceras = array_merge( array( 'Apellidos', 'Nombre', 'Documento', 'Centro', 'Taller' ), wp_list_pluck( $puntos, 'label' ) );
		$filas     = array();
		foreach ( self::rows( $event_id ) as $fila ) {
			$linea = array( $fila['surname'], $fila['name'], $fila['tax_id'], $fila['centre'], $fila['workshops'] );
			foreach ( $puntos as $punto ) {
				$marca   = $fila['marks'][ $punto['id'] ] ?? null;
				$linea[] = null === $marca ? '' : $marca['at'] . ( self::BY_MANUAL === $marca['by'] ? ' (a mano)' : '' );
			}
			$filas[] = $linea;
		}
		return Participants::table_csv( $cabeceras, $filas );
	}










	public static function maybe_print_sheet(): void {

		if ( ! isset( $_GET[ self::ARG_SHEET ] ) || ! Shell::is_app_page() ) {
			return;
		}
		$event_id = absint( wp_unslash( $_GET[ EventWorkspace::ARG_EVENT ] ?? 0 ) );
		$taller   = absint( wp_unslash( $_GET[ EventWorkspace::ARG_WORKSHOP ] ?? 0 ) );

		if ( $event_id <= 0 || ! EventAccess::can_open( get_current_user_id(), $event_id ) ) {
			return;
		}
		nocache_headers();
		Shell::send_header( 'Content-Type: text/html; charset=utf-8' );
		echo self::sheet( $event_id, $taller );
		Shell::leave();
	}








	public static function sheet( int $event_id, int $workshop_id = 0 ): string {
		$puntos  = self::points( $event_id );
		$firmas  = array() !== $puntos ? wp_list_pluck( $puntos, 'label' ) : array( 'Firma' );
		$rotulos = Registrations::workshop_labels( $event_id );
		$titulo  = (string) get_the_title( $event_id );
		$sub     = $workshop_id > 0 && isset( $rotulos[ $workshop_id ] ) ? 'Taller: ' . $rotulos[ $workshop_id ] : 'Todas las personas inscritas';

		ob_start();
		?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8" />
<title><?php echo esc_html( 'Hoja de firmas — ' . $titulo ); ?></title>
<style>
	body { font: 11pt/1.35 system-ui, sans-serif; margin: 1.5cm; color: #000; }
	h1 { font-size: 15pt; margin: 0 0 .2em; }
	p { margin: 0 0 1em; }
	table { width: 100%; border-collapse: collapse; }
	th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: top; }
	th { background: #eee; }
	td.firma { width: 14%; height: 1.4cm; }
	td.n { width: 2em; text-align: right; }
	.no-imprimir { margin-bottom: 1em; }
	@media print { .no-imprimir { display: none; } body { margin: 0; } thead { display: table-header-group; } tr { break-inside: avoid; } }
</style>
</head>
<body>
<p class="no-imprimir"><button type="button" onclick="window.print()">Imprimir</button></p>
<h1><?php echo esc_html( $titulo ); ?></h1>
<p><?php echo esc_html( $sub ); ?> · Hoja de firmas</p>
<table>
	<thead>
		<tr>
			<th class="n">N.º</th>
			<th>Apellidos y nombre</th>
			<th>Documento</th>
			<th>Centro</th>
			<?php foreach ( $firmas as $firma ) : ?>
				<th><?php echo esc_html( (string) $firma ); ?></th>
			<?php endforeach; ?>
		</tr>
	</thead>
	<tbody>
		<?php foreach ( self::rows( $event_id, $workshop_id ) as $i => $fila ) : ?>
			<tr>
				<td class="n"><?php echo esc_html( (string) ( $i + 1 ) ); ?></td>
				<td><?php echo esc_html( trim( $fila['surname'] . ', ' . $fila['name'], ', ' ) ); ?></td>
				<td><?php echo esc_html( $fila['tax_id'] ); ?></td>
				<td><?php echo esc_html( $fila['centre'] ); ?></td>
				<?php foreach ( $firmas as $firma ) : ?>
					<td class="firma"></td>
				<?php endforeach; ?>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
</body>
</html>
		<?php
		return (string) ob_get_clean();
	}






	public static function enqueue_qr(): void {

		$panel = sanitize_key( wp_unslash( (string) ( $_GET[ EventWorkspace::ARG_PANEL ] ?? '' ) ) );
		if ( EventWorkspace::PANEL_ATTENDANCE !== $panel || ! Shell::is_app_page() ) {
			return;
		}

		wp_enqueue_script( 'evt-qrcode', self::VENDOR['evt-qrcode']['url'], array(), null, true );
		wp_add_inline_script( 'evt-qrcode', Assets::contents( 'js/evt-qr.js' ) );
	}









	public static function integrity( $tag, $handle, $src ): string {
		if ( ! isset( self::VENDOR[ $handle ] ) || 0 !== strpos( (string) $src, 'https://cdn.jsdelivr.net/' ) ) {
			return (string) $tag;
		}
		$atributos = ' integrity="' . esc_attr( self::VENDOR[ $handle ]['sri'] ) . '" crossorigin="anonymous"';
		return (string) preg_replace( '/^<script\b/', '<script' . $atributos, (string) $tag, 1 );
	}







	public static function time( string $mysql ): string {
		$fecha = \DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $mysql, wp_timezone() );
		return false === $fecha ? $mysql : wp_date( 'G:i', $fecha->getTimestamp() );
	}








	private static function say( string $tono, string $text ): string {
		return '<p class="' . esc_attr( Assets::alert_class( $tono ) ) . '" role="status">' . esc_html( $text ) . '</p>';
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Admin\Settings;
use Evt\Domain\ActivityInput;
use Evt\Domain\DateRange;
use Evt\Domain\EventInput;
use Evt\Domain\EventState;
use Evt\Domain\SignupQuestions;
use Evt\Domain\WorkshopChoice;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\Meta\RegistrationMetaRegistration;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\SpeakerPostType;
use Evt\PublicFront\View\EventWorkspaceView;
use Evt\Taxonomy\EventTaxonomies;
















if ( ! class_exists( 'Evt\PublicFront\EventWorkspace', false ) ) {
final class EventWorkspace {

	public const SHORTCODE = 'evt_event_workspace';




	public const ARG_EVENT = 'evento';




	public const ARG_PANEL = 'panel';




	public const GROUP_CONTENT = 'Contenido';
	public const GROUP_SIGNUP  = 'Inscripción';
	public const GROUP_CONFIG  = 'Configuración';




	public const ARG_SECTION = 'seccion';




	public const ARG_TYPE = 'tipo';




	public const ARG_TRASH = 'papelera';




	public const PANEL_SECTIONS = 'secciones';




	public const PANEL_SETTINGS = 'ajustes';




	public const PANEL_LOOK = 'apariencia';




	public const PANEL_SPEAKERS = 'ponentes';




	public const PANEL_PROGRAMME = 'programa';




	public const PANEL_PEOPLE = 'participantes';




	public const PANEL_SIGNUP = 'inscripcion';




	public const PANEL_ATTENDANCE = 'asistencia';




	public const OP_ATT_MARKS  = 'att_marks';
	public const OP_ATT_EXPORT = 'att_export';








	public const OP_ATT_POINT_DELETE = 'att_pt_delete';




	public const ARG_ROW = 'ficha';




	public const ARG_Q = 'busca';




	public const ARG_WORKSHOP = 'taller';




	public const ARG_NEW = 'alta';








	public const ARG_COPY = 'copia';




	public const ARG_ONLY = 'solo';








	public const PANEL_CODE = 'codigo';




	public const FIELD_ROW = 'evt_row';




	public const FIELD_DO = 'evt_do';




	public const FIELD_EVENT = 'evt_event';




	public const FIELD_SECTION = 'evt_section';




	public const FIELD_TITLE = 'evt_title';




	public const FIELD_SLUG = 'evt_event_slug';




	public const FIELD_AREA = 'evt_area_term';




	public const FIELD_TYPE = 'evt_type_term';




	public const FIELD_COURSE = 'evt_course_term';




	public const OP_ARCHIVE = 'archive';




	public const OP_UNARCHIVE = 'unarchive';




	public const OP_PUBLISH   = 'ev_publish';
	public const OP_UNPUBLISH = 'ev_unpublish';






	private const ROW_OPS = array( 'up', 'down', 'publish', 'unpublish', 'delete', 'restore' );




	public const OP_SPEAKER = 'speaker';




	public const OP_ACTIVITY = 'activity';




	public const OP_PROGRAMME_FILE = 'programme_file';




	public const OP_EXPORT = 'export';









	private const PROGRAMME_OPS = array( 'sp_up', 'sp_down', 'row_delete', 'row_restore' );







	public const OP_REG_SAVE   = 'reg_save';
	public const OP_REG_DELETE = 'reg_delete';




	public const FIELD_CONFIRM_EMAIL = 'evt_confirm_email';






	private const OPS = array(
		self::PANEL_SETTINGS,
		self::PANEL_SIGNUP,
		self::PANEL_LOOK,
		self::PANEL_CODE,
		self::OP_ARCHIVE,
		self::OP_UNARCHIVE,
		self::OP_SPEAKER,
		self::OP_ACTIVITY,
		self::OP_PROGRAMME_FILE,
		self::OP_EXPORT,
		self::OP_PUBLISH,
		self::OP_UNPUBLISH,
		self::OP_REG_SAVE,
		self::OP_REG_DELETE,
		self::PANEL_ATTENDANCE,
		self::OP_ATT_MARKS,
		self::OP_ATT_EXPORT,
		self::OP_ATT_POINT_DELETE,
		...self::ROW_OPS,
		...self::PROGRAMME_OPS,
	);






	private const ROW_DONE = array(
		'up'        => 'Cambiado el orden de las secciones.',
		'down'      => 'Cambiado el orden de las secciones.',
		'delete'    => 'Sección enviada a la papelera. Nada se ha perdido: está en «Papelera» y se restaura desde ahí.',
		'restore'   => 'Sección restaurada, en borrador: revísela y publíquela cuando esté lista.',
		'publish'   => 'Sección publicada: ya se ve en el menú del evento.',
		'unpublish' => 'Sección despublicada: vuelve a borrador y desaparece del menú.',
	);






	private const IMAGE_MIMES = array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
		'gif'          => 'image/gif',
	);




	private const PDF_MIMES = array( 'pdf' => 'application/pdf' );




	public const SPONSOR_BLANKS = 3;






	public static function register(): void {
		add_shortcode( self::SHORTCODE, array( self::class, 'render' ) );


		add_action( 'init', array( self::class, 'handle' ), 20 );



		add_action( 'init', array( EditLock::class, 'handle' ), 20 );



		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_code_editor' ), 20 );
	}






	public static function enqueue_code_editor(): void {

		if ( 'event' !== Shell::current_section()
			|| self::PANEL_CODE !== sanitize_key( wp_unslash( (string) ( $_GET[ self::ARG_PANEL ] ?? '' ) ) ) ) {
			return;
		}
		$event_id = absint( wp_unslash( $_GET[ self::ARG_EVENT ] ?? 0 ) );


		$user_id = get_current_user_id();
		if ( EventAccess::can_edit_custom_css( $user_id, $event_id ) ) {
			CodeEditor::enqueue( CodeEditor::MODE_CSS );
		}
		if ( EventAccess::can_edit_custom_js( $user_id, $event_id ) ) {
			CodeEditor::enqueue( CodeEditor::MODE_JS );
		}
	}















	public static function url( int $event_id, string $panel = '', array $args = array() ): string {
		if ( $event_id <= 0 ) {
			return '';
		}
		$args[ self::ARG_EVENT ] = $event_id;
		if ( '' !== $panel ) {
			$args[ self::ARG_PANEL ] = $panel;
		}
		return Shell::url( 'event', $args );
	}














	public static function panels( int $event_id, int $user_id = 0, ?array $people = null ): array {



		$rotulos = array(
			self::PANEL_SECTIONS   => array( 'Páginas', self::GROUP_CONTENT ),
			self::PANEL_SPEAKERS   => array( 'Ponentes', self::GROUP_CONTENT ),
			self::PANEL_PROGRAMME  => array( 'Programa y talleres', self::GROUP_CONTENT ),
			self::PANEL_SIGNUP     => array( 'Formulario y plazos', self::GROUP_SIGNUP ),
			self::PANEL_PEOPLE     => array( 'Participantes', self::GROUP_SIGNUP ),
			self::PANEL_ATTENDANCE => array( 'Asistencia', self::GROUP_SIGNUP ),
			self::PANEL_SETTINGS   => array( 'Datos del evento', self::GROUP_CONFIG ),
			self::PANEL_LOOK       => array( 'Apariencia', self::GROUP_CONFIG ),
		);
		if ( self::may_edit_code( $user_id, $event_id ) ) {
			$rotulos[ self::PANEL_CODE ] = array( 'Código', self::GROUP_CONFIG );
		}





		$cuentas = self::counts( $event_id, $people );

		$out = array();
		foreach ( $rotulos as $slug => $datos ) {
			$out[ $slug ] = array(
				'label' => $datos[0],
				'group' => $datos[1],
				'url'   => self::url( $event_id, $slug ),
				'count' => $cuentas[ $slug ] ?? null,
			);
		}
		return $out;
	}








	private static function counts( int $event_id, ?array $people = null ): array {
		if ( $event_id <= 0 ) {
			return array();
		}
		return array(
			self::PANEL_SECTIONS   => count( self::children( $event_id ) ),
			self::PANEL_SPEAKERS   => count( Programme::speakers( $event_id ) ),
			self::PANEL_PROGRAMME  => count( Programme::activities( $event_id ) ),
			self::PANEL_SIGNUP     => count( Registrations::questions( $event_id ) ),
			self::PANEL_PEOPLE     => count( $people ?? Participants::rows( $event_id ) ),
			self::PANEL_ATTENDANCE => count( Attendance::points( $event_id ) ),
		);
	}












	public static function nonce_name( string $op, int $section_id = 0 ): string {
		return 'evt_nonce_' . $op . '_' . $section_id;
	}







	public static function nonce_action( string $op ): string {
		return 'evt_ws_' . $op;
	}















	public static function handle(): void {

		$op = sanitize_key( wp_unslash( (string) ( $_POST[ self::FIELD_DO ] ?? '' ) ) );
		if ( ! in_array( $op, self::OPS, true ) ) {
			return;
		}
		$event_id   = absint( wp_unslash( $_POST[ self::FIELD_EVENT ] ?? 0 ) );
		$section_id = absint( wp_unslash( $_POST[ self::FIELD_SECTION ] ?? 0 ) );
		$row_id     = absint( wp_unslash( $_POST[ self::FIELD_ROW ] ?? 0 ) );


		$fila     = in_array( $op, self::ROW_OPS, true );
		$programa = in_array( $op, self::PROGRAMME_OPS, true );
		$persona  = self::OP_REG_SAVE === $op || self::OP_REG_DELETE === $op;


		$nonce_row = 0;
		if ( $fila ) {
			$nonce_row = $section_id;
		} elseif ( $programa || $persona || self::OP_ATT_POINT_DELETE === $op ) {
			$nonce_row = $row_id;
		}
		if ( ! self::verify( $op, $nonce_row ) ) {
			return;
		}

		$user_id = get_current_user_id();





		if ( self::PANEL_SETTINGS === $op && $event_id <= 0 ) {
			self::create_event( $user_id );
			return;
		}

		$destino = self::url( $event_id, self::panel_of( $op ) );
		if ( '' === $destino ) {
			$destino = Shell::back_url();
		}




		if ( self::OP_EXPORT === $op || self::OP_ATT_EXPORT === $op ) {
			if ( ! EventAccess::can_open( $user_id, $event_id ) ) {
				self::set_flash( 'error', EventAccess::why_not_editable( $user_id, $event_id ) );
				Shell::leave( $destino );
				return;
			}
			if ( self::OP_EXPORT === $op ) {
				self::export_participants( $event_id );
				return;
			}

			self::send_csv( Attendance::csv( $event_id ), 'asistencia-' . substr( Participants::filename( (string) get_post_field( 'post_title', $event_id ) ), strlen( 'participantes-' ) ) );
			return;
		}






		EditLock::require_available( $event_id );






		if ( self::OP_ARCHIVE === $op || self::OP_UNARCHIVE === $op ) {
			self::save_archived( $op, $event_id, $user_id, $destino );
			return;
		}

		if ( ! EventAccess::can_edit( $user_id, $event_id ) ) {
			self::set_flash( 'error', EventAccess::why_not_editable( $user_id, $event_id ) );
			Shell::leave( $destino );
			return;
		}

		if ( $fila ) {
			self::run_row( $op, $event_id, $section_id, $user_id, $destino );
			return;
		}
		if ( $programa ) {
			self::run_programme_row( $op, $event_id, $row_id, $destino );
			return;
		}
		if ( self::OP_SPEAKER === $op ) {
			self::save_speaker( $event_id, $row_id, $destino );
			return;
		}
		if ( self::OP_ACTIVITY === $op ) {
			self::save_activity( $event_id, $row_id, $destino );
			return;
		}
		if ( self::OP_PROGRAMME_FILE === $op ) {
			self::save_programme_file( $event_id, $destino );
			return;
		}
		if ( self::PANEL_ATTENDANCE === $op ) {
			self::save_points( $event_id, $destino );
			return;
		}
		if ( self::OP_ATT_MARKS === $op ) {
			self::save_marks( $event_id, $destino );
			return;
		}
		if ( self::OP_ATT_POINT_DELETE === $op ) {
			self::delete_point( $event_id, $row_id, $destino );
			return;
		}
		if ( self::OP_REG_SAVE === $op ) {
			self::save_registration( $event_id, $row_id, $destino );
			return;
		}
		if ( self::OP_REG_DELETE === $op ) {
			self::delete_registration( $event_id, $row_id, $destino );
			return;
		}
		if ( self::OP_PUBLISH === $op || self::OP_UNPUBLISH === $op ) {
			self::save_status( self::OP_PUBLISH === $op, $event_id, $user_id, $destino );
			return;
		}
		if ( self::PANEL_SETTINGS === $op ) {
			self::save_data( $event_id, $user_id, $destino );
			return;
		}
		if ( self::PANEL_SIGNUP === $op ) {
			self::save_signup( $event_id, $destino );
			return;
		}
		if ( self::PANEL_CODE === $op ) {
			self::save_code( $event_id, $user_id, $destino );
			return;
		}
		self::save_look( $event_id, $destino );
	}







	private static function panel_of( string $op ): string {
		if ( in_array( $op, self::ROW_OPS, true ) ) {
			return self::PANEL_SECTIONS;
		}
		if ( in_array( $op, array( self::OP_ARCHIVE, self::OP_UNARCHIVE, self::OP_PUBLISH, self::OP_UNPUBLISH ), true ) ) {
			return self::PANEL_SETTINGS;
		}
		if ( self::OP_SPEAKER === $op || 'sp_up' === $op || 'sp_down' === $op ) {
			return self::PANEL_SPEAKERS;
		}
		if ( self::OP_ACTIVITY === $op || self::OP_PROGRAMME_FILE === $op ) {
			return self::PANEL_PROGRAMME;
		}
		if ( in_array( $op, array( self::OP_EXPORT, self::OP_REG_SAVE, self::OP_REG_DELETE ), true ) ) {
			return self::PANEL_PEOPLE;
		}
		if ( in_array( $op, array( self::OP_ATT_MARKS, self::OP_ATT_EXPORT, self::OP_ATT_POINT_DELETE ), true ) ) {
			return self::PANEL_ATTENDANCE;
		}


		if ( 'row_delete' === $op || 'row_restore' === $op ) {
			return self::asked_panel();
		}
		return $op;
	}






	private static function asked_panel(): string {

		$panel = sanitize_key( wp_unslash( (string) ( $_POST[ self::ARG_PANEL ] ?? '' ) ) );
		return in_array( $panel, array( self::PANEL_SPEAKERS, self::PANEL_PROGRAMME ), true )
			? $panel
			: self::PANEL_SPEAKERS;
	}













	private static function save_archived( string $op, int $event_id, int $user_id, string $destino ): void {
		$marcar = self::OP_ARCHIVE === $op;
		$puede  = $marcar
			? EventAccess::can_archive( $user_id, $event_id )
			: EventAccess::can_unarchive( $user_id );
		if ( ! $puede ) {
			self::set_flash(
				'error',
				$marcar
					? 'Este evento no es suyo: solo lo marca como histórico el ámbito que lo organiza.'
					: 'Volver a abrir un evento histórico solo lo hace quien administra el aplicativo.'
			);
			Shell::leave( $destino );
			return;
		}
		if ( ! EventPostType::is_root( $event_id ) ) {
			self::set_flash( 'error', 'Eso no es un evento: la marca de histórico se pone en el evento entero, no en una de sus páginas.' );
			Shell::leave( $destino );
			return;
		}

		update_post_meta( $event_id, EventMetaKeys::ARCHIVED, $marcar );




		if ( $marcar ) {
			EditLock::release( $event_id );
		}

		self::set_flash(
			'ok',
			$marcar
				? 'Evento marcado como histórico. Ya no se edita, ni él ni sus secciones; la página pública se sigue viendo igual. Para volver a abrirlo hay que pedírselo a quien administre el aplicativo.'
				: 'Evento desmarcado: su ámbito vuelve a poder editarlo.'
		);
		Shell::leave( $destino );
	}








	private static function verify( string $op, int $section_id ): bool {
		$campo = self::nonce_name( $op, $section_id );

		$valor = sanitize_text_field( wp_unslash( (string) ( $_POST[ $campo ] ?? '' ) ) );
		return false !== wp_verify_nonce( $valor, self::nonce_action( $op ) );
	}











	private static function run_row( string $op, int $event_id, int $section_id, int $user_id, string $destino ): void {
		if ( EventPostType::POST_TYPE !== get_post_type( $section_id )
			|| (int) get_post_field( 'post_parent', $section_id ) !== $event_id ) {
			self::set_flash( 'error', 'Esa sección no es de este evento.' );
			Shell::leave( $destino );
			return;
		}

		if ( 'delete' === $op ) {



			wp_trash_post( $section_id );
		} elseif ( 'restore' === $op ) {





			wp_untrash_post( $section_id );
		} elseif ( 'up' === $op || 'down' === $op ) {
			self::reorder( $event_id, $section_id, 'up' === $op ? -1 : 1 );
		} elseif ( ! EventAccess::can_publish( $user_id, $event_id ) ) {
			self::set_flash( 'error', 'Su perfil no publica eventos: puede editar la sección, pero no publicarla.' );
			Shell::leave( $destino );
			return;
		} else {
			wp_update_post(
				array(
					'ID'          => $section_id,
					'post_status' => 'publish' === $op ? 'publish' : 'draft',
				)
			);
		}

		self::set_flash( 'ok', self::ROW_DONE[ $op ] );
		Shell::leave( $destino );
	}

















	private static function save_registration( int $event_id, int $registration_id, string $destino ): void {
		$nueva  = 0 === $registration_id;
		$volver = $nueva
			? add_query_arg( self::ARG_NEW, '1', $destino )
			: add_query_arg( self::ARG_ROW, (string) $registration_id, $destino );
		if ( ! $nueva && ! Registrations::belongs( $event_id, $registration_id ) ) {
			self::set_flash( 'error', 'Esa inscripción no es de este evento, o ya no existe.' );
			Shell::leave( $destino );
			return;
		}
		$tecleado = array(
			'tax_id'  => self::field( 'evt_rg_tax_id' ),
			'name'    => self::field( 'evt_rg_name' ),
			'surname' => self::field( 'evt_rg_surname' ),
			'email'   => self::field( 'evt_rg_email' ),
			'phone'   => self::field( 'evt_rg_phone' ),
			'centre'  => self::field( 'evt_rg_centre' ),
		);
		$centros  = Registrations::centres();
		$actual   = $nueva ? '' : (string) get_post_meta( $registration_id, RegistrationMetaKeys::REG_CENTRE_CODE, true );
		if ( '' !== $actual && ! isset( $centros[ $actual ] ) ) {
			$centros[ $actual ] = (string) get_post_meta( $registration_id, RegistrationMetaKeys::REG_CENTRE, true );
		}
		$nucleo = \Evt\Domain\RegistrationInput::core( array_merge( $tecleado, array( 'consent' => true ) ), $centros );



		$nombre_centro = $nueva ? '' : (string) get_post_meta( $registration_id, RegistrationMetaKeys::REG_CENTRE, true );
		if ( '' === $tecleado['centre'] && '' === $actual && '' !== $nombre_centro && array( 'centre' ) === array_intersect( $nucleo['errors'], array( 'centre' ) ) ) {
			$nucleo['errors']         = array_values( array_diff( $nucleo['errors'], array( 'centre' ) ) );
			$nucleo['ok']             = array() === $nucleo['errors'];
			$nucleo['data']['centre'] = $nombre_centro;
		}

		$crudas   = isset( $_POST['evt_rg_answers'] ) && is_array( $_POST['evt_rg_answers'] ) ? wp_unslash( $_POST['evt_rg_answers'] ) : array();
		$talleres = WorkshopChoice::ids( wp_unslash( $_POST['evt_rg_workshop'] ?? array() ) );

		$respuestas = SignupQuestions::answers( Registrations::questions( $event_id ), $crudas );

		$error = '';
		if ( true !== $nucleo['ok'] || true !== $respuestas['ok'] ) {
			$error = \Evt\Domain\RegistrationInput::why( array_merge( $nucleo['errors'], $respuestas['errors'] ) );
		} elseif ( $nueva && '' === self::field( 'evt_rg_consent' ) ) {
			$error = 'Para inscribir a alguien, marque que conoce y acepta la información de protección de datos del evento.';
		} elseif ( Registrations::by_tax_id( $event_id, (string) $nucleo['data']['tax_id'], $registration_id ) > 0 ) {
			$error = 'Ya hay otra inscripción en este evento con ese documento de identidad. Búsquela en la lista y corrija esa.';
		}
		if ( '' !== $error ) {
			self::set_flash( 'error', $error, $nueva ? $tecleado : array() );
			Shell::leave( $volver );
			return;
		}

		if ( $nueva ) {
			$alta = Registrations::add( $event_id, (array) $nucleo['data'], (array) $respuestas['data'], 0, get_current_user_id() );
			if ( (int) $alta['id'] <= 0 ) {
				self::set_flash(
					'error',
					'repetida' === $alta['error']
						? 'Ya hay otra inscripción en este evento con ese documento de identidad. Búsquela en la lista y corrija esa.'
						: 'No se ha podido guardar la inscripción. Vuelva a intentarlo.',
					$tecleado
				);
				Shell::leave( $volver );
				return;
			}
			$registration_id = (int) $alta['id'];
		} else {
			Registrations::update( $event_id, $registration_id, (array) $nucleo['data'], (array) $respuestas['data'] );
		}




		$tenia = Registrations::workshops_of( $registration_id );
		$pide  = WorkshopChoice::ids( $talleres );
		sort( $tenia );
		sort( $pide );
		$sitio = $tenia === $pide ? array( 'ok' => true ) : Registrations::seat( $event_id, $registration_id, $talleres );
		$aviso = '';
		if ( true !== $sitio['ok'] ) {
			$aviso = ' Pero los talleres no se han cambiado: ' . ( 'sin_plazas' === $sitio['error']
				? 'uno de los elegidos está completo, y un taller completo no admite a nadie más.'
				: SignupForm::why_no_seat( $sitio['error'], Registrations::max_workshops( $event_id ) ) );
		}

		if ( $nueva ) {
			$correo = '' !== self::field( 'evt_rg_mail' )
				? ( SignupMail::confirmation( $registration_id, SignupMail::BY_ORG )
					? ' Se le ha enviado el correo con el enlace a su inscripción.'
					: ' No se ha podido enviar el correo con su enlace.' )
				: '';
			self::set_flash( '' === $aviso ? 'ok' : 'aviso', 'Persona inscrita.' . $correo . $aviso );
			Shell::leave( '' === $aviso ? $destino : add_query_arg( self::ARG_ROW, (string) $registration_id, $destino ) );
			return;
		}

		if ( '' !== $aviso ) {
			self::set_flash( 'error', 'Datos guardados.' . $aviso );
			Shell::leave( $volver );
			return;
		}
		self::set_flash( 'ok', 'Inscripción corregida.' );
		Shell::leave( $destino );
	}









	private static function delete_registration( int $event_id, int $registration_id, string $destino ): void {
		$nombre = trim( get_post_meta( $registration_id, RegistrationMetaKeys::REG_NAME, true ) . ' ' . get_post_meta( $registration_id, RegistrationMetaKeys::REG_SURNAME, true ) );
		$error  = Registrations::delete( $event_id, $registration_id, self::field( self::FIELD_CONFIRM_EMAIL ) );
		if ( 'correo' === $error ) {
			self::set_flash( 'error', 'No se ha borrado nada: para borrar una inscripción hay que escribir su correo tal cual.' );
			Shell::leave( $destino );
			return;
		}
		if ( '' !== $error ) {
			self::set_flash( 'error', 'Esa inscripción no es de este evento, o ya no existe.' );
			Shell::leave( $destino );
			return;
		}
		self::set_flash( 'ok', sprintf( 'Inscripción de %s borrada, con sus documentos. Si tenía taller, su plaza ha quedado libre.', '' !== $nombre ? $nombre : 'esa persona' ) );
		Shell::leave( $destino );
	}













	private static function save_status( bool $publicar, int $event_id, int $user_id, string $destino ): void {
		if ( EventAccess::is_archived( $event_id ) ) {
			self::set_flash( 'error', 'Es un evento histórico: se queda como está, publicado o en borrador.' );
			Shell::leave( $destino );
			return;
		}
		if ( ! EventAccess::can_publish( $user_id, $event_id ) ) {
			self::set_flash( 'error', 'Su perfil no publica eventos: puede editarlo, pero no publicarlo.' );
			Shell::leave( $destino );
			return;
		}
		wp_update_post(
			array(
				'ID'          => $event_id,
				'post_status' => $publicar ? 'publish' : 'draft',
			)
		);
		self::set_flash( 'ok', $publicar ? 'Evento publicado: ya se ve fuera. Sus páginas siguen con el estado que tuvieran.' : 'Evento en borrador: ya no se ve fuera.' );
		Shell::leave( $destino );
	}









	private static function reorder( int $event_id, int $section_id, int $delta ): void {
		Programme::move( wp_list_pluck( self::children( $event_id ), 'ID' ), $section_id, $delta );
	}










	private static function run_programme_row( string $op, int $event_id, int $row_id, string $destino ): void {
		$hecho = false;
		if ( 'sp_up' === $op || 'sp_down' === $op ) {
			$hecho = Programme::reorder_speaker( $event_id, $row_id, 'sp_up' === $op ? -1 : 1 );
		} elseif ( 'row_delete' === $op ) {
			$hecho = Programme::trash( $event_id, $row_id );
		} elseif ( 'row_restore' === $op ) {
			$hecho = Programme::restore( $event_id, $row_id );
		}

		if ( ! $hecho ) {
			self::set_flash( 'error', 'Esa ficha no es de este evento, o ya no está donde se esperaba.' );
			Shell::leave( $destino );
			return;
		}

		$dichos = array(
			'sp_up'       => 'Cambiado el orden de los ponentes.',
			'sp_down'     => 'Cambiado el orden de los ponentes.',
			'row_delete'  => 'Ficha enviada a la papelera. Nada se ha perdido: está en «Papelera» y se restaura desde ahí.',
			'row_restore' => 'Ficha restaurada.',
		);
		self::set_flash( 'ok', $dichos[ $op ] );
		Shell::leave( $destino );
	}









	private static function save_speaker( int $event_id, int $row_id, string $destino ): void {
		$check = ActivityInput::speaker(
			array(
				'name'     => self::field( 'evt_sp_name' ),
				'role'     => self::field( 'evt_sp_role' ),
				'org'      => self::field( 'evt_sp_org' ),
				'bio'      => self::textarea_field( 'evt_sp_bio' ),
				'featured' => self::field( 'evt_sp_featured' ),
			)
		);
		if ( true !== $check['ok'] ) {
			self::set_flash( 'error', ActivityInput::why( (array) $check['errors'] ) );
			Shell::leave( self::reopen( $destino, $row_id ) );
			return;
		}

		$id = Programme::save_speaker( $event_id, $row_id, (array) $check['data'] );
		if ( $id <= 0 ) {
			self::set_flash( 'error', 'No se ha podido guardar el ponente: esa ficha no es de este evento.' );
			Shell::leave( $destino );
			return;
		}

		self::save_photo( $id );
		self::set_flash( 'ok', $row_id > 0 ? 'Ponente actualizado.' : 'Ponente añadido.' );
		Shell::leave( $destino );
	}








	private static function reopen( string $destino, int $row_id ): string {
		return $row_id > 0
			? add_query_arg( self::ARG_ROW, (string) $row_id, $destino )
			: add_query_arg( self::ARG_NEW, '1', $destino );
	}









	private static function save_activity( int $event_id, int $row_id, string $destino ): void {

		$ponentes = isset( $_POST['evt_ac_speakers'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['evt_ac_speakers'] ) ) : array();

		$check = ActivityInput::activity(
			array(
				'title'    => self::field( 'evt_ac_title' ),
				'kind'     => self::field( 'evt_ac_kind' ),
				'date'     => self::field( 'evt_ac_date' ),
				'start'    => self::field( 'evt_ac_start' ),
				'end'      => self::field( 'evt_ac_end' ),
				'venue'    => self::field( 'evt_ac_venue' ),
				'room'     => self::field( 'evt_ac_room' ),
				'seats'    => self::field( 'evt_ac_seats' ),
				'summary'  => self::textarea_field( 'evt_ac_summary' ),
				'speakers' => $ponentes,
				'video'    => self::field( 'evt_ac_video' ),
				'guests'   => self::textarea_field( 'evt_ac_guests' ),
			)
		);
		if ( true !== $check['ok'] ) {
			self::set_flash( 'error', ActivityInput::why( (array) $check['errors'] ) );
			Shell::leave( self::reopen( $destino, $row_id ) );
			return;
		}

		$id = Programme::save_activity( $event_id, $row_id, (array) $check['data'] );
		if ( $id <= 0 ) {
			self::set_flash( 'error', 'No se ha podido guardar la actividad: esa ficha no es de este evento.' );
			Shell::leave( $destino );
			return;
		}


		$mas = '' !== self::field( 'evt_ac_venue_day' )
			? Programme::set_day_venue( $event_id, (string) $check['data']['date'], (string) $check['data']['venue'] )
			: 0;

		self::set_flash(
			'ok',
			( $row_id > 0 ? 'Actividad actualizada.' : 'Actividad añadida al programa.' )
				. ( $mas > 0 ? sprintf( ' La sede se ha puesto también en otras actividades de ese día: %d.', $mas ) : '' )
		);
		Shell::leave( $destino );
	}










	private static function save_photo( int $speaker_id ): void {
		$pedido = self::field( 'evt_sp_photo' );
		if ( '' === $pedido ) {
			return;
		}
		if ( '0' === $pedido ) {
			delete_post_thumbnail( $speaker_id );
			return;
		}
		$attachment_id = absint( $pedido );
		if ( $attachment_id > 0 && self::is_image_attachment( $attachment_id ) ) {
			set_post_thumbnail( $speaker_id, $attachment_id );
		}
	}











	private static function export_participants( int $event_id ): void {
		$filas = Participants::filter(
			Participants::rows( $event_id ),
			self::field( self::ARG_Q ),
			self::field( self::ARG_WORKSHOP )
		);

		self::send_csv( Participants::csv( $filas ), Participants::filename( (string) get_post_field( 'post_title', $event_id ) ) );
	}








	private static function send_csv( string $cuerpo, string $nombre ): void {

		if ( ! headers_sent() ) {
			header( 'Content-Type: text/csv; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename="' . $nombre . '"' );
			header( 'Content-Length: ' . strlen( $cuerpo ) );
			header( 'Cache-Control: no-store, no-cache, must-revalidate' );
		}
		echo $cuerpo;

		Shell::leave();
	}








	private static function save_points( int $event_id, string $destino ): void {

		$ids      = (array) wp_unslash( $_POST['evt_pt_id'] ?? array() );
		$rotulos  = (array) wp_unslash( $_POST['evt_pt_label'] ?? array() );
		$abiertos = (array) wp_unslash( $_POST['evt_pt_open'] ?? array() );


		$filas = array();
		foreach ( $rotulos as $i => $rotulo ) {
			$filas[] = array(
				'id'    => sanitize_key( (string) ( $ids[ $i ] ?? '' ) ),
				'label' => sanitize_text_field( (string) $rotulo ),
				'open'  => ! empty( $abiertos[ $i ] ),
			);
		}
		$puntos = Attendance::merge_points( Attendance::points( $event_id ), $filas );
		update_post_meta( $event_id, RegistrationMetaKeys::ATTENDANCE_POINTS, wp_slash( (string) wp_json_encode( $puntos ) ) );
		self::set_flash( 'ok', 'Puntos de asistencia guardados.' );
		Shell::leave( $destino );
	}













	private static function delete_point( int $event_id, int $row_id, string $destino ): void {
		$id     = sprintf( '%08x', $row_id );
		$antes  = Attendance::points( $event_id );
		$puntos = array();
		foreach ( $antes as $punto ) {
			if ( $punto['id'] !== $id ) {
				$puntos[] = $punto;
			}
		}


		if ( count( $puntos ) === count( $antes ) ) {
			self::set_flash( 'error', 'Ese punto de control no es de este evento.' );
			Shell::leave( $destino );
			return;
		}
		update_post_meta( $event_id, RegistrationMetaKeys::ATTENDANCE_POINTS, wp_slash( (string) wp_json_encode( $puntos ) ) );
		self::set_flash( 'ok', 'Punto de control eliminado.' );
		Shell::leave( $destino );
	}








	private static function save_marks( int $event_id, string $destino ): void {

		$filas   = array_map( 'absint', (array) wp_unslash( $_POST['evt_at_rows'] ?? array() ) );
		$marcado = (array) wp_unslash( $_POST['evt_at'] ?? array() );
		$visto   = (array) wp_unslash( $_POST['evt_at_was'] ?? array() );


		$todos = wp_list_pluck( Attendance::points( $event_id ), 'id' );
		foreach ( $filas as $registration_id ) {


			if ( ! Registrations::belongs( $event_id, $registration_id ) ) {
				continue;
			}
			$suyos  = isset( $marcado[ $registration_id ] ) && is_array( $marcado[ $registration_id ] )
				? array_map( 'sanitize_key', array_keys( $marcado[ $registration_id ] ) )
				: array();
			$vistos = isset( $visto[ $registration_id ] ) && is_array( $visto[ $registration_id ] )
				? array_map( 'sanitize_key', array_keys( $visto[ $registration_id ] ) )
				: array();
			Attendance::set_manual( $registration_id, array_values( array_intersect( $suyos, $todos ) ), $todos, $vistos );
		}
		self::set_flash( 'ok', 'Asistencia guardada.' );
		Shell::leave( add_query_arg( self::ARG_WORKSHOP, self::field( self::ARG_WORKSHOP ), $destino ) );
	}

















	private static function create_event( int $user_id ): void {
		$volver = Shell::url( 'events' );

		if ( ! user_can( $user_id, 'edit_evt_events' ) ) {
			self::set_flash( 'error', 'Su perfil no puede crear eventos. Pídalo a quien administre el aplicativo.' );
			Shell::leave( $volver );
			return;
		}

		$crudo = self::data_fields();

		$revisado = EventInput::validate( $crudo );
		if ( ! $revisado['ok'] ) {



			self::set_flash( 'error', self::why( $revisado['errors'] ), self::submitted_values( $crudo ) );
			Shell::leave( self::url( 0, self::PANEL_SETTINGS ) );
			return;
		}

		$valores = self::submitted_values( $crudo );
		if ( '' === $valores[ self::FIELD_AREA ] ) {
			$valores[ self::FIELD_AREA ] = implode( ',', EventAccess::user_areas( $user_id ) );
		}
		$area_ids = EventAccess::resolve_area_assignment( 0, '' === $valores[ self::FIELD_AREA ] ? array() : explode( ',', $valores[ self::FIELD_AREA ] ), $user_id );
		if ( is_wp_error( $area_ids ) ) {
			self::set_flash( 'error', $area_ids->get_error_message(), $valores );
			Shell::leave( self::url( 0, self::PANEL_SETTINGS ) );
			return;
		}

		$id = wp_insert_post(
			array(
				'post_type'   => EventPostType::POST_TYPE,
				'post_title'  => $revisado['data']['title'],
				'post_name'   => self::address_for( 0, $valores[ self::FIELD_SLUG ], $revisado['data']['title'] ),
				'post_status' => 'draft',
				'post_parent' => 0,
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			self::set_flash( 'error', 'No se ha podido crear el evento: ' . $id->get_error_message() );
			Shell::leave( $volver );
			return;
		}

		$id = (int) $id;
		self::save_meta( $id, $valores, $revisado['data'] );
		self::save_terms( $id, $area_ids, $valores );
		EventAccess::stamp_area( $id );



		$textos = Settings::default_consent();
		if ( '' !== $textos['privacy'] || '' !== $textos['image'] ) {
			update_post_meta( $id, RegistrationMetaKeys::CONSENT_PRIVACY, $textos['privacy'] );
			update_post_meta( $id, RegistrationMetaKeys::CONSENT_IMAGE, $textos['image'] );
			update_post_meta( $id, RegistrationMetaKeys::CONSENT_VERSION, 1 );
		}

		self::set_flash( 'ok', 'Evento creado, en borrador. Añada sus páginas, sus ponentes y su programa, y publíquelo cuando esté listo.' );
		Shell::leave( self::url( $id, self::PANEL_SECTIONS ) );
	}









	private static function data_fields(): array {
		$crudo = array(
			'title'      => self::field( self::FIELD_TITLE ),
			'start_date' => self::field( EventMetaKeys::START_DATE ),
			'end_date'   => self::field( EventMetaKeys::END_DATE ),
			'venue'      => self::field( EventMetaKeys::VENUE ),
			'parent'     => 0,
		);

		if ( isset( $_POST[ EventMetaKeys::DAYS ] ) ) {

			$crudo['days'] = array_map( 'sanitize_text_field', (array) wp_unslash( $_POST[ EventMetaKeys::DAYS ] ) );
		}
		return $crudo;
	}







	private static function submitted_values( array $crudo ): array {

		$intro = wp_kses_post( wp_unslash( (string) ( $_POST[ EventMetaKeys::INTRO ] ?? '' ) ) );


		return array(
			self::FIELD_TITLE         => (string) $crudo['title'],
			self::FIELD_SLUG          => self::field( self::FIELD_SLUG ),

			self::FIELD_AREA          => implode( ',', array_map( 'sanitize_text_field', (array) wp_unslash( $_POST[ self::FIELD_AREA ] ?? array() ) ) ),
			self::FIELD_TYPE          => (string) (int) self::field( self::FIELD_TYPE ),
			self::FIELD_COURSE        => (string) (int) self::field( self::FIELD_COURSE ),
			EventMetaKeys::TAGLINE    => self::field( EventMetaKeys::TAGLINE ),
			EventMetaKeys::HASHTAG    => self::field( EventMetaKeys::HASHTAG ),
			EventMetaKeys::INTRO      => $intro,
			EventMetaKeys::START_DATE => (string) $crudo['start_date'],
			EventMetaKeys::END_DATE   => (string) $crudo['end_date'],

			EventMetaKeys::DAYS       => implode( ',', array_filter( (array) ( $crudo['days'] ?? array() ), 'strlen' ) ),
			EventMetaKeys::VENUE      => (string) $crudo['venue'],
		);
	}









	private static function save_data( int $event_id, int $user_id, string $destino ): void {
		$crudo = self::data_fields();

		$valores = self::submitted_values( $crudo );

		if ( '' === $valores[ self::FIELD_AREA ] && ! isset( $_POST['evt_area_present'] ) ) {
			$mine                        = EventAccess::can_edit_all_areas( $user_id ) ? EventAccess::post_areas( $event_id ) : array_intersect( EventAccess::post_areas( $event_id ), EventAccess::scope_areas( $user_id ) );
			$valores[ self::FIELD_AREA ] = implode( ',', $mine );
		}
		$revisado = EventInput::validate( $crudo );
		if ( ! $revisado['ok'] ) {



			self::set_flash( 'error', self::why( $revisado['errors'] ), $valores );
			Shell::leave( $destino );
			return;
		}
		$area_ids = EventAccess::resolve_area_assignment( $event_id, '' === $valores[ self::FIELD_AREA ] ? array() : explode( ',', $valores[ self::FIELD_AREA ] ), $user_id );
		if ( is_wp_error( $area_ids ) ) {
			self::set_flash( 'error', $area_ids->get_error_message() . ' No se ha guardado ningún cambio.', $valores );
			Shell::leave( $destino );
			return;
		}
		$loses_access = ! EventAccess::can_edit_all_areas( $user_id ) && ! array_intersect( $area_ids, EventAccess::scope_areas( $user_id ) );

		wp_update_post(
			array(
				'ID'         => $event_id,
				'post_title' => $revisado['data']['title'],
				'post_name'  => self::address_for( $event_id, $valores[ self::FIELD_SLUG ], $revisado['data']['title'] ),
			)
		);
		self::save_meta( $event_id, $valores, $revisado['data'] );
		self::save_terms( $event_id, $area_ids, $valores );

		if ( $loses_access ) {
			Shell::leave( add_query_arg( EventList::VAR_NOTICE, 'retirado', Shell::url( 'events' ) ) );
			return;
		}
		self::set_flash( 'ok', 'Datos del evento guardados.' );
		Shell::leave( $destino );
	}













	private static function address_for( int $event_id, string $typed, string $title ): string {
		$slug = sanitize_title( '' !== $typed ? $typed : $title );
		return wp_unique_post_slug( $slug, $event_id, 'publish', EventPostType::POST_TYPE, 0 );
	}











	private static function future_url( int $event_id ): string {
		$post = get_post( $event_id );
		if ( ! $post instanceof \WP_Post || '' === $post->post_name ) {
			return '';
		}
		$copia              = clone $post;
		$copia->post_status = 'publish';
		return (string) get_permalink( $copia );
	}












	private static function save_meta( int $event_id, array $valores, array $limpio ): void {
		$meta = array(
			EventMetaKeys::TAGLINE    => $valores[ EventMetaKeys::TAGLINE ],
			EventMetaKeys::HASHTAG    => $valores[ EventMetaKeys::HASHTAG ],
			EventMetaKeys::INTRO      => $valores[ EventMetaKeys::INTRO ],
			EventMetaKeys::START_DATE => (string) $limpio['start_date'],
			EventMetaKeys::END_DATE   => (string) $limpio['end_date'],
			EventMetaKeys::DAYS       => implode( ',', (array) ( $limpio['days'] ?? array() ) ),
			EventMetaKeys::VENUE      => (string) $limpio['venue'],
		);
		foreach ( $meta as $clave => $valor ) {
			update_post_meta( $event_id, $clave, $valor );
		}
	}









	private static function save_terms( int $event_id, array $area_ids, array $valores ): void {
		$mapa = array(
			EventTaxonomies::TYPE   => (int) $valores[ self::FIELD_TYPE ],
			EventTaxonomies::COURSE => (int) $valores[ self::FIELD_COURSE ],
		);
		wp_set_object_terms( $event_id, $area_ids, EventTaxonomies::AREA, false );
		foreach ( $mapa as $taxonomia => $term_id ) {
			wp_set_object_terms( $event_id, $term_id > 0 ? array( $term_id ) : array(), $taxonomia, false );
		}
	}












	public static function may_set_area( int $user_id, int $area_id ): bool {
		return EventAccess::may_assign_areas( array( $area_id ), $user_id );
	}














	public static function may_edit_code( int $user_id, int $event_id ): bool {
		return EventAccess::can_edit_custom_css( $user_id, $event_id )
			|| EventAccess::can_edit_custom_js( $user_id, $event_id );
	}





















	private static function save_code( int $event_id, int $user_id, string $destino ): void {
		$permitido = array(
			EventMetaKeys::CUSTOM_CSS => EventAccess::can_edit_custom_css( $user_id, $event_id ),
			EventMetaKeys::CUSTOM_JS  => EventAccess::can_edit_custom_js( $user_id, $event_id ),
		);
		$nombres   = array(
			EventMetaKeys::CUSTOM_CSS => 'el CSS',
			EventMetaKeys::CUSTOM_JS  => 'el JavaScript',
		);

		if ( ! in_array( true, $permitido, true ) ) {
			self::set_flash( 'error', 'Su perfil no puede editar el código a medida de este evento.' );
			Shell::leave( $destino );
			return;
		}

		$ignorados = array();
		foreach ( $permitido as $clave => $puede ) {

			if ( ! isset( $_POST[ $clave ] ) ) {

				continue;
			}
			if ( ! $puede ) {
				$ignorados[] = $nombres[ $clave ];
				continue;
			}


			update_post_meta( $event_id, $clave, wp_slash( self::raw( $clave ) ) );
		}

		if ( array() !== $ignorados ) {
			self::set_flash(
				'aviso',
				'Se guardó lo que su perfil puede cambiar. Se ignoró ' . implode( ' y ', $ignorados )
					. ': su perfil no tiene esa capacidad, así que se quedó exactamente como estaba.'
			);
			Shell::leave( $destino );
			return;
		}

		self::set_flash( 'ok', 'Código del evento guardado. Recargue una página del evento para verlo aplicado.' );
		Shell::leave( $destino );
	}







	private static function raw( string $nombre ): string {

		$valor = wp_unslash( $_POST[ $nombre ] ?? '' );
		return is_string( $valor ) ? $valor : '';
	}








	private static function save_look( int $event_id, string $destino ): void {
		$listas = array(
			EventMetaKeys::TITLE_FONT       => array( EventMetaKeys::fonts(), EventMetaKeys::FONT_DEFAULT ),
			EventMetaKeys::BODY_FONT        => array( EventMetaKeys::fonts(), EventMetaKeys::FONT_DEFAULT ),
			EventMetaKeys::IMAGE_SHAPE      => array( EventMetaKeys::image_shapes(), EventMetaKeys::SHAPE_SQUARE ),
			EventMetaKeys::SEPARATOR        => array( EventMetaKeys::separators(), '' ),
			EventMetaKeys::PROGRAMME_LAYOUT => array( EventMetaKeys::programme_layouts(), '' ),
		);

		update_post_meta( $event_id, EventMetaKeys::HEADER_BG, self::field( EventMetaKeys::HEADER_BG ) );
		update_post_meta( $event_id, EventMetaKeys::HEADER_TEXT, self::field( EventMetaKeys::HEADER_TEXT ) );


		$acento = self::field( EventMetaKeys::ACCENT );
		if ( '' !== self::field( 'evt_accent_follows' ) && strtolower( $acento ) === strtolower( self::field( 'evt_accent_follows' ) ) ) {
			$acento = '';
		}
		update_post_meta( $event_id, EventMetaKeys::ACCENT, $acento );
		foreach ( $listas as $clave => $lista ) {
			update_post_meta( $event_id, $clave, EventMetaKeys::in_list( self::field( $clave ), $lista[0], $lista[1] ) );
		}
		$iconos = self::field( EventMetaKeys::MENU_ICONS );
		update_post_meta( $event_id, EventMetaKeys::MENU_ICONS, '' === $iconos ? '' : '1' );



		$subidas = array(
			self::save_image( $event_id, 'evt_logo', EventMetaKeys::LOGO_ID ),
			self::save_image( $event_id, 'evt_header_banner', EventMetaKeys::HEADER_BANNER_ID, 1920 ),
			self::save_image( $event_id, 'evt_header_bg_image', EventMetaKeys::HEADER_BG_IMAGE_ID ),
			self::save_sponsors( $event_id ),
			self::save_image( $event_id, 'evt_poster', EventMetaKeys::POSTER_ID ),
			self::save_image( $event_id, 'evt_featured', '' ),
		);

		if ( in_array( false, $subidas, true ) ) {
			self::set_flash( 'aviso', 'Se guardó la apariencia, pero alguna imagen no se pudo cambiar y se quedó como estaba. Revise que sea una imagen de la biblioteca —JPG, PNG, WEBP o GIF—, que no pese demasiado y, si es el banner, que tenga al menos 1920 píxeles de ancho.' );
			Shell::leave( $destino );
			return;
		}
		self::set_flash( 'ok', 'Apariencia del evento guardada.' );
		Shell::leave( $destino );
	}











	private static function save_programme_file( int $event_id, string $destino ): void {
		$dentro = self::field( EventMetaKeys::PROGRAMME_EMBED );
		update_post_meta( $event_id, EventMetaKeys::PROGRAMME_EMBED, '' !== $dentro );

		if ( ! self::save_image( $event_id, 'evt_programme_file', EventMetaKeys::PROGRAMME_FILE_ID, 0, true ) ) {
			self::set_flash( 'aviso', 'El programa no se pudo cambiar y se quedó como estaba: tiene que ser un fichero PDF de la biblioteca, y que no pese demasiado.' );
			Shell::leave( $destino );
			return;
		}
		self::set_flash( 'ok', 'Programa en PDF guardado.' );
		Shell::leave( $destino );
	}



















	public static function save_image( int $event_id, string $campo, string $meta_key, int $min_width = 0, bool $pdf = false ): bool {


		if ( ! empty( $_FILES[ $campo . '_file' ]['name'] ) ) {
			$subido = self::upload( $campo . '_file', $event_id, $pdf );
			if ( $subido <= 0 ) {
				return false;
			}
			return self::validate_and_put_image( $event_id, $meta_key, $subido, $min_width, $pdf );
		}

		if ( ! empty( $_POST[ $campo . '_clear' ] ) ) {
			self::put_image( $event_id, $meta_key, 0 );
			return true;
		}

		if ( ! isset( $_POST[ $campo . '_id' ] ) ) {
			return true;
		}
		$elegido = absint( wp_unslash( $_POST[ $campo . '_id' ] ) );


		return self::validate_and_put_image( $event_id, $meta_key, $elegido, $min_width, $pdf );
	}











	private static function validate_and_put_image( int $event_id, string $meta_key, int $attachment_id, int $min_width, bool $pdf = false ): bool {


		$actual = '' === $meta_key ? (int) get_post_thumbnail_id( $event_id ) : (int) get_post_meta( $event_id, $meta_key, true );
		if ( $attachment_id > 0 && $attachment_id === $actual ) {
			return true;
		}
		$vale = $pdf ? self::is_pdf_attachment( $attachment_id ) : self::is_image_attachment( $attachment_id );
		if ( $attachment_id > 0 && ! $vale ) {
			return false;
		}
		if ( $attachment_id > 0 && ! self::image_meets_min_width( $attachment_id, $min_width ) ) {
			return false;
		}

		self::put_image( $event_id, $meta_key, $attachment_id );
		return true;
	}













	private static function put_image( int $event_id, string $meta_key, int $attachment_id ): void {
		if ( '' === $meta_key ) {
			delete_post_thumbnail( $event_id );
			set_post_thumbnail( $event_id, $attachment_id );
			return;
		}

		delete_post_meta( $event_id, $meta_key );
		if ( $attachment_id > 0 ) {
			update_post_meta( $event_id, $meta_key, $attachment_id );
		}
	}












	public static function is_image_attachment( int $attachment_id ): bool {
		return 'attachment' === get_post_type( $attachment_id )
			&& wp_attachment_is_image( $attachment_id )
			&& current_user_can( 'read_post', $attachment_id );
	}







	private static function is_pdf_attachment( int $attachment_id ): bool {
		return 'attachment' === get_post_type( $attachment_id )
			&& 'application/pdf' === get_post_mime_type( $attachment_id )
			&& current_user_can( 'read_post', $attachment_id );
	}











	private static function save_sponsors( int $event_id ): bool {

		$filas = isset( $_POST['evt_sponsor_rows'] ) ? min( 60, absint( wp_unslash( $_POST['evt_sponsor_rows'] ) ) ) : -1;
		if ( $filas < 0 ) {
			return true;
		}
		$logos = array();
		$bien  = true;
		for ( $i = 0; $i < $filas; $i++ ) {
			$campo = 'evt_sponsor_' . $i;
			$id    = 0;
			if ( ! empty( $_FILES[ $campo . '_file' ]['name'] ) ) {
				$id = self::upload( $campo . '_file', $event_id );
			} elseif ( isset( $_POST[ $campo . '_id' ] ) && empty( $_POST[ $campo . '_clear' ] ) ) {
				$id = absint( wp_unslash( $_POST[ $campo . '_id' ] ) );
			}
			if ( $id <= 0 ) {
				continue;
			}
			if ( ! self::is_image_attachment( $id ) ) {
				$bien = false;
				continue;
			}
			$logos[] = array(
				'id'  => $id,
				'url' => isset( $_POST[ 'evt_sponsor_url_' . $i ] ) ? esc_url_raw( wp_unslash( $_POST[ 'evt_sponsor_url_' . $i ] ) ) : '',
			);
		}

		update_post_meta( $event_id, EventMetaKeys::SPONSORS, wp_json_encode( $logos ) );
		return $bien;
	}








	private static function image_meets_min_width( int $attachment_id, int $min_width ): bool {
		if ( $min_width <= 0 ) {
			return true;
		}
		$imagen = wp_get_attachment_image_src( $attachment_id, 'full' );
		return is_array( $imagen ) && (int) $imagen[1] >= $min_width;
	}









	private static function upload( string $campo, int $event_id, bool $pdf = false ): int {
		if ( ! current_user_can( 'upload_files' ) ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$id = media_handle_upload(
			$campo,
			$event_id,
			array(),
			array(


				'test_form' => false,
				'mimes'     => $pdf ? self::PDF_MIMES : self::IMAGE_MIMES,
			)
		);
		return is_wp_error( $id ) ? 0 : (int) $id;
	}







	private static function why( array $errores ): string {
		$textos = array(
			'title'      => 'El evento necesita un título.',
			'days'       => 'Revise los días del evento: alguno no es una fecha del calendario.',
			'date_order' => 'La fecha de fin no puede ser anterior a la de inicio.',
			'start_date' => 'Indique al menos un día del evento.',
			'end_date'   => 'Revise la fecha de fin: no es una fecha del calendario.',
		);
		foreach ( $textos as $clave => $texto ) {
			if ( in_array( $clave, $errores, true ) ) {
				return $texto;
			}
		}
		return 'Revise los datos del evento: hay algo que no se puede guardar.';
	}








	private static function fill_signup( array $m, int $event_id ): array {
		$m['questions'] = Registrations::questions( $event_id );



		$m['q_locked'] = Registrations::has_any( $event_id );


		$cerrada            = SignupForm::closed_because( $event_id );
		$m['signup_status'] = array(
			'open'   => '' === $cerrada,
			'reason' => $cerrada,
			'public' => SignupForm::is_public( $event_id ),
		);
		$m['signup']        = array(
			'open'              => (bool) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_OPEN, true ),
			'start'             => (string) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_START, true ),
			'end'               => (string) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_END, true ),
			'public'            => (bool) get_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_PUBLIC, true ),
			'workshop_open'     => (bool) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_OPEN, true ),
			'workshop_start'    => (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_START, true ),
			'workshop_end'      => (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_END, true ),
			'workshop_max'      => Registrations::max_workshops( $event_id ),
			'workshop_help'     => (string) get_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_HELP, true ),
			'workshop_where'    => SignupForm::workshop_where( $event_id ),
			'workshop_view'     => SignupForm::workshop_view( $event_id ),
			'one_day'           => Registrations::one_day( $event_id ),
			'workshop_optional' => ! WorkshopRule::required( $event_id ),
			'centre_types'      => CentreTypes::of_event( $event_id ),
			'centre_kinds'      => CentreTypes::options(),
			'consent_privacy'   => (string) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_PRIVACY, true ),
			'consent_image'     => (string) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_IMAGE, true ),
			'consent_version'   => (int) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_VERSION, true ),
			'has_signups'       => $m['q_locked'],
		);
		return $m;
	}








	private static function save_signup( int $event_id, string $destino ): void {




		$antes = Registrations::questions( $event_id );
		$ahora = SignupQuestions::with_ids(
			SignupQuestions::read( self::submitted_questions() ),
			static function (): string {
				return bin2hex( random_bytes( 6 ) );
			}
		);

		$rechazo = SignupQuestions::refuse( $antes, $ahora, Registrations::has_any( $event_id ) );
		if ( array() !== $rechazo ) {
			self::set_flash(
				'error',
				'Ya hay personas inscritas, así que a una pregunta se le puede cambiar el rótulo y añadir opciones, '
					. 'pero no cambiarle el tipo ni quitarle una opción: lo ya contestado dejaría de significar lo mismo. '
					. 'Lo demás no se ha guardado.'
			);
			Shell::leave( $destino );
			return;
		}

		$abierta  = self::field( 'evt_signup_open' );
		$talleres = self::field( 'evt_workshop_open' );
		$publica  = self::field( 'evt_signup_public' );

		update_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_OPEN, '' !== $abierta );
		update_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_START, DateRange::iso( self::field( 'evt_signup_start' ) ) );
		update_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_END, DateRange::iso( self::field( 'evt_signup_end' ) ) );
		update_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_PUBLIC, '' !== $publica );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_OPEN, '' !== $talleres );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_START, DateRange::iso( self::field( 'evt_workshop_start' ) ) );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_END, DateRange::iso( self::field( 'evt_workshop_end' ) ) );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_MAX, min( 10, max( 1, (int) self::field( 'evt_workshop_max' ) ) ) );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_WHERE, RegistrationMetaRegistration::sanitize_workshop_where( self::field( 'evt_workshop_where' ) ) );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_VIEW, RegistrationMetaRegistration::sanitize_workshop_view( self::field( 'evt_workshop_view' ) ) );
		$un_dia = self::field( 'evt_workshop_one_day' );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_ONE_DAY, '' !== $un_dia );
		$opcional = self::field( 'evt_workshop_optional' );
		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_OPTIONAL, '' !== $opcional );

		$tipos = isset( $_POST['evt_signup_centre_types'] ) ? (array) wp_unslash( $_POST['evt_signup_centre_types'] ) : array();
		update_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_CENTRE_TYPES, RegistrationMetaRegistration::sanitize_centre_types( $tipos ) );

		update_post_meta( $event_id, RegistrationMetaKeys::WORKSHOP_HELP, sanitize_textarea_field( wp_unslash( (string) ( $_POST['evt_workshop_help'] ?? '' ) ) ) );



		$boton = self::field( EventMetaKeys::SIGNUP_SHOW );
		update_post_meta( $event_id, EventMetaKeys::SIGNUP_SHOW, '' === $boton ? '' : '1' );
		update_post_meta( $event_id, EventMetaKeys::SIGNUP_LABEL, self::field( EventMetaKeys::SIGNUP_LABEL ) );
		update_post_meta( $event_id, EventMetaKeys::SIGNUP_URL, self::field( EventMetaKeys::SIGNUP_URL ) );
		update_post_meta( $event_id, EventMetaKeys::SIGNUP_FORM_ID, max( 0, (int) self::field( EventMetaKeys::SIGNUP_FORM_ID ) ) );

		self::save_consent( $event_id );



		update_post_meta( $event_id, RegistrationMetaKeys::SIGNUP_QUESTIONS, wp_slash( (string) wp_json_encode( $ahora ) ) );
		self::set_flash( 'ok', 'Inscripción del evento guardada.' );
		Shell::leave( $destino );
	}











	private static function save_consent( int $event_id ): void {

		$privacidad = wp_kses_post( wp_unslash( (string) ( $_POST['evt_consent_privacy'] ?? '' ) ) );
		$imagen     = wp_kses_post( wp_unslash( (string) ( $_POST['evt_consent_image'] ?? '' ) ) );


		$antes_privacidad = (string) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_PRIVACY, true );
		$antes_imagen     = (string) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_IMAGE, true );
		$cambia           = $antes_privacidad !== $privacidad || $antes_imagen !== $imagen;

		update_post_meta( $event_id, RegistrationMetaKeys::CONSENT_PRIVACY, $privacidad );
		update_post_meta( $event_id, RegistrationMetaKeys::CONSENT_IMAGE, $imagen );

		if ( $cambia ) {
			update_post_meta(
				$event_id,
				RegistrationMetaKeys::CONSENT_VERSION,
				1 + (int) get_post_meta( $event_id, RegistrationMetaKeys::CONSENT_VERSION, true )
			);
		}
	}











	private static function submitted_questions(): array {

		$ids       = (array) wp_unslash( $_POST['evt_q_id'] ?? array() );
		$rotulos   = (array) wp_unslash( $_POST['evt_q_label'] ?? array() );
		$tipos     = (array) wp_unslash( $_POST['evt_q_type'] ?? array() );
		$opciones  = (array) wp_unslash( $_POST['evt_q_options'] ?? array() );
		$obligadas = (array) wp_unslash( $_POST['evt_q_required'] ?? array() );
		$quitadas  = (array) wp_unslash( $_POST['evt_q_remove'] ?? array() );


		$out = array();
		foreach ( $rotulos as $i => $rotulo ) {
			$out[] = array(
				'id'       => isset( $ids[ $i ] ) ? sanitize_text_field( (string) $ids[ $i ] ) : '',


				'label'    => empty( $quitadas[ $i ] ) ? sanitize_text_field( (string) $rotulo ) : '',
				'type'     => isset( $tipos[ $i ] ) ? sanitize_key( (string) $tipos[ $i ] ) : 'text',
				'options'  => isset( $opciones[ $i ] ) ? sanitize_textarea_field( (string) $opciones[ $i ] ) : '',
				'required' => ! empty( $obligadas[ $i ] ),
			);
		}
		return $out;
	}







	private static function field( string $nombre ): string {

		return trim( sanitize_text_field( wp_unslash( (string) ( $_POST[ $nombre ] ?? '' ) ) ) );
	}










	private static function textarea_field( string $nombre ): string {

		return trim( sanitize_textarea_field( wp_unslash( (string) ( $_POST[ $nombre ] ?? '' ) ) ) );
	}












	private static function flash_key(): string {
		return 'evt_ws_flash_' . get_current_user_id();
	}









	private static function set_flash( string $tipo, string $texto, array $valores = array() ): void {
		set_transient(
			self::flash_key(),
			array(
				'tipo'   => $tipo,
				'texto'  => $texto,
				'values' => $valores,
			),
			MINUTE_IN_SECONDS
		);
	}






	private static function take_flash(): array {
		$vacio = array(
			'tipo'   => '',
			'texto'  => '',
			'values' => array(),
		);
		$flash = get_transient( self::flash_key() );
		delete_transient( self::flash_key() );
		return is_array( $flash ) ? array_merge( $vacio, array_intersect_key( $flash, $vacio ) ) : $vacio;
	}


















	public static function children( int $event_id, bool $papelera = false ): array {
		if ( $event_id <= 0 ) {
			return array();
		}
		return (array) get_posts(
			array(
				'post_type'        => EventPostType::POST_TYPE,
				'post_parent'      => $event_id,
				'post_status'      => $papelera ? array( 'trash' ) : array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'orderby'          => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),

				'numberposts'      => 200,
				'suppress_filters' => false,
			)
		);
	}






	public static function model(): array {
		$m = self::blank();

		if ( ! is_user_logged_in() ) {
			$m['aviso'] = 'Debe iniciar sesión con su usuario para gestionar eventos.';
			return $m;
		}


		$event_id = absint( wp_unslash( $_GET[ self::ARG_EVENT ] ?? 0 ) );
		$pedido   = sanitize_key( wp_unslash( (string) ( $_GET[ self::ARG_PANEL ] ?? '' ) ) );


		$m['trash'] = '' !== sanitize_key( wp_unslash( (string) ( $_GET[ self::ARG_TRASH ] ?? '' ) ) );





		if ( $event_id <= 0 ) {
			return self::blank_event( $m );
		}

		$evento = get_post( $event_id );
		if ( ! $evento instanceof \WP_Post
			|| EventPostType::POST_TYPE !== $evento->post_type
			|| (int) $evento->post_parent > 0 ) {
			$m['aviso'] = 'Ese evento ya no existe. Elija uno en la lista para abrir su taller.';
			return $m;
		}

		$user_id = get_current_user_id();



		if ( ! EventAccess::can_open( $user_id, $event_id ) ) {
			$m['aviso']      = EventAccess::why_not_editable( $user_id, $event_id );
			$m['aviso_tipo'] = 'error';
			return $m;
		}

		return self::fill( $m, $evento, $user_id, $pedido );
	}












	private static function blank_event( array $m ): array {
		$user_id = get_current_user_id();
		if ( ! user_can( $user_id, 'edit_evt_events' ) ) {
			$m['aviso']      = 'Su perfil no puede crear eventos. Elija uno en la lista para abrir su taller.';
			$m['aviso_tipo'] = 'error';
			return $m;
		}

		$m['nuevo']        = true;
		$m['title']        = '';
		$m['panel']        = self::PANEL_SETTINGS;
		$m['panels']       = array();
		$m['flash']        = self::take_flash();
		$m['can_edit']     = true;
		$m['can_publish']  = false;
		$m['can_set_area'] = EventAccess::can_edit_all_areas( $user_id );
		$m['can_upload']   = current_user_can( 'upload_files' );
		$m['status']       = 'draft';
		$m['status_label'] = self::status_label( 'draft' );
		$m['values']       = self::values( 0, (array) $m['flash']['values'] );
		$m['terms']        = self::term_lists( $user_id );

		return $m;
	}






	private static function blank(): array {
		return array(
			'aviso'          => '',
			'aviso_tipo'     => 'aviso',
			'nuevo'          => false,
			'event_id'       => 0,
			'title'          => '',
			'panel'          => self::PANEL_SECTIONS,
			'panels'         => array(),
			'flash'          => array(
				'tipo'   => '',
				'texto'  => '',
				'values' => array(),
			),
			'can_edit'       => false,
			'lock'           => EditLock::none(),
			'archived'       => false,
			'can_archive'    => false,
			'can_unarchive'  => false,
			'can_publish'    => false,
			'can_set_area'   => false,
			'can_upload'     => false,
			'can_edit_css'   => false,
			'can_edit_js'    => false,
			'code'           => array(
				'css' => '',
				'js'  => '',
			),
			'state'          => '',
			'state_label'    => '',
			'dates_text'     => '',
			'venue_text'     => '',
			'status'         => '',
			'status_label'   => '',
			'area_ids'       => array(),
			'foreign_areas'  => array(),
			'view_url'       => '',
			'events_url'     => Shell::url( 'events' ),
			'section_url'    => Shell::url( 'section' ),
			'sections'       => array(),
			'trashed'        => array(),
			'trash'          => false,
			'section_types'  => EventMetaKeys::section_types(),
			'values'         => array(),
			'terms'          => array(),
			'media'          => array(),
			'speakers'       => array(),
			'activities'     => array(),
			'grid'           => array(),
			'workshops'      => array(),
			'venues'         => array(),
			'kinds'          => ProgrammeMetaKeys::activity_kinds(),
			'edit_row'       => 0,
			'edit_values'    => array(),
			'adding'         => false,
			'drawer'         => false,
			'only_workshops' => false,
			'workshop_seats' => array(),
			'signup_status'  => array(),
			'row_trash'      => array(),
			'people'         => array(),
			'people_total'   => 0,
			'people_q'       => '',
			'people_filter'  => '',
			'people_tags'    => array(),
			'people_cols'    => Participants::columns(),
			'questions'      => array(),
			'q_types'        => RegistrationMetaKeys::question_types(),
			'q_locked'       => false,
			'signup'         => array(),
			'form_id'        => 0,
			'centres'        => array(),
			'attendance'     => array(),
		);
	}










	private static function fill( array $m, \WP_Post $evento, int $user_id, string $pedido ): array {
		$event_id = (int) $evento->ID;



		$inscritos = Participants::rows( $event_id );
		$paneles   = self::panels( $event_id, $user_id, $inscritos );
		$css_ok    = EventAccess::can_edit_custom_css( $user_id, $event_id );
		$js_ok     = EventAccess::can_edit_custom_js( $user_id, $event_id );

		$m['event_id'] = $event_id;
		$m['title']    = (string) $evento->post_title;
		$m['panels']   = $paneles;
		$m['panel']    = isset( $paneles[ $pedido ] ) ? $pedido : self::PANEL_SECTIONS;
		$m['flash']    = self::take_flash();
		$m['can_edit'] = EventAccess::can_edit( $user_id, $event_id );
		$m['archived'] = EventAccess::is_archived( $event_id );




		$m['lock'] = EditLock::status( $event_id, (bool) $m['can_edit'] );
		if ( (int) $m['lock']['owner'] > 0 ) {
			$m['can_edit'] = false;
		}






		$libre              = 0 === (int) $m['lock']['owner'];
		$m['can_archive']   = $libre && ! $m['archived'] && EventAccess::can_archive( $user_id, $event_id );
		$m['can_unarchive'] = $libre && $m['archived'] && EventAccess::can_unarchive( $user_id );
		$m['can_publish']   = EventAccess::can_publish( $user_id, $event_id );
		$m['can_set_area']  = EventAccess::can_edit_all_areas( $user_id );
		$m['can_upload']    = current_user_can( 'upload_files' );
		$m['can_edit_css']  = $css_ok;
		$m['can_edit_js']   = $js_ok;


		$m['code']            = array(
			'css' => $css_ok ? self::meta( $event_id, EventMetaKeys::CUSTOM_CSS ) : '',
			'js'  => $js_ok ? self::meta( $event_id, EventMetaKeys::CUSTOM_JS ) : '',
		);
		$m['view_url']        = (string) get_permalink( $evento );
		$m['future_url']      = self::future_url( (int) $evento->ID );
		$m['status']          = (string) $evento->post_status;
		$m['status_label']    = self::status_label( (string) $evento->post_status );
		$m['state']           = EventState::of(
			self::meta( $event_id, EventMetaKeys::START_DATE ),
			self::meta( $event_id, EventMetaKeys::END_DATE ),
			current_time( 'Y-m-d' )
		);
		$m['state_label']     = EventState::label( (string) $m['state'] );
		$m['dates_text']      = DateRange::text( self::meta( $event_id, EventMetaKeys::DAYS ), self::meta( $event_id, EventMetaKeys::START_DATE ), self::meta( $event_id, EventMetaKeys::END_DATE ) );
		$m['venue_text']      = self::meta( $event_id, EventMetaKeys::VENUE );
		$m['area_ids']        = EventAccess::post_areas( $event_id );
		$foreign_ids          = EventAccess::can_edit_all_areas( $user_id ) ? array() : array_diff( $m['area_ids'], EventAccess::scope_areas( $user_id ) );
		$all_labels           = EventTaxonomies::area_options( 0, true );
		$m['foreign_areas']   = array_values( array_intersect_key( $all_labels, array_flip( $foreign_ids ) ) );
		$m['sections']        = self::section_rows( $event_id );
		$m['trashed']         = self::section_rows( $event_id, true );
		$m['values']          = self::values( $event_id, (array) $m['flash']['values'] );
		$m['terms']           = self::term_lists( $user_id );
		$m['media']           = array(
			'logo'          => (int) self::meta( $event_id, EventMetaKeys::LOGO_ID ),
			'header_banner' => (int) self::meta( $event_id, EventMetaKeys::HEADER_BANNER_ID ),
			'header_bg'     => (int) self::meta( $event_id, EventMetaKeys::HEADER_BG_IMAGE_ID ),
			'programme'     => (int) self::meta( $event_id, EventMetaKeys::PROGRAMME_FILE_ID ),
			'sponsors'      => (array) json_decode( (string) self::meta( $event_id, EventMetaKeys::SPONSORS ), true ),
			'poster'        => (int) self::meta( $event_id, EventMetaKeys::POSTER_ID ),
			'featured'      => (int) get_post_thumbnail_id( $event_id ),
		);
		$m['programme_embed'] = (bool) get_post_meta( $event_id, EventMetaKeys::PROGRAMME_EMBED, true );

		return self::fill_signup( self::fill_programme( $m, $event_id, $inscritos ), $event_id );
	}














	private static function fill_programme( array $m, int $event_id, array $inscritos ): array {

		$m['edit_row']       = absint( wp_unslash( $_GET[ self::ARG_ROW ] ?? 0 ) );
		$m['adding']         = '' !== sanitize_key( wp_unslash( (string) ( $_GET[ self::ARG_NEW ] ?? '' ) ) );
		$m['only_workshops'] = 'talleres' === sanitize_key( wp_unslash( (string) ( $_GET[ self::ARG_ONLY ] ?? '' ) ) );
		$m['people_q']       = sanitize_text_field( wp_unslash( (string) ( $_GET[ self::ARG_Q ] ?? '' ) ) );
		$m['people_filter']  = sanitize_text_field( wp_unslash( (string) ( $_GET[ self::ARG_WORKSHOP ] ?? '' ) ) );


		$ponentes = Programme::speakers( $event_id );

		$fotos = array_filter( array_map( 'get_post_thumbnail_id', $ponentes ) );
		if ( $fotos ) {
			_prime_post_caches( $fotos, false, true );
		}
		foreach ( $ponentes as $indice => $ponente ) {
			$fila            = Programme::speaker_row( $ponente );
			$fila['first']   = 0 === $indice;
			$fila['last']    = false;
			$m['speakers'][] = $fila;
		}
		$ultimo = count( (array) $m['speakers'] ) - 1;
		if ( $ultimo >= 0 ) {
			$m['speakers'][ $ultimo ]['last'] = true;
		}

		foreach ( Programme::activities( $event_id ) as $actividad ) {
			$m['activities'][] = Programme::activity_row( $actividad );
		}
		foreach ( Programme::workshops( $event_id ) as $taller ) {
			$fila = Programme::activity_row( $taller );


			$fila['taken']                            = Registrations::taken( $event_id, (int) $fila['id'] );
			$fila['free']                             = $fila['seats'] > 0 ? max( 0, (int) $fila['seats'] - (int) $fila['taken'] ) : null;
			$m['workshops'][]                         = $fila;
			$m['workshop_seats'][ (int) $fila['id'] ] = array(
				'taken' => (int) $fila['taken'],
				'seats' => (int) $fila['seats'],
			);
		}

		$m['grid']   = Programme::grid( $event_id );
		$m['venues'] = Programme::venues( $event_id );




		foreach ( array_merge( Programme::speakers( $event_id, true ), Programme::activities( $event_id, true ) ) as $ficha ) {
			$m['row_trash'][] = array(
				'id'    => (int) $ficha->ID,
				'title' => (string) $ficha->post_title,
				'kind'  => SpeakerPostType::POST_TYPE === $ficha->post_type ? 'Ponente' : 'Actividad',
			);
		}

		$m['edit_values'] = self::row_values( $event_id, (int) $m['edit_row'], (string) $m['panel'] );
		$m['edit_values'] = self::copy_values( $event_id, (string) $m['panel'], (array) $m['edit_values'] );
		if ( self::PANEL_PEOPLE === $m['panel'] && true === $m['adding'] && array() === $m['edit_values'] ) {
			$m['edit_values'] = self::blank_registration( (array) $m['flash']['values'] );
		}
		if ( self::PANEL_PEOPLE === $m['panel'] && array() !== $m['edit_values'] ) {
			$m['centres'] = Registrations::centres();
		}



		$m['drawer'] = true === $m['adding'] || array() !== $m['edit_values'];

		$todos             = $inscritos;
		$m['people_total'] = count( $todos );
		$m['people_tags']  = Participants::workshops( $todos );
		$m['people']       = Participants::filter( $todos, (string) $m['people_q'], (string) $m['people_filter'] );
		$m['people_cols']  = Participants::columns( $todos );
		$m['form_id']      = (int) self::meta( $event_id, EventMetaKeys::SIGNUP_FORM_ID );

		if ( self::PANEL_ATTENDANCE === $m['panel'] ) {
			$taller = absint( $m['people_filter'] );
			$puntos = array();
			foreach ( Attendance::points( $event_id ) as $punto ) {
				$punto['url'] = Attendance::url( $event_id, $punto );
				$puntos[]     = $punto;
			}
			$m['attendance'] = array(
				'points'    => $puntos,
				'rows'      => Attendance::rows( $event_id, $taller ),
				'workshop'  => $taller,
				'workshops' => Registrations::workshop_labels( $event_id ),
				'has_page'  => SignupForm::page( $event_id ) > 0,
			);
		}

		return $m;
	}













	private static function copy_values( int $event_id, string $panel, array $values ): array {

		$copia = absint( wp_unslash( $_GET[ self::ARG_COPY ] ?? 0 ) );
		if ( self::PANEL_PROGRAMME !== $panel || array() !== $values || $copia <= 0 ) {
			return $values;
		}
		$original = self::row_values( $event_id, $copia, $panel );

		return array() === $original ? array() : array_merge( $original, array( 'id' => 0 ) );
	}














	private static function row_values( int $event_id, int $row_id, string $panel ): array {
		if ( $row_id <= 0 ) {
			return array();
		}
		$post = get_post( $row_id );
		if ( ! $post instanceof \WP_Post || (int) $post->post_parent !== $event_id ) {
			return array();
		}
		if ( self::PANEL_SPEAKERS === $panel && SpeakerPostType::POST_TYPE === $post->post_type ) {
			return Programme::speaker_row( $post );
		}
		if ( ActivityPostType::POST_TYPE === $post->post_type ) {
			return Programme::activity_row( $post );
		}
		if ( self::PANEL_PEOPLE === $panel && Registrations::belongs( $event_id, $row_id ) ) {
			$meta = Registrations::meta( $row_id );
			return array(
				'id'          => $row_id,
				'tax_id'      => $meta[ RegistrationMetaKeys::REG_TAX_ID ],
				'name'        => $meta[ RegistrationMetaKeys::REG_NAME ],
				'surname'     => $meta[ RegistrationMetaKeys::REG_SURNAME ],
				'email'       => $meta[ RegistrationMetaKeys::REG_EMAIL ],
				'phone'       => $meta[ RegistrationMetaKeys::REG_PHONE ],
				'centre'      => $meta[ RegistrationMetaKeys::REG_CENTRE ],
				'centre_code' => $meta[ RegistrationMetaKeys::REG_CENTRE_CODE ],
				'workshops'   => Registrations::workshops_of( $row_id ),
				'answers'     => Registrations::answers( $row_id ),
			);
		}
		return array();
	}







	private static function blank_registration( array $tecleado ): array {
		$vacia = array(
			'id'          => 0,
			'tax_id'      => '',
			'name'        => '',
			'surname'     => '',
			'email'       => '',
			'phone'       => '',
			'centre'      => '',
			'centre_code' => (string) ( $tecleado['centre'] ?? '' ),
			'workshops'   => array(),
			'answers'     => array(),
		);
		foreach ( array( 'tax_id', 'name', 'surname', 'email', 'phone' ) as $clave ) {
			$vacia[ $clave ] = (string) ( $tecleado[ $clave ] ?? '' );
		}
		return $vacia;
	}







	private static function status_label( string $status ): string {
		$objeto = get_post_status_object( $status );
		return null !== $objeto ? (string) $objeto->label : $status;
	}








	private static function meta( int $post_id, string $clave ): string {
		return (string) get_post_meta( $post_id, $clave, true );
	}








	private static function values( int $event_id, array $tecleado ): array {
		$guardado = array(



			self::FIELD_TITLE               => $event_id > 0 ? (string) get_the_title( $event_id ) : '',
			self::FIELD_SLUG                => $event_id > 0 ? (string) get_post_field( 'post_name', $event_id ) : '',
			self::FIELD_AREA                => implode( ',', EventAccess::post_areas( $event_id ) ),
			self::FIELD_TYPE                => (string) self::first_term( $event_id, EventTaxonomies::TYPE ),
			self::FIELD_COURSE              => (string) self::first_term( $event_id, EventTaxonomies::COURSE ),
			EventMetaKeys::TAGLINE          => self::meta( $event_id, EventMetaKeys::TAGLINE ),
			EventMetaKeys::HASHTAG          => self::meta( $event_id, EventMetaKeys::HASHTAG ),
			EventMetaKeys::INTRO            => self::meta( $event_id, EventMetaKeys::INTRO ),
			EventMetaKeys::START_DATE       => self::meta( $event_id, EventMetaKeys::START_DATE ),
			EventMetaKeys::END_DATE         => self::meta( $event_id, EventMetaKeys::END_DATE ),


			EventMetaKeys::DAYS             => '' !== self::meta( $event_id, EventMetaKeys::DAYS )
				? self::meta( $event_id, EventMetaKeys::DAYS )
				: implode( ',', DateRange::between( self::meta( $event_id, EventMetaKeys::START_DATE ), self::meta( $event_id, EventMetaKeys::END_DATE ) ) ),
			EventMetaKeys::VENUE            => self::meta( $event_id, EventMetaKeys::VENUE ),
			EventMetaKeys::SIGNUP_SHOW      => '' === self::meta( $event_id, EventMetaKeys::SIGNUP_SHOW ) ? '' : '1',
			EventMetaKeys::SIGNUP_LABEL     => self::meta( $event_id, EventMetaKeys::SIGNUP_LABEL ),
			EventMetaKeys::SIGNUP_URL       => self::meta( $event_id, EventMetaKeys::SIGNUP_URL ),
			EventMetaKeys::SIGNUP_FORM_ID   => self::meta( $event_id, EventMetaKeys::SIGNUP_FORM_ID ),
			EventMetaKeys::HEADER_BG        => self::meta( $event_id, EventMetaKeys::HEADER_BG ),
			EventMetaKeys::HEADER_TEXT      => self::meta( $event_id, EventMetaKeys::HEADER_TEXT ),
			EventMetaKeys::ACCENT           => self::meta( $event_id, EventMetaKeys::ACCENT ),
			EventMetaKeys::TITLE_FONT       => self::meta( $event_id, EventMetaKeys::TITLE_FONT ),
			EventMetaKeys::BODY_FONT        => self::meta( $event_id, EventMetaKeys::BODY_FONT ),
			EventMetaKeys::IMAGE_SHAPE      => self::meta( $event_id, EventMetaKeys::IMAGE_SHAPE ),
			EventMetaKeys::SEPARATOR        => self::meta( $event_id, EventMetaKeys::SEPARATOR ),
			EventMetaKeys::PROGRAMME_LAYOUT => self::meta( $event_id, EventMetaKeys::PROGRAMME_LAYOUT ),
			EventMetaKeys::MENU_ICONS       => '' === self::meta( $event_id, EventMetaKeys::MENU_ICONS ) ? '' : '1',
		);



		return array_merge( $guardado, array_intersect_key( $tecleado, $guardado ) );
	}








	private static function first_term( int $event_id, string $taxonomy ): int {
		$ids = wp_get_post_terms( $event_id, $taxonomy, array( 'fields' => 'ids' ) );
		return is_array( $ids ) ? (int) ( $ids[0] ?? 0 ) : 0;
	}







	private static function term_lists( int $user_id ): array {
		return array(

			'area'   => EventTaxonomies::area_options( $user_id ),

			'tree'   => EventTaxonomies::area_tree_for( $user_id ),
			'type'   => self::term_options( EventTaxonomies::TYPE ),
			'course' => self::term_options( EventTaxonomies::COURSE ),
		);
	}







	private static function term_options( string $taxonomy ): array {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'fields'     => 'id=>name',
			)
		);
		return is_array( $terms ) ? $terms : array();
	}








	private static function section_rows( int $event_id, bool $papelera = false ): array {
		$hijas = array_values( self::children( $event_id, $papelera ) );
		$total = count( $hijas );
		$tipos = EventMetaKeys::section_types();
		$filas = array();

		foreach ( $hijas as $i => $hija ) {
			$tipo = self::meta( (int) $hija->ID, EventMetaKeys::SECTION_TYPE );

			$filas[] = array(
				'id'           => (int) $hija->ID,
				'order'        => $i + 1,
				'type'         => $tipo,
				'type_label'   => (string) ( $tipos[ $tipo ] ?? 'Sin tipo' ),
				'icon'         => SectionIcons::of( (int) $hija->ID ),
				'home_hidden'  => (bool) get_post_meta( (int) $hija->ID, EventMetaKeys::HOME_HIDDEN, true ),
				'menu_hidden'  => (bool) get_post_meta( (int) $hija->ID, EventMetaKeys::MENU_HIDDEN, true ),
				'own_look'     => PageForm::own_look( (int) $hija->ID ),
				'title'        => (string) $hija->post_title,
				'slug'         => (string) $hija->post_name,
				'status'       => (string) $hija->post_status,
				'status_label' => self::status_label( (string) $hija->post_status ),
				'published'    => 'publish' === $hija->post_status,
				'edit_url'     => Shell::url(
					'section',
					array(
						self::ARG_EVENT   => $event_id,
						self::ARG_SECTION => (int) $hija->ID,
					)
				),



				'view_url'     => 'publish' === (string) $hija->post_status
					? (string) get_permalink( $hija )
					: (string) get_preview_post_link( $hija ),
				'first'        => 0 === $i,
				'last'         => $i === $total - 1,
			);
		}
		return $filas;
	}







	public static function render( $atts = array() ): string {
		unset( $atts );
		Assets::enqueue();
		$m = self::model();






		if ( in_array( (string) $m['panel'], array( self::PANEL_LOOK, self::PANEL_SPEAKERS, self::PANEL_PROGRAMME ), true ) && true === $m['can_upload'] ) {
			wp_enqueue_media( array( 'post' => (int) $m['event_id'] ) );
		}



		return EditLock::render( EditLock::claim( (array) $m['lock'] ) ) . EventWorkspaceView::html( $m );
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Domain\DateRange;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;










if ( ! class_exists( 'Evt\PublicFront\View\PanelParts', false ) ) {
final class PanelParts {










	public const SVG = array(
		'svg'  => array(
			'viewbox'     => true,
			'width'       => true,
			'height'      => true,
			'aria-hidden' => true,
			'focusable'   => true,
		),
		'path' => array(
			'fill' => true,
			'd'    => true,
		),
	);





















	public static function drawer( string $titulo, string $cuerpo, string $cerrar, array $flash = array(), bool $abierto = true, bool $edita = false ): string {
		ob_start();
		?>
		<a class="evt-cajon-fondo" href="<?php echo esc_url( $cerrar ); ?>" tabindex="-1" aria-hidden="true" data-evt-cerrar-cajon <?php echo $abierto ? '' : 'hidden'; ?>></a>
		<section class="evt-cajon" role="dialog" aria-modal="true" aria-labelledby="evt-cajon-titulo" data-evt-cajon<?php echo $edita ? ' data-evt-cajon-edita' : ''; ?> <?php echo $abierto ? '' : 'hidden'; ?>>
			<header class="evt-cajon__cabecera">
				<h2 class="evt-cajon__titulo" id="evt-cajon-titulo"><?php echo esc_html( $titulo ); ?></h2>
				<a class="evt-cajon__cerrar" href="<?php echo esc_url( $cerrar ); ?>" aria-label="Cerrar sin guardar" data-evt-cerrar-cajon>&times;</a>
			</header>
			<div class="evt-cajon__cuerpo">
				<?php if ( 'error' === (string) ( $flash['tipo'] ?? '' ) && '' !== (string) ( $flash['texto'] ?? '' ) ) : ?>
					<?php echo Shell::notice( 'error', (string) $flash['texto'] );?>
				<?php endif; ?>
				<?php echo $cuerpo;?>
			</div>
		</section>
		<?php
		return (string) ob_get_clean();
	}











	public static function save_bar( string $rotulo ): string {
		ob_start();
		?>
		<div class="evt-guardar" data-evt-guardar>
			<span class="evt-guardar__estado" data-evt-guardar-estado aria-live="polite"></span>
			<span class="evt-guardar__botones">
				<button class="<?php echo esc_attr( Assets::button_class() ); ?>" type="reset" data-evt-guardar-descartar hidden>Descartar</button>
				<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit"><?php echo esc_html( $rotulo ); ?></button>
			</span>
		</div>
		<?php
		return (string) ob_get_clean();
	}
















	public static function action( array $m, int $id, string $op, string $icono, string $titulo, string $clases, string $panel, bool $apagado = false, string $confirmar = '', string $id_field = EventWorkspace::FIELD_ROW ): string {
		$pregunta = '' !== $confirmar ? ' data-evt-confirm="' . esc_attr( $confirmar ) . '"' : '';

		ob_start();
		?>
		<form class="evt-accion" method="post" action=""<?php echo $pregunta;?>>
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op, $id ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( $id_field ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />
			<?php if ( '' !== $panel ) : ?>
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::ARG_PANEL ); ?>" value="<?php echo esc_attr( $panel ); ?>" />
			<?php endif; ?>
			<button type="submit" class="<?php echo esc_attr( $clases . ' evt-icono' ); ?>"
				title="<?php echo esc_attr( $titulo ); ?>" data-bs-toggle="tooltip"
				<?php disabled( $apagado, true ); ?>>
				<?php echo wp_kses( Shell::icon( $icono ), self::SVG ); ?>
				<span class="screen-reader-text"><?php echo esc_html( $titulo ); ?></span>
			</button>
		</form>
		<?php
		return (string) ob_get_clean();
	}










	public static function icon_link( string $url, string $icono, string $titulo, string $clases = '' ): string {
		if ( '' === $url ) {
			return '';
		}
		$clases = trim( Assets::button_class() . ' evt-mini evt-icono ' . $clases );

		return '<a class="' . esc_attr( $clases ) . '" href="' . esc_url( $url ) . '"'
			. ' title="' . esc_attr( $titulo ) . '" data-bs-toggle="tooltip">'
			. wp_kses( Shell::icon( $icono ), self::SVG )
			. '<span class="screen-reader-text">' . esc_html( $titulo ) . '</span></a>';
	}















	public static function switch_face( bool $on, string $off, string $label, string $attrs = '' ): string {
		return '<span class="evt-switch-txt evt-switch-txt--off" aria-hidden="true">' . esc_html( $off ) . '</span>'
			. '<input type="checkbox" class="evt-switch-input"' . $attrs . ( $on ? ' checked' : '' ) . ' />'
			. '<span class="evt-switch-pista" aria-hidden="true"></span>'
			. '<span class="evt-switch-txt evt-switch-txt--on" aria-hidden="true">' . esc_html( $label ) . '</span>';
	}























	public static function publish_switch( bool $publicado, array $campos, string $nonce, string $campo, bool $historico = false ): string {
		$rotulo = $publicado ? 'Despublicar este evento' : 'Publicar este evento';
		if ( $historico ) {
			$motivo = 'Es histórico: se queda como está, publicado o en borrador.';
			return '<span class="evt-switch evt-switch--fijo"><label class="evt-switch-caja" title="' . esc_attr( $motivo ) . '" data-bs-toggle="tooltip">'
				. self::switch_face( $publicado, 'Borrador', 'Publicado', ' disabled' )
				. '<span class="screen-reader-text">' . esc_html( $motivo ) . '</span></label></span>';
		}

		ob_start();
		?>
		<form class="evt-accion evt-switch" method="post" action="">
			<?php wp_nonce_field( $nonce, $campo, false ); ?>
			<?php foreach ( $campos as $nombre => $valor ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $nombre ); ?>" value="<?php echo esc_attr( $valor ); ?>" />
			<?php endforeach; ?>
			<label class="evt-switch-caja" title="<?php echo esc_attr( $rotulo ); ?>" data-bs-toggle="tooltip">
				<?php echo self::switch_face( $publicado, 'Borrador', 'Publicado', ' data-evt-switch' );?>
				<span class="screen-reader-text"><?php echo esc_html( $rotulo ); ?></span>
			</label>
			<button type="submit" class="<?php echo esc_attr( Assets::button_class() . ' evt-mini evt-switch-boton' ); ?>"><?php echo esc_html( $publicado ? 'Despublicar' : 'Publicar' ); ?></button>
		</form>
		<?php
		return (string) ob_get_clean();
	}











	public static function trash_link( array $m, string $panel ): string {
		$filas = (array) $m['row_trash'];
		if ( array() === $filas ) {
			return '';
		}
		$mini = Assets::button_class() . ' evt-mini';

		ob_start();
		?>
		<details class="evt-tarjeta">
			<summary><?php echo esc_html( sprintf( 'Papelera (%d)', count( $filas ) ) ); ?></summary>
			<p class="evt-sub">Nada se ha perdido. Al restaurar una ficha vuelve donde estaba, con sus datos.</p>
			<div class="evt-tabla-caja">
				<table class="evt-tabla">
					<thead>
						<tr>
							<th scope="col">Qué era</th>
							<th scope="col">Título</th>
							<th scope="col">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $filas as $fila ) : ?>
							<tr>
								<td data-rotulo="Qué era"><?php echo esc_html( (string) $fila['kind'] ); ?></td>
								<td data-rotulo="Título"><?php echo esc_html( '' !== trim( (string) $fila['title'] ) ? (string) $fila['title'] : '(sin título)' ); ?></td>
								<td data-rotulo="Acciones">
									<?php
									$boton = self::action( $m, (int) $fila['id'], 'row_restore', 'restaurar', 'Restaurar esta ficha', $mini, $panel );
									echo $boton;
									?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</details>
		<?php
		return (string) ob_get_clean();
	}







	public static function day( string $fecha ): string {
		if ( '' === $fecha ) {
			return 'Sin día asignado';
		}
		$marca = strtotime( $fecha . ' 12:00:00' );
		if ( false === $marca ) {
			return $fecha;
		}
		return (string) wp_date( 'l j \d\e F \d\e Y', $marca );
	}















	public static function date_input( string $id, string $name, string $ymd, string $more = '' ): string {
		return sprintf(
			'<input type="date" id="%1$s" name="%2$s" value="%3$s" %4$s/>',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( DateRange::iso( $ymd ) ),
			$more
		);
	}












	public static function time_input( string $id, string $name, string $hour ): string {
		return sprintf(
			'<input type="time" id="%1$s" name="%2$s" value="%3$s" />',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( $hour )
		);
	}








	public static function slot( string $start, string $end ): string {
		if ( '' === $start ) {
			return '—';
		}
		return '' === $end ? $start : $start . ' – ' . $end;
	}









	private const MEDIA_IMAGE = array(
		'class'   => '',
		'what'    => 'la imagen',
		'button'  => 'Usar esta imagen',
		'choose'  => 'Elija una imagen',
		'drag'    => 'arrástrela',
		'formats' => 'JPG, PNG, WEBP o GIF',
		'empty'   => 'Todavía no hay ninguna imagen puesta.',
		'clear'   => 'Quitar esta imagen al guardar',
		'upload'  => 'Subir una imagen desde su equipo',
		'accept'  => 'image/jpeg,image/png,image/webp,image/gif',
	);






	private const MEDIA_PDF = array(
		'class'   => ' evt-media--fichero',
		'what'    => 'el PDF',
		'button'  => 'Usar este PDF',
		'choose'  => 'Elija un PDF',
		'drag'    => 'arrástrelo',
		'formats' => 'Un fichero PDF',
		'empty'   => 'Todavía no hay ningún PDF puesto.',
		'clear'   => 'Quitar este PDF al guardar',
		'upload'  => 'Subir el PDF desde su equipo',
		'accept'  => 'application/pdf',
	);

























	public static function media_field( array $args ): string {
		$f = self::media_settings( $args );

		ob_start();
		?>
		<div class="<?php echo esc_attr( 'evt-form-campo evt-media' . $f['t']['class'] ); ?>" data-evt-media data-evt-media-type="<?php echo esc_attr( $f['type'] ); ?>"
			data-evt-media-min-width="<?php echo esc_attr( (string) $f['min_width'] ); ?>"
			data-evt-media-title="<?php echo esc_attr( $f['title'] ); ?>" data-evt-media-button="<?php echo esc_attr( $f['t']['button'] ); ?>">
			<span class="evt-media-rotulo"><?php echo esc_html( $f['label'] ); ?></span>
			<?php if ( '' !== $f['help'] ) : ?>
				<small class="evt-media-ayuda"><?php echo esc_html( $f['help'] ); ?></small>
			<?php endif; ?>

			<?php ?>
			<input type="hidden" id="<?php echo esc_attr( $f['id'] ); ?>" name="<?php echo esc_attr( $f['name'] ); ?>"
				value="<?php echo esc_attr( (string) $f['file_id'] ); ?>" autocomplete="off" data-evt-media-value />

			<div class="evt-media-marco">
				<?php echo self::media_card( $f );?>
				<?php echo self::media_empty( $f );?>
				<?php if ( $f['can_load'] ) : ?>
					<span class="evt-media-progreso" data-evt-media-progress hidden><span data-evt-media-bar></span></span>
				<?php endif; ?>
			</div>

			<?php if ( $f['can_load'] ) : ?>
				<p class="evt-media-estado" data-evt-media-status aria-live="polite"></p>
			<?php endif; ?>
			<?php if ( $f['can_clear'] ) : ?>
				<p class="evt-media-deshacer" data-evt-media-undo hidden>
					<span id="<?php echo esc_attr( $f['id'] . '-deshacer' ); ?>">Se quitará al guardar.</span>
					<button type="button" data-evt-media-restore aria-describedby="<?php echo esc_attr( $f['id'] . '-deshacer' ); ?>">Deshacer</button>
				</p>
			<?php endif; ?>

			<?php echo self::media_fallback( $f );?>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	private static function media_settings( array $args ): array {
		$f    = wp_parse_args(
			$args,
			array(
				'name'      => '',
				'id'        => '',
				'label'     => '',
				'help'      => '',
				'file'      => array(),
				'can_load'  => false,
				'can_clear' => false,
				'min_width' => 0,
				'type'      => 'image',
				'title'     => '',
				'empty'     => '',
				'fallback'  => '',
			)
		);
		$file = wp_parse_args(
			(array) $f['file'],
			array(
				'id'     => 0,
				'url'    => '',
				'name'   => '',
				'width'  => 0,
				'height' => 0,
			)
		);

		$t = 'application/pdf' === $f['type'] ? self::MEDIA_PDF : self::MEDIA_IMAGE;
		if ( (int) $f['min_width'] > 0 ) {
			$t['formats'] .= ' · al menos ' . (int) $f['min_width'] . ' px de ancho';
		}
		$own_empty = '' !== (string) $f['empty'];
		if ( $own_empty ) {
			$t['empty'] = (string) $f['empty'];
		}

		$size = '';
		if ( (int) $file['width'] > 0 && (int) $file['height'] > 0 ) {
			$size = (int) $file['width'] . ' × ' . (int) $file['height'] . ' px';
		}
		$id = '' !== (string) $f['id'] ? (string) $f['id'] : (string) $f['name'];

		return array(
			'name'      => (string) $f['name'],
			'id'        => sanitize_html_class( $id ),
			'label'     => (string) $f['label'],
			'help'      => (string) $f['help'],
			'title'     => '' !== (string) $f['title'] ? (string) $f['title'] : (string) $f['label'],
			'type'      => (string) $f['type'],
			'min_width' => (int) $f['min_width'],
			'can_load'  => (bool) $f['can_load'],
			'can_clear' => (bool) $f['can_clear'],
			'fallback'  => (string) $f['fallback'],
			'file_id'   => (int) $file['id'],
			'url'       => (string) $file['url'],
			'file_name' => (string) $file['name'],
			'size'      => $size,
			'set'       => '' !== (string) $file['url'],
			'own_empty' => $own_empty,
			't'         => $t,
		);
	}







	private static function media_card( array $f ): string {
		$what = $f['t']['what'];

		ob_start();
		?>
		<div class="evt-media-ficha" data-evt-media-card <?php echo esc_attr( $f['set'] ? '' : 'hidden' ); ?>>
			<span class="evt-media-lienzo">
				<img class="evt-media-miniatura" data-evt-media-thumb src="<?php echo esc_url( $f['url'] ); ?>" alt="" />
				<?php if ( $f['can_clear'] ) : ?>
					<button type="button" class="evt-media-quitar" data-evt-media-clear data-evt-media-actions hidden
						title="<?php echo esc_attr( 'Quitar ' . $what ); ?>" aria-label="<?php echo esc_attr( 'Quitar ' . $what . ' de: ' . $f['label'] ); ?>">
						<?php echo wp_kses( Shell::icon( 'cerrar' ), self::SVG ); ?>
					</button>
				<?php endif; ?>
				<?php if ( $f['can_load'] ) : ?>
					<span class="evt-media-sobre">
						<button type="button" class="evt-media-reemplazar" data-evt-media-pick data-evt-media-actions hidden
							aria-label="<?php echo esc_attr( 'Reemplazar ' . $what . ' de: ' . $f['label'] ); ?>">
							<?php echo wp_kses( Shell::icon( 'reemplazar' ), self::SVG ); ?>
							Reemplazar
						</button>
					</span>
				<?php endif; ?>
			</span>
			<span class="evt-media-datos">
				<strong data-evt-media-name><?php echo esc_html( $f['file_name'] ); ?></strong>
				<small data-evt-media-size><?php echo esc_html( $f['size'] ); ?></small>
			</span>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	private static function media_empty( array $f ): string {
		ob_start();
		?>
		<div class="evt-media-hueco" data-evt-media-empty <?php echo esc_attr( $f['set'] ? 'hidden' : '' ); ?>>
			<?php if ( $f['can_load'] ) : ?>
				<?php ?>
				<button type="button" class="evt-media-zona" data-evt-media-pick data-evt-media-actions hidden>
					<span class="evt-media-zona-icono"><?php echo wp_kses( Shell::icon( 'cargar' ), self::SVG ); ?></span>
					<span><strong><?php echo esc_html( $f['t']['choose'] ); ?></strong> <?php echo esc_html( 'o ' . $f['t']['drag'] . ' aquí' ); ?><span class="screen-reader-text"><?php echo esc_html( ' (' . $f['label'] . ')' ); ?></span></span>
					<small><?php echo esc_html( $f['t']['formats'] ); ?></small>
				</button>
			<?php endif; ?>
			<p class="<?php echo esc_attr( 'evt-media-vacia' . ( $f['own_empty'] ? ' evt-media-vacia--propia' : '' ) ); ?>"><?php echo esc_html( $f['t']['empty'] ); ?></p>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	private static function media_fallback( array $f ): string {
		if ( '' === $f['fallback'] ) {
			return '';
		}
		$id = $f['id'];

		ob_start();
		?>
		<noscript>
			<?php if ( $f['set'] && $f['can_clear'] ) : ?>
				<label for="<?php echo esc_attr( $id . '-clear' ); ?>">
					<input type="checkbox" id="<?php echo esc_attr( $id . '-clear' ); ?>" name="<?php echo esc_attr( $f['fallback'] . '_clear' ); ?>" value="1" />
					<?php echo esc_html( $f['t']['clear'] ); ?>
				</label>
			<?php endif; ?>
			<label for="<?php echo esc_attr( $id . '-file' ); ?>"><?php echo esc_html( $f['t']['upload'] ); ?></label>
			<input type="file" id="<?php echo esc_attr( $id . '-file' ); ?>" name="<?php echo esc_attr( $f['fallback'] . '_file' ); ?>"
				accept="<?php echo esc_attr( $f['t']['accept'] ); ?>" <?php disabled( ! $f['can_load'], true ); ?> />
		</noscript>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\View;

use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;










if ( ! class_exists( 'Evt\PublicFront\View\EventSpeakersPanel', false ) ) {
final class EventSpeakersPanel {







	public static function html( array $m ): string {
		$filas = (array) $m['speakers'];

		ob_start();
		?>
		<div class="evt-panel-cabecera">
			<div>
				<h2 class="evt-panel-titulo">Ponentes</h2>
				<p class="evt-sub">En este orden salen en la página de ponentes y en el programa.</p>
			</div>
			<a data-evt-abrir-cajon class="<?php echo esc_attr( Assets::button_class( true ) ); ?>"
				href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SPEAKERS, array( EventWorkspace::ARG_NEW => '1' ) ) ); ?>">
				<?php echo wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?> Añadir ponente
			</a>
		</div>

		<?php echo PanelParts::trash_link( $m, EventWorkspace::PANEL_SPEAKERS );?>

		<?php
		$edita = array() !== (array) $m['edit_values'];
		$cajon = PanelParts::drawer(
			$edita ? 'Editar ponente' : 'Añadir ponente',
			self::form( $m ),
			EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SPEAKERS ),
			(array) $m['flash'],
			true === $m['drawer'],
			$edita
		);
		echo $cajon;
		?>

		<?php if ( array() === $filas ) : ?>
			<div class="evt-tabla-caja">
				<p class="evt-vacio">Este evento todavía no tiene ponentes. Añada el primero con «Añadir ponente».</p>
			</div>
		<?php else : ?>
			<div class="evt-tabla-caja">
				<table class="evt-tabla">
					<thead>
						<tr>
							<th scope="col">Orden</th>
							<th scope="col">Foto</th>
							<th scope="col">Nombre</th>
							<th scope="col">Cargo</th>
							<th scope="col">Entidad</th>
							<th scope="col">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $filas as $indice => $fila ) : ?>
							<?php echo self::row( $m, (array) $fila, (int) $indice + 1 );?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}







	private static function form( array $m ): string {
		$valores = (array) $m['edit_values'];
		$id      = isset( $valores['id'] ) ? (int) $valores['id'] : 0;
		$editar  = $id > 0;
		$op      = EventWorkspace::OP_SPEAKER;

		ob_start();
		?>
		<form class="evt-form" method="post" action="">
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_ROW ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />

			<div class="evt-form-campo">
				<label for="evt-sp-name">Nombre y apellidos</label>
				<input type="text" id="evt-sp-name" name="evt_sp_name" required
					value="<?php echo esc_attr( (string) ( $valores['name'] ?? '' ) ); ?>" />
				<small>Como quiera que salga en la web del evento.</small>
			</div>
			<div class="evt-form-fila">
				<div class="evt-form-campo">
					<label for="evt-sp-role">Cargo <span class="evt-opcional">(opcional)</span></label>
					<input type="text" id="evt-sp-role" name="evt_sp_role" placeholder="Asesora de formación"
						value="<?php echo esc_attr( (string) ( $valores['role'] ?? '' ) ); ?>" />
				</div>
				<div class="evt-form-campo">
					<label for="evt-sp-org">Entidad o centro</label>
					<input type="text" id="evt-sp-org" name="evt_sp_org"
						value="<?php echo esc_attr( (string) ( $valores['org'] ?? '' ) ); ?>" />
				</div>
			</div>

			<div class="evt-form-campo">
				<label for="evt-sp-bio">Biografía</label>
				<textarea id="evt-sp-bio" name="evt_sp_bio" rows="4"><?php echo esc_textarea( (string) ( $valores['bio'] ?? '' ) ); ?></textarea>
				<small>Unas líneas. Sale debajo del nombre en la página de ponentes.</small>
			</div>

			<div class="evt-form-campo form-check">
				<input class="form-check-input" type="checkbox" id="evt-sp-featured" name="evt_sp_featured" value="1" <?php checked( ! empty( $valores['featured'] ) ); ?> />
				<label class="form-check-label" for="evt-sp-featured">Destacar en la portada del evento</label>
				<small>Sale en «Personas comunicadoras», en la portada, además de en la página de ponentes.</small>
			</div>

			<?php echo self::photo( $m, $valores );?>

			<div class="evt-acciones">
				<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit">
					<?php echo $editar ? '' : wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?>
					<?php echo esc_html( $editar ? 'Guardar ponente' : 'Añadir ponente' ); ?>
				</button>
				<a class="<?php echo esc_attr( Assets::button_class() ); ?>"
					href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SPEAKERS ) ); ?>" data-evt-cerrar-cajon>Cancelar</a>
			</div>
		</form>
		<?php
		return (string) ob_get_clean();
	}











	private static function photo( array $m, array $valores ): string {
		$url = (string) ( $valores['photo'] ?? '' );

		return PanelParts::media_field(
			array(
				'name'      => 'evt_sp_photo',
				'id'        => 'evt-sp-photo',
				'label'     => 'Foto',
				'file'      => array(
					'id'   => (int) ( $valores['photo_id'] ?? 0 ),
					'url'  => $url,
					'name' => '' !== $url ? 'Foto del ponente' : '',
				),
				'can_load'  => true === $m['can_upload'],
				'can_clear' => true === $m['can_upload'],
				'title'     => 'Elegir la foto del ponente',
				'empty'     => 'Sin foto. La ficha se ve igual, con las iniciales.',
			)
		);
	}









	private static function row( array $m, array $fila, int $posicion ): string {
		$id     = (int) $fila['id'];
		$nombre = '' !== trim( (string) $fila['name'] ) ? (string) $fila['name'] : '(sin nombre)';
		$mini   = Assets::button_class() . ' evt-mini';

		$subir  = PanelParts::action( $m, $id, 'sp_up', 'subir', 'Subir una posición', $mini, EventWorkspace::PANEL_SPEAKERS, (bool) $fila['first'] );
		$bajar  = PanelParts::action( $m, $id, 'sp_down', 'bajar', 'Bajar una posición', $mini, EventWorkspace::PANEL_SPEAKERS, (bool) $fila['last'] );
		$borrar = PanelParts::action(
			$m,
			$id,
			'row_delete',
			'papelera',
			'Enviar a la papelera',
			$mini . ' evt-btn-borrar',
			EventWorkspace::PANEL_SPEAKERS,
			false,
			sprintf( '¿Enviar a «%s» a la papelera? Dejará de salir en el evento y en las actividades donde esté.', $nombre )
		);

		ob_start();
		?>
		<tr>
			<td class="evt-num" data-rotulo="Orden"><?php echo esc_html( (string) $posicion ); ?></td>
			<td data-rotulo="Foto">
				<?php if ( '' !== (string) $fila['photo'] ) : ?>
					<img class="evt-media-miniatura" src="<?php echo esc_url( (string) $fila['photo'] ); ?>" alt="" width="48" height="48" />
				<?php else : ?>
					<span class="evt-sub">—</span>
				<?php endif; ?>
			</td>
			<td data-rotulo="Nombre"><?php echo esc_html( $nombre ); ?></td>
			<td data-rotulo="Cargo"><?php echo esc_html( '' !== (string) $fila['role'] ? (string) $fila['role'] : '—' ); ?></td>
			<td data-rotulo="Entidad"><?php echo esc_html( '' !== (string) $fila['org'] ? (string) $fila['org'] : '—' ); ?></td>
			<td data-rotulo="Acciones">
				<span class="evt-acciones">
					<?php
					$editar = PanelParts::icon_link(
						EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SPEAKERS, array( EventWorkspace::ARG_ROW => $id ) ),
						'lapiz',
						'Editar este ponente'
					);
					echo $editar;
					?>
					<?php echo $subir;?>
					<?php echo $bajar;?>
					<?php echo $borrar;?>
				</span>
			</td>
		</tr>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;













if ( ! class_exists( 'Evt\PublicFront\View\EventProgrammePanel', false ) ) {
final class EventProgrammePanel {







	public static function html( array $m ): string {
		$solo  = true === $m['only_workshops'];
		$dias  = $solo ? self::only_workshops( (array) $m['grid'] ) : (array) $m['grid'];
		$base  = EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PROGRAMME );
		$plaza = self::seats( (array) $m['workshop_seats'] );

		ob_start();
		?>
		<div class="evt-panel-cabecera">
			<div>
				<h2 class="evt-panel-titulo">Programa y talleres</h2>
				<p class="evt-sub">Por día y, dentro de cada día, por sede. Un taller es una actividad con plazas.</p>
			</div>
			<div class="evt-acciones">
				<div class="btn-group evt-segmentos" role="group" aria-label="Qué mostrar">
					<a class="btn btn-outline-primary evt-segmento<?php echo $solo ? '' : ' active'; ?>" href="<?php echo esc_url( $base ); ?>" <?php echo $solo ? '' : 'aria-current="true"'; ?>>Todo</a>
					<a class="btn btn-outline-primary evt-segmento<?php echo $solo ? ' active' : ''; ?>" href="<?php echo esc_url( add_query_arg( EventWorkspace::ARG_ONLY, 'talleres', $base ) ); ?>" <?php echo $solo ? 'aria-current="true"' : ''; ?>>Solo talleres</a>
				</div>
				<a data-evt-abrir-cajon class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" href="<?php echo esc_url( add_query_arg( EventWorkspace::ARG_NEW, '1', $base ) ); ?>">
					<?php echo wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?> Añadir actividad
				</a>
			</div>
		</div>

		<ul class="evt-cifras">
			<li class="evt-cifra"><strong><?php echo esc_html( (string) count( (array) $m['activities'] ) ); ?></strong><span>actividades</span></li>
			<li class="evt-cifra"><strong><?php echo esc_html( (string) count( (array) $m['workshop_seats'] ) ); ?></strong><span>talleres</span></li>
			<li class="evt-cifra"><strong><?php echo esc_html( (string) $plaza['taken'] ); ?></strong><span><?php echo esc_html( $plaza['seats'] > 0 ? 'plazas de taller ocupadas de ' . $plaza['seats'] : 'plazas de taller ocupadas' ); ?></span></li>
		</ul>

		<?php echo self::file( $m );?>

		<?php echo PanelParts::trash_link( $m, EventWorkspace::PANEL_PROGRAMME );?>

		<?php
		$edita = array() !== (array) $m['edit_values'];
		$cajon = PanelParts::drawer(
			self::drawer_title( (array) $m['edit_values'] ),
			self::form( $m ),
			EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PROGRAMME ),
			(array) $m['flash'],
			true === $m['drawer'],
			$edita
		);
		echo $cajon;
		?>

		<?php if ( array() === $dias ) : ?>
			<div class="evt-tabla-caja">
				<p class="evt-vacio"><?php echo esc_html( $solo ? 'Este evento no tiene talleres. Un taller es una actividad de tipo «Taller», con su aforo.' : 'El programa está vacío. Añada la primera actividad con «Añadir actividad».' ); ?></p>
			</div>
		<?php else : ?>
			<?php foreach ( $dias as $dia ) : ?>
				<?php echo self::day( $m, (array) $dia );?>
			<?php endforeach; ?>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}











	private static function file( array $m ): string {
		$op     = EventWorkspace::OP_PROGRAMME_FILE;
		$pdf    = EventAppearancePanel::image_of( (int) ( $m['media']['programme'] ?? 0 ) );
		$puesto = (int) $pdf['id'] > 0;
		$dentro = $puesto && true === ( $m['programme_embed'] ?? false );
		$subir  = true === ( $m['can_upload'] ?? false );
		$estado = 'sin PDF';
		if ( $puesto ) {
			$estado = $dentro ? 'se ve en la página, en lugar de la parrilla' : 'botón de descarga';
		}
		$campo = EventAppearancePanel::image_field(
			'evt_programme_file',
			'Fichero',
			$pdf,
			'Sale como botón «Descargar programa» en la página del programa, después del texto.',
			$subir,
			0,
			'application/pdf'
		);

		ob_start();
		?>
		<details class="evt-tarjeta evt-plegable"<?php echo $puesto ? ' open' : ''; ?>>
			<summary>Programa en PDF <span class="<?php echo esc_attr( $dentro ? 'evt-state evt-state-proximo' : 'evt-state' ); ?>"><?php echo esc_html( $estado ); ?></span></summary>
			<form class="evt-form" method="post" action="" enctype="multipart/form-data" data-evt-cambios>
				<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false ); ?>
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />

				<div class="evt-imagenes">
					<?php echo $campo;?>
				</div>
				<label class="evt-check">
					<input type="checkbox" name="<?php echo esc_attr( EventMetaKeys::PROGRAMME_EMBED ); ?>" value="1" <?php checked( true === ( $m['programme_embed'] ?? false ) ); ?> />
					Mostrar el PDF dentro de la página del programa, en lugar de la parrilla
				</label>
				<p class="evt-ayuda">
					Marcada, la página del programa enseña el PDF y la parrilla de abajo deja de verse ahí.
					Las actividades siguen haciendo falta: de ellas salen los talleres de la inscripción y la página de actividades.
				</p>

				<?php echo PanelParts::save_bar( 'Guardar el programa en PDF' );?>
			</form>
		</details>
		<?php
		return (string) ob_get_clean();
	}







	private static function only_workshops( array $dias ): array {
		$out = array();
		foreach ( $dias as $dia ) {
			$sedes = array();
			foreach ( (array) $dia['venues'] as $clave => $sede ) {
				$filas = array_values(
					array_filter(
						(array) $sede['rows'],
						static function ( $fila ): bool {
							return \Evt\Meta\ProgrammeMetaKeys::KIND_WORKSHOP === (string) ( $fila['kind'] ?? '' );
						}
					)
				);
				if ( array() !== $filas ) {
					$sede['rows']    = $filas;
					$sedes[ $clave ] = $sede;
				}
			}
			if ( array() !== $sedes ) {
				$dia['venues'] = $sedes;
				$out[]         = $dia;
			}
		}
		return $out;
	}







	private static function seats( array $talleres ): array {
		$out = array(
			'taken' => 0,
			'seats' => 0,
		);
		foreach ( $talleres as $taller ) {
			$out['taken'] += (int) $taller['taken'];
			$out['seats'] += (int) $taller['seats'];
		}
		return $out;
	}








	private static function day( array $m, array $dia ): string {
		$sedes = (array) $dia['venues'];


		$rotular = count( $sedes ) > 1;

		ob_start();
		?>
		<section class="evt-tarjeta">
			<h2><?php echo esc_html( PanelParts::day( (string) $dia['date'] ) ); ?></h2>
			<?php foreach ( $sedes as $sede ) : ?>
				<?php if ( $rotular ) : ?>
					<h3 class="evt-sub">
						<?php echo esc_html( '' !== trim( (string) $sede['venue'] ) ? (string) $sede['venue'] : 'Sin sede indicada' ); ?>
					</h3>
				<?php endif; ?>
				<div class="evt-tabla-caja">
					<table class="evt-tabla">
						<thead>
							<tr>
								<th scope="col">Hora</th>
								<th scope="col">Tipo</th>
								<th scope="col">Actividad</th>
								<th scope="col">Ponentes</th>
								<th scope="col">Sala</th>
								<th scope="col">Acciones</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( (array) $sede['rows'] as $fila ) : ?>
								<?php echo self::row( $m, (array) $fila );?>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endforeach; ?>
		</section>
		<?php
		return (string) ob_get_clean();
	}









	private static function drawer_title( array $valores ): string {
		if ( array() === $valores ) {
			return 'Añadir actividad';
		}
		return (int) ( $valores['id'] ?? 0 ) > 0 ? 'Editar actividad' : 'Duplicar actividad';
	}








	private static function row( array $m, array $fila ): string {
		$id     = (int) $fila['id'];
		$titulo = '' !== trim( (string) $fila['title'] ) ? (string) $fila['title'] : '(sin título)';
		$mini   = Assets::button_class() . ' evt-mini';
		$borrar = PanelParts::action(
			$m,
			$id,
			'row_delete',
			'papelera',
			'Enviar a la papelera',
			$mini . ' evt-btn-borrar',
			EventWorkspace::PANEL_PROGRAMME,
			false,
			sprintf( '¿Enviar «%s» a la papelera? Desaparecerá del programa.', $titulo )
		);

		ob_start();
		?>
		<tr>
			<td data-rotulo="Hora"><?php echo esc_html( PanelParts::slot( (string) $fila['start'], (string) $fila['end'] ) ); ?></td>
			<td data-rotulo="Tipo"><?php echo esc_html( (string) $fila['kind_label'] ); ?></td>
			<td data-rotulo="Actividad">
				<?php echo esc_html( $titulo ); ?>
				<?php echo self::occupancy( (array) ( $m['workshop_seats'][ $id ] ?? array() ) );?>
			</td>
			<td data-rotulo="Ponentes">
				<?php echo esc_html( array() === (array) $fila['speakers'] ? '—' : implode( ', ', (array) $fila['speakers'] ) ); ?>
			</td>
			<td data-rotulo="Sala"><?php echo esc_html( '' !== (string) $fila['room'] ? (string) $fila['room'] : '—' ); ?></td>
			<td data-rotulo="Acciones">
				<span class="evt-acciones">
					<?php
					$editar = PanelParts::icon_link(
						EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PROGRAMME, array( EventWorkspace::ARG_ROW => $id ) ),
						'lapiz',
						'Editar esta actividad'
					);
					echo $editar;
					$duplicar = PanelParts::icon_link(
						EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PROGRAMME, array( EventWorkspace::ARG_COPY => $id ) ),
						'duplicar',
						'Duplicar esta actividad'
					);
					echo $duplicar;
					?>
					<?php echo $borrar;?>
				</span>
			</td>
		</tr>
		<?php
		return (string) ob_get_clean();
	}









	private static function occupancy( array $plazas ): string {
		if ( array() === $plazas ) {
			return '';
		}
		$ocupadas = (int) $plazas['taken'];
		$aforo    = (int) $plazas['seats'];
		if ( $aforo <= 0 ) {
			return sprintf( '<span class="evt-plazas"><span class="evt-state evt-state-proximo">Taller</span> %s</span>', esc_html( $ocupadas . ' inscritas · sin límite' ) );
		}
		$lleno = $ocupadas >= $aforo;
		return sprintf(
			'<span class="evt-plazas"><span class="evt-state %1$s">%2$s</span><span class="evt-plazas__barra" role="progressbar" aria-label="Plazas ocupadas" aria-valuemin="0" aria-valuemax="%3$d" aria-valuenow="%4$d"><span style="width: %5$d%%"></span></span>%6$s</span>',
			esc_attr( $lleno ? 'evt-state-draft' : 'evt-state-proximo' ),
			esc_html( $lleno ? 'Taller lleno' : 'Taller' ),
			$aforo,
			$ocupadas,
			(int) min( 100, round( 100 * $ocupadas / $aforo ) ),
			esc_html( sprintf( '%1$d de %2$d plazas', $ocupadas, $aforo ) )
		);
	}







	private static function form( array $m ): string {
		$valores = (array) $m['edit_values'];
		$id      = isset( $valores['id'] ) ? (int) $valores['id'] : 0;
		$editar  = $id > 0;
		$op      = EventWorkspace::OP_ACTIVITY;
		$suyos   = isset( $valores['speaker_ids'] ) ? (array) $valores['speaker_ids'] : array();

		ob_start();
		?>
		<form class="evt-form" method="post" action="">
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_ROW ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />

			<div class="evt-form-fila">
				<div class="evt-form-campo">
					<label for="evt-ac-title">Título</label>
					<input type="text" id="evt-ac-title" name="evt_ac_title" required
						value="<?php echo esc_attr( (string) ( $valores['title'] ?? '' ) ); ?>" />
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-kind">Tipo</label>
					<select id="evt-ac-kind" name="evt_ac_kind">
						<?php foreach ( (array) $m['kinds'] as $slug => $rotulo ) : ?>
							<option value="<?php echo esc_attr( (string) $slug ); ?>"
								<?php selected( (string) ( $valores['kind'] ?? 'ponencia' ), (string) $slug ); ?>>
								<?php echo esc_html( (string) $rotulo ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<small>«Taller» es el único que lleva aforo.</small>
				</div>
			</div>

			<div class="evt-form-fila">
				<div class="evt-form-campo">
					<label for="evt-ac-date">Día</label>
					<?php echo PanelParts::date_input( 'evt-ac-date', 'evt_ac_date', (string) ( $valores['date'] ?? '' ), 'required list="evt-dias"' );?>
					<datalist id="evt-dias">
						<?php foreach ( array_filter( explode( ',', (string) ( $m['values'][ EventMetaKeys::DAYS ] ?? '' ) ) ) as $dia ) : ?>
							<option value="<?php echo esc_attr( (string) $dia ); ?>" label="<?php echo esc_attr( PanelParts::day( (string) $dia ) ); ?>"></option>
						<?php endforeach; ?>
					</datalist>
					<small>Los días del evento salen en la lista del campo.</small>
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-start">Hora de inicio</label>
					<?php echo PanelParts::time_input( 'evt-ac-start', 'evt_ac_start', (string) ( $valores['start'] ?? '' ) );?>
					<small>Se puede dejar vacía si todavía no está fijada.</small>
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-end">Hora de fin</label>
					<?php echo PanelParts::time_input( 'evt-ac-end', 'evt_ac_end', (string) ( $valores['end'] ?? '' ) );?>
				</div>
			</div>

			<div class="evt-form-fila">
				<div class="evt-form-campo">
					<label for="evt-ac-venue">Sede</label>
					<input type="text" id="evt-ac-venue" name="evt_ac_venue" list="evt-sedes"
						value="<?php echo esc_attr( (string) ( $valores['venue'] ?? '' ) ); ?>" />
					<datalist id="evt-sedes">
						<?php foreach ( (array) $m['venues'] as $sede ) : ?>
							<option value="<?php echo esc_attr( (string) $sede ); ?>"></option>
						<?php endforeach; ?>
					</datalist>
					<small>Dónde ocurre esta actividad. Si repite la de otra, elíjala de la lista y el día saldrá en un solo bloque.</small>
					<label class="evt-check">
						<input type="checkbox" name="evt_ac_venue_day" value="1" />
						Poner esta sede a todas las actividades de ese día
					</label>
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-room">Sala</label>
					<input type="text" id="evt-ac-room" name="evt_ac_room"
						value="<?php echo esc_attr( (string) ( $valores['room'] ?? '' ) ); ?>" />
					<small>«Aula 2», «Salón de actos»…</small>
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-seats">Aforo</label>
					<input type="number" id="evt-ac-seats" name="evt_ac_seats" min="0" step="1"
						value="<?php echo esc_attr( (string) (int) ( $valores['seats'] ?? 0 ) ); ?>" />
					<small>Solo para talleres. <strong>0 es sin límite.</strong></small>
				</div>
			</div>

			<?php echo self::speakers( $m, $suyos );?>

			<div class="evt-form-campo">
				<label for="evt-ac-summary">Descripción</label>
				<textarea id="evt-ac-summary" name="evt_ac_summary" rows="3"><?php echo esc_textarea( (string) ( $valores['summary'] ?? '' ) ); ?></textarea>
			</div>

			<div class="evt-form-campo">
				<label for="evt-ac-guests">Otros participantes <span class="evt-opcional">(opcional)</span></label>
				<textarea id="evt-ac-guests" name="evt_ac_guests" rows="2" placeholder="Nombre (centro o cargo)"><?php echo esc_textarea( (string) ( $valores['guests'] ?? '' ) ); ?></textarea>
				<small>Uno por línea. Quien presenta, modera o inaugura sin ser ponente: sale en la actividad y no en la página de ponentes.</small>
			</div>

			<div class="evt-form-campo">
				<label for="evt-ac-video">Vídeo <span class="evt-opcional">(opcional)</span></label>
				<input type="url" id="evt-ac-video" name="evt_ac_video" placeholder="https://"
					value="<?php echo esc_attr( (string) ( $valores['video'] ?? '' ) ); ?>" />
				<small>La grabación, en YouTube, Vimeo o la mediateca. Con vídeo, la actividad sale en la página «Multimedia».</small>
			</div>

			<div class="evt-acciones">
				<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit">
					<?php echo $editar ? '' : wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?>
					<?php echo esc_html( $editar ? 'Guardar actividad' : 'Añadir actividad' ); ?>
				</button>
				<a class="<?php echo esc_attr( Assets::button_class() ); ?>"
					href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PROGRAMME ) ); ?>" data-evt-cerrar-cajon>Cancelar</a>
			</div>
		</form>
		<?php
		return (string) ob_get_clean();
	}












	private static function speakers( array $m, array $suyos ): string {
		$ponentes = (array) $m['speakers'];

		ob_start();
		?>
		<fieldset class="evt-form-campo">
			<legend>Ponentes</legend>
			<?php if ( array() === $ponentes ) : ?>
				<p class="evt-sub">
					Este evento todavía no tiene ponentes.
					<a href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SPEAKERS ) ); ?>">Añádalos en «Ponentes»</a>
					y vuelva: aquí solo salen los de este evento.
				</p>
			<?php else : ?>
				<?php foreach ( $ponentes as $ponente ) : ?>
					<?php $pid = (int) $ponente['id']; ?>
					<label class="evt-check">
						<input type="checkbox" name="evt_ac_speakers[]" value="<?php echo esc_attr( (string) $pid ); ?>"
							<?php checked( in_array( $pid, array_map( 'intval', $suyos ), true ), true ); ?> />
						<?php echo esc_html( (string) $ponente['name'] ); ?>
					</label>
				<?php endforeach; ?>
			<?php endif; ?>
		</fieldset>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\View;

use Evt\PublicFront\Assets;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\Shell;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Participants;
use Evt\PublicFront\RegistrationFiles;













if ( ! class_exists( 'Evt\PublicFront\View\EventParticipantsPanel', false ) ) {
final class EventParticipantsPanel {







	public static function html( array $m ): string {
		$cajon = '';
		if ( array() !== (array) ( $m['edit_values'] ?? array() ) ) {
			$cajon = PanelParts::drawer(
				0 === (int) $m['edit_values']['id'] ? 'Inscribir a una persona' : 'Corregir inscripción',
				self::form( $m ),
				EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PEOPLE ),
				(array) $m['flash'],
				true,
				true
			);
		}

		if ( 0 === (int) $m['people_total'] ) {
			return $cajon . self::empty_state( $m );
		}

		$filas = (array) $m['people'];

		ob_start();
		?>
		<div class="evt-panel-cabecera"><div>
			<h2 class="evt-panel-titulo">Participantes</h2>
			<p class="evt-sub">Se filtra por cualquier dato —un apellido, un centro, un taller— y se exporta a CSV lo que quede filtrado.</p>
		</div><?php echo self::add_button( $m );?></div>

		<?php echo $cajon;?>
		<?php echo self::counters( $m, $filas );?>
		<?php echo EventWorkspaceView::outside_read_only( $m, self::filter( $m ) );?>

		<?php if ( array() === $filas ) : ?>
			<div class="evt-tabla-caja">
				<p class="evt-vacio">Ninguna inscripción encaja con el filtro. Vacíelo para verlas todas.</p>
			</div>
		<?php else : ?>
			<div class="evt-tabla-caja">
				<table class="evt-tabla">
					<thead>
						<tr>
							<th scope="col"><span class="screen-reader-text">Acciones</span></th>
							<?php foreach ( (array) $m['people_cols'] as $rotulo ) : ?>
								<th scope="col"><?php echo esc_html( (string) $rotulo ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $filas as $fila ) : ?>
							<tr>
								<?php ?>
								<td data-rotulo="Acciones"><?php echo self::actions( $m, $fila );?></td>
								<?php foreach ( (array) $m['people_cols'] as $clave => $rotulo ) : ?>
									<td data-rotulo="<?php echo esc_attr( (string) $rotulo ); ?>">
										<?php if ( 'files' === $clave ) : ?>
											<?php echo self::downloads( $fila );?>
										<?php else : ?>
											<?php echo esc_html( '' !== (string) ( $fila[ $clave ] ?? '' ) ? (string) $fila[ $clave ] : '—' ); ?>
										<?php endif; ?>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}










	private static function add_button( array $m ): string {
		if ( true !== ( $m['can_edit'] ?? false ) || true === ( $m['archived'] ?? false ) ) {
			return '';
		}
		return sprintf(
			'<div class="evt-acciones"><a data-evt-abrir-cajon class="%1$s" href="%2$s">%3$s Inscribir a una persona</a></div>',
			esc_attr( Assets::button_class( true ) ),
			esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PEOPLE, array( EventWorkspace::ARG_NEW => '1' ) ) ),
			wp_kses( Shell::icon_plus(), PanelParts::SVG )
		);
	}














	private static function actions( array $m, array $fila ): string {
		$id = (int) ( $fila[ Participants::KEY_REG ] ?? 0 );
		if ( $id <= 0 || ! isset( $m['event_id'] ) || ( true === ( $m['archived'] ?? false ) && true !== ( $m['can_unarchive'] ?? false ) ) ) {
			return '';
		}
		$nombre = '' !== (string) $fila['name'] ? (string) $fila['name'] : 'esta persona';

		ob_start();
		?>
		<span class="evt-acciones">
			<?php echo PanelParts::icon_link( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PEOPLE, array( EventWorkspace::ARG_ROW => $id ) ), 'lapiz', 'Corregir la inscripción' );?>
			<?php echo self::delete_form( $m, $id, $nombre, (string) $fila['email'], true );?>
		</span>
		<?php
		return (string) ob_get_clean();
	}











	private static function delete_form( array $m, int $id, string $nombre, string $correo, bool $mini ): string {
		$op       = EventWorkspace::OP_REG_DELETE;
		$pregunta = sprintf( '¿Borrar la inscripción de %s? Se borran sus datos y sus documentos, y no hay papelera ni vuelta atrás.', $nombre );

		ob_start();
		?>
		<form class="evt-accion evt-borrar-escrito" method="post" action=""
			data-evt-confirm="<?php echo esc_attr( $pregunta ); ?>"
			data-evt-confirm-ok="Borrar la inscripción"
			data-evt-confirm-escribe="<?php echo esc_attr( strtolower( $correo ) ); ?>">
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op, $id ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_ROW ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />
			<label class="evt-escribe">
				<span class="<?php echo $mini ? 'screen-reader-text' : ''; ?>"><?php echo esc_html( 'Para borrar, escriba su correo: ' . $correo ); ?></span>
				<input type="email" name="<?php echo esc_attr( EventWorkspace::FIELD_CONFIRM_EMAIL ); ?>" autocomplete="off" placeholder="<?php echo esc_attr( $correo ); ?>" />
			</label>
			<?php if ( $mini ) : ?>
				<button type="submit" class="<?php echo esc_attr( Assets::button_class() . ' evt-mini evt-icono evt-btn-borrar' ); ?>" title="Borrar la inscripción" data-bs-toggle="tooltip">
					<?php echo wp_kses( Shell::icon( 'papelera' ), PanelParts::SVG ); ?>
					<span class="screen-reader-text">Borrar la inscripción</span>
				</button>
			<?php else : ?>
				<button type="submit" class="evt-btn btn btn-outline-danger evt-btn-borrar">Borrar la inscripción…</button>
			<?php endif; ?>
		</form>
		<?php
		return (string) ob_get_clean();
	}







	private static function form( array $m ): string {
		$v         = (array) $m['edit_values'];
		$id        = (int) $v['id'];
		$nueva     = 0 === $id;
		$maximo    = max( 1, (int) ( $m['signup']['workshop_max'] ?? 1 ) );
		$suyos     = array_map( 'intval', (array) ( $v['workshops'] ?? array() ) );
		$centros   = (array) ( $m['centres'] ?? array() );
		$op        = EventWorkspace::OP_REG_SAVE;
		$preguntas = Registrations::questions( (int) $m['event_id'] );
		$respuesta = (array) $v['answers'];
		$campos    = array(
			'tax_id'  => array( 'Documento de identidad', 'text' ),
			'name'    => array( 'Nombre', 'text' ),
			'surname' => array( 'Apellidos', 'text' ),
			'email'   => array( 'Correo electrónico', 'email' ),
			'phone'   => array( 'Teléfono', 'tel' ),
		);

		ob_start();
		?>
		<form class="evt-form" method="post" action="">
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op, $id ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_ROW ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />

			<?php foreach ( $campos as $clave => $campo ) : ?>
				<div class="evt-form-campo">
					<label for="evt-rg-<?php echo esc_attr( $clave ); ?>"><?php echo esc_html( $campo[0] ); ?><?php echo 'phone' === $clave ? ' <span class="evt-opcional">(opcional)</span>' : '';?></label>
					<input type="<?php echo esc_attr( $campo[1] ); ?>" id="evt-rg-<?php echo esc_attr( $clave ); ?>" name="evt_rg_<?php echo esc_attr( $clave ); ?>"
						value="<?php echo esc_attr( (string) $v[ $clave ] ); ?>" <?php echo 'phone' === $clave ? '' : 'required'; ?> />
				</div>
			<?php endforeach; ?>

			<div class="evt-form-campo">
				<label for="evt-rg-centre">Código del centro</label>
				<input type="text" id="evt-rg-centre" name="evt_rg_centre" inputmode="numeric" pattern="\d{8}" <?php echo '' === (string) $v['centre_code'] && '' !== (string) $v['centre'] ? '' : 'required'; ?>
					<?php echo array() !== $centros ? 'list="evt-rg-centros"' : ''; ?> autocomplete="off"
					value="<?php echo esc_attr( (string) $v['centre_code'] ); ?>" />
				<?php if ( array() !== $centros ) : ?>
					<?php ?>
					<datalist id="evt-rg-centros">
						<?php foreach ( $centros as $codigo => $denominacion ) : ?>
							<option value="<?php echo esc_attr( (string) $codigo ); ?>"><?php echo esc_html( (string) $denominacion ); ?></option>
						<?php endforeach; ?>
					</datalist>
				<?php endif; ?>
				<small><?php echo esc_html( '' !== (string) $v['centre'] ? 'Ahora: ' . (string) $v['centre'] . '.' : 'Los ocho dígitos del código oficial; escriba el nombre y elija.' ); ?> El nombre sale del catálogo de centros.</small>
			</div>

			<?php foreach ( $preguntas as $pregunta ) : ?>
				<?php echo self::question( $pregunta, $respuesta[ $pregunta['id'] ] ?? null );?>
			<?php endforeach; ?>

			<?php if ( array() !== (array) $m['workshops'] ) : ?>
				<fieldset class="evt-form-campo">
					<legend><?php echo esc_html( 1 === $maximo ? 'Taller' : sprintf( 'Talleres (hasta %d)', $maximo ) ); ?></legend>
					<?php if ( 1 === $maximo ) : ?>
						<label><input type="radio" name="evt_rg_workshop" value="0" <?php checked( array() === $suyos ); ?> /> Sin taller</label>
					<?php endif; ?>
					<?php foreach ( (array) $m['workshops'] as $taller ) : ?>
						<?php
						$cuando = trim( (string) $taller['date'] . ' ' . (string) $taller['start'] );
						$rotulo = (string) $taller['title']
							. ( (int) $taller['seats'] > 0 ? sprintf( ' (%d de %d)', (int) $taller['taken'], (int) $taller['seats'] ) : '' )
							. ( '' !== $cuando ? ' · ' . $cuando : '' );
						?>
						<label><input type="<?php echo 1 === $maximo ? 'radio' : 'checkbox'; ?>" name="evt_rg_workshop<?php echo 1 === $maximo ? '' : '[]'; ?>"
							value="<?php echo esc_attr( (string) (int) $taller['id'] ); ?>" <?php checked( in_array( (int) $taller['id'], $suyos, true ) ); ?> />
							<?php echo esc_html( $rotulo ); ?></label>
					<?php endforeach; ?>
					<small>Con el mismo aforo y las mismas reglas que cuando los elige la persona: un taller completo no admite a nadie más, y no se eligen dos sesiones del mismo taller ni dos que coincidan en hora.</small>
				</fieldset>
			<?php endif; ?>

			<?php if ( $nueva ) : ?>
				<div class="evt-form-campo">
					<label><input type="checkbox" name="evt_rg_consent" value="1" required /> La persona conoce y acepta la información de protección de datos y el consentimiento informado del evento.</label>
					<small>Queda guardado que el consentimiento lo declaró la organización, y quién.</small>
				</div>
				<div class="evt-form-campo">
					<label><input type="checkbox" name="evt_rg_mail" value="1" checked /> Enviarle el correo con el enlace a su inscripción</label>
				</div>
			<?php else : ?>
				<p class="evt-sub">El consentimiento, su fecha y los documentos aportados no se corrigen: son lo que aceptó y entregó la persona.</p>
			<?php endif; ?>

			<div class="evt-acciones">
				<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit"><?php echo esc_html( $nueva ? 'Inscribir' : 'Guardar la inscripción' ); ?></button>
				<a class="<?php echo esc_attr( Assets::button_class() ); ?>" href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PEOPLE ) ); ?>" data-evt-cerrar-cajon>Cancelar</a>
			</div>
		</form>

		<?php if ( ! $nueva ) : ?>
			<section class="evt-tarjeta evt-peligro">
				<h2>Borrar la inscripción</h2>
				<p>Se borran sus datos y sus documentos. No hay papelera ni vuelta atrás.</p>
				<?php echo self::delete_form( $m, $id, trim( (string) $v['name'] . ' ' . (string) $v['surname'] ), (string) $v['email'], false );?>
			</section>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}








	private static function question( array $pregunta, $respuesta ): string {
		if ( 'file' === $pregunta['type'] ) {
			return '';
		}
		$id     = 'evt-rg-q-' . sanitize_html_class( (string) $pregunta['id'] );
		$nombre = 'evt_rg_answers[' . (string) $pregunta['id'] . ']';

		ob_start();
		?>
		<div class="evt-form-campo">
			<?php if ( 'check' === $pregunta['type'] ) : ?>
				<label><input type="checkbox" name="<?php echo esc_attr( $nombre ); ?>" value="1" <?php checked( ! empty( $respuesta ) ); ?> /> <?php echo esc_html( (string) $pregunta['label'] ); ?></label>
			<?php elseif ( 'one' === $pregunta['type'] ) : ?>
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( (string) $pregunta['label'] ); ?></label>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nombre ); ?>">
					<option value="">—</option>
					<?php foreach ( (array) $pregunta['options'] as $opcion ) : ?>
						<option value="<?php echo esc_attr( (string) $opcion ); ?>" <?php selected( (string) $respuesta, (string) $opcion ); ?>><?php echo esc_html( (string) $opcion ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'many' === $pregunta['type'] ) : ?>
				<fieldset>
					<legend><?php echo esc_html( (string) $pregunta['label'] ); ?></legend>
					<?php foreach ( (array) $pregunta['options'] as $opcion ) : ?>
						<label><input type="checkbox" name="<?php echo esc_attr( $nombre ); ?>[]" value="<?php echo esc_attr( (string) $opcion ); ?>" <?php checked( in_array( (string) $opcion, (array) $respuesta, true ) ); ?> /> <?php echo esc_html( (string) $opcion ); ?></label>
					<?php endforeach; ?>
				</fieldset>
			<?php else : ?>
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( (string) $pregunta['label'] ); ?></label>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nombre ); ?>" value="<?php echo esc_attr( is_scalar( $respuesta ) ? (string) $respuesta : '' ); ?>" />
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}












	private static function downloads( array $fila ): string {
		$documentos = isset( $fila[ Participants::KEY_FILES ] ) && is_array( $fila[ Participants::KEY_FILES ] )
			? $fila[ Participants::KEY_FILES ]
			: array();
		if ( array() === $documentos ) {
			return '—';
		}

		$enlaces = array();
		foreach ( $documentos as $documento ) {
			$nombre    = (string) ( $documento['name'] ?? '' );
			$enlaces[] = sprintf(
				'<a class="evt-descarga" href="%1$s" download>%2$s</a>',
				esc_url( RegistrationFiles::url( (int) ( $documento['reg'] ?? 0 ), (string) ( $documento['id'] ?? '' ) ) ),
				esc_html( '' !== $nombre ? $nombre : 'Descargar' )
			);
		}
		return implode( ' ', $enlaces );
	}








	private static function counters( array $m, array $filas ): string {
		$total    = (int) $m['people_total'];
		$filtrado = count( $filas );

		ob_start();
		?>
		<ul class="evt-cifras">
			<li class="evt-cifra"><strong><?php echo esc_html( (string) $total ); ?></strong> inscripciones</li>
			<?php if ( $filtrado !== $total ) : ?>
				<li class="evt-cifra"><strong><?php echo esc_html( (string) $filtrado ); ?></strong> con el filtro puesto</li>
			<?php endif; ?>
			<li class="evt-cifra"><strong><?php echo esc_html( (string) count( (array) $m['people_tags'] ) ); ?></strong> talleres elegidos</li>
		</ul>
		<?php
		return (string) ob_get_clean();
	}












	private static function filter( array $m ): string {
		$op   = EventWorkspace::OP_EXPORT;
		$base = EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PEOPLE );



		$accion  = (string) strtok( $base, '?' );
		$ocultos = array();
		parse_str( (string) wp_parse_url( $base, PHP_URL_QUERY ), $ocultos );
		unset( $ocultos[ EventWorkspace::ARG_Q ], $ocultos[ EventWorkspace::ARG_WORKSHOP ] );

		ob_start();
		?>
		<div class="evt-filtro">
			<form class="evt-form" method="get" action="<?php echo esc_url( $accion ); ?>">
				<?php foreach ( $ocultos as $clave => $valor ) : ?>
					<input type="hidden" name="<?php echo esc_attr( (string) $clave ); ?>" value="<?php echo esc_attr( (string) $valor ); ?>" />
				<?php endforeach; ?>
				<div class="evt-form-campo">
					<label for="evt-people-q">Buscar</label>
					<input type="search" id="evt-people-q" name="<?php echo esc_attr( EventWorkspace::ARG_Q ); ?>"
						value="<?php echo esc_attr( (string) $m['people_q'] ); ?>" placeholder="Apellido, centro, correo…" />
				</div>
				<?php if ( array() !== (array) $m['people_tags'] ) : ?>
					<div class="evt-form-campo">
						<label for="evt-people-taller">Taller</label>
						<select id="evt-people-taller" name="<?php echo esc_attr( EventWorkspace::ARG_WORKSHOP ); ?>">
							<option value="">Todos</option>
							<?php foreach ( (array) $m['people_tags'] as $taller ) : ?>
								<option value="<?php echo esc_attr( (string) $taller ); ?>"
									<?php selected( (string) $m['people_filter'], (string) $taller ); ?>>
									<?php echo esc_html( (string) $taller ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>
				<div class="evt-acciones">
					<button class="<?php echo esc_attr( Assets::button_class() ); ?>" type="submit">Filtrar</button>
					<?php if ( '' !== (string) $m['people_q'] || '' !== (string) $m['people_filter'] ) : ?>
						<a class="<?php echo esc_attr( Assets::button_class() ); ?>" href="<?php echo esc_url( $base ); ?>">Quitar el filtro</a>
					<?php endif; ?>
				</div>
			</form>

			<form class="evt-form" method="post" action="">
				<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false ); ?>
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::ARG_Q ); ?>" value="<?php echo esc_attr( (string) $m['people_q'] ); ?>" />
				<input type="hidden" name="<?php echo esc_attr( EventWorkspace::ARG_WORKSHOP ); ?>" value="<?php echo esc_attr( (string) $m['people_filter'] ); ?>" />
				<div class="evt-acciones">
					<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit">Exportar a CSV</button>
				</div>
			</form>
		</div>
		<?php
		return (string) ob_get_clean();
	}










	private static function empty_state( array $m ): string {
		$viejo = (int) $m['form_id'];

		ob_start();
		?>
		<?php echo self::add_button( $m );?>
		<section class="evt-tarjeta">
			<h2>Todavía no hay nadie inscrito</h2>
			<p>
				Los participantes de este evento se gestionan <strong>aquí</strong>:
				cuando alguien se inscriba saldrá en esta tabla, y desde ella podrá
				filtrar y exportar a CSV.
			</p>
			<p>
				Si la inscripción de este evento está cerrada, nadie puede apuntarse
				todavía: se abre en la pestaña
				<a href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SIGNUP ) ); ?>">Inscripción</a>,
				junto con las preguntas propias del evento. No es un fallo del evento.
			</p>
			<?php if ( $viejo > 0 ) : ?>
				<p>
					Este evento viene del sistema anterior y todavía apunta a su
					<strong>formulario antiguo, el número <?php echo esc_html( (string) $viejo ); ?></strong>.
					Esas inscripciones se siguen consultando allí y
					<strong>no se traen a esta pantalla</strong>; el campo está en
					<a href="<?php echo esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SETTINGS ) ); ?>">Ajustes</a>
					marcado como histórico, y desaparecerá.
				</p>
			<?php endif; ?>
		</section>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;




















if ( ! class_exists( 'Evt\PublicFront\View\EventSignupPanel', false ) ) {
final class EventSignupPanel {







	public static function html( array $m ): string {
		$event_id  = (int) $m['event_id'];
		$ajustes   = (array) $m['signup'];
		$preguntas = (array) $m['questions'];

		$op    = EventWorkspace::PANEL_SIGNUP;
		$html  = '<div class="evt-panel-cabecera"><div><h2 class="evt-panel-titulo">Formulario y plazos</h2>'
			. '<p class="evt-sub">Cuándo se acepta a alguien y qué se le pregunta además de sus datos.</p></div></div>';
		$html .= self::status( (array) ( $m['signup_status'] ?? array() ) );

		$html .= '<form class="evt-form evt-panel--inscripcion" method="post" action="" data-evt-cambios>';
		$html .= wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false, false );
		$html .= sprintf(
			'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d">',
			esc_attr( EventWorkspace::FIELD_DO ),
			esc_attr( $op ),
			esc_attr( EventWorkspace::FIELD_EVENT ),
			$event_id
		);

		$html .= '<div class="evt-dos-columnas">' . self::windows( $ajustes, $preguntas ) . self::workshops( $ajustes ) . '</div>';
		$html .= self::questions( $preguntas, (array) $m['q_types'], (bool) $m['q_locked'] );
		$html .= self::consent( $ajustes );
		$html .= self::button( (array) ( $m['values'] ?? array() ) );
		$html .= PanelParts::save_bar( 'Guardar la inscripción' );
		$html .= '</form>';

		return $html;
	}







	private static function status( array $s ): string {
		if ( array() === $s ) {
			return '';
		}
		if ( true === $s['open'] ) {
			$texto = true === $s['public']
				? 'La inscripción está aceptando gente, también sin iniciar sesión.'
				: 'La inscripción está aceptando gente con sesión iniciada.';
			return '<p class="' . esc_attr( Assets::alert_class( 'success' ) ) . '" role="status">' . esc_html( $texto ) . '</p>';
		}
		return '<p class="' . esc_attr( Assets::alert_class( 'info' ) ) . '" role="status">'
			. esc_html( 'Ahora mismo no acepta a nadie. Quien visite la página lee: «' . (string) $s['reason'] . '»' ) . '</p>';
	}








	private static function windows( array $a, array $preguntas ): string {
		$html  = '<fieldset class="evt-tarjeta evt-campos"><legend>Inscripción</legend>';
		$html .= self::toggle( 'evt_signup_open', 'Abierta', (bool) $a['open'] );
		$html .= self::dates( 'evt_signup_start', 'evt_signup_end', 'evt-ins', (string) $a['start'], (string) $a['end'] );
		$html .= '<p class="evt-ayuda">Además, el evento tiene que estar publicado y sin marcar como histórico.</p>';
		$html .= self::toggle( 'evt_signup_public', 'Pública: también sin iniciar sesión', (bool) $a['public'] );
		$html .= '<p class="evt-ayuda">Sin sesión se pide la casilla «No soy un robot» y no se adjuntan archivos.</p>';
		$html .= self::centre_types( (array) ( $a['centre_kinds'] ?? array() ), (array) ( $a['centre_types'] ?? array() ) );
		if ( (bool) $a['public'] && self::has_file_question( $preguntas ) ) {
			$html .= '<p class="' . esc_attr( Assets::alert_class( 'warning' ) ) . '">Quien se inscriba <strong>sin iniciar sesión no puede adjuntar '
				. 'archivos</strong>: las preguntas de archivo no le salen, y si alguna es obligatoria tendrá que '
				. 'iniciar sesión para inscribirse.</p>';
		}
		return $html . '</fieldset>';
	}











	private static function centre_types( array $tipos, array $puestos ): string {
		$tipos = array_values( array_unique( array_merge( $tipos, $puestos ) ) );
		if ( array() === $tipos ) {
			return '';
		}
		$html = '<fieldset class="evt-campo"><legend>Tipos de centro que pueden inscribirse</legend>';
		foreach ( $tipos as $tipo ) {
			$html .= sprintf(
				'<label class="evt-check"><input type="checkbox" name="evt_signup_centre_types[]" value="%1$s"%2$s> %3$s</label>',
				esc_attr( (string) $tipo ),
				in_array( $tipo, $puestos, true ) ? ' checked' : '',
				esc_html( (string) $tipo )
			);
		}
		return $html . '<small>Sin marcar ninguno, se admite cualquier centro. Con alguno marcado, el formulario solo ofrece los centros de esos tipos, '
			. 'y a quien su cuenta trae un centro de otro tipo se le dice que no puede inscribirse. '
			. 'Desde «Participantes», la organización puede seguir inscribiendo a quien haga falta.</small></fieldset>';
	}







	private static function workshops( array $a ): string {
		$html  = '<fieldset class="evt-tarjeta evt-campos"><legend>Elegir taller</legend>';
		$html .= self::toggle( 'evt_workshop_open', 'Se puede elegir taller', (bool) $a['workshop_open'] );
		$html .= self::dates( 'evt_workshop_start', 'evt_workshop_end', 'evt-ws', (string) $a['workshop_start'], (string) $a['workshop_end'] );
		$donde = (string) ( $a['workshop_where'] ?? RegistrationMetaKeys::WHERE_SIGNUP );
		$html .= '<fieldset class="evt-campo"><legend>Dónde se eligen los talleres</legend>';
		foreach ( RegistrationMetaKeys::workshop_places() as $valor => $rotulo ) {
			$html .= sprintf(
				'<label class="evt-check"><input type="radio" name="evt_workshop_where" value="%1$s"%2$s> %3$s</label>',
				esc_attr( $valor ),
				checked( $donde, $valor, false ),
				esc_html( $rotulo )
			);
		}
		$html .= '<small>«Aparte»: el formulario de inscripción no lleva talleres, y cada persona los elige después con el enlace de su correo o con su cuenta, mientras el plazo de talleres esté abierto. Útil cuando el programa se cierra más tarde que la inscripción.</small></fieldset>';
		$html .= '<p class="evt-ayuda">Sin fechas manda el interruptor. Quien ya se inscribió puede cambiar de taller '
			. 'mientras siga abierto, y un taller lleno deja de poder elegirse.</p>';
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-ws-max">Talleres por persona</label>'
				. '<input type="number" id="evt-ws-max" name="evt_workshop_max" min="1" max="10" step="1" value="%1$d">'
				. '<small>Nadie puede elegir dos sesiones del mismo taller ni dos talleres que coincidan en hora.</small></p>',
			max( 1, (int) ( $a['workshop_max'] ?? 1 ) )
		);
		$html .= self::toggle( 'evt_workshop_optional', 'Elegir taller es opcional', ! empty( $a['workshop_optional'] ) );
		$html .= '<p class="evt-ayuda">Sin marcar, elegir taller es <strong>obligatorio</strong> mientras queden plazas: en lista, al menos uno; '
			. 'por franjas y en cuadrante, uno en cada franja hasta completar «Talleres por persona». Si ya no queda ninguno que pueda coger, '
			. 'la inscripción se envía igual. Con la casilla marcada se puede enviar sin taller, y cada franja ofrece su «ninguno».</p>';
		$vista = (string) ( $a['workshop_view'] ?? RegistrationMetaKeys::VIEW_LIST );
		$html .= '<fieldset class="evt-campo"><legend>Cómo se enseñan los talleres a quien elige</legend>';
		foreach ( RegistrationMetaKeys::workshop_views() as $valor => $rotulo ) {
			$html .= sprintf(
				'<label class="evt-check"><input type="radio" name="evt_workshop_view" value="%1$s"%2$s> %3$s</label>',
				esc_attr( $valor ),
				checked( $vista, $valor, false ),
				esc_html( $rotulo )
			);
		}
		$html .= '<small>Una franja son los talleres del mismo día que empiezan y acaban a la misma hora. «Por franjas» y «En cuadrante» '
			. 'los agrupan así y dejan elegir uno en cada una: ponga en «Talleres por persona» tantos como franjas tenga un día. '
			. 'El cuadrante va bien con dos o tres franjas; con más, mejor por franjas.</small></fieldset>';
		$html .= self::toggle( 'evt_workshop_one_day', 'Cada persona asiste un solo día', ! empty( $a['one_day'] ) );
		$html .= '<p class="evt-ayuda">Para una jornada que se repite en varias sedes, cada una en su fecha: todos los talleres de una '
			. 'persona tienen que ser del mismo día. Por franjas y en cuadrante, el formulario pregunta primero qué día viene.</p>';
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-ws-help">Instrucciones para elegir taller <span class="evt-opcional">(opcional)</span></label>'
				. '<textarea id="evt-ws-help" name="evt_workshop_help" rows="3">%1$s</textarea>'
				. '<small>Salen encima de la lista de talleres, antes de las reglas, que se añaden solas.</small></p>',
			esc_textarea( (string) ( $a['workshop_help'] ?? '' ) )
		);
		$html .= '<p class="evt-ayuda">Un taller que se repite en dos horarios se crea dos veces en «Programa y talleres», '
			. '<strong>con el mismo título</strong> y distinta hora: así nadie puede apuntarse a las dos sesiones.</p>';
		return $html . '</fieldset>';
	}











	private static function dates( string $desde, string $hasta, string $id, string $inicio, string $fin ): string {
		return sprintf(
			'<div class="evt-form-fila evt-form-fila--2">'
				. '<p class="evt-campo evt-campo--fecha"><label for="%1$s-desde">Desde</label>%2$s</p>'
				. '<p class="evt-campo evt-campo--fecha"><label for="%1$s-hasta">Hasta</label>%3$s</p>'
				. '</div>',
			esc_attr( $id ),
			PanelParts::date_input( $id . '-desde', $desde, $inicio ),
			PanelParts::date_input( $id . '-hasta', $hasta, $fin )
		);
	}







	private static function has_file_question( array $preguntas ): bool {
		return in_array( 'file', array_column( $preguntas, 'type' ), true );
	}









	private static function questions( array $preguntas, array $tipos, bool $locked ): string {
		$html  = '<section class="evt-tarjeta evt-preguntas"><h3 class="evt-tarjeta__titulo">Preguntas de este evento</h3>';
		$html .= '<p class="evt-ayuda">Tres o cuatro, las de logística. El documento, el nombre, los apellidos, el correo, '
			. 'el teléfono, el centro y el consentimiento van siempre y no se tocan desde aquí.</p>';

		if ( $locked ) {
			$html .= '<p class="' . esc_attr( Assets::alert_class( 'warning' ) ) . '">Ya hay personas inscritas: se puede reescribir un rótulo y '
				. '<strong>añadir</strong> opciones, pero no cambiar el tipo de una pregunta ni quitarle una opción.</p>';
		}

		$filas = $preguntas;



		$filas[] = array(
			'id'       => '',
			'label'    => '',
			'type'     => 'text',
			'options'  => array(),
			'required' => false,
		);

		$html .= '<div class="evt-preguntas__lista" data-evt-preguntas>';
		foreach ( $filas as $i => $pregunta ) {
			$html .= self::row( (int) $i, $pregunta, $tipos, array() === $preguntas );
		}
		$html .= '</div>';




		$html .= '<p class="evt-acciones"><button type="button" class="' . esc_attr( Assets::button_class() ) . '" data-evt-pregunta-nueva hidden>'
			. wp_kses( Shell::icon_plus(), PanelParts::SVG ) . ' Añadir otra pregunta</button></p>';

		$html .= '<p class="evt-ayuda">Para quitar una pregunta, ábrala y marque «Quitar esta pregunta al guardar». '
			. 'Lo que ya hubiera contestado alguien no se borra: deja de verse, y vuelve si la pregunta vuelve.</p>';

		return $html . '</section>';
	}










	private static function row( int $i, array $p, array $tipos, bool $abierta ): string {
		$nueva   = '' === (string) $p['id'];
		$resumen = $nueva
			? '<span class="evt-pregunta__rotulo">Añadir una pregunta</span>'
			: sprintf(
				'<span class="evt-pregunta__rotulo">%1$s</span><span class="evt-pregunta__tipo">%2$s%3$s</span>',
				esc_html( (string) $p['label'] ),
				esc_html( (string) ( $tipos[ (string) $p['type'] ] ?? '' ) ),
				(bool) $p['required'] ? ' · obligatoria' : ''
			);

		$html  = '<details class="evt-pregunta' . ( $nueva ? ' evt-pregunta--nueva' : '' ) . '"' . ( $nueva && $abierta ? ' open' : '' ) . '>';
		$html .= '<summary>' . $resumen . '</summary><div class="evt-pregunta__cuerpo">';
		$html .= sprintf( '<input type="hidden" name="evt_q_id[%1$d]" value="%2$s">', $i, esc_attr( (string) $p['id'] ) );

		$html .= '<div class="evt-form-fila evt-form-fila--2">';
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-q-l-%1$d">Rótulo</label>'
				. '<input type="text" id="evt-q-l-%1$d" name="evt_q_label[%1$d]" value="%2$s" maxlength="200"></p>',
			$i,
			esc_attr( (string) $p['label'] )
		);
		$html .= '<p class="evt-campo"><label for="evt-q-t-' . $i . '">Tipo</label>'
			. '<select id="evt-q-t-' . $i . '" name="evt_q_type[' . $i . ']">';
		foreach ( $tipos as $valor => $nombre ) {
			$html .= sprintf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $valor ),
				selected( $valor, (string) $p['type'], false ),
				esc_html( $nombre )
			);
		}
		$html .= '</select></p></div>';




		$html .= sprintf(
			'<p class="evt-campo" data-evt-q-opciones="%3$s"><label for="evt-q-o-%1$d">Opciones, una por línea</label>'
				. '<textarea id="evt-q-o-%1$d" name="evt_q_options[%1$d]" rows="3">%2$s</textarea>'
				. '<small>Solo para «Una opción» y «Varias opciones».</small></p>',
			$i,
			esc_textarea( implode( "\n", (array) $p['options'] ) ),
			esc_attr( implode( ' ', array_filter( array_keys( $tipos ), array( RegistrationMetaKeys::class, 'has_options' ) ) ) )
		);

		$html .= self::toggle( 'evt_q_required[' . $i . ']', 'Obligatoria', (bool) $p['required'], 'evt-q-r-' . $i );



		if ( ! $nueva ) {
			$html .= sprintf(
				'<p class="evt-campo evt-pregunta__quitar"><label class="evt-check"><input type="checkbox" name="evt_q_remove[%1$d]" value="1"> Quitar esta pregunta al guardar</label></p>',
				$i
			);
		}

		return $html . '</div></details>';
	}







	private static function consent( array $a ): string {
		$html  = '<details class="evt-tarjeta evt-plegable"><summary>Protección de datos <span class="evt-state">versión '
			. (int) $a['consent_version'] . '</span></summary>';
		$html .= self::consent_editor( 'evt_consent_privacy', 'Información sobre el tratamiento de sus datos', (string) $a['consent_privacy'] );
		$html .= self::consent_editor( 'evt_consent_image', 'Consentimiento informado', (string) $a['consent_image'] );



		$html .= '<p class="evt-ayuda">Cambiar cualquiera de los dos textos crea una versión nueva; lo que ya aceptó alguien '
			. 'no se reescribe, y en la lista de participantes se ve qué versión aceptó cada persona.</p>';

		return $html . '</details>';
	}













	private static function consent_editor( string $name, string $label, string $value ): string {
		ob_start();
		wp_editor(
			$value,
			$name,
			array(
				'textarea_name' => $name,
				'textarea_rows' => 8,
				'media_buttons' => false,
			)
		);
		return '<div class="evt-campo"><label for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label>'
			. (string) ob_get_clean() . '</div>';
	}







	private static function button( array $v ): string {
		$abierto = '' !== (string) ( $v[ EventMetaKeys::SIGNUP_URL ] ?? '' ) || '' !== (string) ( $v[ EventMetaKeys::SIGNUP_SHOW ] ?? '' );

		$html  = '<details class="evt-tarjeta evt-plegable"' . ( $abierto ? ' open' : '' ) . '><summary>Botón de la portada e inscripción en otro sitio</summary>';
		$html .= self::toggle( EventMetaKeys::SIGNUP_SHOW, 'Mostrar el botón de inscripción en la portada del evento', '' !== (string) ( $v[ EventMetaKeys::SIGNUP_SHOW ] ?? '' ), 'evt-signup-show' );
		$html .= '<div class="evt-form-fila evt-form-fila--2">';
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-signup-label">Texto del botón</label><input type="text" id="evt-signup-label" name="%1$s" placeholder="Inscríbete" value="%2$s"></p>',
			esc_attr( EventMetaKeys::SIGNUP_LABEL ),
			esc_attr( (string) ( $v[ EventMetaKeys::SIGNUP_LABEL ] ?? '' ) )
		);
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-signup-url">Dirección, si la inscripción es en otro sitio</label><input type="url" id="evt-signup-url" name="%1$s" placeholder="https://" value="%2$s"><small>Con el formulario de aquí, déjela en blanco.</small></p>',
			esc_attr( EventMetaKeys::SIGNUP_URL ),
			esc_attr( (string) ( $v[ EventMetaKeys::SIGNUP_URL ] ?? '' ) )
		);
		$html .= '</div>';
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-signup-form">Formulario antiguo <span class="evt-state">Histórico</span></label>'
				. '<input type="number" id="evt-signup-form" name="%1$s" min="0" step="1" value="%2$s">'
				. '<small><strong>No lo rellene en un evento nuevo.</strong> Es el número del formulario del sistema anterior, solo para eventos migrados.</small></p>',
			esc_attr( EventMetaKeys::SIGNUP_FORM_ID ),
			esc_attr( (string) (int) ( $v[ EventMetaKeys::SIGNUP_FORM_ID ] ?? 0 ) )
		);
		return $html . '</details>';
	}










	private static function toggle( string $nombre, string $rotulo, bool $puesto, string $id = '' ): string {
		$id = '' !== $id ? $id : $nombre;
		return sprintf(
			'<div class="form-check form-switch evt-interruptor"><input class="form-check-input" type="checkbox" role="switch" id="%1$s" name="%2$s" value="1"%3$s> <label class="form-check-label" for="%1$s">%4$s</label></div>',
			esc_attr( $id ),
			esc_attr( $nombre ),
			checked( true, $puesto, false ),
			esc_html( $rotulo )
		);
	}
}
}








namespace Evt\PublicFront\View;

use Evt\PublicFront\Assets;
use Evt\PublicFront\Attendance;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;










if ( ! class_exists( 'Evt\PublicFront\View\EventAttendancePanel', false ) ) {
final class EventAttendancePanel {







	public static function html( array $m ): string {
		$datos = (array) $m['attendance'];

		$html = '<div class="evt-panel-cabecera"><div><h2 class="evt-panel-titulo">Asistencia</h2>'
			. '<p class="evt-sub">Cada punto de control tiene un código QR. Quien asiste lo escanea, entra con su cuenta y registra la hora. '
			. 'Un punto solo registra mientras está <strong>abierto</strong>: ábralo cuando lo proyecte y ciérrelo al terminar.</p></div></div>';

		if ( true !== ( $datos['has_page'] ?? false ) ) {
			$html .= '<p class="' . esc_attr( Assets::alert_class( 'warning' ) ) . '">El evento no tiene publicada su página de inscripción, '
				. 'y es la que abren los códigos QR. Publíquela en «Páginas» para que funcionen.</p>';
		}

		$html .= self::points( $m, (array) ( $datos['points'] ?? array() ), $datos );
		$html .= self::marks( $m, $datos );
		return $html;
	}









	private static function points( array $m, array $puntos, array $datos = array() ): string {
		$op    = EventWorkspace::PANEL_ATTENDANCE;
		$filas = $puntos;
		if ( count( $filas ) < Attendance::MAX_POINTS ) {
			$filas[] = array(
				'id'    => '',
				'label' => '',
				'open'  => false,
				'url'   => '',
			);
		}

		$html  = '<form class="evt-form" method="post" action="">';
		$html .= wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false, false );
		$html .= sprintf(
			'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d">',
			esc_attr( EventWorkspace::FIELD_DO ),
			esc_attr( $op ),
			esc_attr( EventWorkspace::FIELD_EVENT ),
			(int) $m['event_id']
		);
		$html .= '<section class="evt-tarjeta"><h3 class="evt-tarjeta__titulo">Puntos de control</h3>';
		if ( array() === $puntos ) {
			$html .= '<p class="evt-ayuda">Por ejemplo: «Entrada», «Mediodía» y «Salida». Escriba el primero y guarde.</p>';
		}
		$html .= '<div class="evt-puntos">';
		foreach ( $filas as $i => $punto ) {
			$html .= self::point( (int) $i, $punto, (string) ( $m['title'] ?? '' ), true === ( $datos['has_page'] ?? false ) );
		}
		$html .= '</div>';
		if ( array() !== $puntos ) {
			$html .= self::help();
		}
		$html .= '<p class="evt-ayuda">Cambiar el nombre de un punto no cambia su código: el QR impreso sigue valiendo. '
			. 'Eliminarlo lo invalida, y las marcas que tuviera dejan de verse.</p>';
		$html .= '<div class="evt-acciones"><button class="' . esc_attr( Assets::button_class( true ) ) . '" type="submit">Guardar los puntos</button></div>';
		$html .= '</section></form>';
		foreach ( $puntos as $punto ) {
			$html .= self::remove_form( (int) $m['event_id'], $punto );
		}
		return $html;
	}













	private static function remove_form( int $event_id, array $punto ): string {
		$op   = EventWorkspace::OP_ATT_POINT_DELETE;
		$fila = (int) hexdec( (string) $punto['id'] );
		return sprintf(
			'<form id="%1$s" method="post" action="" data-evt-confirm="%2$s" data-evt-confirm-ok="Eliminar el punto">%3$s'
				. '<input type="hidden" name="%4$s" value="%5$s"><input type="hidden" name="%6$s" value="%7$d"><input type="hidden" name="%8$s" value="%9$d"></form>',
			esc_attr( self::remove_form_id( $punto ) ),
			esc_attr( '¿Eliminar el punto de control «' . (string) $punto['label'] . '»? Su código QR dejará de servir y las marcas que tuviera dejarán de verse.' ),
			wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op, $fila ), false, false ),
			esc_attr( EventWorkspace::FIELD_DO ),
			esc_attr( $op ),
			esc_attr( EventWorkspace::FIELD_EVENT ),
			$event_id,
			esc_attr( EventWorkspace::FIELD_ROW ),
			$fila
		);
	}







	private static function remove_form_id( array $punto ): string {
		return 'evt-pt-del-' . (string) $punto['id'];
	}










	private static function point( int $i, array $punto, string $event = '', bool $ready = true ): string {
		$nuevo = '' === (string) $punto['id'];
		$html  = '<div class="evt-punto evt-tarjeta">';
		$html .= sprintf( '<input type="hidden" name="evt_pt_id[%1$d]" value="%2$s">', $i, esc_attr( (string) $punto['id'] ) );
		$html .= sprintf(
			'<p class="evt-campo"><label for="evt-pt-%1$d">%3$s</label><input type="text" id="evt-pt-%1$d" name="evt_pt_label[%1$d]" value="%2$s" maxlength="60" placeholder="%4$s"></p>',
			$i,
			esc_attr( (string) $punto['label'] ),
			$nuevo ? 'Añadir un punto' : 'Nombre',
			$nuevo ? 'Entrada' : ''
		);
		if ( $nuevo ) {
			return $html . '</div>';
		}

		$html  .= sprintf(
			'<div class="form-check form-switch evt-interruptor"><input class="form-check-input" type="checkbox" role="switch" id="evt-pt-open-%1$d" name="evt_pt_open[%1$d]" value="1"%2$s> <label class="form-check-label" for="evt-pt-open-%1$d">Abierto: registra asistencia ahora</label></div>',
			$i,
			checked( true, (bool) $punto['open'], false )
		);
		$cartel = Attendance::poster( (string) $punto['label'] );
		$html  .= sprintf(
			'<div class="evt-qr" data-evt-qr="%1$s" data-evt-qr-alt="%2$s" data-evt-qr-label="%4$s" data-evt-qr-event="%5$s" data-evt-qr-heading="%6$s" data-evt-qr-steps="%7$s"></div>'
				. '<p class="evt-ayuda"><a href="%1$s" target="_blank" rel="noopener">%3$s</a></p>',
			esc_url( (string) $punto['url'] ),
			esc_attr( 'Código QR de asistencia: ' . (string) $punto['label'] ),
			esc_html( (string) $punto['url'] ),
			esc_attr( (string) $punto['label'] ),
			esc_attr( $event ),
			esc_attr( $cartel['heading'] ),
			esc_attr( implode( '|', $cartel['steps'] ) )
		);


		if ( ! $ready ) {
			return $html . self::remove_button( $punto ) . '</div>';
		}


		$html .= '<p class="evt-acciones"><button type="button" class="' . esc_attr( Assets::button_class() ) . '" data-evt-qr-descargar hidden>Descargar el QR</button></p>';
		$html .= '<div class="' . esc_attr( Assets::alert_class( 'success' ) ) . ' evt-qr-despues" data-evt-qr-despues role="status" hidden>'
			. '<p><strong>Cartel descargado.</strong> Y ahora:</p><ol>'
			. '<li>Imprímalo en A4 o proyéctelo a pantalla completa.</li>'
			. '<li>Pruébelo con su móvil antes de que llegue la gente.</li>'
			. '<li>Marque «Abierto» y guarde cuando empiece el control; desmárquelo al terminar.</li>'
			. '</ol></div>';
		return $html . self::remove_button( $punto ) . '</div>';
	}









	private static function remove_button( array $punto ): string {
		return sprintf(
			'<p class="evt-acciones evt-punto__eliminar"><button type="submit" form="%1$s" class="%2$s">%3$s Eliminar</button></p>',
			esc_attr( self::remove_form_id( $punto ) ),
			esc_attr( Assets::button_class() . ' evt-mini evt-btn-borrar' ),
			wp_kses( Shell::icon( 'papelera' ), PanelParts::SVG )
		);
	}






	private static function help(): string {
		return '<details class="evt-ayuda-qr"><summary>Dónde colocar el QR y cómo usarlo</summary><ul>'
			. '<li><strong>Dónde.</strong> En la puerta de la sala o junto a la mesa de acreditación, a la altura de los ojos, con buena luz y sin reflejos. '
			. 'Si se espera mucha gente, ponga varias copias separadas para que no se forme cola.</li>'
			. '<li><strong>Tamaño.</strong> El código debe medir al menos una décima parte de la distancia desde la que se escanea: '
			. 'un A4 vale hasta unos dos metros; para una sala entera, proyéctelo.</li>'
			. '<li><strong>Cuándo.</strong> Cada punto solo registra mientras está abierto. Ábralo al empezar y ciérrelo al terminar: '
			. 'así una foto del código no sirve desde fuera.</li>'
			. '<li><strong>Qué hace quien asiste.</strong> Escanea con la cámara del móvil, inicia sesión con su cuenta y pulsa «' . esc_html( Attendance::BUTTON ) . '». Ve la hora registrada en pantalla.</li>'
			. '<li><strong>Si algo falla.</strong> Tenga impresa la hoja de firmas y marque después a mano en la tabla de abajo a quien no pudo con el móvil.</li>'
			. '</ul></details>';
	}








	private static function marks( array $m, array $datos ): string {
		$puntos   = (array) ( $datos['points'] ?? array() );
		$filas    = (array) ( $datos['rows'] ?? array() );
		$talleres = (array) ( $datos['workshops'] ?? array() );
		$taller   = (int) ( $datos['workshop'] ?? 0 );
		$event_id = (int) $m['event_id'];
		$base     = EventWorkspace::url( $event_id, EventWorkspace::PANEL_ATTENDANCE );

		$html = '<section class="evt-tarjeta"><h3 class="evt-tarjeta__titulo">Quién ha pasado</h3>';



		$accion  = (string) strtok( $base, '?' );
		$ocultos = array();
		parse_str( (string) wp_parse_url( $base, PHP_URL_QUERY ), $ocultos );
		$lee = '<form class="evt-form evt-filtro" method="get" action="' . esc_url( $accion ) . '">';
		foreach ( $ocultos as $clave => $valor ) {
			$lee .= '<input type="hidden" name="' . esc_attr( (string) $clave ) . '" value="' . esc_attr( (string) $valor ) . '">';
		}
		if ( array() !== $talleres ) {
			$lee .= '<div class="evt-form-campo"><label for="evt-at-taller">Taller</label><select id="evt-at-taller" name="' . esc_attr( EventWorkspace::ARG_WORKSHOP ) . '"><option value="">Todas las personas</option>';
			foreach ( $talleres as $id => $rotulo ) {
				$lee .= sprintf( '<option value="%1$d"%2$s>%3$s</option>', (int) $id, selected( $taller, (int) $id, false ), esc_html( (string) $rotulo ) );
			}
			$lee .= '</select></div><div class="evt-acciones"><button class="' . esc_attr( Assets::button_class() ) . '" type="submit">Filtrar</button></div>';
		}
		$lee .= '</form>';

		$hoja = add_query_arg(
			array(
				Attendance::ARG_SHEET        => '1',
				EventWorkspace::ARG_WORKSHOP => $taller > 0 ? (string) $taller : '',
			),
			$base
		);
		$lee .= '<div class="evt-acciones">';
		$lee .= '<a class="' . esc_attr( Assets::button_class() ) . '" href="' . esc_url( $hoja ) . '" target="_blank" rel="noopener">Hoja de firmas para imprimir</a>';
		$lee .= self::export_form( $event_id );
		$lee .= '</div>';

		$html .= EventWorkspaceView::outside_read_only( $m, $lee );

		if ( array() === $filas ) {
			return $html . '<p class="evt-vacio">Todavía no hay nadie inscrito' . ( $taller > 0 ? ' en este taller' : '' ) . '.</p></section>';
		}
		if ( array() === $puntos ) {
			return $html . '<p class="evt-ayuda">Cree un punto de control arriba para empezar a registrar la asistencia.</p></section>';
		}

		$op    = EventWorkspace::OP_ATT_MARKS;
		$html .= '<form class="evt-form" method="post" action="">';
		$html .= wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false, false );
		$html .= sprintf(
			'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d"><input type="hidden" name="%5$s" value="%6$s">',
			esc_attr( EventWorkspace::FIELD_DO ),
			esc_attr( $op ),
			esc_attr( EventWorkspace::FIELD_EVENT ),
			$event_id,
			esc_attr( EventWorkspace::ARG_WORKSHOP ),
			$taller > 0 ? (string) $taller : ''
		);
		$html .= '<p class="evt-ayuda">Las casillas son para marcar a mano a quien no pudo con el QR, o quitar una marca. Lo marcado a mano queda como tal.</p>';
		$html .= '<div class="evt-tabla-caja"><table class="evt-tabla"><thead><tr><th scope="col">Persona</th><th scope="col">Centro</th>';
		foreach ( $puntos as $punto ) {
			$html .= '<th scope="col">' . esc_html( (string) $punto['label'] ) . '</th>';
		}
		$html .= '</tr></thead><tbody>';
		foreach ( $filas as $fila ) {
			$id    = (int) $fila['id'];
			$html .= '<tr><td data-rotulo="Persona">' . esc_html( trim( $fila['surname'] . ', ' . $fila['name'], ', ' ) )
				. '<input type="hidden" name="evt_at_rows[]" value="' . esc_attr( (string) $id ) . '"></td>'
				. '<td data-rotulo="Centro">' . esc_html( '' !== (string) $fila['centre'] ? (string) $fila['centre'] : '—' ) . '</td>';
			foreach ( $puntos as $punto ) {
				$marca = $fila['marks'][ $punto['id'] ] ?? null;
				$texto = null === $marca ? '' : Attendance::time( (string) $marca['at'] ) . ( Attendance::BY_MANUAL === $marca['by'] ? ' (a mano)' : '' );
				$html .= sprintf(
					'<td data-rotulo="%1$s"><label class="evt-check"><input type="checkbox" name="evt_at[%2$d][%3$s]" value="1"%4$s> %5$s</label>%6$s</td>',
					esc_attr( (string) $punto['label'] ),
					$id,
					esc_attr( (string) $punto['id'] ),
					checked( null !== $marca, true, false ),
					esc_html( $texto ),

					null !== $marca ? sprintf( '<input type="hidden" name="evt_at_was[%1$d][%2$s]" value="1">', $id, esc_attr( (string) $punto['id'] ) ) : ''
				);
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table></div>';
		$html .= '<div class="evt-acciones"><button class="' . esc_attr( Assets::button_class( true ) ) . '" type="submit">Guardar la asistencia</button></div>';
		$html .= '</form></section>';
		return $html;
	}







	private static function export_form( int $event_id ): string {
		$op = EventWorkspace::OP_ATT_EXPORT;
		return '<form class="evt-form" method="post" action="">'
			. wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false, false )
			. sprintf(
				'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d">',
				esc_attr( EventWorkspace::FIELD_DO ),
				esc_attr( $op ),
				esc_attr( EventWorkspace::FIELD_EVENT ),
				$event_id
			)
			. '<button class="' . esc_attr( Assets::button_class() ) . '" type="submit">Exportar asistencia a CSV</button></form>';
	}
}
}








namespace Evt\PublicFront\View;

use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\SectionIcons;
use Evt\PublicFront\Shell;












if ( ! class_exists( 'Evt\PublicFront\View\EventSectionsPanel', false ) ) {
final class EventSectionsPanel {












	private static function publish_switch( array $m, array $fila ): string {
		$id        = (int) $fila['id'];
		$publicada = (bool) $fila['published'];
		$op        = $publicada ? 'unpublish' : 'publish';
		$rotulo    = $publicada ? 'Despublicar esta página' : 'Publicar esta página';

		ob_start();
		?>
		<form class="evt-accion evt-switch" method="post" action="">
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op, $id ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_SECTION ); ?>" value="<?php echo esc_attr( (string) $id ); ?>" />
			<label class="evt-switch-caja" title="<?php echo esc_attr( $rotulo ); ?>" data-bs-toggle="tooltip">
				<?php echo PanelParts::switch_face( $publicada, $publicada ? 'Borrador' : (string) $fila['status_label'], 'Publicada', ' data-evt-switch' );?>
				<span class="screen-reader-text"><?php echo esc_html( $rotulo ); ?></span>
			</label>
			<button type="submit" class="<?php echo esc_attr( Assets::button_class() . ' evt-mini evt-switch-boton' ); ?>"><?php echo esc_html( $publicada ? 'Despublicar' : 'Publicar' ); ?></button>
		</form>
		<?php
		return (string) ob_get_clean();
	}







	public static function html( array $m ): string {
		return true === $m['trash'] ? self::trash( $m ) : self::live( $m );
	}







	private static function live( array $m ): string {
		$filas = (array) $m['sections'];

		ob_start();
		?>
		<div class="evt-panel-cabecera"><div>
			<h2 class="evt-panel-titulo">Páginas</h2>
			<p class="evt-sub">En el orden en que salen en el menú del evento. Despublicar una la quita del menú sin perder nada de lo escrito. Al editar cada una se elige si sale en el menú, si tiene tarjeta en la portada, o las dos cosas.</p>
		</div></div>

		<?php echo self::trash_link( $m );?>
		<?php echo self::add_form( $m );?>

		<?php if ( array() === $filas ) : ?>
			<div class="evt-tabla-caja">
				<p class="evt-vacio">Este evento todavía no tiene ninguna sección. Añada la primera arriba.</p>
			</div>
		<?php else : ?>
			<div class="evt-tabla-caja">
				<table class="evt-tabla">
					<thead>
						<tr>
							<th scope="col">Orden</th>
							<th scope="col">Tipo</th>
							<th scope="col">Título</th>
							<th scope="col">Dirección</th>
							<th scope="col">Estado</th>
							<th scope="col">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $filas as $fila ) : ?>
							<?php echo self::row( $m, (array) $fila );?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}







	private static function trash_link( array $m ): string {
		$cuantas = count( (array) $m['trashed'] );
		if ( 0 === $cuantas ) {
			return '';
		}

		return '<p class="evt-acciones"><a href="'
			. esc_url( EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SECTIONS, array( EventWorkspace::ARG_TRASH => 1 ) ) )
			. '">' . esc_html( sprintf( 'Papelera (%d)', $cuantas ) ) . '</a></p>';
	}










	private static function trash( array $m ): string {
		$filas  = (array) $m['trashed'];
		$volver = EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_SECTIONS );
		$clases = Assets::button_class() . ' evt-mini';

		ob_start();
		?>
		<p class="evt-sub">
			Las secciones de este evento que se enviaron a la papelera. Nada se ha
			perdido: al restaurar una vuelve en borrador, así que no reaparece en
			el menú del evento hasta que la publique. Borrar algo de verdad y para
			siempre lo hace quien administra, desde el escritorio de WordPress:
			desde aquí no se destruye nada.
		</p>

		<p class="evt-acciones">
			<a href="<?php echo esc_url( $volver ); ?>">Volver a las secciones</a>
		</p>

		<?php if ( array() === $filas ) : ?>
			<div class="evt-tabla-caja">
				<p class="evt-vacio">La papelera de este evento está vacía.</p>
			</div>
		<?php else : ?>
			<div class="evt-tabla-caja">
				<table class="evt-tabla">
					<thead>
						<tr>
							<th scope="col">Tipo</th>
							<th scope="col">Título</th>
							<th scope="col">Dirección</th>
							<th scope="col">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $filas as $fila ) : ?>
							<?php $fila = (array) $fila; ?>
							<tr>
								<td data-rotulo="Tipo"><?php echo esc_html( (string) $fila['type_label'] ); ?></td>
								<td data-rotulo="Título"><?php echo esc_html( self::title_of( $fila ) ); ?></td>
								<td class="evt-slug" data-rotulo="Dirección"><?php echo esc_html( '' !== (string) $fila['slug'] ? (string) $fila['slug'] : '—' ); ?></td>
								<td data-rotulo="Acciones">
									<span class="evt-acciones">
										<?php
										$boton = self::action_form( $m, (int) $fila['id'], 'restore', 'restaurar', 'Restaurar la sección, en borrador', $clases );
										echo $boton;
										?>
									</span>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}










	private static function add_form( array $m ): string {
		$base = (string) $m['section_url'];
		if ( '' === $base ) {
			return '<p class="' . esc_attr( Assets::alert_class( 'warning' ) ) . '">'
				. esc_html( 'Todavía no existe la página del formulario de secciones, así que no se pueden añadir ni editar. Lo resuelve quien despliega el aplicativo.' )
				. '</p>';
		}




		$accion  = (string) strtok( $base, '?' );
		$ocultos = array();
		parse_str( (string) wp_parse_url( $base, PHP_URL_QUERY ), $ocultos );
		$ocultos[ EventWorkspace::ARG_EVENT ] = (string) (int) $m['event_id'];

		ob_start();
		?>
		<form class="evt-form evt-tarjeta" method="get" action="<?php echo esc_url( $accion ); ?>" data-evt-marco>
			<h2>Añadir sección</h2>
			<p>Elija qué va a ser la página nueva. El tipo decide los textos por defecto y el icono con que sale en la portada del evento.</p>
			<label for="evt-add-tipo">Tipo de sección</label>
			<div class="evt-campo-con-boton">
				<select id="evt-add-tipo" name="<?php echo esc_attr( EventWorkspace::ARG_TYPE ); ?>">
					<?php foreach ( (array) $m['section_types'] as $slug => $rotulo ) : ?>
						<option value="<?php echo esc_attr( (string) $slug ); ?>"><?php echo esc_html( (string) $rotulo ); ?></option>
					<?php endforeach; ?>
				</select>
				<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit">
					<?php echo wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?> Añadir sección
				</button>
			</div>
			<small>Si ninguna encaja, elija «Otra» y póngale el título que quiera.</small>
			<?php foreach ( $ocultos as $clave => $valor ) : ?>
				<input type="hidden" name="<?php echo esc_attr( (string) $clave ); ?>" value="<?php echo esc_attr( (string) $valor ); ?>" />
			<?php endforeach; ?>
		</form>
		<?php
		return (string) ob_get_clean();
	}








	private static function row( array $m, array $fila ): string {
		$id     = (int) $fila['id'];
		$titulo = self::title_of( $fila );
		$mini   = Assets::button_class() . ' evt-mini';


		$subir  = self::action_form( $m, $id, 'up', 'subir', 'Subir una posición', $mini, (bool) $fila['first'] );
		$bajar  = self::action_form( $m, $id, 'down', 'bajar', 'Bajar una posición', $mini, (bool) $fila['last'] );
		$borrar = self::action_form(
			$m,
			$id,
			'delete',
			'papelera',
			'Enviar a la papelera',
			$mini . ' evt-btn-borrar',
			false,
			sprintf( '¿Enviar «%s» a la papelera? Dejará de verse en el evento.', $titulo )
		);
		$estado = '';
		if ( (bool) $m['can_publish'] ) {
			$estado = self::publish_switch( $m, $fila );
		}

		ob_start();
		?>
		<tr>
			<td class="evt-num" data-rotulo="Orden"><?php echo esc_html( (string) (int) $fila['order'] ); ?></td>
			<td data-rotulo="Tipo">
				<span class="evt-tipo-seccion">
					<?php echo wp_kses( SectionIcons::svg( (string) ( $fila['icon'] ?? '' ), 18 ), SectionIcons::KSES ); ?>
					<?php echo esc_html( (string) $fila['type_label'] ); ?>
				</span>
			</td>
			<td data-rotulo="Título">
				<?php if ( $fila['published'] && '' !== (string) $fila['view_url'] ) : ?>
					<a href="<?php echo esc_url( (string) $fila['view_url'] ); ?>"><?php echo esc_html( $titulo ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $titulo ); ?>
				<?php endif; ?>
				<?php if ( ! empty( $fila['own_look'] ) ) : ?>
					<span class="evt-state evt-state-propia evt-marca-fila" title="<?php echo esc_attr( 'No sigue al evento en: ' . implode( ', ', (array) $fila['own_look'] ) ); ?>" data-bs-toggle="tooltip">Apariencia propia</span>
				<?php endif; ?>
				<?php if ( ! empty( $fila['menu_hidden'] ) ) : ?>
					<span class="evt-state evt-marca-fila" title="Tiene tarjeta en la portada, o su enlace, pero no sale en el menú de arriba" data-bs-toggle="tooltip">Fuera del menú</span>
				<?php endif; ?>
				<?php if ( ! empty( $fila['home_hidden'] ) ) : ?>
					<span class="evt-state evt-marca-fila" title="Sale en el menú, pero no tiene tarjeta en la portada del evento" data-bs-toggle="tooltip">Sin tarjeta en la portada</span>
				<?php endif; ?>
			</td>
			<td class="evt-slug" data-rotulo="Dirección"><?php echo esc_html( '' !== (string) $fila['slug'] ? (string) $fila['slug'] : '—' ); ?></td>
			<td data-rotulo="Estado">
				<?php if ( '' !== $estado ) : ?>
					<?php echo $estado;?>
				<?php else : ?>
					<span class="<?php echo esc_attr( $fila['published'] ? 'evt-state evt-state-publish' : 'evt-state evt-state-draft' ); ?>">
						<?php echo esc_html( (string) $fila['status_label'] ); ?>
					</span>
				<?php endif; ?>
			</td>
			<td data-rotulo="Acciones">
				<span class="evt-acciones">
					<?php
					$acciones = PanelParts::icon_link( (string) $fila['edit_url'], 'lapiz', 'Editar esta página', 'evt-abre-marco' )
						. PanelParts::icon_link(
							(string) $fila['view_url'],
							'ojo',
							$fila['published'] ? 'Ver esta página' : 'Previsualizar esta página, que está en borrador',
							'evt-abre-vista'
						);
					echo $acciones;
					?>
					<?php echo $subir;?>
					<?php echo $bajar;?>
					<?php echo $borrar;?>
				</span>
			</td>
		</tr>
		<?php
		return (string) ob_get_clean();
	}














	private static function action_form( array $m, int $id, string $op, string $icono, string $titulo, string $clases, bool $apagado = false, string $confirmar = '' ): string {

		return PanelParts::action( $m, $id, $op, $icono, $titulo, $clases, '', $apagado, $confirmar, EventWorkspace::FIELD_SECTION );
	}







	private static function title_of( array $fila ): string {
		$titulo = trim( (string) $fila['title'] );
		return '' !== $titulo ? $titulo : '(sin título)';
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;












if ( ! class_exists( 'Evt\PublicFront\View\EventDataPanel', false ) ) {
final class EventDataPanel {







	public static function html( array $m ): string {
		$v      = (array) $m['values'];
		$listas = (array) $m['terms'];




		$sel_area  = self::area_checks(
			'evt-area',
			EventWorkspace::FIELD_AREA,
			'Ámbitos organizativos',
			(array) ( $listas['tree'] ?? array() ),
			(string) $v[ EventWorkspace::FIELD_AREA ],
			(array) ( $m['foreign_areas'] ?? array() ),
			(bool) $m['can_set_area']
				? 'Los ámbitos que organizan el evento. Cualquiera de ellos puede editarlo.'
				: 'Seleccione solo ámbitos dentro de su subárbol.',
			(bool) $m['can_set_area']
		);
		$sel_tipo  = self::term_select(
			'evt-type',
			EventWorkspace::FIELD_TYPE,
			'Tipología',
			(array) ( $listas['type'] ?? array() ),
			(int) $v[ EventWorkspace::FIELD_TYPE ],
			'Jornadas, encuentro, congreso, taller… Sirve para agrupar eventos parecidos.'
		);
		$sel_curso = self::term_select(
			'evt-course',
			EventWorkspace::FIELD_COURSE,
			'Curso escolar',
			(array) ( $listas['course'] ?? array() ),
			(int) $v[ EventWorkspace::FIELD_COURSE ],
			'El curso al que pertenece, en la forma 2025-2026.'
		);
		$nuevo     = true === ( $m['nuevo'] ?? false );

		ob_start();
		?>
		<?php if ( ! $nuevo ) : ?>
			<div class="evt-panel-cabecera"><div><h2 class="evt-panel-titulo">Datos del evento</h2><p class="evt-sub">Lo que se anuncia, y de dónde sale el estado: próximo, abierto o finalizado.</p></div></div>
		<?php endif; ?>
		<form class="evt-form" method="post" action="" data-evt-cambios>
			<?php wp_nonce_field( EventWorkspace::nonce_action( EventWorkspace::PANEL_SETTINGS ), EventWorkspace::nonce_name( EventWorkspace::PANEL_SETTINGS ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( EventWorkspace::PANEL_SETTINGS ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />

			<fieldset class="evt-tarjeta">
				<legend>Identidad</legend>

				<div class="evt-form-campo">
					<label for="evt-title">Título del evento</label>
					<input type="text" id="evt-title" name="<?php echo esc_attr( EventWorkspace::FIELD_TITLE ); ?>" data-evt-slug-source
						required value="<?php echo esc_attr( (string) $v[ EventWorkspace::FIELD_TITLE ] ); ?>" />
					<small>El nombre completo, tal y como se anuncia. Es el que sale en grande en la cabecera.</small>
				</div>

				<div class="evt-form-campo">
					<label for="evt-event-slug">Dirección del evento</label>
					<input type="text" id="evt-event-slug" name="<?php echo esc_attr( EventWorkspace::FIELD_SLUG ); ?>" data-evt-slug-target
						value="<?php echo esc_attr( (string) $v[ EventWorkspace::FIELD_SLUG ] ); ?>" />
					<small>
						El final de la dirección del evento. Se propone a partir del título mientras no la escriba usted,
						y se puede fijar en borrador para anunciarla antes de publicar. Cambiar la de un evento ya
						publicado rompe los enlaces que apuntan a él.
						<?php if ( '' !== (string) ( $m['future_url'] ?? '' ) ) : ?>
							<br />Dirección: <code><?php echo esc_html( (string) $m['future_url'] ); ?></code>
						<?php endif; ?>
					</small>
				</div>

				<div class="evt-form-fila evt-form-fila--ancha">
					<div>
						<label for="evt-tagline">Lema <span class="evt-opcional">(opcional)</span></label>
						<input type="text" id="evt-tagline" name="<?php echo esc_attr( EventMetaKeys::TAGLINE ); ?>"
							value="<?php echo esc_attr( (string) $v[ EventMetaKeys::TAGLINE ] ); ?>" />
						<small>La línea corta que acompaña al título.</small>
					</div>
					<div>
						<label for="evt-hashtag">Etiqueta de redes</label>
						<input type="text" id="evt-hashtag" name="<?php echo esc_attr( EventMetaKeys::HASHTAG ); ?>"
							value="<?php echo esc_attr( (string) $v[ EventMetaKeys::HASHTAG ] ); ?>" />
						<small>Sin la almohadilla: <code>jornadas25</code>.</small>
					</div>
				</div>

				<div class="evt-form-campo">
					<label for="evt-intro">Texto introductorio</label>
					<textarea id="evt-intro" name="<?php echo esc_attr( EventMetaKeys::INTRO ); ?>" rows="6"><?php echo esc_textarea( (string) $v[ EventMetaKeys::INTRO ] ); ?></textarea>
					<small>Dos o tres párrafos: de qué va y a quién se dirige. Se lee en la portada, debajo de la cabecera.</small>
				</div>
			</fieldset>

			<fieldset class="evt-tarjeta">
				<legend>Cuándo y dónde</legend>

				<?php echo self::days( (string) ( $v[ EventMetaKeys::DAYS ] ?? '' ) );?>

				<div class="evt-form-campo">
					<label for="evt-venue">Sedes</label>
					<input type="text" id="evt-venue" name="<?php echo esc_attr( EventMetaKeys::VENUE ); ?>"
						value="<?php echo esc_attr( (string) $v[ EventMetaKeys::VENUE ] ); ?>" />
					<small>Dónde ocurre, tal y como se anuncia. Si son varias, sepárelas con comas; si es en línea, escríbalo así.</small>
				</div>
			</fieldset>

			<fieldset class="evt-tarjeta">
				<legend>Clasificación</legend>

				<div class="evt-form-fila">
					<div><?php echo $sel_area;?></div>
					<div><?php echo $sel_tipo;?></div>
					<div><?php echo $sel_curso;?></div>
				</div>
			</fieldset>

			<?php echo PanelParts::save_bar( $nuevo ? 'Crear el evento' : 'Guardar los datos' );?>
		</form>
		<?php
		return (string) ob_get_clean();
	}













	private static function days( string $guardados ): string {
		$dias   = array_filter( array_map( 'trim', explode( ',', $guardados ) ), 'strlen' );
		$dias[] = '';

		ob_start();
		?>
		<div class="evt-form-campo evt-dias" role="group" aria-labelledby="evt-days-rotulo">
			<span class="evt-rotulo" id="evt-days-rotulo">Días del evento</span>
			<div class="evt-dias__filas" data-evt-filas>
				<?php foreach ( array_values( $dias ) as $i => $dia ) : ?>
					<div data-evt-fila>
						<label class="screen-reader-text" for="evt-day-<?php echo esc_attr( (string) $i ); ?>">Día del evento</label>
						<?php echo PanelParts::date_input( 'evt-day-' . $i, EventMetaKeys::DAYS . '[' . $i . ']', (string) $dia );?>
						<button type="button" class="<?php echo esc_attr( Assets::button_class() ); ?> evt-mini-icono" data-evt-fila-quita aria-label="Quitar este día" title="Quitar este día" hidden>
							<?php echo wp_kses( Shell::icon( 'cerrar' ), PanelParts::SVG ); ?>
						</button>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="evt-acciones">
				<button type="button" class="<?php echo esc_attr( Assets::button_class() ); ?>" data-evt-filas-nueva hidden>
					<?php echo wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?> Añadir otro día
				</button>
			</p>
			<small>
				Uno por cada día en que hay evento. Los días sueltos se anuncian «6 y 13 de febrero de 2027»;
				los seguidos, «Del 6 al 8 de febrero de 2027». Un día se quita con su × o vaciando su casilla, y guardando.
			</small>
		</div>
		<?php
		return (string) ob_get_clean();
	}





















	private static function area_checks( string $id, string $nombre, string $rotulo, array $terminos, string $elegidos, array $foreign, string $ayuda, bool $todos = false ): string {
		$ids = array_map( 'absint', explode( ',', $elegidos ) );
		ob_start();
		?>
		<fieldset class="evt-ambitos"><legend><?php echo esc_html( $rotulo ); ?></legend>
			<input type="hidden" name="evt_area_present" value="1" />
			<?php echo self::area_tree( $nombre, $terminos, $ids );?>
			<?php if ( $todos ) : ?>
				<?php echo Shell::admin_note( 'Puede asignar cualquier ámbito, no solo los de su subárbol.' );?>
			<?php endif; ?>
			<?php if ( $foreign ) : ?>
				<p>Otros ámbitos organizadores (solo lectura):</p>
				<ul>
				<?php
				foreach ( $foreign as $label ) :
					?>
					<li><?php echo esc_html( $label ); ?></li><?php endforeach; ?></ul>
				<small>Se conservarán al guardar. Solo administración o una persona de ese ámbito puede modificar su participación.</small><br />
			<?php endif; ?>
			<small><?php echo esc_html( $ayuda ); ?></small>
		</fieldset>
		<?php
		return (string) ob_get_clean();
	}












	private static function area_tree( string $nombre, array $filas, array $ids ): string {
		if ( array() === $filas ) {
			return '<p class="evt-ayuda">No hay ningún ámbito que pueda elegir. Pídalo a quien administre el aplicativo.</p>';
		}

		$html  = '<ul class="evt-arbol" data-evt-arbol>';
		$nivel = (int) $filas[0]['depth'];
		$total = count( $filas );
		foreach ( $filas as $i => $fila ) {
			$profundidad = (int) $fila['depth'];
			$tiene_hijos = $i + 1 < $total && (int) $filas[ $i + 1 ]['depth'] > $profundidad;

			$html .= '<li' . ( $tiene_hijos ? ' class="evt-arbol__rama"' : '' ) . '><div class="evt-arbol__fila">';
			if ( $tiene_hijos ) {
				$html .= '<button type="button" class="evt-arbol__plegar" aria-expanded="true" hidden data-evt-arbol-plegar>'
					. '<span class="screen-reader-text">' . esc_html( sprintf( 'Mostrar u ocultar lo que cuelga de %s', (string) $fila['name'] ) ) . '</span></button>';
			}
			if ( ! empty( $fila['selectable'] ) ) {
				$html .= sprintf(
					'<label title="%4$s"><input type="checkbox" name="%1$s[]" value="%2$d"%3$s /> %5$s</label>',
					esc_attr( $nombre ),
					(int) $fila['id'],
					checked( in_array( (int) $fila['id'], $ids, true ), true, false ),
					esc_attr( (string) $fila['path'] ),
					esc_html( (string) $fila['name'] )
				);
			} else {
				$html .= '<span class="evt-arbol__contexto" title="' . esc_attr( (string) $fila['path'] ) . '">'
					. esc_html( (string) $fila['name'] ) . '</span>';
			}
			$html .= '</div>';

			if ( $tiene_hijos ) {
				$html .= '<ul>';
				continue;
			}
			$html .= '</li>';


			$siguiente = $i + 1 < $total ? (int) $filas[ $i + 1 ]['depth'] : $nivel;
			for ( $d = $profundidad; $d > $siguiente; $d-- ) {
				$html .= '</ul></li>';
			}
		}
		return $html . '</ul>';
	}












	private static function term_select( string $id, string $nombre, string $rotulo, array $terminos, int $elegido, string $ayuda ): string {
		ob_start();
		?>
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $rotulo ); ?></label>
		<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nombre ); ?>">
			<option value="0">— Sin asignar —</option>
			<?php foreach ( $terminos as $term_id => $texto ) : ?>
				<option value="<?php echo esc_attr( (string) (int) $term_id ); ?>" <?php selected( (int) $term_id, $elegido ); ?>>
					<?php echo esc_html( (string) $texto ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<small><?php echo esc_html( $ayuda ); ?></small>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;














if ( ! class_exists( 'Evt\PublicFront\View\EventAppearancePanel', false ) ) {
final class EventAppearancePanel {








	private const SHAPE_SAMPLE = 'data:image/svg+xml;charset=utf8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2272%22%20height%3D%2272%22%3E%3Crect%20width%3D%2272%22%20height%3D%2272%22%20fill%3D%22%23c3cad2%22%2F%3E%3Ccircle%20cx%3D%2236%22%20cy%3D%2226%22%20r%3D%2213%22%20fill%3D%22%238a97a6%22%2F%3E%3Cpath%20d%3D%22M8%2072c0-16%2012-26%2028-26s28%2010%2028%2026z%22%20fill%3D%22%238a97a6%22%2F%3E%3C%2Fsvg%3E';











	private static function own_look_notice( array $filas ): string {
		$propias = array_filter(
			$filas,
			static function ( $fila ): bool {
				return ! empty( $fila['own_look'] );
			}
		);
		if ( array() === $propias ) {
			return '';
		}

		ob_start();
		?>
		<div class="<?php echo esc_attr( Assets::alert_class( 'info' ) . ' evt-propia' ); ?>">
			<p><strong>Estas secciones tienen apariencia propia</strong> y no cambian con lo que elija aquí en lo que se indica:</p>
			<ul>
				<?php foreach ( $propias as $fila ) : ?>
					<li>
						<?php if ( '' !== (string) ( $fila['edit_url'] ?? '' ) ) : ?>
							<a class="evt-abre-marco" href="<?php echo esc_url( (string) $fila['edit_url'] ); ?>"><?php echo esc_html( (string) $fila['title'] ); ?></a>:
						<?php else : ?>
							<?php echo esc_html( (string) $fila['title'] ); ?>:
						<?php endif; ?>
						<?php echo esc_html( implode( ', ', (array) $fila['own_look'] ) ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<p>Lo normal es que todas sigan al evento. Para devolver una, ábrala y, en «Apariencia de esta sección», marque «Volver a la apariencia del evento».</p>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	public static function html( array $m ): string {
		$v      = (array) $m['values'];
		$subir  = (bool) $m['can_upload'];
		$medios = (array) $m['media'];



		$v[ EventMetaKeys::HEADER_BG ]   = self::color( (string) $v[ EventMetaKeys::HEADER_BG ], '#1b4f8a' );
		$v[ EventMetaKeys::HEADER_TEXT ] = self::color( (string) $v[ EventMetaKeys::HEADER_TEXT ], '#ffffff' );



		$sin_acento                 = '' === trim( (string) ( $v[ EventMetaKeys::ACCENT ] ?? '' ) );
		$v[ EventMetaKeys::ACCENT ] = self::color( (string) ( $v[ EventMetaKeys::ACCENT ] ?? '' ), (string) $v[ EventMetaKeys::HEADER_BG ] );




		$vista         = self::preview( $m, $v );
		$color_bg      = self::color_field(
			'evt-header-bg',
			EventMetaKeys::HEADER_BG,
			'Color de fondo',
			(string) $v[ EventMetaKeys::HEADER_BG ],
			'Puede pulsar la muestra o escribir el código, por ejemplo #1b4f8a.'
		);
		$color_txt     = self::color_field(
			'evt-header-text',
			EventMetaKeys::HEADER_TEXT,
			'Color del texto',
			(string) $v[ EventMetaKeys::HEADER_TEXT ],
			'Sobre fondos oscuros, blanco (#ffffff); sobre claros, casi negro (#1b1b1b).'
		);
		$color_acento  = self::color_field(
			'evt-accent',
			EventMetaKeys::ACCENT,
			'Color de acento',
			(string) $v[ EventMetaKeys::ACCENT ],
			'El de los títulos de las tarjetas, el «Acerca de» y las rayas bajo los títulos.'
		);
		$sel_titulo    = self::select(
			'evt-title-font',
			EventMetaKeys::TITLE_FONT,
			'Tipografía de los títulos',
			EventMetaKeys::fonts(),
			(string) $v[ EventMetaKeys::TITLE_FONT ],
			'La del nombre del evento y la de los encabezados.'
		);
		$sel_cuerpo    = self::select(
			'evt-body-font',
			EventMetaKeys::BODY_FONT,
			'Tipografía del texto',
			EventMetaKeys::fonts(),
			(string) $v[ EventMetaKeys::BODY_FONT ],
			'La de los párrafos. Una de palo seco se lee mejor en pantalla.'
		);
		$sel_forma     = self::select(
			'evt-image-shape',
			EventMetaKeys::IMAGE_SHAPE,
			'Forma de las fotos de personas',
			EventMetaKeys::image_shapes(),
			(string) $v[ EventMetaKeys::IMAGE_SHAPE ],
			'Afecta a las fotografías de ponentes. Redonda recorta la imagen en círculo.'
		);
		$sel_sep       = self::select(
			'evt-separator',
			EventMetaKeys::SEPARATOR,
			'Separador de la cabecera',
			EventMetaKeys::separators(),
			(string) $v[ EventMetaKeys::SEPARATOR ],
			'La silueta con la que termina la banda de arriba. «Sin separador» deja el corte recto.'
		);
		$sel_programa  = self::select(
			'evt-programme-layout',
			EventMetaKeys::PROGRAMME_LAYOUT,
			'Diseño del programa',
			EventMetaKeys::programme_layouts(),
			(string) ( $v[ EventMetaKeys::PROGRAMME_LAYOUT ] ?? '' ),
			'Cómo se reparten los días en la página del programa.'
		);
		$img_logo      = self::image_field(
			'evt_logo',
			'Logo acompañante',
			self::image_of( (int) ( $medios['logo'] ?? 0 ) ),
			'Junto al título. Mejor un PNG con fondo transparente.',
			$subir
		);
		$img_banner    = self::image_field(
			'evt_header_banner',
			'Banner de cabecera',
			self::image_of( (int) ( $medios['header_banner'] ?? 0 ) ),
			'Sustituye la cabecera solo en la portada. Al menos 1920 píxeles de ancho.',
			$subir,
			1920
		);
		$img_fondo     = self::image_field(
			'evt_header_bg_image',
			'Fondo de la cabecera',
			self::image_of( (int) ( $medios['header_bg'] ?? 0 ) ),
			'Detrás del título en todas las páginas del evento, sobre el color de fondo. En las secciones ocupa el sitio de su imagen, que deja de salir en la cabecera.',
			$subir
		);
		$logos         = self::sponsors( (array) ( $medios['sponsors'] ?? array() ), $subir );
		$img_cartel    = self::image_field(
			'evt_poster',
			'Cartel del evento',
			self::image_of( (int) ( $medios['poster'] ?? 0 ) ),
			'En la portada, y a tamaño completo al pulsarlo. Es también el que sale en el listado y en la línea del tiempo.',
			$subir
		);
		$img_destacada = self::image_field(
			'evt_featured',
			'Imagen destacada',
			self::image_of( (int) ( $medios['featured'] ?? 0 ) ),
			'Al compartir el enlace. Apaisada se recorta menos.',
			$subir
		);

		ob_start();
		?>
		<div class="evt-panel-cabecera"><div><h2 class="evt-panel-titulo">Apariencia</h2><p class="evt-sub">Se aplica a todas las páginas del evento. La muestra cambia al momento; nada se guarda hasta pulsar «Guardar la apariencia».</p></div></div>
		<?php echo self::own_look_notice( (array) ( $m['sections'] ?? array() ) );?>
		<form class="evt-form" method="post" action="" enctype="multipart/form-data" data-evt-cambios>
			<?php wp_nonce_field( EventWorkspace::nonce_action( EventWorkspace::PANEL_LOOK ), EventWorkspace::nonce_name( EventWorkspace::PANEL_LOOK ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( EventWorkspace::PANEL_LOOK ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />

			<div class="evt-apariencia">
			<div class="evt-apariencia__ajustes">
			<fieldset class="evt-tarjeta">
				<legend>Colores</legend>

				<div class="evt-form-fila">
					<div><?php echo $color_bg;?></div>
					<div><?php echo $color_txt;?></div>
				</div>
				<div class="evt-form-fila">
					<div><?php echo $color_acento;?>
					<?php if ( $sin_acento ) : ?>
						<input type="hidden" name="evt_accent_follows" value="<?php echo esc_attr( (string) $v[ EventMetaKeys::ACCENT ] ); ?>" />
					<?php endif; ?></div>
				</div>
			</fieldset>

			<fieldset class="evt-tarjeta">
				<legend>Tipografía y remate</legend>

				<div class="evt-form-fila">
					<div><?php echo $sel_titulo;?></div>
					<div><?php echo $sel_cuerpo;?></div>
				</div>
				<div class="evt-form-fila">
					<div><?php echo $sel_forma;?></div>
					<div><?php echo $sel_sep;?></div>
				</div>
				<div class="evt-form-fila">
					<div><?php echo $sel_programa;?></div>
				</div>
				<label class="evt-check">
					<input type="checkbox" name="<?php echo esc_attr( EventMetaKeys::MENU_ICONS ); ?>" value="1" <?php checked( '' !== (string) ( $v[ EventMetaKeys::MENU_ICONS ] ?? '' ) ); ?> />
					Mostrar el icono de cada sección en el menú de arriba
				</label>
			</fieldset>

			<fieldset class="evt-tarjeta">
				<legend>Imágenes</legend>
				<p class="evt-ayuda">De la biblioteca de medios del sitio: JPG, PNG, WEBP o GIF.</p>

				<?php if ( ! $subir ) : ?>
					<p class="<?php echo esc_attr( Assets::alert_class( 'warning' ) ); ?>">
						Su perfil no puede subir ficheros, así que las imágenes solo se pueden quitar. Pídalo a quien administre el aplicativo.
					</p>
				<?php endif; ?>

				<div class="evt-imagenes">
					<?php echo $img_cartel;?>
					<?php echo $img_logo;?>
					<?php echo $img_banner;?>
					<?php echo $img_fondo;?>
					<?php echo $img_destacada;?>
				</div>
			</fieldset>

			<fieldset class="evt-tarjeta">
				<legend>Logos corporativos</legend>
				<p class="evt-ayuda">El programa en PDF se sube en la pestaña «Programa». Los logos corporativos salen abajo del todo en la portada, en fila, cada uno con su enlace si lo tiene. Para añadir más, guarde y aparecerán huecos nuevos.</p>
				<?php echo $logos;?>
			</fieldset>
			</div>
			<aside class="evt-apariencia__muestra" aria-label="Así se verá">
				<?php echo $vista;?>
			</aside>
			</div>

			<?php echo PanelParts::save_bar( 'Guardar la apariencia' );?>
		</form>
		<?php
		return (string) ob_get_clean();
	}








	private static function sponsors( array $logos, bool $can_load ): string {
		$filas = array_values( array_filter( $logos, 'is_array' ) );
		$total = count( $filas ) + EventWorkspace::SPONSOR_BLANKS;

		ob_start();
		?>
		<input type="hidden" name="evt_sponsor_rows" value="<?php echo esc_attr( (string) $total ); ?>" />
		<div class="evt-imagenes">
			<?php for ( $i = 0; $i < $total; $i++ ) : ?>
				<?php $logo = $filas[ $i ] ?? array(); ?>
				<div>
					<?php
					$campo = self::image_field(
						'evt_sponsor_' . $i,
						'Logo ' . ( $i + 1 ),
						self::image_of( (int) ( $logo['id'] ?? 0 ) ),
						'Mejor un PNG con fondo transparente.',
						$can_load
					);
					echo $campo;
					?>
					<div class="evt-form-campo">
						<label for="<?php echo esc_attr( 'evt-sponsor-url-' . $i ); ?>">Enlace del logo <?php echo esc_html( (string) ( $i + 1 ) ); ?></label>
						<input class="form-control" type="url" id="<?php echo esc_attr( 'evt-sponsor-url-' . $i ); ?>"
							name="<?php echo esc_attr( 'evt_sponsor_url_' . $i ); ?>"
							value="<?php echo esc_attr( (string) ( $logo['url'] ?? '' ) ); ?>" placeholder="https://" />
					</div>
				</div>
			<?php endfor; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}












	private static function preview( array $m, array $v ): string {
		$logo   = self::image_of( (int) ( $m['media']['logo'] ?? 0 ) );
		$sep    = (string) $v[ EventMetaKeys::SEPARATOR ];
		$titulo = (string) $v[ EventWorkspace::FIELD_TITLE ];
		$fuente = (string) $v[ EventMetaKeys::TITLE_FONT ];
		$cuerpo = (string) $v[ EventMetaKeys::BODY_FONT ];
		$forma  = (string) $v[ EventMetaKeys::IMAGE_SHAPE ];

		ob_start();
		?>
		<div class="evt-preview" data-evt-preview>
			<div class="evt-preview-cabecera" data-evt-preview-header
				style="background-color:<?php echo esc_attr( (string) $v[ EventMetaKeys::HEADER_BG ] ); ?>;color:<?php echo esc_attr( (string) $v[ EventMetaKeys::HEADER_TEXT ] ); ?>">
				<?php if ( '' !== (string) ( $logo['url'] ?? '' ) ) : ?>
					<img class="evt-preview-logo" src="<?php echo esc_url( (string) $logo['url'] ); ?>" alt="" />
				<?php endif; ?>
				<p class="evt-preview-titulo<?php echo esc_attr( '' !== $fuente ? ' evt-font-' . $fuente : '' ); ?>" data-evt-preview-title>
					<?php echo esc_html( '' !== $titulo ? $titulo : 'Nombre del evento' ); ?>
				</p>
				<p class="evt-preview-lema" data-evt-preview-tagline><?php echo esc_html( (string) $v[ EventMetaKeys::TAGLINE ] ); ?></p>
				<span class="evt-preview-sep" data-evt-preview-sep>
					<?php foreach ( EventMetaKeys::separators() as $slug => $rotulo ) : ?>
						<span data-sep="<?php echo esc_attr( (string) $slug ); ?>" <?php echo esc_attr( (string) $slug === $sep ? '' : 'hidden' ); ?>>
							<?php if ( isset( EventChrome::SEPARATORS[ $slug ] ) ) : ?>
								<svg viewBox="0 0 1200 60" preserveAspectRatio="none" role="img" aria-label="<?php echo esc_attr( (string) $rotulo ); ?>">
									<path fill="currentColor" d="<?php echo esc_attr( EventChrome::SEPARATORS[ $slug ] ); ?>"></path>
								</svg>
							<?php endif; ?>
						</span>
					<?php endforeach; ?>
				</span>
			</div>
			<div class="evt-preview-cuerpo<?php echo esc_attr( '' !== $cuerpo ? ' evt-font-' . $cuerpo : '' ); ?>" data-evt-preview-body>
				<span class="<?php echo esc_attr( 'evt-shape-' . ( EventMetaKeys::SHAPE_CIRCLE === $forma ? 'circle' : 'square' ) ); ?>" data-evt-preview-shape>
					<?php ?>
					<img src="<?php echo esc_attr( self::SHAPE_SAMPLE ); ?>" width="72" height="72" alt="Ejemplo de la forma de las fotografías" />
				</span>
				Así se verá la cabecera y así se recortarán las fotos de las personas.
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}








	private static function color( string $valor, string $fallback ): string {
		$limpio = sanitize_hex_color( $valor );
		return is_string( $limpio ) && '' !== $limpio ? $limpio : $fallback;
	}











	public static function image_of( int $attachment_id ): array {
		$nada = array(
			'id'     => 0,
			'url'    => '',
			'name'   => '',
			'width'  => 0,
			'height' => 0,
		);
		if ( $attachment_id <= 0 ) {
			return $nada;
		}

		$url = (string) wp_get_attachment_image_url( $attachment_id, 'medium' );
		if ( '' === $url && 'attachment' === get_post_type( $attachment_id ) ) {

			$url = (string) wp_mime_type_icon( $attachment_id );
		}
		if ( '' === $url ) {


			return $nada;
		}

		$entero  = wp_get_attachment_image_src( $attachment_id, 'full' );
		$fichero = (string) get_attached_file( $attachment_id );

		return array(
			'id'     => $attachment_id,
			'url'    => $url,
			'name'   => '' !== $fichero ? wp_basename( $fichero ) : (string) get_the_title( $attachment_id ),
			'width'  => is_array( $entero ) ? (int) $entero[1] : 0,
			'height' => is_array( $entero ) ? (int) $entero[2] : 0,
		);
	}














	private static function color_field( string $id, string $nombre, string $rotulo, string $valor, string $ayuda ): string {
		ob_start();
		?>
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $rotulo ); ?></label>
		<span class="evt-color">
			<input type="color" value="<?php echo esc_attr( $valor ); ?>"
				data-evt-color-for="<?php echo esc_attr( $id ); ?>"
				aria-label="<?php echo esc_attr( $rotulo . ': elegir con el selector' ); ?>" />
			<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nombre ); ?>"
				value="<?php echo esc_attr( $valor ); ?>" pattern="#[0-9a-fA-F]{6}" placeholder="#1b4f8a"
				inputmode="text" spellcheck="false" />
		</span>
		<small><?php echo esc_html( $ayuda ); ?></small>
		<?php
		return (string) ob_get_clean();
	}












	private static function select( string $id, string $nombre, string $rotulo, array $lista, string $elegido, string $ayuda ): string {
		ob_start();
		?>
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $rotulo ); ?></label>
		<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nombre ); ?>">
			<?php foreach ( $lista as $slug => $texto ) : ?>
				<option value="<?php echo esc_attr( (string) $slug ); ?>" <?php selected( (string) $slug, $elegido ); ?>>
					<?php echo esc_html( (string) $texto ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<small><?php echo esc_html( $ayuda ); ?></small>
		<?php
		return (string) ob_get_clean();
	}




















	public static function image_field( string $campo, string $rotulo, array $imagen, string $ayuda, bool $can_load, int $min_width = 0, string $type = 'image' ): string {
		return PanelParts::media_field(
			array(
				'name'      => $campo . '_id',
				'id'        => $campo,
				'label'     => $rotulo,
				'help'      => $ayuda,
				'file'      => $imagen,
				'can_load'  => $can_load,
				'can_clear' => true,
				'min_width' => $min_width,
				'type'      => $type,
				'fallback'  => $campo,
			)
		);
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\CodeEditor;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;
















if ( ! class_exists( 'Evt\PublicFront\View\EventCodePanel', false ) ) {
final class EventCodePanel {




	private const WHY_JS = 'Este recuadro solo lo ve quien administra el aplicativo. El CSS de arriba lo escribe también quien organiza el evento; esto no, porque no cambia cómo se ve una página: ejecuta un programa en el navegador de quien la visite.';







	public static function html( array $m ): string {
		$css_ok = (bool) $m['can_edit_css'];
		$js_ok  = (bool) $m['can_edit_js'];
		$codigo = (array) $m['code'];

		$bloque_css = $css_ok ? self::css_card( (string) ( $codigo['css'] ?? '' ) ) : self::missing_css();
		$bloque_js  = $js_ok ? self::js_box( (string) ( $codigo['js'] ?? '' ) ) : self::missing_js();

		ob_start();
		?>
		<div class="evt-panel-cabecera"><div><h2 class="evt-panel-titulo">Código</h2><p class="evt-sub">Se aplica a todas las páginas de este evento, y nunca sale de él.</p></div></div>
		<form class="evt-form" method="post" action="" data-evt-cambios>
			<?php wp_nonce_field( EventWorkspace::nonce_action( EventWorkspace::PANEL_CODE ), EventWorkspace::nonce_name( EventWorkspace::PANEL_CODE ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( EventWorkspace::PANEL_CODE ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />

			<p class="evt-ayuda">Cada página puede añadir además el suyo, que va después de este y sirve para afinarlo.</p>

			<?php echo $bloque_css;?>
			<?php echo $bloque_js;?>

			<?php if ( $css_ok || $js_ok ) : ?>
				<?php echo PanelParts::save_bar( 'Guardar el código' );?>
			<?php endif; ?>
		</form>
		<?php
		return (string) ob_get_clean();
	}







	private static function css_card( string $valor ): string {
		$campo = CodeEditor::field(
			array(
				'mode'  => CodeEditor::MODE_CSS,
				'name'  => EventMetaKeys::CUSTOM_CSS,
				'id'    => 'evt-custom-css',
				'label' => 'CSS del evento',
				'value' => $valor,
				'help'  => 'Reglas de estilo, tal cual las escribiría en una hoja: un selector, una llave y las propiedades dentro. No hace falta la etiqueta <style>, se pone sola. Deje el campo vacío para no aplicar ninguna.',
			)
		);

		ob_start();
		?>
		<fieldset class="evt-tarjeta">
			<legend>Hoja de estilos a medida</legend>
			<p>
				Para los retoques que «Apariencia» no cubre. Se imprime en la cabecera de cada página del
				evento, la última de todas, así que entre dos reglas iguales gana la suya. Si aun así algo
				no cambia, es que la regla del aplicativo apunta más fino: escriba la suya con el mismo
				detalle. Y si el editor no la acepta, mire su margen izquierdo: el comprobador señala ahí
				los errores de sintaxis.
			</p>
			<?php echo $campo;?>
		</fieldset>
		<?php
		return (string) ob_get_clean();
	}







	private static function js_box( string $valor ): string {
		$campo = CodeEditor::field(
			array(
				'mode'  => CodeEditor::MODE_JS,
				'name'  => EventMetaKeys::CUSTOM_JS,
				'id'    => 'evt-custom-js',
				'label' => 'JavaScript del evento',
				'value' => $valor,
				'help'  => 'Código JavaScript, sin la etiqueta <script>: se pone sola. Se ejecuta al final de la página, con el documento ya cargado. Deje el campo vacío para no ejecutar nada.',
			)
		);

		ob_start();
		?>
		<p class="<?php echo esc_attr( Assets::alert_class( 'warning' ) ); ?>">
			<strong>Esto se ejecuta en el navegador de quien visite las páginas de este evento.</strong>
			No es un ajuste de aspecto: es un programa, y puede leer y cambiar lo que la persona ve, seguir
			lo que hace o pedir datos a otros sitios. Pegue aquí únicamente código que entienda y del que
			responda; si lo copia de un tercero, léalo entero antes.
		</p>
		<?php
		$aviso = (string) ob_get_clean();

		return Shell::admin_box( 'JavaScript a medida', $aviso . $campo, self::WHY_JS );
	}









	private static function missing_css(): string {
		ob_start();
		?>
		<fieldset class="evt-tarjeta">
			<legend>Hoja de estilos a medida</legend>
			<p>
				Su perfil no puede editar el CSS de este evento, así que el campo no se enseña. El que ya
				hubiera guardado sigue aplicándose tal cual: no se ha perdido nada.
			</p>
		</fieldset>
		<?php
		return (string) ob_get_clean();
	}











	private static function missing_js(): string {
		ob_start();
		?>
		<p>
			Su perfil no puede editar el JavaScript de este evento, así que ese campo no aparece: la
			pestaña está completa y no le falta nada. El JavaScript ejecuta un programa en el navegador de
			cada visitante, y por eso lo escribe solo quien administra el aplicativo. Si su evento
			necesita uno, pídalo indicando qué tiene que hacer.
		</p>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\View;

use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;
use Evt\Taxonomy\EventTaxonomies;








if ( ! class_exists( 'Evt\PublicFront\View\EventWorkspaceView', false ) ) {
final class EventWorkspaceView {




	public const READ_ONLY_OPEN = '<fieldset class="evt-solo-lectura" disabled><legend class="screen-reader-text">Evento en solo lectura</legend>';













	public static function outside_read_only( array $m, string $html ): string {
		if ( true === ( $m['can_edit'] ?? false ) ) {
			return $html;
		}
		return '</fieldset>' . $html . self::READ_ONLY_OPEN;
	}








	public static function html( array $m ): string {
		if ( '' !== (string) $m['aviso'] ) {
			return Shell::render(
				'Taller del evento',
				'',
				Shell::notice( (string) $m['aviso_tipo'], (string) $m['aviso'] ) . self::back_link( $m )
			);
		}

		$flash = (array) $m['flash'];
		$panel = (string) $m['panel'];




		if ( true === $m['nuevo'] ) {
			return self::new_event( $m );
		}

		ob_start();
		echo self::head( $m );
		echo '<div class="evt-taller">';
		echo self::menu( $m );
		echo '<div class="evt-taller__panel">';


		if ( '' !== (string) $flash['texto'] && ! ( true === $m['drawer'] && 'error' === (string) $flash['tipo'] ) ) {
			echo Shell::notice( (string) $flash['tipo'], (string) $flash['texto'] );
		}

		echo self::archived_notice( $m );






		$cerrado = true !== $m['can_edit'];
		if ( $cerrado ) {
			echo self::READ_ONLY_OPEN;
		}

		if ( EventWorkspace::PANEL_SPEAKERS === $panel ) {
			echo EventSpeakersPanel::html( $m );
		} elseif ( EventWorkspace::PANEL_PROGRAMME === $panel ) {
			echo EventProgrammePanel::html( $m );
		} elseif ( EventWorkspace::PANEL_SIGNUP === $panel ) {
			echo EventSignupPanel::html( $m );
		} elseif ( EventWorkspace::PANEL_PEOPLE === $panel ) {
			echo EventParticipantsPanel::html( $m );
		} elseif ( EventWorkspace::PANEL_ATTENDANCE === $panel ) {
			echo EventAttendancePanel::html( $m );
		} elseif ( EventWorkspace::PANEL_SETTINGS === $panel ) {
			echo self::publication( $m );
			echo EventDataPanel::html( $m );
		} elseif ( EventWorkspace::PANEL_LOOK === $panel ) {
			echo EventAppearancePanel::html( $m );
		} elseif ( EventWorkspace::PANEL_CODE === $panel ) {


			echo EventCodePanel::html( $m );
		} else {
			echo EventSectionsPanel::html( $m );
		}

		if ( $cerrado ) {
			echo '</fieldset>';
		}




		if ( EventWorkspace::PANEL_SETTINGS === $panel ) {
			echo self::archive_switch( $m );
		}

		echo '</div></div>';

		return Shell::render( '', '', (string) ob_get_clean() );
	}







	private static function new_event( array $m ): string {
		$flash = (array) $m['flash'];

		ob_start();
		?>
		<p class="evt-sub"><a href="<?php echo esc_url( (string) $m['events_url'] ); ?>">&larr; Todos los eventos</a></p>
		<div class="evt-h1-fila">
			<h1 class="evt-h1">Crear evento</h1>
		</div>
		<p class="evt-sub">
			Con el título y la fecha de inicio basta para crearlo. Nace en
			borrador y no se ve fuera hasta que lo publique; sus páginas, sus
			ponentes y su programa se añaden después, con el evento ya abierto.
		</p>
		<?php
		if ( '' !== (string) $flash['texto'] ) {
			echo Shell::notice( (string) $flash['tipo'], (string) $flash['texto'] );
		}
		echo EventDataPanel::html( $m );

		return Shell::render( '', '', (string) ob_get_clean() );
	}










	private static function archived_notice( array $m ): string {
		if ( true !== $m['archived'] ) {
			return '';
		}


		if ( true === $m['can_edit'] ) {
			return Shell::admin_note( 'Este evento está marcado como histórico: su ámbito ya no puede editarlo. Usted sí, porque administra el aplicativo.' );
		}

		return Shell::notice( 'aviso', 'Este evento está marcado como histórico: se puede consultar y exportar, pero ya no se edita. Para volver a abrirlo, pídalo a quien administre el aplicativo.' );
	}














	private static function archive_switch( array $m ): string {
		if ( true === $m['can_unarchive'] ) {
			return Shell::admin_box(
				'Volver a abrir el evento',
				self::archive_form( $m, false ),
				'Cerrar un evento lo hace su ámbito; volver a abrirlo, solo quien administra el aplicativo.'
			);
		}
		if ( true !== $m['can_archive'] ) {
			return '';
		}

		ob_start();
		?>
		<section class="evt-tarjeta evt-peligro">
			<h2>Dar el evento por terminado</h2>
			<div class="evt-peligro__fila">
				<p>Queda cerrado tal cual: se sigue consultando y exportando, y la página pública no cambia, pero ya no se edita ni él ni sus páginas. <strong>Para volver a abrirlo hay que pedírselo a quien administre el aplicativo.</strong></p>
				<?php echo self::archive_form( $m, true );?>
			</div>
		</section>
		<?php
		return (string) ob_get_clean();
	}










	private static function publication( array $m ): string {
		$publicado = 'publish' === (string) $m['status'];
		if ( true === $m['can_publish'] ) {
			$op     = $publicado ? EventWorkspace::OP_UNPUBLISH : EventWorkspace::OP_PUBLISH;
			$estado = PanelParts::publish_switch(
				$publicado,
				array(
					EventWorkspace::FIELD_DO    => $op,
					EventWorkspace::FIELD_EVENT => (string) (int) $m['event_id'],
				),
				EventWorkspace::nonce_action( $op ),
				EventWorkspace::nonce_name( $op ),
				true === ( $m['archived'] ?? false )
			);
		} else {
			$estado = '<span class="' . esc_attr( $publicado ? 'evt-state evt-state-publish' : 'evt-state evt-state-draft' ) . '">' . esc_html( (string) $m['status_label'] ) . '</span>';
		}

		ob_start();
		?>
		<section class="evt-tarjeta evt-publicacion">
			<div>
				<h2>Publicación</h2>
				<p class="evt-sub"><?php echo esc_html( true === ( $m['archived'] ?? false ) ? 'Es histórico: se queda como está.' : ( $publicado ? 'El evento se ve fuera. Sus páginas, cada una según su estado.' : 'En borrador: solo lo ve quien lo organiza, en previsualización.' ) ); ?></p>
			</div>
			<?php echo $estado;?>
		</section>
		<?php
		return (string) ob_get_clean();
	}












	private static function archive_form( array $m, bool $marcar ): string {
		$op       = $marcar ? EventWorkspace::OP_ARCHIVE : EventWorkspace::OP_UNARCHIVE;
		$rotulo   = $marcar ? 'Marcar como histórico' : 'Volver a abrir el evento';
		$pregunta = $marcar
			? sprintf( '¿Marcar «%s» como histórico? Dejará de poder editarlo, a él y a todas sus secciones, y no hay vuelta atrás: solo quien administre el aplicativo puede volver a abrirlo. La página pública no cambia.', (string) $m['title'] )
			: '¿Volver a abrir este evento? Su ámbito podrá editarlo otra vez.';

		ob_start();
		?>
		<?php if ( ! $marcar ) : ?>
			<p><?php echo esc_html( 'Ahora mismo está cerrado a edición: el ámbito que lo organizó puede entrar, consultarlo y exportarlo, pero no cambiar nada. La página pública se ve igual que siempre.' ); ?></p>
		<?php endif; ?>
		<form class="evt-accion" method="post" action=""
			data-evt-confirm="<?php echo esc_attr( $pregunta ); ?>"
			data-evt-confirm-ok="<?php echo esc_attr( $rotulo ); ?>">
			<?php wp_nonce_field( EventWorkspace::nonce_action( $op ), EventWorkspace::nonce_name( $op ), false ); ?>
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_DO ); ?>" value="<?php echo esc_attr( $op ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( EventWorkspace::FIELD_EVENT ); ?>" value="<?php echo esc_attr( (string) (int) $m['event_id'] ); ?>" />
			<button type="submit" class="<?php echo esc_attr( $marcar ? 'evt-btn btn btn-outline-danger evt-btn-borrar' : Assets::button_class() ); ?>"><?php echo esc_html( $marcar ? $rotulo . '…' : $rotulo ); ?></button>
		</form>
		<?php
		return (string) ob_get_clean();
	}







	private static function head( array $m ): string {
		$lugar = array_filter( array( (string) ( $m['dates_text'] ?? '' ), (string) ( $m['venue_text'] ?? '' ), 'Ámbito: ' . self::area_names( (array) $m['area_ids'] ) ) );

		ob_start();
		?>
		<header class="evt-taller-cabecera">
			<div>
				<nav class="evt-migas" aria-label="Migas de pan">
					<a href="<?php echo esc_url( (string) $m['events_url'] ); ?>">Eventos</a>
					<span aria-hidden="true">›</span>
					<span aria-current="page"><?php echo esc_html( '' !== (string) $m['title'] ? (string) $m['title'] : 'Evento sin título' ); ?></span>
				</nav>
				<div class="evt-h1-fila">
					<h1 class="evt-h1"><?php echo esc_html( '' !== (string) $m['title'] ? (string) $m['title'] : 'Evento sin título' ); ?></h1>
					<span class="<?php echo esc_attr( Assets::state_class( (string) $m['state'] ) ); ?>"><?php echo esc_html( (string) $m['state_label'] ); ?></span>
					<span class="<?php echo esc_attr( 'publish' === (string) $m['status'] ? 'evt-state evt-state-publish' : 'evt-state evt-state-draft' ); ?>"><?php echo esc_html( (string) $m['status_label'] ); ?></span>
					<?php if ( true === $m['archived'] ) : ?>
						<span class="evt-state evt-state-archived">Histórico</span>
					<?php endif; ?>
				</div>
				<p class="evt-sub"><?php echo esc_html( implode( ' · ', $lugar ) ); ?></p>
			</div>
			<?php if ( '' !== (string) $m['view_url'] ) : ?>
				<a class="<?php echo esc_attr( Assets::button_class() ); ?> evt-abre-vista" href="<?php echo esc_url( (string) $m['view_url'] ); ?>">
					<?php echo wp_kses( Shell::icon( 'ojo' ), PanelParts::SVG ); ?>
					<?php echo esc_html( 'publish' === (string) $m['status'] ? 'Ver la página' : 'Previsualizar' ); ?>
				</a>
			<?php endif; ?>
		</header>
		<?php
		return (string) ob_get_clean();
	}







	private static function menu( array $m ): string {
		$activa = (string) $m['panel'];
		$grupos = array();
		foreach ( (array) $m['panels'] as $clave => $panel ) {
			$grupos[ (string) ( $panel['group'] ?? '' ) ][ $clave ] = $panel;
		}

		ob_start();
		?>
		<nav class="evt-taller__menu" aria-label="Partes del evento">
			<?php foreach ( $grupos as $grupo => $paneles ) : ?>
				<p class="evt-taller__grupo"><?php echo esc_html( $grupo ); ?></p>
				<ul class="evt-taller__lista">
					<?php foreach ( $paneles as $clave => $panel ) : ?>
						<li>
							<a class="evt-taller__enlace<?php echo $clave === $activa ? ' evt-taller__enlace--on' : ''; ?>"
								<?php echo $clave === $activa ? ' aria-current="page"' : ''; ?>
								href="<?php echo esc_url( (string) $panel['url'] ); ?>">
								<span><?php echo esc_html( (string) $panel['label'] ); ?></span>
								<?php if ( null !== ( $panel['count'] ?? null ) ) : ?>
									<span class="evt-tab-n"><?php echo esc_html( (string) (int) $panel['count'] ); ?></span>
								<?php endif; ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</nav>
		<?php
		return (string) ob_get_clean();
	}







	private static function area_names( array $ids ): string {
		$nombres = array();
		foreach ( $ids as $term_id ) {
			$term = get_term( (int) $term_id, EventTaxonomies::AREA );
			if ( $term instanceof \WP_Term ) {
				$nombres[] = $term->name;
			}
		}
		return array() === $nombres ? 'Sin ámbito' : implode( ' · ', $nombres );
	}







	private static function back_link( array $m ): string {
		$url = (string) $m['events_url'];
		if ( '' === $url ) {
			return '';
		}
		return '<p><a class="' . esc_attr( Assets::button_class( true ) ) . '" href="' . esc_url( $url ) . '">Ver mis eventos</a></p>';
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Domain\EventInput;
use Evt\Meta\EventMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\Block\ProgrammeBlock;
use Evt\PublicFront\View\PageFormView;






























if ( ! class_exists( 'Evt\PublicFront\PageForm', false ) ) {
final class PageForm {

	public const SHORTCODE = 'evt_page_form';




	public const NONCE_ACTION = 'evt_page_save';




	public const NONCE_FIELD = 'evt_page_nonce';






	public const LOOK_KEYS = array(
		EventMetaKeys::HEADER_BG,
		EventMetaKeys::HEADER_TEXT,
		EventMetaKeys::SEPARATOR,
		EventMetaKeys::LOGO_ID,
		EventMetaKeys::IMAGE_SHAPE,
		EventMetaKeys::TITLE_FONT,
		EventMetaKeys::BODY_FONT,
	);






	public static function look_labels(): array {
		return array(
			EventMetaKeys::HEADER_BG   => 'color de fondo de la cabecera',
			EventMetaKeys::HEADER_TEXT => 'color del texto de la cabecera',
			EventMetaKeys::SEPARATOR   => 'separador',
			EventMetaKeys::LOGO_ID     => 'logo',
			EventMetaKeys::IMAGE_SHAPE => 'forma de las imágenes',
			EventMetaKeys::TITLE_FONT  => 'tipografía de los títulos',
			EventMetaKeys::BODY_FONT   => 'tipografía del cuerpo',
		);
	}











	public static function own_look( int $page_id ): array {
		$propios = array();
		foreach ( self::look_labels() as $clave => $rotulo ) {
			$valor = (string) get_post_meta( $page_id, $clave, true );
			if ( '' !== $valor && '0' !== $valor ) {
				$propios[] = $rotulo;
			}
		}
		return $propios;
	}









	public const CONTACT_KEYS = array(
		EventMetaKeys::CONTACT_ADDRESS => 'sanitize_textarea_field',
		EventMetaKeys::CONTACT_PHONE   => 'sanitize_textarea_field',
		EventMetaKeys::CONTACT_EMAIL   => 'sanitize_email',
		EventMetaKeys::CONTACT_MAP     => 'esc_url_raw',
	);










	private static $rejected = array(
		'message' => '',
		'errors'  => array(),
	);






	public static function register(): void {
		add_shortcode( self::SHORTCODE, array( self::class, 'render' ) );


		add_action( 'init', array( self::class, 'maybe_handle_submit' ), 20 );
	}






	public static function maybe_handle_submit(): void {
		if ( ! self::is_our_submit() || ! is_user_logged_in() ) {
			return;
		}
		if ( ! self::nonce_ok() ) {
			self::$rejected['message'] = 'El formulario estuvo abierto demasiado tiempo y el envío caducó. Vuelva a enviarlo.';
			return;
		}


		$raw      = wp_unslash( $_POST );
		$user_id  = get_current_user_id();
		$page_id  = self::int_of( $raw, 'evt_page_id' );
		$event_id = self::target_event( $raw, $page_id );

		if ( ! EventPostType::is_root( $event_id ) ) {
			self::$rejected['message'] = 'No se sabe de qué evento cuelga esta sección. Ábrala desde su evento.';
			return;
		}


		if ( ! EventAccess::can_edit( $user_id, $event_id ) ) {
			self::$rejected['message'] = EventAccess::why_not_editable( $user_id, $event_id );
			return;
		}



		EditLock::require_available( $event_id );

		$fields = self::submitted_fields( $raw );



		$tipo  = $page_id > 0
			? (string) get_post_meta( $page_id, EventMetaKeys::SECTION_TYPE, true )
			: $fields['section_type'];
		$check = EventInput::validate(
			array(
				'title'        => $fields['title'],
				'section_type' => $tipo,
				'parent'       => $event_id,
			)
		);
		if ( ! $check['ok'] ) {
			self::$rejected = array(
				'message' => self::error_message( $check['errors'] ),
				'errors'  => $check['errors'],
			);
			return;
		}



		if ( 'contacto' === $tipo && '' !== $fields['points_bad'] ) {
			self::$rejected = array(
				'message' => sprintf( 'Las coordenadas de «%s» no se entienden. Escríbalas como las copia el mapa: 28.4636, -16.2518.', $fields['points_bad'] ),
				'errors'  => array( 'points' ),
			);
			return;
		}

		$saved = self::save( $user_id, $event_id, $page_id, $check['data'], $fields );
		if ( is_wp_error( $saved ) ) {
			self::$rejected['message'] = $saved->get_error_message();
			return;
		}




		$imagen = null === $fields['home_card'] || EventWorkspace::save_image( (int) $saved, 'evt_card_image', '' );

		self::leave_saved( $page_id, (int) $saved, $imagen );
	}









	private static function leave_saved( int $page_id, int $saved, bool $image = true ): void {
		$destino = Shell::url(
			'section',
			array_filter(
				array(
					'seccion'        => $saved,
					'evt_hecho'      => ! $image ? 'sin-imagen' : ( 0 === $page_id ? 'creada' : 'guardada' ),

					Shell::ARG_FRAME => Shell::framed() ? '1' : '',
				)
			)
		);
		Shell::leave( '' !== $destino ? $destino : Shell::back_url( 'events' ) );
	}













	private static function target_event( array $raw, int $page_id ): int {
		return $page_id > 0 ? self::parent_of( $page_id ) : self::int_of( $raw, 'evt_page_event' );
	}








	private static function int_of( array $raw, string $key ): int {
		return isset( $raw[ $key ] ) ? max( 0, (int) $raw[ $key ] ) : 0;
	}











	private static function save( int $user_id, int $event_id, int $page_id, array $data, array $fields ) {
		$title   = (string) $data['title'];
		$postarr = array(
			'post_type'    => EventPostType::POST_TYPE,
			'post_parent'  => $event_id,
			'post_title'   => $title,


			'post_name'    => sanitize_title( '' !== $fields['slug'] ? $fields['slug'] : $title ),
			'post_content' => $fields['content'],
			'menu_order'   => $fields['menu_order'],
		);

		if ( $page_id > 0 ) {
			$postarr['ID'] = $page_id;
			$result        = wp_update_post( wp_slash( $postarr ), true );
		} else {


			$postarr['post_status'] = 'draft';
			$postarr['post_author'] = $user_id;
			$result                 = wp_insert_post( wp_slash( $postarr ), true );
		}

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		$id = (int) $result;











		if ( 0 === $page_id ) {
			update_post_meta( $id, EventMetaKeys::SECTION_TYPE, (string) $data['section_type'] );
		}

		self::save_showcase( $id, $fields );

		foreach ( self::LOOK_KEYS as $clave ) {
			$valor = (string) ( $fields['look'][ $clave ] ?? '' );
			if ( '' === $valor || '0' === $valor ) {

				delete_post_meta( $id, $clave );
				continue;
			}



			if ( EventMetaKeys::LOGO_ID === $clave && ! EventWorkspace::is_image_attachment( (int) $valor ) ) {
				continue;
			}
			update_post_meta( $id, $clave, $valor );
		}


		if ( 'contacto' === (string) get_post_meta( $id, EventMetaKeys::SECTION_TYPE, true ) ) {
			foreach ( array_keys( self::CONTACT_KEYS ) as $clave ) {
				$valor = (string) ( $fields['contact'][ $clave ] ?? '' );
				if ( '' === $valor ) {
					delete_post_meta( $id, $clave );
					continue;
				}
				update_post_meta( $id, $clave, $valor );
			}
			$puntos = ContactMap::clean( $fields['points_ok'] );
			if ( array() === $puntos ) {
				delete_post_meta( $id, EventMetaKeys::CONTACT_POINTS );
			} else {
				update_post_meta( $id, EventMetaKeys::CONTACT_POINTS, wp_slash( (string) wp_json_encode( $puntos ) ) );
			}
		}

		self::save_code( $user_id, $event_id, $id, $fields );

		return $id;
	}











	private static function save_showcase( int $page_id, array $fields ): void {
		if ( null === $fields['home_card'] ) {
			return;
		}



		if ( $fields['home_card'] ) {
			delete_post_meta( $page_id, EventMetaKeys::HOME_HIDDEN );
		} else {
			update_post_meta( $page_id, EventMetaKeys::HOME_HIDDEN, true );
		}
		if ( $fields['in_menu'] ) {
			delete_post_meta( $page_id, EventMetaKeys::MENU_HIDDEN );
		} else {
			update_post_meta( $page_id, EventMetaKeys::MENU_HIDDEN, true );
		}



		if ( '' === $fields['icon'] ) {
			delete_post_meta( $page_id, EventMetaKeys::SECTION_ICON );
		} else {
			update_post_meta( $page_id, EventMetaKeys::SECTION_ICON, $fields['icon'] );
		}
	}
















	private static function save_code( int $user_id, int $event_id, int $page_id, array $fields ): void {
		foreach ( self::code_allowed( $user_id, $event_id ) as $clave => $puede ) {
			if ( ! $puede ) {
				continue;
			}






			update_post_meta( $page_id, $clave, wp_slash( (string) ( $fields['code'][ $clave ] ?? '' ) ) );
		}
	}











	private static function code_allowed( int $user_id, int $event_id ): array {
		return array(
			EventMetaKeys::CUSTOM_CSS => EventAccess::can_edit_custom_css( $user_id, $event_id ),
			EventMetaKeys::CUSTOM_JS  => EventAccess::can_edit_custom_js( $user_id, $event_id ),
		);
	}






	public static function model(): array {
		$m = array(
			'aviso'      => '',
			'hecho'      => '',
			'hecho_tono' => 'ok',
			'can_upload' => false,
			'error'      => self::$rejected['message'],
			'errors'     => self::$rejected['errors'],
			'event_id'   => 0,
			'event'      => '',
			'event_url'  => '',

			'programme'  => array(
				'url' => '',
				'pdf' => false,
			),
			'page_id'    => 0,
			'status'     => 'draft',
			'types'      => EventMetaKeys::section_types(),
			'code'       => array_fill_keys( EventMetaKeys::code_keys(), false ),
			'lock'       => EditLock::none(),
			'values'     => self::defaults(),
		);

		if ( ! is_user_logged_in() ) {
			$m['aviso'] = 'Debe iniciar sesión con su usuario para editar una sección.';
			return $m;
		}

		$user_id = get_current_user_id();
		$page_id = self::query_id( 'seccion' );

		if ( $page_id > 0 && EventPostType::is_root( $page_id ) ) {
			$m['aviso'] = 'Eso es la portada del evento, no una de sus secciones: se edita en el taller del evento.';
			return $m;
		}

		$event_id = $page_id > 0 ? self::parent_of( $page_id ) : self::query_id( 'evento' );
		if ( ! EventPostType::is_root( $event_id ) ) {
			$m['aviso'] = 'Abra la sección desde el evento al que pertenece: así se sabe de cuál cuelga.';
			return $m;
		}
		if ( ! EventAccess::can_edit( $user_id, $event_id ) ) {
			$m['aviso'] = EventAccess::why_not_editable( $user_id, $event_id );
			return $m;
		}

		$m['event_id']  = $event_id;
		$m['event']     = (string) get_post_field( 'post_title', $event_id );
		$m['event_url'] = Shell::url(
			'event',
			array(
				'evento' => $event_id,
				'panel'  => 'secciones',
			)
		);
		$m['programme'] = array(
			'url' => EventWorkspace::url( $event_id, EventWorkspace::PANEL_PROGRAMME ),
			'pdf' => ProgrammeBlock::shows_pdf( $event_id ),
		);
		$m['page_id']   = $page_id;
		$m['hecho']     = self::done_notice();

		$m['hecho_tono'] = isset( $_GET['evt_hecho'] ) && 'sin-imagen' === $_GET['evt_hecho'] ? 'aviso' : 'ok';
		$m['can_upload'] = current_user_can( 'upload_files' );
		$m['code']       = self::code_allowed( $user_id, $event_id );



		$m['lock'] = EditLock::status( $event_id, true );

		if ( $page_id > 0 ) {
			$m['status'] = (string) get_post_status( $page_id );
			$m['values'] = self::stored_values( $page_id );
		} else {



			$tipo = isset( $_GET[ EventWorkspace::ARG_TYPE ] ) ? sanitize_key( wp_unslash( $_GET[ EventWorkspace::ARG_TYPE ] ) ) : '';
			if ( isset( EventMetaKeys::section_types()[ $tipo ] ) ) {
				$m['values']['section_type'] = $tipo;
			}
		}



		$enviado = self::submitted_values();
		if ( null !== $enviado ) {


			if ( $page_id > 0 ) {
				$enviado['section_type'] = (string) $m['values']['section_type'];
			}
			$m['values'] = $enviado;
		}

		$m['values']['code'] = self::readable_code( $m['code'], (array) $m['values']['code'] );

		return $m;
	}












	private static function readable_code( array $puede, array $valores ): array {
		foreach ( $puede as $clave => $ok ) {
			if ( ! $ok ) {
				$valores[ $clave ] = '';
			}
		}
		return $valores;
	}







	public static function render( $atts = array() ): string {
		unset( $atts );
		Assets::enqueue();
		$m = self::model();


		if ( ! empty( $m['can_upload'] ) && (int) $m['event_id'] > 0 ) {
			wp_enqueue_media( (int) $m['page_id'] > 0 ? array( 'post' => (int) $m['page_id'] ) : array() );
		}
		$lock = (array) $m['lock'];
		$html = PageFormView::html( $m );




		if ( (int) $lock['owner'] > 0 ) {
			$html = '<fieldset class="evt-solo-lectura" disabled>'
				. '<legend class="screen-reader-text">Sección en solo lectura: otra persona tiene abierto este evento</legend>'
				. $html . '</fieldset>';
		}

		return EditLock::render( EditLock::claim( $lock ) ) . $html;
	}






	private static function defaults(): array {
		$look = array();
		foreach ( self::LOOK_KEYS as $clave ) {
			$look[ $clave ] = '';
		}
		return array(
			'title'        => '',
			'slug'         => '',
			'section_type' => '',
			'menu_order'   => 0,
			'home_card'    => true,
			'in_menu'      => true,
			'icon'         => '',
			'card_image'   => 0,
			'content'      => '',
			'look'         => $look,
			'contact'      => array_fill_keys( array_keys( self::CONTACT_KEYS ), '' ),
			'points'       => array(),
			'code'         => array_fill_keys( EventMetaKeys::code_keys(), '' ),
		);
	}







	private static function stored_values( int $page_id ): array {
		$look = array();
		foreach ( self::LOOK_KEYS as $clave ) {
			$look[ $clave ] = (string) get_post_meta( $page_id, $clave, true );
		}
		$code = array();
		foreach ( EventMetaKeys::code_keys() as $clave ) {
			$code[ $clave ] = (string) get_post_meta( $page_id, $clave, true );
		}
		$contacto = array();
		foreach ( array_keys( self::CONTACT_KEYS ) as $clave ) {
			$contacto[ $clave ] = (string) get_post_meta( $page_id, $clave, true );
		}
		return array(
			'title'        => (string) get_post_field( 'post_title', $page_id ),
			'slug'         => (string) get_post_field( 'post_name', $page_id ),
			'section_type' => (string) get_post_meta( $page_id, EventMetaKeys::SECTION_TYPE, true ),
			'menu_order'   => (int) get_post_field( 'menu_order', $page_id ),
			'home_card'    => ! (bool) get_post_meta( $page_id, EventMetaKeys::HOME_HIDDEN, true ),
			'in_menu'      => ! (bool) get_post_meta( $page_id, EventMetaKeys::MENU_HIDDEN, true ),
			'icon'         => (string) get_post_meta( $page_id, EventMetaKeys::SECTION_ICON, true ),
			'card_image'   => (int) get_post_thumbnail_id( $page_id ),
			'content'      => (string) get_post_field( 'post_content', $page_id ),
			'look'         => $look,
			'contact'      => $contacto,
			'points'       => array_map(
				static function ( array $punto ): array {
					return array(
						'coords' => $punto['lat'] . ', ' . $punto['lng'],
						'text'   => $punto['text'],
						'url'    => $punto['url'],
					);
				},
				ContactMap::points( $page_id )
			),
			'code'         => $code,
		);
	}











	private static function submitted_fields( array $raw ): array {


		$heredar = ! empty( $raw['evt_look_reset'] );
		$look    = array();
		foreach ( self::LOOK_KEYS as $clave ) {
			$look[ $clave ] = ! $heredar && isset( $raw[ $clave ] ) ? sanitize_text_field( (string) $raw[ $clave ] ) : '';
		}
		$contacto = array();
		foreach ( self::CONTACT_KEYS as $clave => $limpia ) {
			$contacto[ $clave ] = isset( $raw[ $clave ] ) ? (string) call_user_func( $limpia, (string) $raw[ $clave ] ) : '';
		}
		list( $filas, $puntos, $mal ) = self::submitted_points( $raw );

		$code = array();
		foreach ( EventMetaKeys::code_keys() as $clave ) {


			$code[ $clave ] = isset( $raw[ $clave ] ) ? (string) $raw[ $clave ] : '';
		}

		return array(
			'title'        => isset( $raw['evt_title'] ) ? sanitize_text_field( (string) $raw['evt_title'] ) : '',
			'slug'         => isset( $raw['evt_slug'] ) ? sanitize_title( (string) $raw['evt_slug'] ) : '',
			'section_type' => isset( $raw[ EventMetaKeys::SECTION_TYPE ] ) ? sanitize_key( (string) $raw[ EventMetaKeys::SECTION_TYPE ] ) : '',
			'menu_order'   => isset( $raw['evt_order'] ) ? (int) $raw['evt_order'] : 0,


			'home_card'    => isset( $raw['evt_showcase'] ) ? ! empty( $raw['evt_home_card'] ) : null,
			'in_menu'      => isset( $raw['evt_showcase'] ) ? ! empty( $raw['evt_in_menu'] ) : null,
			'icon'         => isset( $raw[ EventMetaKeys::SECTION_ICON ] )
				? EventMetaKeys::in_list( sanitize_key( (string) $raw[ EventMetaKeys::SECTION_ICON ] ), EventMetaKeys::section_icons() )
				: '',


			'card_image'   => isset( $raw['evt_card_image_id'] ) ? absint( $raw['evt_card_image_id'] ) : 0,

			'content'      => isset( $raw['evt_content'] ) ? wp_kses_post( (string) $raw['evt_content'] ) : '',
			'look'         => $look,
			'contact'      => $contacto,


			'points'       => $filas,
			'points_ok'    => $puntos,
			'points_bad'   => $mal,
			'code'         => $code,
		);
	}












	private static function submitted_points( array $raw ): array {
		$coords = isset( $raw['evt_cp_coords'] ) ? (array) $raw['evt_cp_coords'] : array();
		$textos = isset( $raw['evt_cp_text'] ) ? (array) $raw['evt_cp_text'] : array();
		$urls   = isset( $raw['evt_cp_url'] ) ? (array) $raw['evt_cp_url'] : array();

		$filas  = array();
		$puntos = array();
		$mal    = '';
		foreach ( $coords as $i => $coordenadas ) {
			$fila = array(
				'coords' => sanitize_text_field( (string) $coordenadas ),
				'text'   => isset( $textos[ $i ] ) ? sanitize_text_field( (string) $textos[ $i ] ) : '',
				'url'    => isset( $urls[ $i ] ) ? esc_url_raw( trim( (string) $urls[ $i ] ) ) : '',
			);
			if ( '' === $fila['coords'] && '' === $fila['text'] && '' === $fila['url'] ) {
				continue;
			}
			$filas[] = $fila;

			$par = ContactMap::parse_coordinates( $fila['coords'] );
			if ( null === $par || array() === ContactMap::clean(
				array(
					array(
						'lat' => $par[0],
						'lng' => $par[1],
					),
				)
			) ) {
				$mal = '' !== $mal ? $mal : ( '' !== $fila['text'] ? $fila['text'] : $fila['coords'] );
				continue;
			}
			$puntos[] = array(
				'lat'  => $par[0],
				'lng'  => $par[1],
				'text' => $fila['text'],
				'url'  => $fila['url'],
			);
		}
		return array( $filas, $puntos, $mal );
	}






	private static function submitted_values(): ?array {
		if ( ! self::is_our_submit() || ! self::nonce_ok() ) {
			return null;
		}

		return self::submitted_fields( wp_unslash( $_POST ) );
	}






	private static function is_our_submit(): bool {

		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( (string) $_SERVER['REQUEST_METHOD'] ) ) ) : '';

		return 'POST' === $method && ! empty( $_POST['evt_page_form'] );
	}






	private static function nonce_ok(): bool {
		$nonce = isset( $_POST[ self::NONCE_FIELD ] )
			? sanitize_text_field( wp_unslash( (string) $_POST[ self::NONCE_FIELD ] ) )
			: '';
		return '' !== $nonce && false !== wp_verify_nonce( $nonce, self::NONCE_ACTION );
	}







	private static function query_id( string $name ): int {

		$value = isset( $_GET[ $name ] ) ? (int) $_GET[ $name ] : 0;
		return max( 0, $value );
	}






	private static function done_notice(): string {

		$que    = isset( $_GET['evt_hecho'] ) ? sanitize_key( wp_unslash( (string) $_GET['evt_hecho'] ) ) : '';
		$textos = array(
			'creada'     => 'Sección creada, en borrador: todavía no la ve nadie. Escriba el contenido y publíquela desde el evento cuando esté lista.',
			'guardada'   => 'Cambios guardados.',
			'sin-imagen' => 'Se guardó la sección, pero la imagen de la tarjeta no se pudo cambiar y se quedó como estaba. Revise que sea una imagen de la biblioteca —JPG, PNG, WEBP o GIF— y que no pese demasiado.',
		);
		return (string) ( $textos[ $que ] ?? '' );
	}







	private static function error_message( array $codes ): string {
		$textos = array(
			'title'        => 'Escriba el título de la sección.',
			'section_type' => 'Elija el tipo de sección de la lista.',
		);
		$dichos = array();
		foreach ( $codes as $code ) {
			if ( isset( $textos[ $code ] ) ) {
				$dichos[] = $textos[ $code ];
			}
		}
		return array() === $dichos ? 'Revise los campos marcados.' : implode( ' ', $dichos );
	}







	private static function parent_of( int $page_id ): int {
		if ( $page_id <= 0 || EventPostType::POST_TYPE !== get_post_type( $page_id ) ) {
			return 0;
		}
		return (int) get_post_field( 'post_parent', $page_id );
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\CodeEditor;
use Evt\PublicFront\PageForm;
use Evt\PublicFront\SectionIcons;
use Evt\PublicFront\Shell;




if ( ! class_exists( 'Evt\PublicFront\View\PageFormView', false ) ) {
final class PageFormView {







	public static function html( array $m ): string {
		if ( '' !== (string) $m['aviso'] ) {
			return Shell::render(
				'Sección del evento',
				'',
				Shell::notice( 'aviso', (string) $m['aviso'] ) . self::back_to_events()
			);
		}

		$nueva = 0 === (int) $m['page_id'];

		return Shell::render(
			$nueva ? 'Nueva sección' : 'Editar la sección',
			self::subtitle( $m, $nueva ),
			self::form( $m, $nueva )
		);
	}








	private static function subtitle( array $m, bool $nueva ): string {
		if ( $nueva ) {
			return sprintf( 'Del evento «%s». Nace en borrador: no la ve nadie hasta que la publique.', (string) $m['event'] );
		}
		$estado = 'publish' === (string) $m['status'] ? 'Publicada' : 'En borrador';
		return sprintf( 'Del evento «%s» · %s', (string) $m['event'], $estado );
	}








	private static function form( array $m, bool $nueva ): string {
		$valores = (array) $m['values'];
		$errores = (array) $m['errors'];

		ob_start();
		echo Shell::notice( (string) ( $m['hecho_tono'] ?? 'ok' ), (string) $m['hecho'] );
		echo Shell::notice( 'error', (string) $m['error'] );
		?>
		<form class="evt-form" method="post" action="" enctype="multipart/form-data">
			<input type="hidden" name="evt_page_form" value="1" />
			<input type="hidden" name="evt_page_event" value="<?php echo esc_attr( (string) $m['event_id'] ); ?>" />
			<?php if ( ! $nueva ) : ?>
				<input type="hidden" name="evt_page_id" value="<?php echo esc_attr( (string) $m['page_id'] ); ?>" />
			<?php endif; ?>
			<?php wp_nonce_field( PageForm::NONCE_ACTION, PageForm::NONCE_FIELD ); ?>

			<fieldset class="evt-tarjeta">
				<legend>La sección</legend>

				<div class="evt-form-fila">
					<div>
						<?php if ( $nueva ) : ?>
							<label for="evt_section_type">Tipo de sección</label>
							<select id="evt_section_type" name="<?php echo esc_attr( EventMetaKeys::SECTION_TYPE ); ?>" required>
								<option value="">— Elija el tipo —</option>
								<?php foreach ( (array) $m['types'] as $slug => $rotulo ) : ?>
									<option value="<?php echo esc_attr( (string) $slug ); ?>" <?php selected( (string) $valores['section_type'], (string) $slug ); ?>>
										<?php echo esc_html( (string) $rotulo ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<small>Se elige ahora y no se cambia después: el tipo decide qué elementos
								lleva la sección.</small>
							<?php self::field_error( $errores, array( 'section_type' ), 'Elija el tipo de sección de la lista.' ); ?>
						<?php else : ?>
							<?php
							$tipos  = (array) $m['types'];
							$actual = (string) $valores['section_type'];
							$rotulo = (string) ( $tipos[ $actual ] ?? $actual );
							?>
							<span class="evt-rotulo">Tipo de sección</span>
							<p class="evt-fijo">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
									stroke-width="2" aria-hidden="true" focusable="false"><rect x="3" y="11"
									width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
								<strong><?php echo esc_html( '' !== $rotulo ? $rotulo : 'Sin tipo' ); ?></strong>
							</p>
							<small>No se cambia: una sección de programa y una de contacto no llevan lo
								mismo dentro. Si se equivocó, envíe esta a la papelera y cree la que
								quería.</small>
						<?php endif; ?>
					</div>
					<div>
						<label for="evt_order">Orden</label>
						<input type="number" id="evt_order" name="evt_order" step="1" min="0"
							value="<?php echo esc_attr( (string) $valores['menu_order'] ); ?>" />
						<small>El lugar que ocupa en el menú y en la portada del evento. El número más bajo va primero.</small>
					</div>
				</div>

				<div class="evt-form-campo">
					<label for="evt_title">Título de la sección</label>
					<input type="text" id="evt_title" name="evt_title" required data-evt-slug-source
						value="<?php echo esc_attr( (string) $valores['title'] ); ?>" />
					<?php self::field_error( $errores, array( 'title' ), 'Escriba el título de la sección.' ); ?>
				</div>

				<div class="evt-form-campo">
					<label for="evt_slug">Dirección de la página</label>
					<input type="text" id="evt_slug" name="evt_slug" data-evt-slug-target
						value="<?php echo esc_attr( (string) $valores['slug'] ); ?>" />
					<small>
						Es el final de la dirección de la sección, y se propone a partir del título mientras no
						la escriba usted. Cambiar la de una sección ya publicada rompe los enlaces que apuntan a ella.
					</small>
				</div>
			</fieldset>

			<?php echo self::showcase( $valores, ! empty( $m['can_upload'] ) );?>

			<fieldset class="evt-tarjeta">
				<legend>Contenido</legend>
				<?php if ( 'programa' === (string) $valores['section_type'] ) : ?>
					<?php echo self::programme_note( (array) $m['programme'] );?>
				<?php endif; ?>
				<?php


				wp_editor(
					(string) $valores['content'],
					'evt_page_content',
					array(
						'textarea_name' => 'evt_content',
						'textarea_rows' => 14,
						'media_buttons' => true,
					)
				);
				?>
			</fieldset>

			<?php if ( 'contacto' === (string) $valores['section_type'] ) : ?>
				<?php echo self::contact( (array) ( $valores['contact'] ?? array() ), (array) ( $valores['points'] ?? array() ), in_array( 'points', $errores, true ) );?>
			<?php endif; ?>

			<?php echo self::look( (array) $valores['look'] );?>

			<?php echo self::code( (array) $m['code'], (array) $valores['code'] );?>

			<p class="evt-acciones">
				<button class="<?php echo esc_attr( Assets::button_class( true ) ); ?>" type="submit">
					<?php echo esc_html( $nueva ? 'Crear la sección' : 'Guardar los cambios' ); ?>
				</button>
				<?php if ( '' !== (string) $m['event_url'] ) : ?>
					<a class="<?php echo esc_attr( Assets::button_class() ); ?>" href="<?php echo esc_url( (string) $m['event_url'] ); ?>" target="_top">
						Volver a las secciones del evento
					</a>
				<?php endif; ?>
			</p>
		</form>
		<?php
		return (string) ob_get_clean();
	}










	private static function programme_note( array $programa ): string {

		$enlace = '<a href="' . esc_url( (string) ( $programa['url'] ?? '' ) ) . '" target="_top">«Programa y talleres»</a>';
		$texto  = empty( $programa['pdf'] )
			? 'Debajo de este texto, la página enseña la parrilla de actividades, que se prepara en ' . $enlace . '.'
			: 'Debajo de este texto, la página enseña el programa en PDF en lugar de la parrilla: así está marcado en ' . $enlace . '.';
		return '<p class="evt-ayuda">' . $texto . '</p>';
	}












	private static function showcase( array $valores, bool $can_load = false ): string {
		$elegido  = (string) ( $valores['icon'] ?? '' );
		$tipo     = (string) $valores['section_type'];
		$opciones = array( '' => 'El de su tipo' ) + EventMetaKeys::section_icons();
		$imagen   = EventAppearancePanel::image_field(
			'evt_card_image',
			'Imagen de la tarjeta',
			EventAppearancePanel::image_of( (int) ( $valores['card_image'] ?? 0 ) ),
			'La de su tarjeta en la portada del evento y la que sale junto al título de la sección. Sin imagen, la tarjeta lleva el icono.',
			$can_load
		);

		ob_start();
		?>
		<fieldset class="evt-tarjeta">
			<legend>En la portada y en el menú del evento</legend>
			<input type="hidden" name="evt_showcase" value="1" />
			<div class="evt-form-campo">
				<label class="evt-check">
					<input type="checkbox" name="evt_in_menu" value="1" <?php checked( false !== ( $valores['in_menu'] ?? true ) ); ?> />
					Mostrar esta sección en el menú de arriba del evento
				</label>
				<label class="evt-check">
					<input type="checkbox" name="evt_home_card" value="1" <?php checked( false !== ( $valores['home_card'] ?? true ) ); ?> />
					Mostrar una tarjeta de esta sección en la portada del evento
				</label>
				<small>Las dos son independientes, y lo que desmarque se sigue viendo: solo deja de salir
					ahí. Lo habitual es quitar la tarjeta de la de contacto, que ya está en el menú. Sin
					ninguna de las dos, a la sección solo se llega con su enlace.</small>
			</div>
			<div class="evt-form-campo">
				<span class="evt-rotulo" id="evt-icono-rotulo">Icono</span>
				<div class="evt-iconos" role="radiogroup" aria-labelledby="evt-icono-rotulo">
					<?php foreach ( $opciones as $slug => $rotulo ) : ?>
						<?php
						$dibujo = '' === $slug ? EventMetaKeys::default_icon( $tipo ) : (string) $slug;
						?>
						<label class="evt-icono-opcion" title="<?php echo esc_attr( (string) $rotulo ); ?>">
							<input type="radio" name="<?php echo esc_attr( EventMetaKeys::SECTION_ICON ); ?>"
								value="<?php echo esc_attr( (string) $slug ); ?>" <?php checked( $elegido, (string) $slug ); ?> />
							<?php echo wp_kses( SectionIcons::svg( $dibujo, 28 ), SectionIcons::KSES ); ?>
							<span class="<?php echo esc_attr( '' === $slug ? 'evt-icono-nombre' : 'screen-reader-text' ); ?>"><?php echo esc_html( (string) $rotulo ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
				<small>Sale en su tarjeta cuando la sección no tiene imagen de tarjeta y, si el evento lo
					pide en «Apariencia», junto al nombre de la sección en el menú.</small>
			</div>
			<?php echo $imagen;?>
		</fieldset>
		<?php
		return (string) ob_get_clean();
	}









	private static function contact( array $c, array $puntos = array(), bool $mal = false ): string {
		ob_start();
		?>
		<fieldset class="evt-tarjeta">
			<legend>Datos de contacto</legend>
			<p class="evt-ayuda">Salen en tres columnas, cada una con su icono, debajo del texto de la página. El que deje en blanco no sale.</p>
			<div class="evt-form-campo">
				<label for="evt_contact_address">Dirección</label>
				<textarea id="evt_contact_address" name="<?php echo esc_attr( EventMetaKeys::CONTACT_ADDRESS ); ?>" rows="10"><?php echo esc_textarea( (string) ( $c[ EventMetaKeys::CONTACT_ADDRESS ] ?? '' ) ); ?></textarea>
				<small>Una línea por renglón. Si hay dos sedes, deje una línea en blanco entre ellas.</small>
			</div>
			<div class="evt-form-fila">
				<div class="evt-form-campo">
					<label for="evt_contact_phone">Teléfono</label>
					<textarea id="evt_contact_phone" name="<?php echo esc_attr( EventMetaKeys::CONTACT_PHONE ); ?>" rows="2"><?php echo esc_textarea( (string) ( $c[ EventMetaKeys::CONTACT_PHONE ] ?? '' ) ); ?></textarea>
					<small>Uno por línea, con su sede entre paréntesis si hay varias.</small>
				</div>
				<div class="evt-form-campo">
					<label for="evt_contact_email">Correo</label>
					<input type="email" id="evt_contact_email" name="<?php echo esc_attr( EventMetaKeys::CONTACT_EMAIL ); ?>"
						value="<?php echo esc_attr( (string) ( $c[ EventMetaKeys::CONTACT_EMAIL ] ?? '' ) ); ?>" />
				</div>
			</div>
			<div class="evt-form-campo">
				<label for="evt_contact_map">Enlace al mapa</label>
				<input type="url" id="evt_contact_map" name="<?php echo esc_attr( EventMetaKeys::CONTACT_MAP ); ?>" placeholder="https://"
					value="<?php echo esc_attr( (string) ( $c[ EventMetaKeys::CONTACT_MAP ] ?? '' ) ); ?>" />
				<small>Opcional: sale como «Ver en el mapa» bajo la dirección.</small>
			</div>

			<?php echo self::map_points( $puntos, $mal );?>
		</fieldset>
		<?php
		return (string) ob_get_clean();
	}













	private static function map_points( array $puntos, bool $mal ): string {
		$filas   = $puntos;
		$filas[] = array(
			'coords' => '',
			'text'   => '',
			'url'    => '',
		);

		ob_start();
		?>
		<div class="evt-form-campo evt-mapa-puntos">
			<span class="evt-rotulo">Mapa</span>
			<p class="evt-ayuda">
				Cada punto sale en un mapa debajo de los datos de contacto: la sede, el aparcamiento,
				la parada… Para sacar las coordenadas, pulse con el botón derecho sobre el sitio en
				un mapa de internet y copie los dos números que le da. Sin ningún punto, no sale mapa.
			</p>
			<?php if ( $mal ) : ?>
				<span class="evt-error" role="alert">Revise las coordenadas: tienen que ser dos números separados por una coma.</span>
			<?php endif; ?>
			<div class="evt-mapa-filas" data-evt-filas>
				<?php foreach ( $filas as $i => $fila ) : ?>
					<div class="evt-form-fila evt-mapa-fila" data-evt-fila>
						<div>
							<label for="evt-cp-c-<?php echo esc_attr( (string) $i ); ?>">Coordenadas</label>
							<input type="text" id="evt-cp-c-<?php echo esc_attr( (string) $i ); ?>" name="evt_cp_coords[<?php echo esc_attr( (string) $i ); ?>]"
								inputmode="decimal" placeholder="28.4636, -16.2518" value="<?php echo esc_attr( (string) $fila['coords'] ); ?>" />
						</div>
						<div>
							<label for="evt-cp-t-<?php echo esc_attr( (string) $i ); ?>">Texto del punto</label>
							<input type="text" id="evt-cp-t-<?php echo esc_attr( (string) $i ); ?>" name="evt_cp_text[<?php echo esc_attr( (string) $i ); ?>]"
								maxlength="200" placeholder="Sede del encuentro" value="<?php echo esc_attr( (string) $fila['text'] ); ?>" />
						</div>
						<div>
							<label for="evt-cp-u-<?php echo esc_attr( (string) $i ); ?>">Enlace <span class="evt-opcional">(opcional)</span></label>
							<input type="url" id="evt-cp-u-<?php echo esc_attr( (string) $i ); ?>" name="evt_cp_url[<?php echo esc_attr( (string) $i ); ?>]"
								placeholder="https://" value="<?php echo esc_attr( (string) $fila['url'] ); ?>" />
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="evt-acciones">
				<button type="button" class="<?php echo esc_attr( Assets::button_class() ); ?>" data-evt-filas-nueva hidden>
					<?php echo wp_kses( Shell::icon_plus(), PanelParts::SVG ); ?> Añadir otro punto
				</button>
			</p>
			<small>Para quitar un punto, vacíe sus tres campos y guarde.</small>
		</div>
		<?php
		return (string) ob_get_clean();
	}










	private static function look( array $look ): string {
		$propios = array();
		foreach ( PageForm::look_labels() as $clave => $rotulo ) {
			$valor = (string) ( $look[ $clave ] ?? '' );
			if ( '' !== $valor && '0' !== $valor ) {
				$propios[] = $rotulo;
			}
		}

		ob_start();
		?>
		<details class="evt-tarjeta"<?php echo array() !== $propios ? ' open' : ''; ?>>
			<summary>
				Apariencia de esta sección
				<?php if ( array() !== $propios ) : ?>
					<span class="evt-state evt-state-propia">Propia</span>
				<?php endif; ?>
			</summary>
			<p>Lo que deje en blanco se hereda del evento. Solo hace falta tocarlo cuando esta sección tenga que verse distinta.</p>
			<?php if ( array() !== $propios ) : ?>
				<div class="evt-propia">
					<p>
						<strong>Esta sección no sigue la apariencia del evento</strong> en: <?php echo esc_html( implode( ', ', $propios ) ); ?>.
						Si cambia eso en la apariencia del evento, aquí no se notará.
					</p>
					<?php ?>
					<label class="evt-check">
						<input type="checkbox" name="evt_look_reset" value="1" />
						Volver a la apariencia del evento al guardar: se vacían los campos de abajo
					</label>
				</div>
			<?php endif; ?>

			<div class="evt-form-fila">
				<?php
				echo self::color_field( EventMetaKeys::HEADER_BG, 'Color de fondo de la cabecera', (string) ( $look[ EventMetaKeys::HEADER_BG ] ?? '' ) );
				echo self::color_field( EventMetaKeys::HEADER_TEXT, 'Color del texto de la cabecera', (string) ( $look[ EventMetaKeys::HEADER_TEXT ] ?? '' ) );
				?>
			</div>

			<div class="evt-form-fila">
				<?php
				echo self::select_field( EventMetaKeys::TITLE_FONT, 'Tipografía de los títulos', EventMetaKeys::fonts(), (string) ( $look[ EventMetaKeys::TITLE_FONT ] ?? '' ) );
				echo self::select_field( EventMetaKeys::BODY_FONT, 'Tipografía del cuerpo', EventMetaKeys::fonts(), (string) ( $look[ EventMetaKeys::BODY_FONT ] ?? '' ) );
				?>
			</div>

			<div class="evt-form-fila">
				<?php
				echo self::select_field( EventMetaKeys::IMAGE_SHAPE, 'Forma de las imágenes de personas', EventMetaKeys::image_shapes(), (string) ( $look[ EventMetaKeys::IMAGE_SHAPE ] ?? '' ), 'Sin elegir' );
				echo self::select_field( EventMetaKeys::SEPARATOR, 'Separador al pie de la cabecera', EventMetaKeys::separators(), (string) ( $look[ EventMetaKeys::SEPARATOR ] ?? '' ) );
				?>
			</div>

			<?php echo self::logo_field( (int) ( $look[ EventMetaKeys::LOGO_ID ] ?? 0 ) );?>
		</details>
		<?php
		return (string) ob_get_clean();
	}


















	private static function code( array $puede, array $valores ): string {
		$css_ok = ! empty( $puede[ EventMetaKeys::CUSTOM_CSS ] );
		$js_ok  = ! empty( $puede[ EventMetaKeys::CUSTOM_JS ] );
		$html   = '';

		if ( $css_ok ) {
			$campo = CodeEditor::field(
				array(
					'mode'  => CodeEditor::MODE_CSS,
					'name'  => EventMetaKeys::CUSTOM_CSS,
					'label' => 'CSS de esta sección',
					'help'  => 'Se aplica solo a esta página y después del CSS del evento, así que sirve para afinar lo que herede de él. No sale de las páginas de este evento.',
					'value' => (string) ( $valores[ EventMetaKeys::CUSTOM_CSS ] ?? '' ),
				)
			);

			ob_start();
			?>
			<fieldset class="evt-tarjeta">
				<legend>CSS a medida de esta sección</legend>
				<p>Para los retoques que «Apariencia de esta sección» no cubre. Déjelo vacío si no hace falta ninguno.</p>
				<?php echo $campo;?>
				<?php if ( ! $js_ok ) : ?>
					<p>
						El JavaScript a medida de esta sección no aparece aquí porque solo lo escribe quien
						administra el aplicativo: ejecuta un programa en el navegador de cada visitante. No le
						falta nada más.
					</p>
				<?php endif; ?>
			</fieldset>
			<?php
			$html .= (string) ob_get_clean();
		}

		if ( $js_ok ) {
			$html .= Shell::admin_box(
				'JavaScript a medida de esta sección',
				CodeEditor::field(
					array(
						'mode'  => CodeEditor::MODE_JS,
						'name'  => EventMetaKeys::CUSTOM_JS,
						'label' => 'JavaScript de esta sección',
						'help'  => 'Se ejecuta solo en esta página y después del JavaScript del evento. Lo ejecuta el navegador de cada persona que la visite: un error aquí le rompe la página a todo el mundo, así que pruébelo antes de publicar la sección.',
						'value' => (string) ( $valores[ EventMetaKeys::CUSTOM_JS ] ?? '' ),
					)
				),
				'El JavaScript a medida se ejecuta en el navegador de quien visite esta página, así que solo lo escribe quien administra el aplicativo.'
			);
		}

		return $html;
	}













	private static function color_field( string $key, string $label, string $value ): string {
		ob_start();
		?>
		<div class="evt-form-campo">
			<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<div class="evt-color">
				<input type="color" aria-label="<?php echo esc_attr( sprintf( '%s: elegirlo con el selector', $label ) ); ?>"
					data-evt-color-for="<?php echo esc_attr( $key ); ?>"
					value="<?php echo esc_attr( '' !== $value ? $value : '#ffffff' ); ?>" />
				<input type="text" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"
					inputmode="text" maxlength="7" pattern="#[0-9a-fA-F]{6}" placeholder="#1b4f8a"
					value="<?php echo esc_attr( $value ); ?>" />
			</div>
			<small>Hexadecimal, con la almohadilla. En blanco, el del evento.</small>
		</div>
		<?php
		return (string) ob_get_clean();
	}











	private static function select_field( string $key, string $label, array $options, string $value, string $blank = '' ): string {
		ob_start();
		?>
		<div class="evt-form-campo">
			<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<select id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>">
				<?php if ( '' !== $blank ) : ?>
					<option value=""><?php echo esc_html( $blank ); ?></option>
				<?php endif; ?>
				<?php foreach ( $options as $slug => $rotulo ) : ?>
					<option value="<?php echo esc_attr( (string) $slug ); ?>" <?php selected( $value, (string) $slug ); ?>>
						<?php echo esc_html( (string) $rotulo ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	private static function logo_field( int $logo_id ): string {
		$miniatura = $logo_id > 0 ? (string) wp_get_attachment_image_url( $logo_id, 'thumbnail' ) : '';

		ob_start();
		?>
		<div class="evt-form-campo">
			<label for="<?php echo esc_attr( EventMetaKeys::LOGO_ID ); ?>">Logo acompañante de esta sección</label>
			<input type="number" id="<?php echo esc_attr( EventMetaKeys::LOGO_ID ); ?>"
				name="<?php echo esc_attr( EventMetaKeys::LOGO_ID ); ?>" step="1" min="0"
				value="<?php echo esc_attr( (string) ( $logo_id > 0 ? $logo_id : '' ) ); ?>" />
			<small>
				Número del archivo en la biblioteca de medios. Se ve en la barra de direcciones al abrirlo
				en <a href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>">Medios</a>. En blanco, el del evento.
			</small>
			<?php if ( '' !== $miniatura ) : ?>
				<img class="evt-preview-logo" src="<?php echo esc_url( $miniatura ); ?>" alt="Logo elegido para esta sección" />
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}









	private static function field_error( array $errors, array $codes, string $text ): void {
		if ( array() === array_intersect( $codes, $errors ) ) {
			return;
		}
		echo '<span class="evt-error" role="alert">' . esc_html( $text ) . '</span>';
	}






	private static function back_to_events(): string {
		$url = Shell::url( 'events' );
		if ( '' === $url ) {
			return '';
		}
		return '<p class="evt-acciones"><a class="' . esc_attr( Assets::button_class() ) . '" href="'
			. esc_url( $url ) . '">Ir a mis eventos</a></p>';
	}
}
}








namespace Evt\PublicFront\Block;



















if ( ! class_exists( 'Evt\PublicFront\Block\ContentBlock', false ) ) {
final class ContentBlock {




	public const NAME = 'contenido';




	public const PRIORITY = 10;







	public static function html( array $m ): string {
		return wp_kses( (string) $m['content'], self::allowed() );
	}











	public static function allowed(): array {
		$tags             = wp_kses_allowed_html( 'post' );
		$comunes          = array(
			'id'    => true,
			'class' => true,
			'name'  => true,
			'style' => true,
		);
		$campo            = $comunes + array(
			'type'         => true,
			'value'        => true,
			'checked'      => true,
			'selected'     => true,
			'disabled'     => true,
			'required'     => true,
			'placeholder'  => true,
			'multiple'     => true,
			'min'          => true,
			'max'          => true,
			'step'         => true,
			'maxlength'    => true,
			'rows'         => true,
			'cols'         => true,
			'aria-label'   => true,
			'autocomplete' => true,
		);
		$tags['iframe']   = array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'title'           => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'frameborder'     => true,
			'loading'         => true,
			'referrerpolicy'  => true,
			'class'           => true,
			'style'           => true,
		);
		$tags['form']     = $comunes + array(
			'action'     => true,
			'method'     => true,
			'enctype'    => true,
			'novalidate' => true,
		);
		$tags['input']    = $campo;
		$tags['select']   = $campo;
		$tags['option']   = $campo;
		$tags['textarea'] = $campo;
		$tags['button']   = $campo;
		$tags['label']    = ( $tags['label'] ?? array() ) + array( 'for' => true );
		$tags['fieldset'] = $comunes;
		$tags['legend']   = $comunes;
		return $tags;
	}
}
}








namespace Evt\PublicFront\Block;















if ( ! class_exists( 'Evt\PublicFront\Block\PosterBlock', false ) ) {
final class PosterBlock {




	public const NAME = 'cartel';




	public const PRIORITY = 20;







	public static function html( array $m ): string {
		$look = (array) $m['appearance'];
		if ( empty( $m['is_root'] ) || ( '' === (string) $look['poster'] && '' === (string) $look['poster_file'] ) ) {
			return '';
		}

		$alt = (string) $look['poster_alt'];
		if ( '' === $alt ) {

			$alt = sprintf( __( 'Cartel de %s', 'wp-eventos' ), (string) $m['event_title'] );
		}

		ob_start();
		?>
		<figure class="evt-ev__cartel">
			<?php if ( '' !== (string) $look['poster'] ) : ?>
				<a href="<?php echo esc_url( '' !== (string) $look['poster_file'] ? (string) $look['poster_file'] : (string) $look['poster_full'] ); ?>">
					<img src="<?php echo esc_url( (string) $look['poster'] ); ?>"
						alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" />
				</a>
			<?php endif; ?>
			<figcaption>
				<?php if ( '' !== (string) $look['poster_file'] ) : ?>
					<a href="<?php echo esc_url( (string) $look['poster_file'] ); ?>" download><?php esc_html_e( 'Descargar el cartel (PDF)', 'wp-eventos' ); ?></a>
				<?php else : ?>
					<?php esc_html_e( 'Pulse el cartel para verlo a tamaño completo.', 'wp-eventos' ); ?>
				<?php endif; ?>
			</figcaption>
		</figure>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\Block;

use Evt\Domain\DateRange;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\SpeakerPostType;
use Evt\PublicFront\ContactMap;
use Evt\PublicFront\Programme;



















if ( ! class_exists( 'Evt\PublicFront\Block\ProgrammeBlock', false ) ) {
final class ProgrammeBlock {




	public const NAME = 'fichas';




	public const PRIORITY = 15;




	public const FEATURED_NAME = 'destacados';




	public const FEATURED_PRIORITY = 35;




	private const EXCERPT_WORDS = 22;






	private static $sections = array();







	public static function html( array $m ): string {
		$evento = (int) $m['event_id'];
		if ( $evento <= 0 || ! empty( $m['is_root'] ) ) {
			return '';
		}
		$pagina = (int) $m['page_id'];
		$ficha  = absint( get_query_var( EventPostType::ENTRY_VAR ) );

		switch ( (string) $m['section_type'] ) {
			case 'ponentes':
				$ponente = self::entry( $evento, $ficha, SpeakerPostType::POST_TYPE );
				return $ponente > 0 ? self::speaker( $evento, $ponente, $pagina ) : self::speakers( $evento, $pagina );
			case 'programa':


				$visor = self::viewer( $evento );
				return self::download( $evento ) . ( '' !== $visor ? $visor : ProgrammeGrid::html( $evento ) );
			case 'contacto':
				return self::contact( $pagina );
			case 'actividades':
				$actividad = self::entry( $evento, $ficha, ActivityPostType::POST_TYPE );
				return $actividad > 0 ? self::activity( $evento, $actividad, $pagina ) : self::activities( $evento, $pagina, false );
			case 'multimedia':
				$actividad = self::entry( $evento, $ficha, ActivityPostType::POST_TYPE );
				return $actividad > 0 ? self::activity( $evento, $actividad, $pagina ) : self::activities( $evento, $pagina, true );
		}
		return '';
	}







	public static function featured( array $m ): string {
		$evento = (int) $m['event_id'];
		if ( $evento <= 0 || empty( $m['is_root'] ) ) {
			return '';
		}
		$destacados = array_filter(
			Programme::speakers( $evento ),
			static function ( \WP_Post $p ): bool {
				return 'publish' === $p->post_status && (bool) get_post_meta( $p->ID, ProgrammeMetaKeys::SPEAKER_FEATURED, true );
			}
		);
		if ( array() === $destacados ) {
			return '';
		}
		$seccion = self::section( $evento, 'ponentes' );

		ob_start();
		?>
		<h2>Personas comunicadoras</h2>
		<p>Ponentes y personas comunicadoras que participan en <?php echo esc_html( (string) $m['event_title'] ); ?>.</p>
		<ul class="evt-ev__personas">
			<?php foreach ( $destacados as $ponente ) : ?>
				<?php $url = $seccion > 0 ? EventPostType::entry_url( $seccion, (int) $ponente->ID ) : ''; ?>
				<li class="evt-ev__persona">
					<?php echo self::photo( (int) $ponente->ID, $url );?>
					<h3><?php echo self::link( get_the_title( $ponente ), $url );?></h3>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
		return (string) ob_get_clean();
	}








	private static function speakers( int $evento, int $seccion ): string {
		$ponentes = self::published( Programme::speakers( $evento ) );
		if ( array() === $ponentes ) {
			return '';
		}

		ob_start();
		?>
		<ul class="evt-ev__personas evt-ev__personas--fichas">
			<?php foreach ( $ponentes as $ponente ) : ?>
				<?php
				$fila = Programme::speaker_row( $ponente );
				$url  = EventPostType::entry_url( $seccion, (int) $fila['id'] );
				$bio  = wp_strip_all_tags( (string) $fila['bio'] );
				?>
				<li class="evt-ev__persona">
					<?php echo self::photo( (int) $fila['id'], $url );?>
					<div>
						<h3><?php echo self::link( (string) $fila['name'], $url );?></h3>
						<?php echo self::role( $fila );?>
						<?php if ( '' !== trim( $bio ) ) : ?>
							<p>
								<?php echo esc_html( wp_trim_words( $bio, self::EXCERPT_WORDS, '…' ) ); ?>
								<a href="<?php echo esc_url( $url ); ?>">Leer más<span class="screen-reader-text"> sobre <?php echo esc_html( (string) $fila['name'] ); ?></span></a>
							</p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
		return (string) ob_get_clean();
	}









	private static function speaker( int $evento, int $id, int $seccion ): string {
		$fila     = Programme::speaker_row( get_post( $id ) );
		$suyas    = array();
		$programa = self::section( $evento, 'actividades' );
		foreach ( Programme::activities( $evento ) as $actividad ) {
			if ( 'publish' === $actividad->post_status && in_array( $id, Programme::speaker_ids( $actividad->ID ), true ) ) {
				$suyas[] = Programme::activity_row( $actividad );
			}
		}

		ob_start();
		?>
		<article class="evt-ev__ficha">
			<?php echo self::photo( $id, '' );?>
			<div>
				<h2><?php echo esc_html( (string) $fila['name'] ); ?></h2>
				<?php echo self::role( $fila );?>
				<?php echo wp_kses_post( wpautop( (string) $fila['bio'] ) ); ?>
				<?php if ( array() !== $suyas ) : ?>
					<h3>Participa en</h3>
					<ul>
						<?php foreach ( $suyas as $actividad ) : ?>
							<li>
								<?php echo self::link( (string) $actividad['title'], $programa > 0 ? EventPostType::entry_url( $programa, (int) $actividad['id'] ) : '' );?>
								<?php echo self::when( $actividad );?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</article>
		<p><a href="<?php echo esc_url( (string) get_permalink( $seccion ) ); ?>">← Todos los ponentes</a></p>
		<?php
		return (string) ob_get_clean();
	}









	private static function contact( int $pagina ): string {
		$dato = static function ( string $clave ) use ( $pagina ): string {
			return trim( (string) get_post_meta( $pagina, $clave, true ) );
		};

		$parrafos = static function ( string $texto ): string {
			$html = '';
			foreach ( preg_split( '/\R\s*\R/', $texto ) as $bloque ) {
				$lineas = array_filter( array_map( 'trim', preg_split( '/\R/', $bloque ) ) );
				if ( array() !== $lineas ) {
					$html .= '<p>' . implode( '<br />', array_map( 'esc_html', $lineas ) ) . '</p>';
				}
			}
			return $html;
		};

		$columnas  = '';
		$direccion = $parrafos( $dato( EventMetaKeys::CONTACT_ADDRESS ) );
		$mapa      = $dato( EventMetaKeys::CONTACT_MAP );
		if ( '' !== $mapa ) {
			$direccion .= '<p><a href="' . esc_url( $mapa ) . '">Ver en el mapa</a></p>';
		}
		if ( '' !== $direccion ) {
			$columnas .= '<div class="evt-ev__contacto-lugar"><h3 class="screen-reader-text">Dirección</h3>' . $direccion . '</div>';
		}
		$telefono = $parrafos( $dato( EventMetaKeys::CONTACT_PHONE ) );
		if ( '' !== $telefono ) {
			$columnas .= '<div class="evt-ev__contacto-telefono"><h3 class="screen-reader-text">Teléfono</h3>' . $telefono . '</div>';
		}
		$correo = sanitize_email( $dato( EventMetaKeys::CONTACT_EMAIL ) );
		if ( '' !== $correo ) {
			$columnas .= '<div class="evt-ev__contacto-correo"><h3 class="screen-reader-text">Correo</h3><p><a href="' . esc_url( 'mailto:' . $correo ) . '">' . esc_html( $correo ) . '</a></p></div>';
		}

		$html = '' !== $columnas ? '<div class="evt-ev__contacto">' . $columnas . '</div>' : '';

		return $html . ContactMap::html( $pagina );
	}









	private static function download( int $evento ): string {
		$id  = (int) get_post_meta( $evento, EventMetaKeys::PROGRAMME_FILE_ID, true );
		$url = $id > 0 ? (string) wp_get_attachment_url( $id ) : '';
		if ( '' === $url ) {
			return '';
		}
		return '<p class="evt-ev__descarga"><a class="evt-ev__descargar" href="' . esc_url( $url ) . '" download>'
			. '<svg viewBox="0 -960 960 960" width="40" height="40" aria-hidden="true" focusable="false"><path fill="currentColor" d="M480-320 280-520l56-58 104 104v-326h80v326l104-104 56 58-200 200ZM240-160q-33 0-56.5-23.5T160-240v-120h80v120h480v-120h80v120q0 33-23.5 56.5T720-160H240Z"/></svg>'
			. '<span>Descargar programa</span></a></p>';
	}










	public static function shows_pdf( int $evento ): bool {
		if ( ! (bool) get_post_meta( $evento, EventMetaKeys::PROGRAMME_EMBED, true ) ) {
			return false;
		}
		$id = (int) get_post_meta( $evento, EventMetaKeys::PROGRAMME_FILE_ID, true );
		return $id > 0 && '' !== (string) wp_get_attachment_url( $id );
	}
















	private static function viewer( int $evento ): string {
		if ( ! self::shows_pdf( $evento ) ) {
			return '';
		}
		$id     = (int) get_post_meta( $evento, EventMetaKeys::PROGRAMME_FILE_ID, true );
		$url    = (string) wp_get_attachment_url( $id );
		$pagina = wp_get_attachment_image( $id, 'large', false, array( 'alt' => 'Primera página del programa' ) );
		$dentro = '' !== $pagina
			? '<a href="' . esc_url( $url ) . '">' . $pagina . '</a>'
			: '<p>Su navegador no puede mostrar el PDF aquí: ábralo con «Descargar programa».</p>';

		return '<object class="evt-ev__visor" data="' . esc_url( $url . '#view=FitH' ) . '" type="application/pdf" aria-label="Programa del evento, en PDF">'
			. $dentro . '</object>';
	}









	private static function activities( int $evento, int $seccion, bool $solo_video ): string {
		$filas = array();
		foreach ( self::published( Programme::activities( $evento ) ) as $actividad ) {
			$fila = Programme::activity_row( $actividad );
			if ( ! $solo_video || '' !== (string) $fila['video'] ) {
				$filas[] = $fila;
			}
		}
		if ( array() === $filas ) {
			return '';
		}

		ob_start();
		?>
		<ul class="evt-ev__actividades">
			<?php foreach ( $filas as $fila ) : ?>
				<?php
				$url     = EventPostType::entry_url( $seccion, (int) $fila['id'] );
				$resumen = wp_strip_all_tags( (string) $fila['summary'] );
				?>
				<li class="evt-ev__actividad">
					<span class="evt-ev__tipo"><?php echo esc_html( (string) $fila['kind_label'] ); ?></span>
					<h3><?php echo self::link( (string) $fila['title'], $url );?></h3>
					<?php if ( $solo_video ) : ?>
						<?php echo self::video( (string) $fila['video'] );?>
					<?php elseif ( '' !== trim( $resumen ) ) : ?>
						<p><?php echo esc_html( wp_trim_words( $resumen, self::EXCERPT_WORDS, '…' ) ); ?></p>
					<?php endif; ?>
					<?php echo self::people( $evento, $fila, true );?>
					<?php echo self::when( $fila );?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
		return (string) ob_get_clean();
	}









	private static function activity( int $evento, int $id, int $seccion ): string {
		$fila = Programme::activity_row( get_post( $id ) );

		ob_start();
		?>
		<article class="evt-ev__ficha evt-ev__ficha--actividad">
			<div>
				<span class="evt-ev__tipo"><?php echo esc_html( (string) $fila['kind_label'] ); ?></span>
				<h2><?php echo esc_html( (string) $fila['title'] ); ?></h2>
				<?php echo self::when( $fila );?>
				<?php echo self::video( (string) $fila['video'] );?>
				<?php echo wp_kses_post( wpautop( (string) $fila['summary'] ) ); ?>
				<?php echo self::people( $evento, $fila, true );?>
			</div>
		</article>
		<p><a href="<?php echo esc_url( (string) get_permalink( $seccion ) ); ?>">← Volver</a></p>
		<?php
		return (string) ob_get_clean();
	}


















	private static function entry( int $evento, int $ficha, string $post_type ): int {
		if ( $ficha <= 0 ) {
			return 0;
		}
		$post = get_post( $ficha );
		if ( $post instanceof \WP_Post && $post_type === $post->post_type && (int) $post->post_parent === $evento && 'publish' === $post->post_status ) {
			return $ficha;
		}
		$ids = get_posts(
			array(
				'post_type'   => $post_type,
				'post_parent' => $evento,
				'post_status' => 'publish',
				'numberposts' => 1,
				'fields'      => 'ids',

				'meta_query'  => array(
					array(
						'key'   => ProgrammeMetaKeys::LEGACY_ENTRY,
						'value' => (string) $ficha,
					),
				),
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}








	public static function section( int $evento, string $tipo ): int {
		if ( ! isset( self::$sections[ $evento ] ) ) {
			self::$sections[ $evento ] = array();
			$hijas                     = get_posts(
				array(
					'post_type'   => EventPostType::POST_TYPE,
					'post_parent' => $evento,
					'post_status' => 'publish',
					'numberposts' => 100,
					'orderby'     => 'menu_order',
					'order'       => 'ASC',
				)
			);
			foreach ( $hijas as $hija ) {
				$suyo = (string) get_post_meta( $hija->ID, EventMetaKeys::SECTION_TYPE, true );
				if ( ! isset( self::$sections[ $evento ][ $suyo ] ) ) {
					self::$sections[ $evento ][ $suyo ] = (int) $hija->ID;
				}
			}
		}
		if ( isset( self::$sections[ $evento ][ $tipo ] ) ) {
			return self::$sections[ $evento ][ $tipo ];
		}

		return 'actividades' === $tipo ? ( self::$sections[ $evento ]['programa'] ?? 0 ) : 0;
	}







	private static function published( array $posts ): array {
		return array_values(
			array_filter(
				$posts,
				static function ( \WP_Post $p ): bool {
					return 'publish' === $p->post_status;
				}
			)
		);
	}








	private static function photo( int $id, string $url ): string {
		$src = (string) get_the_post_thumbnail_url( $id, 'medium' );
		$img = '' !== $src
			? '<img class="evt-ev__retrato" src="' . esc_url( $src ) . '" alt="" loading="lazy" />'
			: '<span class="evt-ev__retrato evt-ev__retrato--vacio" aria-hidden="true"><svg viewBox="0 0 24 24" preserveAspectRatio="xMidYMax meet"><circle cx="12" cy="9.5" r="4.6"/><path d="M2.5 24c0-5.6 4.3-9.4 9.5-9.4s9.5 3.8 9.5 9.4z"/></svg></span>';
		return '' !== $url ? '<a href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $img . '</a>' : $img;
	}








	public static function link( string $texto, string $url ): string {
		return '' !== $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $texto ) . '</a>' : esc_html( $texto );
	}







	private static function role( array $fila ): string {
		$linea = implode( ' – ', array_filter( array( trim( (string) $fila['role'] ), trim( (string) $fila['org'] ) ) ) );
		return '' === $linea ? '' : '<p class="evt-ev__cargo">' . esc_html( $linea ) . '</p>';
	}









	public static function people( int $evento, array $fila, bool $con_cargo ): string {
		$fichas = self::section( $evento, 'ponentes' );
		$gente  = array();
		_prime_post_caches( array_map( 'intval', array_keys( (array) $fila['speakers'] ) ), false, false );
		foreach ( (array) $fila['speakers'] as $id => $nombre ) {


			if ( 'publish' !== get_post_status( (int) $id ) ) {
				continue;
			}
			$cargo   = $con_cargo ? trim( (string) get_post_meta( (int) $id, ProgrammeMetaKeys::SPEAKER_ROLE, true ) ) : '';
			$gente[] = self::link( (string) $nombre, $fichas > 0 ? EventPostType::entry_url( $fichas, (int) $id ) : '' )
				. ( '' !== $cargo ? ' <span class="evt-ev__cargo">(' . esc_html( $cargo ) . ')</span>' : '' );
		}
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $fila['guests'] ) as $invitado ) {
			if ( '' !== trim( $invitado ) ) {
				$gente[] = esc_html( trim( $invitado ) );
			}
		}
		if ( array() === $gente ) {
			return '';
		}
		return '<ul class="evt-ev__gente"><li>' . implode( '</li><li>', $gente ) . '</li></ul>';
	}







	private static function when( array $fila ): string {
		$trozos = array_filter(
			array(
				'' !== (string) $fila['date'] ? DateRange::of( (string) $fila['date'], (string) $fila['date'] ) : '',
				self::hours( $fila ),
				implode( ', ', array_filter( array( (string) $fila['room'], (string) $fila['venue'] ) ) ),
			)
		);
		return array() === $trozos ? '' : '<p class="evt-ev__cuando">' . esc_html( implode( ' · ', $trozos ) ) . '</p>';
	}







	public static function hours( array $fila ): string {
		return implode( '–', array_filter( array( (string) $fila['start'], (string) $fila['end'] ) ) );
	}







	private static function video( string $url ): string {
		if ( '' === $url ) {
			return '';
		}


		$tipo = wp_check_filetype( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		if ( 0 === strpos( (string) $tipo['type'], 'video/' ) ) {
			return '<div class="evt-ev__video evt-ev__video--fichero">' . wp_video_shortcode( array( 'src' => $url ) ) . '</div>';
		}
		if ( 0 === strpos( (string) $tipo['type'], 'audio/' ) ) {
			return wp_audio_shortcode( array( 'src' => $url ) );
		}
		$embed = wp_oembed_get( $url );
		if ( is_string( $embed ) && '' !== $embed ) {
			return '<div class="evt-ev__video">' . $embed . '</div>';
		}
		return '<p><a href="' . esc_url( $url ) . '">Ver el vídeo</a></p>';
	}
}
}








namespace Evt\PublicFront\Block;

use Evt\Domain\DateRange;
use Evt\Meta\EventMetaKeys;
use Evt\Meta\ProgrammeMetaKeys;
use Evt\PostType\EventPostType;
use Evt\PublicFront\Assets;
use Evt\PublicFront\Programme;















if ( ! class_exists( 'Evt\PublicFront\Block\ProgrammeGrid', false ) ) {
final class ProgrammeGrid {




	private const SEARCH_FROM = 8;




	private const INFO_WORDS = 60;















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



		$js = $acordeon && '' === $barra ? '' : Assets::contents( 'js/evt-evento.js' );
		return $html . '</div>' . ( '' !== $js ? '<script>' . $js . '</script>' : '' );
	}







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

		return '' === $html ? '' : '<div class="evt-prog__barra" data-evt-programa-barra hidden>' . $html . '</div>';
	}










	private static function button( string $atributo, string $valor, string $rotulo, bool $pulsado ): string {
		return '<button type="button" class="evt-prog__boton" ' . $atributo . '="' . esc_attr( $valor ) . '" aria-pressed="' . ( $pulsado ? 'true' : 'false' ) . '">'
			. esc_html( $rotulo ) . '</button>';
	}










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










	private static function slots( array $filas ): array {
		$franjas = array();
		foreach ( $filas as $fila ) {
			$junto = ProgrammeMetaKeys::KIND_WORKSHOP === (string) $fila['kind'] && '' !== (string) $fila['start'];
			$clave = $junto ? 'a la vez ' . $fila['start'] . '-' . $fila['end'] : 'sola ' . $fila['id'];

			$franjas[ $clave ][] = $fila;
		}
		return array_values( $franjas );
	}








	private static function count_text( int $franjas, int $sesiones ): string {
		return ( 1 === $franjas ? '1 franja horaria' : $franjas . ' franjas horarias' )
			. ' · ' . ( 1 === $sesiones ? '1 sesión' : $sesiones . ' sesiones' );
	}








	private static function single( array $c, array $fila ): string {
		$taller = ProgrammeMetaKeys::KIND_WORKSHOP === (string) $fila['kind'];
		return '<li class="' . esc_attr( 'evt-ev__hueco evt-ev__hueco--' . sanitize_html_class( (string) $fila['kind'] ) ) . '" data-evt-programa-franja data-evt-tipo="' . ( $taller ? 'taller' : 'sesion' ) . '">'
			. '<span class="evt-ev__hora">' . esc_html( ProgrammeBlock::hours( $fila ) ) . '</span>'
			. '<div class="evt-ev__que" data-evt-programa-sesion>'
			. '<span class="evt-ev__tipo">' . esc_html( (string) $fila['kind_label'] ) . self::room( (string) $fila['room'] ) . '</span>'
			. self::session( $c, $fila, 'h3', '' )
			. '</div></li>';
	}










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













	private static function session( array $c, array $fila, string $titulo, string $sala ): string {
		$url  = $c['fichas'] > 0 ? EventPostType::entry_url( (int) $c['fichas'], (int) $fila['id'] ) : '';
		$info = self::info( $fila, $url );
		return '<div class="evt-prog__sesion' . ( '' !== $info ? ' evt-prog__sesion--info' : '' ) . '">'
			. '<' . $titulo . ' class="evt-prog__titulo">' . ProgrammeBlock::link( (string) $fila['title'], $url ) . '</' . $titulo . '>'
			. ( '' !== $sala ? '<p class="evt-ev__sala">' . esc_html( $sala ) . '</p>' : '' )
			. ProgrammeBlock::people( (int) $c['evento'], $fila, false )
			. $info . '</div>';
	}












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







	private static function text( array $fila ): string {
		return trim( wp_strip_all_tags( (string) $fila['summary'] ) );
	}







	private static function room( string $sala ): string {
		return '' !== $sala ? '<span class="evt-ev__sala">' . esc_html( $sala ) . '</span>' : '';
	}
}
}








namespace Evt\PublicFront\Block;

use Evt\PublicFront\SectionIcons;


















if ( ! class_exists( 'Evt\PublicFront\Block\SectionsBlock', false ) ) {
final class SectionsBlock {




	public const NAME = 'secciones';




	public const PRIORITY = 30;







	public static function html( array $m ): string {
		$cards = (array) $m['cards'];
		if ( array() === $cards ) {
			return '';
		}

		ob_start();
		?>
		<h2 class="screen-reader-text">Secciones de este evento</h2>
		<div class="evt-ev__rejilla">
			<?php foreach ( $cards as $card ) : ?>
				<div id="evt-seccion-<?php echo esc_attr( (string) $card['id'] ); ?>" class="evt-ev__tarjeta">
					<?php if ( '' !== (string) $card['image'] ) : ?>
						<img src="<?php echo esc_url( (string) $card['image'] ); ?>" alt="" loading="lazy" />
					<?php elseif ( '' !== (string) ( $card['icon'] ?? '' ) ) : ?>
						<span class="evt-ev__tarjeta-icono"><?php echo wp_kses( SectionIcons::svg( (string) $card['icon'], 96 ), SectionIcons::KSES ); ?></span>
					<?php endif; ?>
					<h3>
						<a href="<?php echo esc_url( (string) $card['url'] ); ?>"><?php echo esc_html( (string) $card['title'] ); ?></a>
					</h3>
					<?php if ( '' !== trim( (string) $card['text'] ) ) : ?>
						<p><?php echo esc_html( wp_strip_all_tags( (string) $card['text'] ) ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront\Block;

use Evt\Domain\WorkshopChoice;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\CentreTypes;
use Evt\PublicFront\Attendance;
use Evt\PublicFront\Captcha;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\RegistrationFiles;
use Evt\PublicFront\SignupForm;
use Evt\PublicFront\WorkshopRule;














if ( ! class_exists( 'Evt\PublicFront\Block\SignupBlock', false ) ) {
final class SignupBlock {




	public const NAME = 'inscripcion';





	public const PRIORITY = 25;







	public static function html( array $m ): string {
		if ( self::NAME !== ( $m['section_type'] ?? '' ) ) {
			return '';
		}

		$evento = (int) ( $m['event_id'] ?? 0 );
		if ( $evento <= 0 ) {
			return '';
		}



		if ( '' !== Attendance::token_in_request() ) {
			return Attendance::block( $evento );
		}

		$aviso = self::notice();
		$mia   = SignupForm::current( $evento );


		if ( $mia > 0 ) {
			return $aviso . self::mine( $evento, $mia );
		}

		$cerrada = SignupForm::closed_because( $evento );
		if ( '' !== $cerrada ) {
			return $aviso . '<p class="evt-ins__cerrada alert alert-info">' . esc_html( $cerrada ) . '</p>' . self::resend_form( $evento );
		}

		$sesion = SignupForm::login_needed( $evento );
		if ( '' !== $sesion ) {
			return $aviso . sprintf(
				'<p class="evt-ins__cerrada alert alert-info">%1$s</p><p><a class="%3$s" href="%2$s">Iniciar sesión</a></p>',
				esc_html( $sesion ),
				esc_url( wp_login_url( (string) get_permalink() ) ),
				esc_attr( Assets::button_class( true ) )
			);
		}




		$rechazo = CentreTypes::refusal( $evento, Registrations::from_profile()['centre'] ?? '' );
		if ( '' !== $rechazo ) {
			return $aviso . '<p class="evt-ins__cerrada alert alert-info">' . esc_html( $rechazo ) . '</p>' . self::resend_form( $evento );
		}

		return $aviso . self::form( $evento ) . self::resend_form( $evento );
	}











	private static function resend_form( int $evento ): string {
		return '<details class="evt-ins__recuperar mt-4"><summary>¿Ya se inscribió? Le reenviamos el enlace de su inscripción</summary>'
			. '<form class="evt-ins__recuperar-form mt-2" method="post">'
			. self::hidden( $evento, SignupForm::OP_RESEND )
			. '<p class="evt-campo mb-3"><label class="form-label" for="evt-ins-recuperar">Correo con el que se inscribió</label>'
			. '<input class="form-control" type="email" id="evt-ins-recuperar" name="email" autocomplete="email" required></p>'
			. '<p><button type="submit" class="' . esc_attr( Assets::button_class() ) . '">Enviarme el enlace</button></p>'
			. '</form></details>';
	}






	private static function notice(): string {
		$aviso = SignupForm::notice();
		if ( null === $aviso ) {
			return '';
		}
		$tonos = array(
			'error'   => 'danger',
			'success' => 'success',
		);
		return sprintf(
			'<p class="evt-aviso evt-aviso--%1$s alert alert-%2$s" role="alert">%3$s</p>',
			esc_attr( $aviso['level'] ),
			esc_attr( $tonos[ $aviso['level'] ] ?? 'info' ),
			esc_html( $aviso['message'] )
		);
	}







	private static function form( int $evento ): string {



		$html  = '<form class="evt-ins" method="post" enctype="multipart/form-data">';
		$html .= self::hidden( $evento, SignupForm::OP_SIGNUP );

		$ficha = Registrations::from_profile();
		$html .= '<fieldset class="evt-ins__nucleo"><legend class="h5">Sus datos</legend>';
		if ( array() !== $ficha ) {
			$html .= '<p class="form-text">Los datos en gris salen de su cuenta y no se pueden cambiar aquí.</p>';
		}
		foreach ( self::core_fields() as $nombre => $campo ) {
			$html .= self::field( $nombre, $campo, $ficha[ $nombre ] ?? '' );
		}
		$html .= self::centre( $evento, $ficha['centre'] ?? '' );
		$html .= '</fieldset>';

		$html .= self::questions( $evento );
		$html .= SignupForm::workshops_in_form( $evento ) ? self::workshops( $evento, 0 ) : self::workshops_later( $evento );
		$html .= self::consent( $evento );


		if ( ! is_user_logged_in() && Captcha::enabled() ) {
			$html .= Captcha::widget();
		}

		$html .= '<p class="evt-ins__enviar"><button type="submit" class="' . esc_attr( Assets::button_class( true ) ) . '">Inscribirme</button></p>';
		$html .= '</form>';

		return $html;
	}








	private static function mine( int $evento, int $mia ): string {
		$meta   = Registrations::meta( $mia );
		$nombre = trim( $meta[ RegistrationMetaKeys::REG_NAME ] . ' ' . $meta[ RegistrationMetaKeys::REG_SURNAME ] );

		$html  = '<div class="evt-ins evt-ins--mia">';
		$html .= '<p class="evt-ins__hecha alert alert-success">Su inscripción está registrada, ' . esc_html( $nombre ) . '.</p>';


		$sin_taller = isset( $_GET[ SignupForm::ARG_SEAT ] ) ? sanitize_key( wp_unslash( $_GET[ SignupForm::ARG_SEAT ] ) ) : '';
		$sin_correo = isset( $_GET[ SignupForm::ARG_MAIL ] );
		$token      = isset( $_GET[ SignupForm::ARG_TOKEN ] ) ? sanitize_text_field( wp_unslash( $_GET[ SignupForm::ARG_TOKEN ] ) ) : '';


		if ( '' !== $sin_taller ) {
			$html .= '<p class="evt-aviso alert alert-warning" role="alert">'
				. esc_html( 'Está inscrito, pero sus talleres no se han guardado: ' . SignupForm::why_no_seat( $sin_taller, Registrations::max_workshops( $evento ) ) )
				. '</p>';
		}
		if ( $sin_correo ) {
			$html .= '<p class="evt-aviso alert alert-warning" role="alert">No hemos podido enviarle el correo de confirmación. '
				. '<strong>Guarde la dirección de esta página</strong>: es el enlace para volver a su inscripción.</p>';
		}

		$rotulos = Registrations::workshop_labels( $evento );
		$suyos   = array();
		foreach ( Registrations::workshops_of( $mia ) as $taller ) {
			if ( isset( $rotulos[ $taller ] ) ) {
				$suyos[] = $rotulos[ $taller ];
			}
		}
		if ( array() !== $suyos ) {
			$html .= '<p class="evt-ins__mis-talleres"><strong>' . ( count( $suyos ) > 1 ? 'Sus talleres' : 'Su taller' ) . ':</strong> '
				. esc_html( implode( '; ', $suyos ) ) . '</p>';
		}

		if ( ! SignupForm::workshops_open( $evento ) ) {
			$html .= '<p class="evt-ins__cerrada alert alert-info">El plazo para elegir taller no está abierto.</p>';
			return $html . '</div>';
		}

		$html .= '<form class="evt-ins__taller" method="post">';
		$html .= self::hidden( $evento, SignupForm::OP_WORKSHOP );

		if ( '' !== $token ) {
			$html .= sprintf( '<input type="hidden" name="%1$s" value="%2$s">', esc_attr( SignupForm::FIELD_TOKEN ), esc_attr( $token ) );
		}
		$html .= self::workshops( $evento, $mia );
		$html .= '<p class="evt-ins__enviar"><button type="submit" class="' . esc_attr( Assets::button_class( true ) ) . '">Guardar mi elección</button></p>';
		$html .= '</form></div>';

		return $html;
	}








	private static function hidden( int $evento, string $op ): string {
		return sprintf(
			'<input type="hidden" name="%1$s" value="%2$s"><input type="hidden" name="%3$s" value="%4$d">%5$s',
			esc_attr( SignupForm::FIELD_OP ),
			esc_attr( $op ),
			esc_attr( SignupForm::FIELD_EVENT ),
			$evento,
			wp_nonce_field( SignupForm::NONCE_ACTION, SignupForm::NONCE_FIELD, true, false )
		);
	}






	private static function core_fields(): array {
		return array(
			'tax_id'  => array(
				'label'        => 'Documento de identidad',
				'type'         => 'text',
				'required'     => true,
				'autocomplete' => 'off',
			),
			'name'    => array(
				'label'        => 'Nombre',
				'type'         => 'text',
				'required'     => true,
				'autocomplete' => 'given-name',
			),
			'surname' => array(
				'label'        => 'Apellidos',
				'type'         => 'text',
				'required'     => true,
				'autocomplete' => 'family-name',
			),
			'email'   => array(
				'label'        => 'Correo electrónico',
				'type'         => 'email',
				'required'     => true,
				'autocomplete' => 'email',
			),
			'phone'   => array(
				'label'        => 'Teléfono',
				'type'         => 'tel',
				'required'     => false,
				'autocomplete' => 'tel',
			),
		);
	}











	private static function field( string $nombre, array $campo, string $valor = '' ): string {
		$id = 'evt-ins-' . $nombre;
		return sprintf(
			'<p class="evt-campo mb-3"><label class="form-label" for="%1$s">%2$s%3$s</label>'
				. '<input class="form-control" type="%4$s" id="%1$s" name="%5$s" autocomplete="%6$s"%7$s%8$s></p>',
			esc_attr( $id ),
			esc_html( $campo['label'] ),
			$campo['required'] ? ' <span class="evt-campo__obl" aria-hidden="true">*</span>' : '',
			esc_attr( $campo['type'] ),
			esc_attr( $nombre ),
			esc_attr( $campo['autocomplete'] ),
			$campo['required'] ? ' required' : '',
			'' !== $valor ? ' value="' . esc_attr( $valor ) . '" readonly' : ''
		);
	}


















	private static function centre( int $evento, string $codigo = '' ): string {
		$centros = Registrations::centres( $evento );
		$solo    = CentreTypes::text( $evento );
		if ( array() === $centros && '' !== $solo ) {
			return '<p class="evt-aviso evt-aviso--error alert alert-danger">' . esc_html( $solo ) . ' Ahora mismo el catálogo no trae ningún centro de esos tipos, '
				. 'así que no se puede completar la inscripción. Avise a quien organiza el evento.</p>';
		}
		if ( array() === $centros ) {
			return '<p class="evt-aviso evt-aviso--error alert alert-danger">No hay catálogo de centros configurado, '
				. 'así que no se puede completar la inscripción. Avise a quien organiza el evento.</p>';
		}

		if ( isset( $centros[ $codigo ] ) ) {
			return sprintf(
				'<p class="evt-campo mb-3"><label class="form-label" for="evt-ins-centre">Centro</label>'
					. '<input class="form-control" type="text" id="evt-ins-centre" value="%1$s" readonly>'
					. '<input type="hidden" name="centre" value="%2$s"></p>',
				esc_attr( $centros[ $codigo ] . ' (' . $codigo . ')' ),
				esc_attr( $codigo )
			);
		}

		$html = '<p class="evt-campo mb-3"><label class="form-label" for="evt-ins-centre">Centro <span class="evt-campo__obl" aria-hidden="true">*</span></label>'
			. '<select class="form-select" id="evt-ins-centre" name="centre" required><option value="">Elija su centro</option>';
		foreach ( $centros as $codigo => $denominacion ) {
			$html .= sprintf(
				'<option value="%1$s">%2$s</option>',
				esc_attr( (string) $codigo ),
				esc_html( (string) $denominacion )
			);
		}
		return $html . '</select>' . ( '' !== $solo ? ' <span class="form-text">' . esc_html( $solo ) . '</span>' : '' ) . '</p>';
	}







	private static function questions( int $evento ): string {
		$preguntas = Registrations::questions( $evento );
		if ( array() === $preguntas ) {
			return '';
		}



		$anonimo = ! is_user_logged_in();
		$sin_doc = false;
		$html    = '<fieldset class="evt-ins__preguntas"><legend class="h5">Sobre este evento</legend>';
		foreach ( $preguntas as $pregunta ) {
			if ( $anonimo && 'file' === $pregunta['type'] ) {
				$sin_doc = true;
				continue;
			}
			$html .= self::question( $pregunta );
		}
		if ( $sin_doc ) {
			$html .= sprintf(
				'<p class="evt-ayuda form-text">Para adjuntar documentos a su inscripción, <a href="%s">inicie sesión</a>.</p>',
				esc_url( wp_login_url( (string) get_permalink() ) )
			);
		}
		return $html . '</fieldset>';
	}







	private static function question( array $p ): string {
		$id     = 'evt-q-' . $p['id'];
		$name   = SignupForm::FIELD_ANSWERS . '[' . $p['id'] . ']';
		$rotulo = esc_html( (string) $p['label'] ) . ( $p['required'] ? ' <span class="evt-campo__obl" aria-hidden="true">*</span>' : '' );

		if ( 'check' === $p['type'] ) {
			return sprintf(
				'<div class="evt-campo evt-campo--casilla form-check mb-3"><input class="form-check-input" type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> <label class="form-check-label" for="%1$s">%4$s</label></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				$p['required'] ? ' required' : '',
				$rotulo
			);
		}

		if ( 'file' === $p['type'] ) {
			return sprintf(
				'<p class="evt-campo evt-campo--fichero mb-3"><label class="form-label" for="%1$s">%2$s</label>'
					. '<input class="form-control" type="file" id="%1$s" name="%3$s" accept="%4$s"%5$s>'
					. '<small class="form-text">Un solo documento, de hasta %6$s. Se admiten PDF, JPG, PNG, DOCX y ODT.</small></p>',
				esc_attr( $id ),
				$rotulo,
				esc_attr( RegistrationFiles::FIELD . '[' . $p['id'] . ']' ),
				esc_attr( implode( ',', array_values( RegistrationFiles::mimes() ) ) ),
				$p['required'] ? ' required' : '',
				esc_html( size_format( RegistrationFiles::max_bytes() ) )
			);
		}

		if ( 'text' === $p['type'] ) {
			return sprintf(
				'<p class="evt-campo mb-3"><label class="form-label" for="%1$s">%2$s</label><input class="form-control" type="text" id="%1$s" name="%3$s" maxlength="250"%4$s></p>',
				esc_attr( $id ),
				$rotulo,
				esc_attr( $name ),
				$p['required'] ? ' required' : ''
			);
		}

		$varias = 'many' === $p['type'];
		$html   = '<fieldset class="evt-campo evt-campo--opciones mb-3"><legend class="form-label fs-6">' . $rotulo . '</legend>';
		foreach ( (array) $p['options'] as $i => $opcion ) {
			$html .= sprintf(
				'<div class="evt-opcion form-check"><input class="form-check-input" type="%1$s" id="%4$s" name="%2$s" value="%3$s"> <label class="form-check-label" for="%4$s">%3$s</label></div>',
				$varias ? 'checkbox' : 'radio',
				esc_attr( $varias ? $name . '[]' : $name ),
				esc_attr( $opcion ),
				esc_attr( $id . '-' . $i )
			);
		}
		return $html . '</fieldset>';
	}









	private static function no_workshop( int $evento, array $opciones, bool $varios ): string {
		if ( $varios || WorkshopRule::required( $evento ) ) {
			return '';
		}
		$ninguno = array() === array_filter( wp_list_pluck( $opciones, 'mine' ) );

		return '<div class="evt-opcion form-check"><input class="form-check-input" type="radio" id="evt-taller-0" name="' . esc_attr( SignupForm::FIELD_WORKSHOP ) . '" value="0"' . ( $ninguno ? ' checked' : '' ) . '> <label class="form-check-label" for="evt-taller-0">No elijo taller</label></div>';
	}








	private static function required_mark( int $evento, bool $varios ): string {
		return ! $varios && WorkshopRule::required( $evento ) ? ' required' : '';
	}












	private static function workshops( int $evento, int $mia ): string {
		if ( ! SignupForm::workshops_open( $evento ) ) {
			return '';
		}

		if ( RegistrationMetaKeys::VIEW_LIST !== SignupForm::workshop_view( $evento ) ) {
			return WorkshopTimetable::html( $evento, $mia );
		}

		$opciones = Registrations::choices( $evento, $mia );
		if ( array() === $opciones ) {
			return '<p class="evt-ins__sin-talleres alert alert-warning">Ahora mismo no queda ningún taller con plazas libres.</p>';
		}

		$maximo = Registrations::max_workshops( $evento );
		$varios = $maximo > 1;
		$ayuda  = trim( (string) get_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, true ) );




		$pide = self::required_mark( $evento, $varios );

		$html = '<fieldset class="evt-ins__talleres mb-3"><legend class="h5">' . ( $varios ? 'Talleres' : 'Taller' ) . '</legend>';


		$html .= '<div class="evt-ins__instrucciones form-text mb-2">';
		if ( '' !== $ayuda ) {
			$html .= wp_kses_post( wpautop( esc_html( $ayuda ) ) );
		}
		$html .= '<p>' . esc_html( WorkshopChoice::rules_text( $maximo, Registrations::one_day( $evento ), false, WorkshopRule::required( $evento ) ) ) . '</p></div>';
		$html .= self::no_workshop( $evento, $opciones, $varios );

		foreach ( $opciones as $taller ) {
			$detalle = array_filter( array( $taller['when'], $taller['venue'] ), 'strlen' );
			$html   .= sprintf(
				'<div class="evt-opcion form-check"><input class="form-check-input" type="%5$s" id="evt-taller-%1$d" name="%6$s" value="%1$d"%2$s> <label class="form-check-label" for="evt-taller-%1$d">%3$s%7$s%4$s</label></div>',
				$taller['id'],
				( $taller['mine'] ? ' checked' : '' ) . $pide,
				esc_html( $taller['title'] ),
				' ' . self::seats( $taller ),
				$varios ? 'checkbox' : 'radio',
				esc_attr( SignupForm::FIELD_WORKSHOP . ( $varios ? '[]' : '' ) ),
				array() !== $detalle ? ' <span class="evt-taller__cuando">— ' . esc_html( implode( ', ', $detalle ) ) . '</span>' : ''
			);
		}
		return $html . '</fieldset>';
	}















	public static function seats( array $taller ): string {

		if ( ! empty( $taller['full'] ) ) {
			return '<span class="evt-cupo evt-cupo--completo">Completo</span>';
		}
		$aforo = (int) $taller['seats'];
		if ( $aforo <= 0 ) {
			return '<span class="evt-cupo evt-cupo--libre">Sin límite de plazas</span>';
		}
		$libres = max( 0, $aforo - (int) $taller['taken'] );
		if ( ! empty( $taller['mine'] ) ) {
			$texto = sprintf( 'Usted ocupa una de las %d plazas', $aforo );
			$clase = 'evt-cupo--suya';
		} elseif ( 1 === $libres ) {
			$texto = sprintf( 'Queda 1 plaza de %d', $aforo );
			$clase = 'evt-cupo--pocas';
		} else {
			$texto = sprintf( 'Quedan %1$d de %2$d plazas', $libres, $aforo );
			$clase = $libres <= max( 2, (int) ceil( $aforo / 10 ) ) ? 'evt-cupo--pocas' : 'evt-cupo--hay';
		}
		return '<span class="evt-cupo ' . esc_attr( $clase ) . '">' . esc_html( $texto ) . '</span>';
	}







	private static function workshops_later( int $evento ): string {
		if ( array() === Registrations::workshop_labels( $evento ) ) {
			return '';
		}
		return '<p class="evt-ins__talleres-despues alert alert-info">Los talleres se eligen después de inscribirse: '
			. 'con el enlace que le llegará por correo, o entrando con su cuenta, mientras el plazo de talleres esté abierto.</p>';
	}







	private static function consent( int $evento ): string {
		$privacidad = (string) get_post_meta( $evento, RegistrationMetaKeys::CONSENT_PRIVACY, true );
		$imagen     = (string) get_post_meta( $evento, RegistrationMetaKeys::CONSENT_IMAGE, true );

		$html = '<fieldset class="evt-ins__consentimiento"><legend class="h5">Protección de datos</legend>';
		foreach ( array(
			'Información sobre el tratamiento de sus datos' => $privacidad,
			'Consentimiento informado' => $imagen,
		) as $titulo => $texto ) {
			if ( '' === trim( $texto ) ) {
				continue;
			}
			$html .= '<details class="evt-consent__doc mb-2"><summary>' . esc_html( $titulo ) . '</summary>'

				. wp_kses_post( wpautop( $texto ) ) . '</details>';
		}

		$html .= '<div class="evt-campo evt-campo--casilla form-check mb-3">'
			. '<input class="form-check-input" type="checkbox" id="evt-ins-consent" name="consent" value="1" required> '
			. '<label class="form-check-label" for="evt-ins-consent">'
			. 'He leído la información sobre el tratamiento de mis datos y el consentimiento informado, y los acepto '
			. '<span class="evt-campo__obl" aria-hidden="true">*</span></label>'
			. '<div class="form-text">Obligatorio para inscribirse. Se guarda la versión exacta que ha aceptado y el momento.</div></div>';

		return $html . '</fieldset>';
	}
}
}








namespace Evt\PublicFront\Block;

use Evt\Meta\EventMetaKeys;










if ( ! class_exists( 'Evt\PublicFront\Block\SponsorsBlock', false ) ) {
final class SponsorsBlock {




	public const NAME = 'logos';




	public const PRIORITY = 90;







	public static function html( array $m ): string {
		if ( empty( $m['is_root'] ) ) {
			return '';
		}
		$logos = json_decode( (string) get_post_meta( (int) $m['event_id'], EventMetaKeys::SPONSORS, true ), true );

		$piezas = '';
		foreach ( is_array( $logos ) ? $logos : array() as $logo ) {
			$id  = absint( $logo['id'] ?? 0 );
			$src = $id > 0 ? (string) wp_get_attachment_image_url( $id, 'medium' ) : '';
			if ( '' === $src ) {
				continue;
			}
			$alt     = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$imagen  = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( '' !== $alt ? $alt : 'Logo' ) . '" loading="lazy" />';
			$url     = (string) ( $logo['url'] ?? '' );
			$piezas .= '<li>' . ( '' !== $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . $imagen . '</a>' : $imagen ) . '</li>';
		}

		return '' !== $piezas ? '<ul class="evt-ev__logos">' . $piezas . '</ul>' : '';
	}
}
}








namespace Evt\PublicFront\Block;

use Evt\Domain\DateRange;
use Evt\Domain\WorkshopChoice;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\SignupForm;
use Evt\PublicFront\WorkshopRule;















if ( ! class_exists( 'Evt\PublicFront\Block\WorkshopTimetable', false ) ) {
final class WorkshopTimetable {


















	public static function html( int $evento, int $mia ): string {
		$opciones = array();
		foreach ( Registrations::choices( $evento, $mia, true ) as $taller ) {
			$opciones[ $taller['id'] ] = $taller;
		}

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

		if ( ! $rejilla ) {
			$html .= '<div class="evt-tall__resumen" data-evt-talleres-resumen hidden><p class="evt-tall__resumen-titulo">Su elección</p><dl></dl>'
				. '<p class="evt-tall__estado" data-evt-talleres-estado role="status"></p></div>';
		}

		$js = Assets::contents( 'js/evt-talleres.js' );
		return $html . '</fieldset>' . ( '' !== $js ? '<script>' . $js . '</script>' : '' );
	}
















	private static function one_in_each( int $evento, array $dias, bool $un_dia ): array {
		$tope  = Registrations::max_workshops( $evento );
		$todas = array_sum( array_map( 'count', $dias ) );
		$caben = array();
		foreach ( $dias as $dia => $franjas ) {
			$caben[ $dia ] = ( $un_dia ? count( $franjas ) : $todas ) <= $tope;
		}
		return $caben;
	}








	private static function instructions( int $evento, bool $un_dia ): string {
		$ayuda = trim( (string) get_post_meta( $evento, RegistrationMetaKeys::WORKSHOP_HELP, true ) );
		return '<div class="evt-ins__instrucciones form-text mb-2">'
			. ( '' !== $ayuda ? wp_kses_post( wpautop( esc_html( $ayuda ) ) ) : '' )
			. '<p>' . esc_html( WorkshopChoice::rules_text( Registrations::max_workshops( $evento ), $un_dia, true, WorkshopRule::required( $evento ) ) ) . '</p></div>';
	}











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












	private static function slot_title( int $i, int $total ): string {
		$ordinales = array( 'Primer', 'Segundo', 'Tercer', 'Cuarto', 'Quinto', 'Sexto' );
		if ( 1 === $total ) {
			return 'Taller';
		}
		return isset( $ordinales[ $i ] ) ? $ordinales[ $i ] . ' taller' : 'Taller ' . ( $i + 1 );
	}



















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










	private static function slot_name( int $n ): string {
		return SignupForm::FIELD_WORKSHOP . '[' . $n . ']';
	}








	private static function none_chosen( array $ids, array $opciones ): bool {
		foreach ( $ids as $id ) {
			if ( $opciones[ $id ]['mine'] ) {
				return false;
			}
		}
		return true;
	}











	private static function slot_state( array $taller ): string {
		return ' data-evt-taller="' . esc_attr( WorkshopChoice::key( (string) $taller['title'] ) ) . '"'
			. ( $taller['mine'] ? ' checked' : '' )
			. ( $taller['full'] ? ' disabled data-evt-completo' : '' )
			. ' data-evt-hora="' . esc_attr( (string) $taller['start'] ) . '"';
	}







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
}








namespace Evt\PublicFront;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Block\ContentBlock;
use Evt\PublicFront\Block\PosterBlock;
use Evt\PublicFront\Block\ProgrammeBlock;
use Evt\PublicFront\Block\SectionsBlock;
use Evt\PublicFront\Block\SignupBlock;
use Evt\PublicFront\Block\SponsorsBlock;
use Evt\PublicFront\View\EventChrome;













































if ( ! class_exists( 'Evt\PublicFront\EventLayout', false ) ) {
final class EventLayout {






	private static $blocks = array();






	private static $seq = 0;










	public static function register(): void {
		self::add_block( ContentBlock::NAME, array( ContentBlock::class, 'html' ), ContentBlock::PRIORITY );
		self::add_block( PosterBlock::NAME, array( PosterBlock::class, 'html' ), PosterBlock::PRIORITY );
		self::add_block( SectionsBlock::NAME, array( SectionsBlock::class, 'html' ), SectionsBlock::PRIORITY );
		self::add_block( SignupBlock::NAME, array( SignupBlock::class, 'html' ), SignupBlock::PRIORITY );
		self::add_block( ProgrammeBlock::NAME, array( ProgrammeBlock::class, 'html' ), ProgrammeBlock::PRIORITY );
		self::add_block( ProgrammeBlock::FEATURED_NAME, array( ProgrammeBlock::class, 'featured' ), ProgrammeBlock::FEATURED_PRIORITY );
		self::add_block( SponsorsBlock::NAME, array( SponsorsBlock::class, 'html' ), SponsorsBlock::PRIORITY );
	}









	public static function add_block( string $name, callable $render, int $priority = 50 ): void {
		$name = sanitize_key( $name );
		if ( '' === $name ) {
			return;
		}
		self::$blocks[ $name ] = array(
			'render'   => $render,
			'priority' => $priority,
			'order'    => isset( self::$blocks[ $name ] ) ? self::$blocks[ $name ]['order'] : ++self::$seq,
		);
	}







	public static function remove_block( string $name ): void {
		unset( self::$blocks[ sanitize_key( $name ) ] );
	}






	public static function blocks(): array {
		$bloques = self::$blocks;
		uasort(
			$bloques,
			static function ( array $a, array $b ): int {
				return $a['priority'] === $b['priority']
					? $a['order'] <=> $b['order']
					: $a['priority'] <=> $b['priority'];
			}
		);









		return (array) apply_filters( 'evt_event_blocks', $bloques );
	}







	public static function body( array $m ): string {
		$html = '';
		foreach ( self::blocks() as $name => $bloque ) {
			$trozo = (string) call_user_func( $bloque['render'], $m );
			if ( '' === trim( $trozo ) ) {
				continue;
			}
			$html .= sprintf(
				'<section class="evt-ev__bloque evt-ev__bloque--%s">%s</section>',
				esc_attr( $name ),
				$trozo
			);
		}
		return $html;
	}







	public static function render( array $m ): string {
		$clases = array( 'evt-ev' );
		if ( ! empty( $m['is_root'] ) ) {
			$clases[] = 'evt-ev--portada';
		}
		if ( '' !== (string) $m['section_type'] ) {
			$clases[] = 'evt-ev--' . sanitize_html_class( (string) $m['section_type'] );
		}

		ob_start();
		?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
		<?php





		if ( ! current_theme_supports( 'title-tag' ) ) {
			echo '<title>' . esc_html( wp_get_document_title() ) . "</title>\n";
		}
		echo self::meta( $m );
		wp_head();



		echo EventChrome::consent();
		?>
</head>
<body <?php body_class( $clases ); ?>>
		<?php
		wp_body_open();
		echo '<a class="evt-ev__saltar visually-hidden-focusable" href="#contenido">Saltar al contenido</a>';
		echo EventChrome::header( $m );
		?>
	<main id="contenido" class="evt-ev__main evt-ev__ancho" tabindex="-1">
		<?php echo self::body( $m );?>
	</main>
		<?php
		echo EventChrome::footer();
		wp_footer();
		echo EventChrome::analytics();
		?>
</body>
</html>
		<?php
		return (string) ob_get_clean();
	}











	private static function meta( array $m ): string {
		$etiquetas = array(
			array( 'name', 'description', (string) $m['description'] ),
			array( 'property', 'og:type', 'article' ),
			array( 'property', 'og:site_name', (string) get_bloginfo( 'name' ) ),
			array( 'property', 'og:title', (string) $m['title'] ),
			array( 'property', 'og:description', (string) $m['description'] ),
			array( 'property', 'og:url', (string) $m['page_url'] ),
			array( 'property', 'og:image', (string) $m['image'] ),
			array( 'property', 'og:image:alt', '' !== (string) $m['image'] ? (string) $m['appearance']['poster_alt'] : '' ),
			array( 'name', 'twitter:card', '' !== (string) $m['image'] ? 'summary_large_image' : 'summary' ),
		);

		$html = '';
		foreach ( $etiquetas as $etiqueta ) {
			list( $tipo, $clave, $valor ) = $etiqueta;
			if ( '' === $valor ) {
				continue;
			}
			$html .= sprintf(
				"\t<meta %s=\"%s\" content=\"%s\" />\n",
				esc_attr( $tipo ),
				esc_attr( $clave ),
				esc_attr( $valor )
			);
		}
		return $html;
	}














	public static function tokens( array $m ): string {
		$look = (array) $m['appearance'];

		$fondo = (string) $look['bg'];
		$pie   = (string) sanitize_hex_color( (string) EventChrome::chrome()['footer_bg'] );


		$sobre  = empty( $m['is_root'] ) && ! empty( $m['event_id'] ) ? '#ffffff' : $fondo;
		$tokens = array(
			'--evt-fondo'       => $fondo,
			'--evt-texto'       => '' !== $sobre ? EventChrome::readable_ink( $sobre, (string) $look['fg'] ) : (string) $look['fg'],
			'--evt-acento'      => (string) $look['accent'],
			'--evt-fondo-img'   => '' !== (string) $look['header_bg_image'] ? 'url("' . esc_url( (string) $look['header_bg_image'] ) . '")' : '',
			'--evt-tipo-titulo' => (string) $look['title_font'],
			'--evt-tipo-texto'  => (string) $look['body_font'],
			'--evt-pie'         => $pie,
			'--evt-pie-texto'   => '' !== $pie ? EventChrome::readable_ink( $pie, '' ) : '',
			'--evt-forma'       => EventMetaKeys::SHAPE_CIRCLE === (string) $look['shape'] ? '50%' : '',
		);










		$tokens = (array) apply_filters( 'evt_event_tokens', $tokens, $m );

		$reglas = '';
		foreach ( $tokens as $propiedad => $valor ) {
			$valor = trim( (string) $valor );


			if ( '' === $valor || preg_match( '/[{};<>]/', $valor ) ) {
				continue;
			}
			$reglas .= '--' . sanitize_key( ltrim( (string) $propiedad, '-' ) ) . ':' . $valor . ';';
		}

		if ( '' === $reglas ) {
			return '';
		}
		return '<style id="evt-evento-tokens">:root{' . $reglas . '}</style>' . "\n";
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Domain\DateRange;
use Evt\Domain\EventState;
use Evt\Meta\EventMetaKeys;
use Evt\PostType\EventPostType;


















































if ( ! class_exists( 'Evt\PublicFront\EventView', false ) ) {
final class EventView {








	public const PRIORITY = 20;










	public const HEAD_PRIORITY = 9;




	public const DROP_PRIORITY = 100;




	public const MANAGE_ARG = 'evento';









	public const LEGACY_META = 'evt_legacy';




	public const SIGNUP_LABEL = 'Inscríbete';




	private const DESCRIPTION_CHARS = 155;









	private const DROP_PATHS = array(
		'/themes/',
		'/et-cache/',
		'/plugins/content-views-query-and-display-post-page/',
		'/plugins/pt-content-views-pro/',
		'/plugins/table-sorter/',
	);








	private const DEFAULT_INTRO = array(
		'ponentes'    => 'Conoce los detalles de las personas comunicadoras.',
		'programa'    => 'Consulta el programa oficial.',
		'actividades' => 'Consulta los detalles de las actividades.',
		'contacto'    => 'Información de contacto con la organización del evento.',
	);









	private static $sections = array();








	private static $models = array();






	public static function register(): void {
		EventLayout::register();
		add_action( 'template_redirect', array( self::class, 'render' ), self::PRIORITY );
		add_action( 'wp_head', array( self::class, 'print_stylesheet' ), self::HEAD_PRIORITY );
		add_action( 'wp_enqueue_scripts', array( self::class, 'drop_page_assets' ), self::DROP_PRIORITY );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_fonts' ) );
		Fonts::register();


		add_filter( 'style_loader_tag', array( self::class, 'drop_page_tag' ), 10, 3 );
		add_filter( 'script_loader_tag', array( self::class, 'drop_page_tag' ), 10, 3 );
	}






	public static function takes_over(): bool {
		if ( is_admin() || ! is_singular( EventPostType::POST_TYPE ) ) {
			return false;
		}
		$post_id = (int) get_queried_object_id();
		if ( self::is_legacy( $post_id ) ) {
			return false;
		}







		return (bool) apply_filters( 'evt_event_standalone', true, $post_id );
	}












	public static function is_legacy( int $post_id ): bool {
		if ( $post_id <= 0 ) {
			return false;
		}
		$propia = get_post_meta( $post_id, self::LEGACY_META, true );
		if ( '' !== (string) $propia ) {
			return (bool) $propia;
		}
		return (bool) get_post_meta( EventAccess::root_id( $post_id ), self::LEGACY_META, true );
	}









	public static function render(): void {
		if ( ! self::takes_over() ) {
			return;
		}

		status_header( 200 );
		Shell::send_header( 'Content-Type: text/html; charset=' . get_bloginfo( 'charset' ) );

		echo EventLayout::render( self::current_model() );
		Shell::leave();
	}






	public static function enqueue_fonts(): void {
		if ( ! self::takes_over() ) {
			return;
		}
		$evento = EventAccess::root_id( (int) get_queried_object_id() );
		Fonts::enqueue(
			array(
				(string) get_post_meta( $evento, EventMetaKeys::TITLE_FONT, true ),
				(string) get_post_meta( $evento, EventMetaKeys::BODY_FONT, true ),
			)
		);
	}










	public static function print_stylesheet(): void {


		if ( ! self::takes_over() ) {
			return;
		}

		$hoja = self::stylesheet();
		if ( '' !== $hoja ) {

			echo '<style id="evt-evento-css">' . $hoja . "</style>\n";
		}
		echo EventLayout::tokens( self::current_model() );
	}












	public static function stylesheet(): string {





		return (string) apply_filters( 'evt_event_stylesheet', Assets::contents( 'css/evt-evento.css' ) );
	}











	public static function drop_page_assets(): void {
		if ( ! self::takes_over() && ! Timeline::takes_over() ) {
			return;
		}

		foreach ( array( wp_styles(), wp_scripts() ) as $cola ) {
			foreach ( (array) $cola->queue as $handle ) {
				$src = isset( $cola->registered[ $handle ] ) ? (string) $cola->registered[ $handle ]->src : '';
				if ( self::is_droppable( $src ) ) {
					$cola->dequeue( $handle );
				}
			}
		}





		wp_dequeue_style( 'wp-emoji-styles' );
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
	}









	public static function drop_page_tag( string $tag, string $handle, string $src ): string {
		unset( $handle );
		if ( ! self::takes_over() && ! Timeline::takes_over() ) {
			return $tag;
		}
		return self::is_droppable( $src ) ? '' : $tag;
	}







	private static function is_droppable( string $src ): bool {
		if ( '' === $src ) {
			return false;
		}
		foreach ( self::DROP_PATHS as $trozo ) {
			if ( false !== strpos( $src, $trozo ) ) {
				return true;
			}
		}
		if ( self::has_form( (int) get_queried_object_id() ) ) {
			return false;
		}
		foreach ( self::form_asset_paths() as $trozo ) {
			if ( '' !== $trozo && false !== strpos( $src, $trozo ) ) {
				return true;
			}
		}
		return false;
	}











	private static function form_asset_paths(): array {





		$rutas = (array) apply_filters( 'evt_form_asset_paths', array() );
		return array_map( 'strval', $rutas );
	}














	private static function has_form( int $post_id ): bool {
		if ( $post_id <= 0 ) {
			return false;
		}
		$evento = EventAccess::root_id( $post_id );
		if ( (int) get_post_meta( $evento, EventMetaKeys::SIGNUP_FORM_ID, true ) > 0 ) {
			return true;
		}







		return (bool) apply_filters( 'evt_page_has_form', false, $post_id );
	}






	public static function current_model(): array {
		$post_id = (int) get_queried_object_id();
		if ( ! isset( self::$models[ $post_id ] ) ) {
			$contenido = $post_id > 0
				? (string) apply_filters( 'the_content', (string) get_post_field( 'post_content', $post_id ) )
				: '';


			if ( $post_id > 0 && post_password_required( $post_id ) ) {
				$contenido = get_the_password_form( $post_id );
			}

			self::$models[ $post_id ] = self::model( $post_id, $contenido );
		}
		return self::$models[ $post_id ];
	}








	public static function model( int $post_id = 0, string $content = '' ): array {
		$post_id = $post_id > 0 ? $post_id : (int) get_the_ID();
		if ( $post_id <= 0 || EventPostType::POST_TYPE !== get_post_type( $post_id ) ) {
			return self::empty_model( $content );
		}

		$event_id = EventAccess::root_id( $post_id );
		$start    = (string) get_post_meta( $event_id, EventMetaKeys::START_DATE, true );
		$end      = (string) get_post_meta( $event_id, EventMetaKeys::END_DATE, true );
		$is_root  = $event_id === $post_id;
		$estado   = EventState::of( $start, $end, current_time( 'Y-m-d' ) );
		$look     = self::appearance( $event_id, $post_id );

		$m = array(
			'page_id'      => $post_id,
			'event_id'     => $event_id,
			'is_root'      => $is_root,
			'is_legacy'    => self::is_legacy( $post_id ),
			'title'        => (string) get_the_title( $post_id ),



			'show_title'   => true,
			'section_type' => $is_root ? '' : EventMetaKeys::in_list(
				get_post_meta( $post_id, EventMetaKeys::SECTION_TYPE, true ),
				EventMetaKeys::section_types()
			),
			'event_title'  => (string) get_the_title( $event_id ),
			'event_url'    => (string) get_permalink( $event_id ),
			'page_url'     => (string) get_permalink( $post_id ),
			'tagline'      => (string) get_post_meta( $event_id, EventMetaKeys::TAGLINE, true ),
			'hashtag'      => ltrim( trim( (string) get_post_meta( $event_id, EventMetaKeys::HASHTAG, true ) ), '#' ),
			'dates'        => DateRange::text( (string) get_post_meta( $event_id, EventMetaKeys::DAYS, true ), $start, $end ),
			'venue'        => (string) get_post_meta( $event_id, EventMetaKeys::VENUE, true ),
			'state'        => $estado,
			'state_label'  => EventState::label( $estado ),
			'appearance'   => $look,
			'signup'       => self::signup( $event_id ),
			'nav'          => self::nav( $event_id, $post_id ),
			'cards'        => $is_root ? self::cards( $event_id ) : array(),




			'intro'        => $is_root ? '' : self::section_intro( $post_id ),
			'illustration' => $is_root || '' !== (string) $look['header_bg_image'] ? '' : self::card_image( $post_id, (string) get_post_meta( $post_id, EventMetaKeys::SECTION_TYPE, true ), 'medium_large' ),
			'content'      => $content,
			'description'  => self::description( $post_id, $event_id ),
			'image'        => '' !== (string) $look['poster'] ? (string) $look['poster'] : (string) get_the_post_thumbnail_url( $event_id, 'large' ),
			'manage_url'   => self::manage_url( $event_id ),
		);











		return (array) apply_filters( 'evt_event_model', $m, $post_id );
	}







	private static function empty_model( string $content ): array {
		return array(
			'page_id'      => 0,
			'event_id'     => 0,
			'is_root'      => false,
			'is_legacy'    => false,
			'title'        => '',
			'show_title'   => false,
			'section_type' => '',
			'event_title'  => '',
			'event_url'    => '',
			'page_url'     => '',
			'tagline'      => '',
			'hashtag'      => '',
			'dates'        => '',
			'venue'        => '',
			'state'        => '',
			'state_label'  => '',
			'appearance'   => self::appearance( 0 ),
			'signup'       => self::signup( 0 ),
			'nav'          => array(),
			'cards'        => array(),
			'intro'        => '',
			'illustration' => '',
			'content'      => $content,
			'description'  => '',
			'image'        => '',
			'manage_url'   => '',
		);
	}








	private static function description( int $post_id, int $event_id ): string {
		$candidatos = array(
			(string) get_post_field( 'post_excerpt', $post_id ),
			(string) get_post_meta( $event_id, EventMetaKeys::INTRO, true ),
			(string) get_post_meta( $event_id, EventMetaKeys::TAGLINE, true ),
		);
		foreach ( $candidatos as $texto ) {
			$texto = trim( wp_strip_all_tags( $texto ) );
			if ( '' !== $texto ) {
				return wp_html_excerpt( $texto, self::DESCRIPTION_CHARS, '…' );
			}
		}
		return '';
	}







	private static function signup( int $event_id ): array {
		$vacio = array(
			'show'  => false,
			'label' => '',
			'url'   => '',
		);
		if ( $event_id <= 0 || ! get_post_meta( $event_id, EventMetaKeys::SIGNUP_SHOW, true ) ) {
			return $vacio;
		}

		$url = esc_url_raw( (string) get_post_meta( $event_id, EventMetaKeys::SIGNUP_URL, true ) );
		if ( '' === $url ) {
			return $vacio;
		}
		$rotulo = trim( (string) get_post_meta( $event_id, EventMetaKeys::SIGNUP_LABEL, true ) );

		return array(
			'show'  => true,
			'label' => '' !== $rotulo ? $rotulo : self::SIGNUP_LABEL,
			'url'   => $url,
		);
	}















	private static function manage_url( int $event_id ): string {
		if ( $event_id <= 0 || Shell::in_frame() || ! EventAccess::can_open( get_current_user_id(), $event_id ) ) {
			return '';
		}
		return Shell::url( 'event', array( self::MANAGE_ARG => $event_id ) );
	}












	private static function appearance( int $event_id, int $page_id = 0 ): array {
		$vacia = array(
			'bg'                => '',
			'fg'                => '',
			'accent'            => '',
			'header_bg_image'   => '',
			'title_font'        => '',
			'body_font'         => '',
			'logo'              => '',
			'logo_alt'          => '',
			'header_banner'     => '',
			'header_banner_alt' => '',
			'poster'            => '',
			'poster_full'       => '',
			'poster_alt'        => '',
			'poster_file'       => '',
			'shape'             => EventMetaKeys::SHAPE_SQUARE,
			'separator'         => '',
		);
		if ( $event_id <= 0 ) {
			return $vacia;
		}

		$lee = static function ( string $clave ) use ( $event_id, $page_id ) {
			$propio = $page_id > 0 && $page_id !== $event_id && in_array( $clave, PageForm::LOOK_KEYS, true )
				? get_post_meta( $page_id, $clave, true )
				: '';
			return '' !== (string) $propio && '0' !== (string) $propio ? $propio : get_post_meta( $event_id, $clave, true );
		};

		$bg       = sanitize_hex_color( (string) $lee( EventMetaKeys::HEADER_BG ) );
		$fg       = sanitize_hex_color( (string) $lee( EventMetaKeys::HEADER_TEXT ) );
		$acento   = sanitize_hex_color( (string) get_post_meta( $event_id, EventMetaKeys::ACCENT, true ) );
		$fondo    = (int) get_post_meta( $event_id, EventMetaKeys::HEADER_BG_IMAGE_ID, true );
		$logo     = (int) $lee( EventMetaKeys::LOGO_ID );
		$banner   = (int) get_post_meta( $event_id, EventMetaKeys::HEADER_BANNER_ID, true );
		$cartel   = (int) get_post_meta( $event_id, EventMetaKeys::POSTER_ID, true );
		$imagenes = array_filter( array( $logo, $banner, $fondo, $cartel, (int) get_post_thumbnail_id( $event_id ) ) );
		if ( $imagenes ) {
			_prime_post_caches( $imagenes, false, true );
		}


		$pdf = $cartel > 0 && ! wp_attachment_is_image( $cartel ) ? (string) wp_get_attachment_url( $cartel ) : '';
		if ( '' !== $pdf ) {
			$cartel = (int) get_post_thumbnail_id( $event_id );
		}

		return array(
			'bg'                => is_string( $bg ) ? $bg : '',
			'fg'                => is_string( $fg ) ? $fg : '',
			'accent'            => is_string( $acento ) ? $acento : '',
			'header_bg_image'   => $fondo > 0 ? (string) wp_get_attachment_image_url( $fondo, 'full' ) : '',
			'title_font'        => self::font_stack( (string) $lee( EventMetaKeys::TITLE_FONT ) ),
			'body_font'         => self::font_stack( (string) $lee( EventMetaKeys::BODY_FONT ) ),
			'logo'              => $logo > 0 ? (string) wp_get_attachment_image_url( $logo, 'medium' ) : '',
			'logo_alt'          => $logo > 0 ? (string) get_post_meta( $logo, '_wp_attachment_image_alt', true ) : '',
			'header_banner'     => $banner > 0 ? (string) wp_get_attachment_image_url( $banner, 'full' ) : '',
			'header_banner_alt' => $banner > 0 ? (string) get_post_meta( $banner, '_wp_attachment_image_alt', true ) : '',


			'poster'            => $cartel > 0 ? (string) wp_get_attachment_image_url( $cartel, 'large' ) : '',
			'poster_full'       => $cartel > 0 ? (string) wp_get_attachment_image_url( $cartel, 'full' ) : '',
			'poster_alt'        => $cartel > 0 ? (string) get_post_meta( $cartel, '_wp_attachment_image_alt', true ) : '',
			'poster_file'       => $pdf,
			'shape'             => EventMetaKeys::in_list(
				$lee( EventMetaKeys::IMAGE_SHAPE ),
				EventMetaKeys::image_shapes(),
				EventMetaKeys::SHAPE_SQUARE
			),
			'separator'         => EventMetaKeys::in_list(
				$lee( EventMetaKeys::SEPARATOR ),
				EventMetaKeys::separators()
			),
		);
	}







	private static function font_stack( string $slug ): string {
		$fuentes = EventMetaKeys::fonts();
		$slug    = EventMetaKeys::in_list( $slug, $fuentes, EventMetaKeys::FONT_DEFAULT );
		if ( EventMetaKeys::FONT_DEFAULT === $slug ) {
			return '';
		}
		return sprintf( "'%s', 'Open Sans', Arial, sans-serif", $fuentes[ $slug ] );
	}














	private static function nav( int $event_id, int $current_id ): array {

		$iconos = (bool) get_post_meta( $event_id, EventMetaKeys::MENU_ICONS, true );
		$menu   = array(
			array(
				'label'   => 'Inicio',
				'url'     => (string) get_permalink( $event_id ),
				'current' => $event_id === $current_id,
				'icon'    => $iconos ? 'home' : '',
			),
		);
		foreach ( self::sections( $event_id ) as $seccion ) {

			if ( (bool) get_post_meta( (int) $seccion->ID, EventMetaKeys::MENU_HIDDEN, true ) ) {
				continue;
			}
			$menu[] = array(
				'label'   => (string) get_the_title( $seccion ),
				'url'     => (string) get_permalink( $seccion ),
				'current' => (int) $seccion->ID === $current_id,
				'icon'    => $iconos ? SectionIcons::of( (int) $seccion->ID ) : '',
			);
		}
		return $menu;
	}












	private static function cards( int $event_id ): array {
		$tarjetas = array();
		foreach ( self::sections( $event_id ) as $seccion ) {
			$id = (int) $seccion->ID;
			if ( (bool) get_post_meta( $id, EventMetaKeys::HOME_HIDDEN, true ) ) {
				continue;
			}
			$tipo  = EventMetaKeys::in_list(
				get_post_meta( $id, EventMetaKeys::SECTION_TYPE, true ),
				EventMetaKeys::section_types()
			);
			$texto = trim( (string) get_post_meta( $id, EventMetaKeys::INTRO, true ) );
			if ( '' === $texto ) {
				$texto = self::DEFAULT_INTRO[ $tipo ] ?? '';
			}

			$tarjetas[] = array(
				'id'    => $id,
				'title' => (string) get_the_title( $seccion ),
				'url'   => (string) get_permalink( $seccion ),
				'image' => self::card_image( $id, $tipo ),
				'icon'  => SectionIcons::of( $id ),
				'text'  => $texto,
			);
		}
		return $tarjetas;
	}









	private static function section_intro( int $post_id ): string {
		$texto = trim( (string) get_post_meta( $post_id, EventMetaKeys::INTRO, true ) );
		if ( '' !== $texto ) {
			return wp_strip_all_tags( $texto );
		}
		$tipo = EventMetaKeys::in_list( get_post_meta( $post_id, EventMetaKeys::SECTION_TYPE, true ), EventMetaKeys::section_types() );
		return self::DEFAULT_INTRO[ $tipo ] ?? '';
	}













	private static function card_image( int $post_id, string $type, string $size = 'medium' ): string {
		$url = (string) get_the_post_thumbnail_url( $post_id, $size );
		if ( '' !== $url || '' !== (string) get_post_meta( $post_id, EventMetaKeys::SECTION_ICON, true ) ) {
			return $url;
		}








		return (string) apply_filters( 'evt_section_default_image', '', $type, $post_id );
	}







	private static function sections( int $event_id ): array {
		if ( isset( self::$sections[ $event_id ] ) ) {
			return self::$sections[ $event_id ];
		}

		$paginas = get_posts(
			array(
				'post_type'              => EventPostType::POST_TYPE,
				'post_parent'            => $event_id,
				'post_status'            => 'publish',
				'orderby'                => 'menu_order title',
				'order'                  => 'ASC',
				'numberposts'            => 100,
				'suppress_filters'       => false,

				'update_post_term_cache' => false,
			)
		);

		self::$sections[ $event_id ] = is_array( $paginas ) ? $paginas : array();

		$imagenes = array_filter( array_map( 'get_post_thumbnail_id', self::$sections[ $event_id ] ) );
		if ( $imagenes ) {
			_prime_post_caches( $imagenes, false, true );
		}
		return self::$sections[ $event_id ];
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\PostType\EventPostType;
use Evt\PublicFront\View\EventChrome;


















if ( ! class_exists( 'Evt\PublicFront\DraftNotice', false ) ) {
final class DraftNotice {




	public const STATUSES = array( 'draft', 'pending', 'future', 'private' );




	public const PRIORITY = 1;






	public static function register(): void {
		add_action( 'template_redirect', array( self::class, 'maybe_show' ), self::PRIORITY );
	}






	public static function maybe_show(): void {
		if ( is_admin() || ! is_404() ) {
			return;
		}
		$id = self::requested();
		if ( $id <= 0 || ! self::is_being_prepared( $id ) ) {
			return;
		}

		status_header( 404 );
		nocache_headers();
		Shell::send_header( 'Content-Type: text/html; charset=utf-8' );
		Shell::send_header( 'X-Robots-Tag: noindex' );
		echo self::document( $id );
		Shell::leave();
	}









	public static function is_being_prepared( int $post_id ): bool {
		if ( EventPostType::POST_TYPE !== get_post_type( $post_id ) ) {
			return false;
		}
		$raiz    = EventAccess::root_id( $post_id );
		$estados = array( (string) get_post_status( $post_id ), (string) get_post_status( $raiz ) );
		if ( in_array( 'trash', $estados, true ) ) {
			return false;
		}
		return array() !== array_intersect( $estados, self::STATUSES );
	}










	public static function requested(): int {
		foreach ( array( 'p', 'page_id' ) as $clave ) {
			$id = absint( get_query_var( $clave ) );
			if ( $id > 0 && EventPostType::POST_TYPE === get_post_type( $id ) ) {
				return $id;
			}
		}
		foreach ( array( EventPostType::POST_TYPE, 'pagename', 'name' ) as $clave ) {
			$ruta = trim( (string) get_query_var( $clave ), '/' );
			if ( '' === $ruta ) {
				continue;
			}
			$post = get_page_by_path( $ruta, OBJECT, EventPostType::POST_TYPE );
			if ( $post instanceof \WP_Post ) {
				return (int) $post->ID;
			}
		}
		return 0;
	}







	public static function document( int $post_id ): string {
		$aqui   = self::here( $post_id );
		$pagina = EventAccess::root_id( $post_id ) === $post_id
			|| 'publish' !== get_post_status( EventAccess::root_id( $post_id ) );
		$que    = $pagina ? 'Este evento todavía no se ha publicado' : 'Esta página del evento todavía no se ha publicado';

		$cuerpo = '<p>' . esc_html( $que ) . ' y se encuentra en <strong>modo borrador</strong>.</p>';
		if ( is_user_logged_in() ) {
			$user    = wp_get_current_user();
			$cuerpo .= '<p>' . esc_html(
				sprintf(
					'Ha iniciado sesión como %s, y esa cuenta no puede ver este borrador. Si tiene que prepararlo, pida a la administración del sitio que le asigne el ámbito del evento.',
					'' !== (string) $user->display_name ? $user->display_name : $user->user_login
				)
			) . '</p>';
			$cuerpo .= sprintf(
				'<p><a href="%1$s">Entrar con otra cuenta</a></p>',
				esc_url( wp_logout_url( wp_login_url( $aqui ) ) )
			);
		} else {
			$cuerpo .= '<p>Se informará cuando lo esté, a través de los canales habituales y en la página de inicio de este sitio. '
				. sprintf( '(<a href="%1$s">Acceso para responsables</a>)', esc_url( wp_login_url( $aqui ) ) )
				. '</p>';
		}

		$chrome = EventChrome::chrome();
		$logo   = '' !== (string) $chrome['brand_logo']
			? sprintf(
				'<p class="logo"><img src="%1$s" alt="%2$s" width="300" /></p>',
				esc_url( (string) $chrome['brand_logo'] ),
				esc_attr( (string) $chrome['brand_alt'] )
			)
			: '';

		return '<!doctype html><html lang="es"><head><meta charset="utf-8" />'
			. '<meta name="viewport" content="width=device-width, initial-scale=1" />'
			. '<meta name="robots" content="noindex" />'
			. '<title>' . esc_html( 'Evento en borrador – ' . get_bloginfo( 'name' ) ) . '</title>'
			. '<style>'
			. 'body{background:#f0f0f1;color:#1d2327;font:16px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;margin:0;padding:2rem 1rem}'
			. 'main{background:#fff;max-width:40rem;margin:0 auto;padding:1.5rem 2rem;box-shadow:0 1px 3px rgba(0,0,0,.13)}'
			. '.logo img{max-width:100%;height:auto}a{color:#2271b1}'
			. '</style></head><body><main role="main">'
			. $logo
			. $cuerpo
			. '</main></body></html>';
	}











	private static function here( int $post_id ): string {
		return (string) get_permalink( $post_id );
	}
}
}








namespace Evt\PublicFront;

use Evt\Meta\EventMetaKeys;













if ( ! class_exists( 'Evt\PublicFront\ContactMap', false ) ) {
final class ContactMap {








	public const VERSION = '1.9.4';






	public const VENDOR = array(
		'evt-leaflet'     => array(
			'url' => 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js',
			'sri' => 'sha384-cxOPjt7s7Iz04uaHJceBmS+qpjv2JkIHNVcuOrM+YHwZOmJGBXI00mdUXEq65HTH',
		),
		'evt-leaflet-css' => array(
			'url' => 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css',
			'sri' => 'sha384-sHL9NAb7lN7rfvG5lfHpm643Xkcjzp4jFvuavGOndn6pjVqS6ny56CAt3nsEVT4H',
		),
	);




	public const MAX_POINTS = 20;






	public static function register(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ), 20 );
		add_filter( 'script_loader_tag', array( self::class, 'integrity' ), 10, 3 );
		add_filter( 'style_loader_tag', array( self::class, 'integrity' ), 10, 3 );
	}







	public static function points( int $page_id ): array {
		return self::clean( (string) get_post_meta( $page_id, EventMetaKeys::CONTACT_POINTS, true ) );
	}










	public static function clean( $valor ): array {
		$lista = is_array( $valor ) ? $valor : json_decode( (string) $valor, true );
		$out   = array();
		foreach ( is_array( $lista ) ? $lista : array() as $punto ) {
			if ( ! is_array( $punto ) || ! isset( $punto['lat'], $punto['lng'] ) || ! is_numeric( $punto['lat'] ) || ! is_numeric( $punto['lng'] ) ) {
				continue;
			}
			$lat = (float) $punto['lat'];
			$lng = (float) $punto['lng'];
			if ( $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180 || ( 0.0 === $lat && 0.0 === $lng ) ) {
				continue;
			}
			$url   = esc_url_raw( trim( (string) ( $punto['url'] ?? '' ) ), array( 'http', 'https' ) );
			$out[] = array(
				'lat'  => round( $lat, 6 ),
				'lng'  => round( $lng, 6 ),
				'text' => mb_substr( sanitize_text_field( (string) ( $punto['text'] ?? '' ) ), 0, 200 ),
				'url'  => is_string( $url ) ? $url : '',
			);
			if ( count( $out ) >= self::MAX_POINTS ) {
				break;
			}
		}
		return $out;
	}












	public static function parse_coordinates( string $texto ): ?array {
		$texto = trim( $texto );
		if ( preg_match( '/^(-?\d{1,3}(?:\.\d+)?)\s*[,;\s]\s*(-?\d{1,3}(?:\.\d+)?)$/', $texto, $m ) ) {
			return array( (float) $m[1], (float) $m[2] );
		}

		if ( preg_match( '/^(-?\d{1,3}(?:,\d+)?)\s*;\s*(-?\d{1,3}(?:,\d+)?)$/', $texto, $m ) ) {
			return array( (float) str_replace( ',', '.', $m[1] ), (float) str_replace( ',', '.', $m[2] ) );
		}
		return null;
	}










	public static function tiles(): array {





		$tiles = (array) apply_filters(
			'evt_map_tiles',
			array(
				'url'         => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
				'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
			)
		);


		$url = trim( (string) ( $tiles['url'] ?? '' ) );
		if ( ! preg_match( '#^https://[a-z0-9.-]+(?::\d+)?/[a-z0-9._~{}/@%=&?-]*$#i', $url ) ) {
			$url = '';
		}
		return array(
			'url'         => $url,
			'attribution' => wp_kses( (string) ( $tiles['attribution'] ?? '' ), array( 'a' => array( 'href' => true ) ) ),
		);
	}










	public static function html( int $page_id ): string {
		$puntos = self::points( $page_id );
		if ( array() === $puntos ) {
			return '';
		}

		$datos = array(
			'points' => $puntos,
			'tiles'  => self::tiles(),
		);

		$lista = '';
		foreach ( $puntos as $punto ) {
			$osm    = sprintf(
				'https://www.openstreetmap.org/?mlat=%1$s&mlon=%2$s#map=17/%1$s/%2$s',
				rawurlencode( (string) $punto['lat'] ),
				rawurlencode( (string) $punto['lng'] )
			);
			$nombre = '' !== $punto['text'] ? $punto['text'] : 'Punto en el mapa';
			$lista .= '<li><a href="' . esc_url( $osm ) . '">' . esc_html( $nombre ) . '</a>';
			if ( '' !== $punto['url'] ) {
				$lista .= ' · <a href="' . esc_url( $punto['url'] ) . '">Más información</a>';
			}
			$lista .= '</li>';
		}

		return '<div class="evt-ev__mapa-caja">'
			. '<div class="evt-ev__mapa" data-evt-mapa="' . esc_attr( (string) wp_json_encode( $datos ) ) . '" role="region" aria-label="Mapa de cómo llegar"></div>'
			. '<ul class="evt-ev__mapa-puntos">' . $lista . '</ul>'
			. '</div>';
	}






	public static function enqueue(): void {
		if ( ! EventView::takes_over() ) {
			return;
		}
		$pagina = (int) get_queried_object_id();
		if ( 'contacto' !== (string) get_post_meta( $pagina, EventMetaKeys::SECTION_TYPE, true ) || array() === self::points( $pagina ) ) {
			return;
		}


		wp_enqueue_style( 'evt-leaflet-css', self::VENDOR['evt-leaflet-css']['url'], array(), null );
		wp_enqueue_script( 'evt-leaflet', self::VENDOR['evt-leaflet']['url'], array(), null, true );
		wp_add_inline_script( 'evt-leaflet', Assets::contents( 'js/evt-mapa.js' ) );
	}












	public static function integrity( $tag, $handle, $src ): string {
		if ( ! isset( self::VENDOR[ $handle ] ) || 0 !== strpos( (string) $src, 'https://cdn.jsdelivr.net/' ) ) {
			return (string) $tag;
		}
		$atributos = ' integrity="' . esc_attr( self::VENDOR[ $handle ]['sri'] ) . '" crossorigin="anonymous"';
		return (string) preg_replace( '/^<(script|link)\b/', '<$1' . $atributos, (string) $tag, 1 );
	}
}
}








namespace Evt\PublicFront\View;

use Evt\Admin\Settings;
use Evt\PublicFront\SectionIcons;
use Evt\PublicFront\Shell;























if ( ! class_exists( 'Evt\PublicFront\View\EventChrome', false ) ) {
final class EventChrome {











	public const HOOK = 'evt_chrome';








	public const CONSENT_COOKIE = 'cookieconsent_status';










	public static function chrome(): array {
		$defecto = array(

			'owner'          => '',
			'owner_url'      => '',

			'org'            => (string) get_option( Settings::OPTION_ORG, '' ),
			'credit'         => '',
			'footer_links'   => Settings::footer_links(),

			'brand_logo'     => '',
			'brand_alt'      => '',
			'brand_url'      => '',
			'footer_bg'      => '',

			'consent_css'    => '',
			'consent_js'     => '',
			'consent_init'   => '',
			'consent_cookie' => self::CONSENT_COOKIE,

			'matomo_api'     => '',
			'matomo_js'      => '',
			'matomo_site'    => 0,
		);






		$puesto = apply_filters( self::HOOK, $defecto );

		return is_array( $puesto ) ? array_merge( $defecto, $puesto ) : $defecto;
	}




	public const MIN_CONTRAST = 4.5;












	public const SEPARATORS = array(
		'slant'     => 'M0,60 L1200,0 L1200,60 Z',
		'ramp'      => 'M0,60 L1200,24 L1200,60 Z',
		'curve'     => 'M0,60 Q600,-10 1200,60 Z',
		'wave'      => 'M0,38 C300,68 900,-6 1200,38 L1200,60 L0,60 Z',
		'triangle'  => 'M0,60 L600,0 L1200,60 Z',
		'waves'     => 'M0,40 C150,62 250,18 400,40 C550,62 650,18 800,40 C950,62 1050,18 1200,40 L1200,60 L0,60 Z',
		'clouds'    => 'M0,60 L0,44 Q60,18 120,42 Q190,8 260,40 Q330,16 400,44 Q470,10 540,40 Q610,18 680,42 Q750,6 820,40 Q890,20 960,44 Q1030,12 1100,40 Q1150,24 1200,44 L1200,60 Z',
		'mountains' => 'M0,60 L0,42 L150,16 L300,42 L480,4 L650,40 L820,18 L1000,46 L1200,20 L1200,60 Z',
		'graph'     => 'M0,60 L0,50 L200,34 L400,46 L600,20 L800,30 L1000,8 L1200,24 L1200,60 Z',
		'arrow'     => 'M0,30 L560,30 L600,0 L640,30 L1200,30 L1200,60 L0,60 Z',
	);







	public static function header( array $m ): string {
		return '<header class="evt-ev__cabecera">'
			. self::nav( (array) $m['nav'] )
			. self::cover( $m )
			. '</header>';
	}















	public static function nav( array $items ): string {
		$chrome = self::chrome();
		$logo   = (string) $chrome['brand_logo'];
		$menu   = count( $items ) >= 2;

		ob_start();
		?>
		<div class="evt-ev__barra">
			<div class="evt-ev__ancho">
				<?php if ( '' !== $logo ) : ?>
					<?php $url = (string) $chrome['brand_url']; ?>
					<?php if ( '' !== $url ) : ?>
						<a class="evt-ev__marca" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
					<?php else : ?>
						<span class="evt-ev__marca">
					<?php endif; ?>
					<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( (string) $chrome['brand_alt'] ); ?>" />
					<?php echo '' !== $url ? '</a>' : '</span>'; ?>
				<?php endif; ?>
				<?php if ( $menu ) : ?>
					<?php
					ob_start();
					?>
					<ul class="nav">
						<?php foreach ( $items as $item ) : ?>
							<li class="nav-item">
								<a class="nav-link" href="<?php echo esc_url( (string) $item['url'] ); ?>"
									<?php echo ! empty( $item['current'] ) ? ' aria-current="page"' : ''; ?>><?php echo wp_kses( SectionIcons::svg( (string) ( $item['icon'] ?? '' ), 16, 'evt-ev__nav-icono' ), SectionIcons::KSES ); ?><?php echo esc_html( (string) $item['label'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php
					$lista = (string) ob_get_clean();
					?>
					<nav class="evt-ev__nav" aria-label="Secciones del evento"><?php echo $lista;?></nav>
				<?php endif; ?>
				<?php echo self::account();?>
				<?php if ( $menu ) : ?>
					<?php ?>
					<details class="evt-ev__menu">
						<summary><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg><span class="screen-reader-text">Secciones del evento</span></summary>
						<nav aria-label="Secciones del evento"><?php echo $lista;?></nav>
					</details>
				<?php endif; ?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}









	public static function account(): string {
		$aqui = is_singular() ? (string) get_permalink( get_queried_object_id() ) : home_url( '/' );
		if ( ! is_user_logged_in() ) {
			return '<a class="evt-ev__acceder" href="' . esc_url( wp_login_url( $aqui ) ) . '">Acceder</a>';
		}
		return Shell::account( $aqui );
	}













	public static function cover( array $m ): string {
		$look   = (array) $m['appearance'];
		$signup = (array) $m['signup'];
		$banner = ! empty( $m['is_root'] ) ? (string) $look['header_banner'] : '';

		if ( '' !== $banner ) {
			ob_start();
			?>
			<div class="evt-ev__portada evt-ev__portada--banner">
				<img class="evt-ev__banner" src="<?php echo esc_url( $banner ); ?>"
					alt="<?php echo esc_attr( (string) $look['header_banner_alt'] ); ?>" />
				<?php if ( '' !== (string) $m['manage_url'] ) : ?>
					<?php ?>
					<p class="evt-ev__ancho evt-ev__acciones">
						<a class="evt-ev__gestion" href="<?php echo esc_url( (string) $m['manage_url'] ); ?>">Gestionar este evento</a>
					</p>
				<?php endif; ?>
				<div class="screen-reader-text">
					<h1><?php echo esc_html( (string) $m['title'] ); ?></h1>
					<?php
					if ( '' !== (string) $m['tagline'] ) :
						?>
						<p><?php echo esc_html( (string) $m['tagline'] ); ?></p><?php endif; ?>
					<?php
					if ( '' !== (string) $m['dates'] ) :
						?>
						<p><?php echo esc_html( (string) $m['dates'] ); ?></p><?php endif; ?>
					<?php
					if ( '' !== (string) $m['venue'] ) :
						?>
						<p><?php echo esc_html( (string) $m['venue'] ); ?></p><?php endif; ?>
				</div>
			</div>
			<?php
			return (string) ob_get_clean();
		}

		$raiz    = ! empty( $m['is_root'] );
		$dibujo  = (string) ( $m['illustration'] ?? '' );
		$entrada = (string) ( $m['intro'] ?? '' );
		$clases  = 'evt-ev__portada' . ( '' !== $dibujo ? ' evt-ev__portada--dibujo' : '' );

		ob_start();
		?>
		<div class="<?php echo esc_attr( $clases ); ?>">
			<div class="evt-ev__ancho evt-ev__portada-rejilla">
				<div class="evt-ev__portada-texto">
					<?php if ( $raiz && '' !== (string) $look['logo'] ) : ?>
						<img class="evt-ev__logo" src="<?php echo esc_url( (string) $look['logo'] ); ?>"
							alt="<?php echo esc_attr( (string) $look['logo_alt'] ); ?>" />
					<?php endif; ?>

					<h1 class="evt-ev__titulo"><?php echo esc_html( (string) $m['title'] ); ?></h1>

					<?php if ( $raiz && '' !== (string) $m['tagline'] ) : ?>
						<p class="evt-ev__lema"><?php echo esc_html( (string) $m['tagline'] ); ?></p>
					<?php endif; ?>

					<div class="evt-ev__linea" aria-hidden="true"></div>

					<?php if ( $raiz && ( '' !== (string) $m['dates'] || '' !== (string) $m['venue'] ) ) : ?>
						<p class="evt-ev__datos">
							<?php if ( '' !== (string) $m['dates'] ) : ?>
								<strong><?php echo esc_html( (string) $m['dates'] ); ?></strong>
							<?php endif; ?>
							<?php if ( '' !== (string) $m['venue'] ) : ?>
								<em><?php echo esc_html( (string) $m['venue'] ); ?></em>
							<?php endif; ?>
						</p>
					<?php endif; ?>

					<?php if ( ! $raiz && '' !== $entrada ) : ?>
						<p class="evt-ev__entrada"><?php echo esc_html( $entrada ); ?></p>
					<?php endif; ?>

					<?php if ( $raiz || '' !== (string) $m['manage_url'] ) : ?>
						<p class="evt-ev__acciones">
							<?php if ( $raiz && '' !== (string) $m['state_label'] ) : ?>
								<span class="evt-ev__estado"><?php echo esc_html( (string) $m['state_label'] ); ?></span>
							<?php endif; ?>
							<?php if ( $raiz && '' !== (string) $m['hashtag'] ) : ?>
								<span class="evt-ev__hashtag">#<?php echo esc_html( (string) $m['hashtag'] ); ?></span>
							<?php endif; ?>
							<?php if ( $raiz && '' !== (string) $signup['url'] ) : ?>
								<a class="evt-ev__boton" href="<?php echo esc_url( (string) $signup['url'] ); ?>"><?php echo esc_html( (string) $signup['label'] ); ?></a>
							<?php endif; ?>
							<?php if ( '' !== (string) $m['manage_url'] ) : ?>
								<a class="evt-ev__gestion" href="<?php echo esc_url( (string) $m['manage_url'] ); ?>">Gestionar este evento</a>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</div>
				<?php if ( '' !== $dibujo ) : ?>
					<img class="evt-ev__dibujo" src="<?php echo esc_url( $dibujo ); ?>" alt="" />
				<?php endif; ?>
			</div>
			<?php echo self::separator( (string) $look['separator'] );?>
		</div>
		<?php
		return (string) ob_get_clean();
	}











	public static function separator( string $shape ): string {
		$trazo = self::SEPARATORS[ $shape ] ?? '';
		if ( '' === $trazo ) {
			return '';
		}
		return '<svg class="evt-ev__separador" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
			. '<path d="' . esc_attr( $trazo ) . '" fill="var(--evt-papel)"/></svg>';
	}









	public static function footer(): string {
		$chrome  = self::chrome();
		$enlaces = (array) $chrome['footer_links'];

		ob_start();
		?>
		<footer class="evt-ev__pie">
			<div class="evt-ev__ancho">
				<span class="evt-ev__pie-quien">
					<?php if ( '' !== (string) $chrome['owner'] ) : ?>
						<?php if ( '' !== (string) $chrome['owner_url'] ) : ?>
							<a href="<?php echo esc_url( (string) $chrome['owner_url'] ); ?>" target="_blank" rel="noopener">&copy; <?php echo esc_html( (string) $chrome['owner'] ); ?></a>
						<?php else : ?>
							<span>&copy; <?php echo esc_html( (string) $chrome['owner'] ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
				</span>
				<span class="evt-ev__pie-enlaces">
					<?php foreach ( $enlaces as $enlace ) : ?>
						<a href="<?php echo esc_url( (string) $enlace['url'] ); ?>"
							title="<?php echo esc_attr( (string) ( $enlace['title'] ?? '' ) ); ?>"
							target="_blank" rel="noopener"><?php echo esc_html( (string) $enlace['label'] ); ?></a>
					<?php endforeach; ?>
				</span>
			</div>
		</footer>
		<?php
		return (string) ob_get_clean();
	}



















	public static function consent(): string {
		$chrome = self::chrome();
		$html   = '';


		if ( '' !== (string) $chrome['consent_css'] ) {
			$html .= '<link rel="stylesheet" href="' . esc_url( (string) $chrome['consent_css'] ) . '" />' . "\n";
		}
		if ( '' !== (string) $chrome['consent_js'] ) {
			$html .= '<script src="' . esc_url( (string) $chrome['consent_js'] ) . '" defer></script>' . "\n";
		}
		if ( '' !== (string) $chrome['consent_init'] ) {
			$html .= '<script src="' . esc_url( (string) $chrome['consent_init'] ) . '" defer></script>' . "\n";
		}


		return $html;
	}



















	public static function analytics(): string {
		$chrome = self::chrome();
		$site   = (int) $chrome['matomo_site'];
		$api    = (string) $chrome['matomo_api'];
		$js_url = (string) $chrome['matomo_js'];











		$encendida = (bool) apply_filters( 'evt_analytics_enabled', 'production' === wp_get_environment_type() );


		if ( ! $encendida || $site <= 0 || '' === $api || '' === $js_url ) {
			return '';
		}

		$cookie = (string) $chrome['consent_cookie'];
		$js     = 'var _paq=window._paq=window._paq||[];'
			. '_paq.push(["requireCookieConsent"]);'
			. ( '' !== $cookie
				? 'if(/(^|;\s*)' . $cookie . '=(allow|dismiss)(;|$)/.test(document.cookie)){_paq.push(["setCookieConsentGiven"]);}'
				: '' )
			. '_paq.push(["setTrackerUrl",' . wp_json_encode( $api, JSON_UNESCAPED_SLASHES ) . ']);'
			. '_paq.push(["setSiteId",' . $site . ']);'
			. '_paq.push(["trackPageView"]);'
			. '_paq.push(["enableLinkTracking"]);';


		$html = '<script id="evt-matomo">' . $js . '</script>' . "\n"
			. '<script src="' . esc_url( $js_url ) . '" async defer></script>' . "\n";

		return $html;
	}












	public static function contrast_ratio( string $uno, string $dos ): float {
		$a = self::luminance( $uno );
		$b = self::luminance( $dos );
		if ( $a < 0 || $b < 0 ) {
			return 1.0;
		}
		$claro  = max( $a, $b );
		$oscuro = min( $a, $b );
		return ( $claro + 0.05 ) / ( $oscuro + 0.05 );
	}















	public static function readable_ink( string $fondo, string $texto ): string {
		if ( '' !== $texto && self::contrast_ratio( $fondo, $texto ) >= self::MIN_CONTRAST ) {
			return $texto;
		}
		return self::contrast_ratio( $fondo, '#ffffff' ) >= self::contrast_ratio( $fondo, '#000000' )
			? '#ffffff'
			: '#000000';
	}







	private static function luminance( string $hex ): float {
		$hex = ltrim( trim( $hex ), '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( ! preg_match( '/^[0-9a-fA-F]{6}$/', $hex ) ) {
			return -1.0;
		}

		$canales = array();
		foreach ( array( 0, 2, 4 ) as $desde ) {
			$c         = hexdec( substr( $hex, $desde, 2 ) ) / 255;
			$canales[] = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		}

		return 0.2126 * $canales[0] + 0.7152 * $canales[1] + 0.0722 * $canales[2];
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;









if ( ! class_exists( 'Evt\PublicFront\Home', false ) ) {
final class Home {

	public const SHORTCODE = 'evt_home';






	public static function register(): void {
		add_shortcode( self::SHORTCODE, array( self::class, 'render' ) );
		add_action( 'template_redirect', array( self::class, 'send_to_landing' ) );
	}






	public static function send_to_landing(): void {
		if ( is_admin() || ! is_singular() || ! is_user_logged_in() ) {
			return;
		}
		$post = get_post();
		if ( ! $post instanceof \WP_Post || ! has_shortcode( (string) $post->post_content, self::SHORTCODE ) ) {
			return;
		}

		$destino = self::landing();

		if ( '' === $destino || untrailingslashit( $destino ) === untrailingslashit( (string) get_permalink( $post ) ) ) {
			return;
		}

		Shell::leave( $destino );
	}






	public static function landing(): string {
		foreach ( Shell::sections() as $clave => $seccion ) {


			if ( 'settings' === $clave ) {
				continue;
			}
			return (string) $seccion['url'];
		}
		return '';
	}






	public static function model(): array {
		if ( ! is_user_logged_in() ) {
			return array(
				'logged_in' => false,
				'name'      => '',
				'sections'  => array(),
				'reason'    => 'Debe iniciar sesión con su usuario para gestionar eventos.',
			);
		}

		$user_id   = get_current_user_id();
		$secciones = Shell::sections( $user_id );
		$motivo    = '';

		if ( array() === $secciones ) {
			$motivo = ! user_can( $user_id, 'edit_evt_events' ) && ! EventAccess::is_manager( $user_id )
				? 'Su usuario todavía no organiza eventos. Pídalo a quien administre el aplicativo.'
				: EventAccess::scope_assignment_message( $user_id );
		}

		return array(
			'logged_in' => true,
			'name'      => (string) wp_get_current_user()->display_name,
			'sections'  => $secciones,
			'reason'    => $motivo,
		);
	}







	public static function html( array $model ): string {
		if ( ! $model['logged_in'] ) {
			return Shell::render( 'Gestión de eventos', '', Shell::notice( 'aviso', $model['reason'] ) );
		}

		if ( '' !== $model['reason'] ) {
			return Shell::render(
				sprintf( 'Hola, %s', $model['name'] ),
				'',
				Shell::notice( 'aviso', $model['reason'] )
			);
		}

		ob_start();
		?>
		<div class="evt-inicio-accesos">
			<?php foreach ( $model['sections'] as $acceso ) : ?>
				<a class="evt-inicio-acceso" href="<?php echo esc_url( $acceso['url'] ); ?>">
					<span class="evt-inicio-titulo"><?php echo esc_html( $acceso['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
		return Shell::render(
			sprintf( 'Hola, %s', $model['name'] ),
			'Esto es lo que puede hacer aquí.',
			(string) ob_get_clean()
		);
	}







	public static function render( $atts = array() ): string {
		unset( $atts );
		Assets::enqueue();
		return self::html( self::model() );
	}
}
}








namespace Evt\PublicFront\View;

use Evt\PublicFront\Timeline;




if ( ! class_exists( 'Evt\PublicFront\View\TimelineView', false ) ) {
final class TimelineView {












	public static function document( string $title, array $m ): string {
		ob_start();
		?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
		<?php
		if ( ! current_theme_supports( 'title-tag' ) ) {
			echo '<title>' . esc_html( wp_get_document_title() ) . "</title>\n";
		}
		wp_head();
		echo EventChrome::consent();
		?>
</head>
<body <?php body_class( array( 'evt-ev', 'evt-ev--linea' ) ); ?>>
		<?php
		wp_body_open();
		echo '<a class="evt-ev__saltar visually-hidden-focusable" href="#contenido">Saltar al contenido</a>';
		echo '<header class="evt-ev__cabecera">' . EventChrome::nav( array() ) . '</header>';
		?>
	<main id="contenido" class="evt-ev__main" tabindex="-1">
		<div class="evt-ev__ancho">
			<?php if ( '' !== $title ) : ?>
				<h1 class="evt-linea__h1"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>
			<?php echo self::filter( $m );?>
		</div>
		<?php echo self::html( $m );?>
	</main>
		<?php
		echo EventChrome::footer();
		wp_footer();
		echo EventChrome::analytics();
		?>
</body>
</html>
		<?php
		return (string) ob_get_clean();
	}








	public static function filter( array $m ): string {
		$filtros = (array) ( $m['filters'] ?? array() );
		$buscar  = (string) ( $filtros['search'] ?? '' );
		$ambito  = (int) ( $filtros['area'] ?? 0 );
		$aqui    = is_singular() ? (string) get_permalink( get_queried_object_id() ) : home_url( '/' );

		ob_start();
		?>
		<form class="evt-linea__filtro" method="get" action="<?php echo esc_url( $aqui ); ?>" role="search">
			<?php


			$ocultos = array();
			parse_str( (string) wp_parse_url( $aqui, PHP_URL_QUERY ), $ocultos );
			unset( $ocultos[ Timeline::ARG_SEARCH ], $ocultos[ Timeline::ARG_AREA ] );
			foreach ( $ocultos as $clave => $valor ) :
				?>
				<input type="hidden" name="<?php echo esc_attr( (string) $clave ); ?>" value="<?php echo esc_attr( (string) $valor ); ?>" />
			<?php endforeach; ?>
			<label class="evt-linea__campo">
				<span>Buscar</span>
				<input type="search" name="<?php echo esc_attr( Timeline::ARG_SEARCH ); ?>" value="<?php echo esc_attr( $buscar ); ?>" placeholder="Título, sede…" />
			</label>
			<?php if ( array() !== (array) ( $m['areas'] ?? array() ) ) : ?>
				<label class="evt-linea__campo">
					<span>Ámbito</span>
					<select name="<?php echo esc_attr( Timeline::ARG_AREA ); ?>">
						<option value="">Todos</option>
						<?php foreach ( (array) $m['areas'] as $area ) : ?>
							<option value="<?php echo esc_attr( (string) $area['id'] ); ?>"<?php selected( $ambito, (int) $area['id'] ); ?>><?php echo esc_html( str_repeat( '— ', (int) $area['depth'] ) . $area['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endif; ?>
			<button class="evt-linea__boton evt-linea__boton--filtrar" type="submit">Filtrar</button>
			<?php if ( ! empty( $m['filtered'] ) ) : ?>
				<p class="evt-linea__resultado" role="status">
					<?php echo esc_html( 1 === (int) $m['count'] ? '1 evento' : (int) $m['count'] . ' eventos' ); ?>
					· <a href="<?php echo esc_url( $aqui ); ?>">Quitar filtros</a>
				</p>
			<?php endif; ?>
		</form>
		<?php
		return (string) ob_get_clean();
	}







	public static function html( array $m ): string {
		if ( array() === $m['months'] ) {
			return '<div class="evt-linea"><p class="evt-linea__vacio">No hay eventos que mostrar.</p></div>';
		}
		ob_start();
		?>
		<div class="evt-linea" data-actual="<?php echo esc_attr( (string) (int) $m['current'] ); ?>">
			<div class="evt-linea__barra">
				<p class="evt-linea__ayuda">Arrastre la línea hacia la derecha para ver los eventos que ya pasaron.</p>
				<div class="evt-linea__botones">
					<button class="evt-linea__boton" type="button" data-evt-linea="atras" aria-label="Mes anterior">&lsaquo;</button>
					<button class="evt-linea__boton evt-linea__boton--hoy" type="button" data-evt-linea="hoy">Hoy</button>
					<button class="evt-linea__boton" type="button" data-evt-linea="adelante" aria-label="Mes siguiente">&rsaquo;</button>
				</div>
			</div>
			<div class="evt-linea__marco">
			<button class="evt-linea__flecha evt-linea__flecha--atras" type="button" data-evt-linea="atras" aria-label="Mes anterior">
				<svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false"><path d="M16 4 L6 12 L16 20 Z" fill="currentColor"/></svg>
			</button>
			<button class="evt-linea__flecha evt-linea__flecha--adelante" type="button" data-evt-linea="adelante" aria-label="Mes siguiente">
				<svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false"><path d="M8 4 L18 12 L8 20 Z" fill="currentColor"/></svg>
			</button>
			<div class="evt-linea__pista" tabindex="0" role="region" aria-label="Línea del tiempo de eventos">
				<ol class="evt-linea__meses">
					<?php foreach ( (array) $m['months'] as $mes ) : ?>
						<?php echo self::month( (array) $mes );?>
					<?php endforeach; ?>
				</ol>
			</div>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}







	private static function month( array $mes ): string {
		$eventos = (array) $mes['events'];
		$clases  = array( 'evt-linea__mes' );
		if ( true === $mes['current'] ) {
			$clases[] = 'evt-linea__mes--actual';
		}
		if ( true === $mes['past'] ) {
			$clases[] = 'evt-linea__mes--pasado';
		}
		if ( array() !== $eventos ) {
			$clases[] = 'evt-linea__mes--con-eventos';
		}

		ob_start();
		?>
		<li class="<?php echo esc_attr( implode( ' ', $clases ) ); ?>" data-mes="<?php echo esc_attr( (string) $mes['key'] ); ?>">
			<h2 class="evt-linea__rotulo">
				<span class="evt-linea__nombre"><?php echo esc_html( (string) $mes['name'] ); ?></span>
				<span class="evt-linea__anio"><?php echo esc_html( (string) $mes['year'] ); ?></span>
				<?php if ( true === $mes['current'] ) : ?>
					<span class="evt-linea__chapa evt-linea__chapa--actual">Este mes</span>
				<?php endif; ?>
				<?php if ( '' !== (string) $mes['course'] ) : ?>
					<span class="evt-linea__chapa">Curso <?php echo esc_html( (string) $mes['course'] ); ?></span>
				<?php endif; ?>
			</h2>
			<span class="evt-linea__marca" aria-hidden="true"><span class="evt-linea__punto"></span><span class="evt-linea__trazo"></span></span>
			<ul class="evt-linea__eventos">
				<?php foreach ( $eventos as $ev ) : ?>
					<?php echo self::event( (array) $ev );?>
				<?php endforeach; ?>
			</ul>
		</li>
		<?php
		return (string) ob_get_clean();
	}







	private static function event( array $ev ): string {
		$clases = 'evt-linea__evento' . ( true === $ev['done'] ? ' evt-linea__evento--pasado' : '' );

		ob_start();
		?>
		<li class="<?php echo esc_attr( $clases ); ?>">
			<a class="evt-linea__cartel" href="<?php echo esc_url( (string) $ev['url'] ); ?>" tabindex="-1" aria-hidden="true" style="--evt-linea-color: <?php echo esc_attr( (string) $ev['color'] ); ?>; --evt-linea-tinta: <?php echo esc_attr( (string) ( $ev['ink'] ?? '#fff' ) ); ?>" draggable="false">
				<?php if ( '' !== (string) $ev['poster'] ) : ?>
					<img src="<?php echo esc_url( (string) $ev['poster'] ); ?>" alt="" loading="lazy" draggable="false">
				<?php else : ?>
					<span class="evt-linea__sin-cartel"><?php echo esc_html( (string) $ev['title'] ); ?></span>
				<?php endif; ?>
			</a>
			<div class="evt-linea__datos">
				<span class="evt-linea__fechas"><?php echo esc_html( (string) $ev['dates'] ); ?></span>
				<h3 class="evt-linea__titulo"><a href="<?php echo esc_url( (string) $ev['url'] ); ?>" draggable="false"><?php echo esc_html( (string) $ev['title'] ); ?></a></h3>
				<?php if ( '' !== (string) $ev['venue'] ) : ?>
					<span class="evt-linea__sede"><?php echo esc_html( (string) $ev['venue'] ); ?></span>
				<?php endif; ?>
				<span class="evt-linea__estados">
					<span class="evt-linea__estado evt-linea__estado--<?php echo esc_attr( (string) $ev['state'] ); ?>"><?php echo esc_html( (string) $ev['state_label'] ); ?></span>
					<?php if ( '' !== (string) $ev['signup_url'] ) : ?>
						<a class="evt-linea__inscribirse" href="<?php echo esc_url( (string) $ev['signup_url'] ); ?>" draggable="false">Inscribirse</a>
					<?php endif; ?>
				</span>
			</div>
		</li>
		<?php
		return (string) ob_get_clean();
	}
}
}








namespace Evt\PublicFront;

use Evt\Access\EventAccess;
use Evt\Domain\DateRange;
use Evt\Domain\EventState;
use Evt\Meta\EventMetaKeys;
use Evt\PostType\EventPostType;
use Evt\Taxonomy\EventTaxonomies;
use Evt\PublicFront\View\EventChrome;
use Evt\PublicFront\View\TimelineView;








if ( ! class_exists( 'Evt\PublicFront\Timeline', false ) ) {
final class Timeline {

	public const SHORTCODE = 'evt_timeline';




	public const SLUG = 'eventos';





	public const ARG_SEARCH = 'buscar';
	public const ARG_AREA   = 'ambito';






	public static function register(): void {
		add_shortcode( self::SHORTCODE, array( self::class, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'template_redirect', array( self::class, 'render_page' ), EventView::PRIORITY );
		add_action( 'wp_head', array( self::class, 'print_head' ), EventView::HEAD_PRIORITY );
	}






	public static function takes_over(): bool {
		if ( is_admin() || ! is_page() ) {
			return false;
		}
		$post = get_post( get_queried_object_id() );
		if ( ! $post instanceof \WP_Post || ! has_shortcode( (string) $post->post_content, self::SHORTCODE ) ) {
			return false;
		}

		return (bool) apply_filters( 'evt_standalone_page', true );
	}






	public static function render_page(): void {
		if ( ! self::takes_over() ) {
			return;
		}
		$post = get_post( get_queried_object_id() );

		status_header( 200 );
		Shell::send_header( 'Content-Type: text/html; charset=' . get_bloginfo( 'charset' ) );

		self::enqueue_assets();
		echo TimelineView::document( (string) $post->post_title, self::model( '', self::filters() ) );
		Shell::leave();
	}









	public static function print_head(): void {
		if ( ! self::takes_over() ) {
			return;
		}
		$hoja = EventView::stylesheet();
		if ( '' !== $hoja ) {
			echo '<style id="evt-evento-css">' . $hoja . "</style>\n";
		}

		$vacia = array_fill_keys( array( 'bg', 'fg', 'accent', 'header_bg_image', 'title_font', 'body_font', 'shape' ), '' );
		echo EventLayout::tokens( array( 'appearance' => $vacia ) );
	}






	public static function filters(): array {

		$buscar = isset( $_GET[ self::ARG_SEARCH ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::ARG_SEARCH ] ) ) : '';
		$ambito = isset( $_GET[ self::ARG_AREA ] ) ? absint( $_GET[ self::ARG_AREA ] ) : 0;

		return array(
			'search' => trim( $buscar ),
			'area'   => $ambito,
		);
	}









	public static function enqueue(): void {
		if ( is_admin() || ! is_singular() ) {
			return;
		}
		$post = get_post();
		if ( ! $post instanceof \WP_Post || ! has_shortcode( (string) $post->post_content, self::SHORTCODE ) ) {
			return;
		}
		self::enqueue_assets();
	}






	public static function enqueue_assets(): void {

		if ( ! wp_style_is( 'evt-linea', 'registered' ) ) {
			wp_register_style( 'evt-linea', false, array(), null );
			wp_add_inline_style( 'evt-linea', Assets::contents( 'css/evt-linea.css' ) );
			wp_register_script( 'evt-linea', false, array(), null, true );
			wp_add_inline_script( 'evt-linea', Assets::contents( 'js/evt-linea.js' ) );
		}

		wp_enqueue_style( 'evt-linea' );
		wp_enqueue_script( 'evt-linea' );
	}







	public static function render( $atts = array() ): string {
		unset( $atts );
		self::enqueue_assets();
		return TimelineView::html( self::model() );
	}










	public static function model( string $today = '', array $filters = array() ): array {
		$today   = '' !== $today ? $today : current_time( 'Y-m-d' );
		$filters = array(
			'search' => (string) ( $filters['search'] ?? '' ),
			'area'   => (int) ( $filters['area'] ?? 0 ),
		);
		$eventos = self::events( $today, $filters );

		$actual = substr( $today, 0, 7 );
		ksort( $eventos );
		$meses  = array();
		$indice = null;
		foreach ( $eventos as $mes => $filas ) {
			if ( null === $indice && $mes >= $actual ) {
				$indice = count( $meses );
			}
			$meses[] = array(
				'key'     => $mes,
				'name'    => self::month_name( (int) substr( $mes, 5, 2 ) ),
				'year'    => substr( $mes, 0, 4 ),
				'current' => $mes === $actual,
				'past'    => $mes < $actual,


				'course'  => '09' === substr( $mes, 5, 2 ) ? substr( $mes, 0, 4 ) . '-' . ( (int) substr( $mes, 0, 4 ) + 1 ) : '',
				'events'  => $filas,
			);
		}

		return array(
			'months'   => $meses,
			'current'  => $indice ?? max( 0, count( $meses ) - 1 ),
			'filters'  => $filters,
			'filtered' => '' !== $filters['search'] || $filters['area'] > 0,
			'count'    => array_sum( array_map( 'count', $eventos ) ),
			'areas'    => EventTaxonomies::area_tree(),
		);
	}












	private static function matching( string $search ): array {
		$base  = array(
			'post_type'        => EventPostType::POST_TYPE,
			'post_parent'      => 0,
			'post_status'      => 'publish',
			'numberposts'      => -1,
			'fields'           => 'ids',
			'suppress_filters' => false,
		);
		$texto = get_posts( $base + array( 's' => $search ) );
		$sede  = get_posts(
			$base + array(
				'meta_query' => array(
					array(
						'key'     => EventMetaKeys::VENUE,
						'value'   => $search,
						'compare' => 'LIKE',
					),
				),
			)
		);
		$ids   = array_values( array_unique( array_map( 'intval', array_merge( (array) $texto, (array) $sede ) ) ) );
		return array() !== $ids ? $ids : array( 0 );
	}














	private static function events( string $today, array $filters ): array {
		$extra = array();
		if ( '' !== $filters['search'] ) {
			$extra['post__in'] = self::matching( $filters['search'] );
		}
		if ( $filters['area'] > 0 ) {
			$extra['tax_query'] = array(
				array(
					'taxonomy'         => EventTaxonomies::AREA,
					'terms'            => $filters['area'],
					'include_children' => true,
				),
			);
		}
		$posts = get_posts(
			$extra + array(
				'post_type'              => EventPostType::POST_TYPE,
				'post_parent'            => 0,
				'post_status'            => 'publish',
				'numberposts'            => -1,
				'meta_key'               => EventMetaKeys::START_DATE,
				'orderby'                => 'meta_value',
				'order'                  => 'ASC',
				'update_post_term_cache' => false,
				'suppress_filters'       => false,
			)
		);
		if ( ! is_array( $posts ) ) {
			return array();
		}

		$carteles = array();
		foreach ( $posts as $post ) {
			$carteles[] = self::poster_id( (int) $post->ID );
		}
		$carteles = array_filter( $carteles );
		if ( $carteles ) {
			_prime_post_caches( $carteles, false, true );
		}

		$por_mes = array();
		foreach ( $posts as $post ) {
			$id     = (int) $post->ID;
			$inicio = (string) get_post_meta( $id, EventMetaKeys::START_DATE, true );
			if ( 1 !== preg_match( '/^\d{4}-\d{2}-\d{2}$/', $inicio ) ) {
				continue;
			}
			$fin = (string) get_post_meta( $id, EventMetaKeys::END_DATE, true );

			$por_mes[ substr( $inicio, 0, 7 ) ][] = self::row( $post, $inicio, $fin, $today );
		}
		return $por_mes;
	}










	private static function row( \WP_Post $post, string $inicio, string $fin, string $today ): array {
		$id       = (int) $post->ID;
		$estado   = EventState::of( $inicio, $fin, $today );
		$historia = EventAccess::is_archived( $id );
		$cartel   = self::poster_id( $id );
		$abierta  = ! $historia && SignupForm::is_open( $id );
		$pagina   = $abierta ? SignupForm::page( $id ) : 0;
		$colores  = self::colours( $id );

		return array(
			'id'          => $id,
			'title'       => '' !== trim( (string) $post->post_title ) ? (string) $post->post_title : 'Evento sin título',
			'url'         => (string) get_permalink( $id ),
			'dates'       => DateRange::text( (string) get_post_meta( $id, EventMetaKeys::DAYS, true ), $inicio, $fin ),
			'venue'       => (string) get_post_meta( $id, EventMetaKeys::VENUE, true ),
			'state'       => $historia ? 'archived' : $estado,
			'state_label' => $historia ? 'Histórico' : EventState::label( $estado ),
			'done'        => $historia || EventMetaKeys::STATE_FINISHED === $estado,
			'poster'      => $cartel > 0 ? (string) wp_get_attachment_image_url( $cartel, 'medium' ) : '',
			'poster_alt'  => $cartel > 0 ? (string) get_post_meta( $cartel, '_wp_attachment_image_alt', true ) : '',
			'color'       => $colores[0],
			'ink'         => $colores[1],
			'signup_url'  => $pagina > 0 ? (string) get_permalink( $pagina ) : '',
		);
	}











	public static function poster_id( int $event_id ): int {
		$cartel = (int) get_post_meta( $event_id, EventMetaKeys::POSTER_ID, true );
		if ( $cartel > 0 && wp_attachment_is_image( $cartel ) ) {
			return $cartel;
		}
		$destacada = (int) get_post_thumbnail_id( $event_id );
		return $destacada > 0 ? $destacada : $cartel;
	}







	public static function colours( int $event_id ): array {
		$fondo = sanitize_hex_color( (string) get_post_meta( $event_id, EventMetaKeys::HEADER_BG, true ) );
		$fondo = is_string( $fondo ) && '' !== $fondo ? $fondo : '#12395b';
		$tinta = sanitize_hex_color( (string) get_post_meta( $event_id, EventMetaKeys::HEADER_TEXT, true ) );
		return array( $fondo, EventChrome::readable_ink( $fondo, is_string( $tinta ) ? $tinta : '' ) );
	}







	private static function month_name( int $mes ): string {
		$nombres = array( 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre' );
		return $nombres[ $mes - 1 ] ?? '';
	}
}
}








namespace Evt\Admin;

use Evt\Access\EventAccess;
use Evt\Domain\EventState;
use Evt\Meta\EventMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\SpeakerPostType;
use Evt\PublicFront\Shell;
use Evt\Taxonomy\EventTaxonomies;








if ( ! class_exists( 'Evt\Admin\EventAdmin', false ) ) {
final class EventAdmin {






	public static function register(): void {
		add_action( 'pre_get_posts', array( self::class, 'scope_admin_query' ) );
		add_filter( 'manage_' . EventPostType::POST_TYPE . '_posts_columns', array( self::class, 'columns' ) );
		add_action( 'manage_' . EventPostType::POST_TYPE . '_posts_custom_column', array( self::class, 'column_content' ), 10, 2 );
		add_action( 'admin_menu', array( self::class, 'add_new_submenus' ), 20 );
		add_action( 'admin_menu', array( self::class, 'hide_desk_menu' ), 999 );
		add_action( 'admin_bar_menu', array( self::class, 'hide_desk_new_items' ), 999 );
		add_action( 'current_screen', array( self::class, 'send_to_the_app' ) );
	}















	public static function uses_the_desk( int $user_id = 0 ): bool {
		return EventAccess::is_manager( $user_id );
	}






	public static function hide_desk_menu(): void {
		if ( ! self::uses_the_desk() ) {
			remove_menu_page( 'edit.php?post_type=' . EventPostType::POST_TYPE );
		}
	}







	public static function hide_desk_new_items( $barra ): void {
		if ( ! ( $barra instanceof \WP_Admin_Bar ) || self::uses_the_desk() ) {
			return;
		}
		foreach ( self::desk_post_types() as $tipo ) {
			$barra->remove_node( 'new-' . $tipo );
		}
	}











	public static function send_to_the_app( $pantalla ): void {
		if ( ! ( $pantalla instanceof \WP_Screen ) || self::uses_the_desk() ) {
			return;
		}
		if ( ! in_array( $pantalla->base, array( 'edit', 'post' ), true ) || ! in_array( $pantalla->post_type, self::desk_post_types(), true ) ) {
			return;
		}
		$destino = Shell::url( 'events' );
		Shell::leave( '' !== $destino ? $destino : home_url( '/' ) );
	}






	public static function desk_post_types(): array {
		return array( EventPostType::POST_TYPE, SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE );
	}






	public static function submenu_post_types(): array {
		return array( SpeakerPostType::POST_TYPE, ActivityPostType::POST_TYPE );
	}





















	public static function add_new_submenus(): void {
		foreach ( self::submenu_post_types() as $tipo ) {
			$objeto = get_post_type_object( $tipo );
			if ( null === $objeto || ! is_string( $objeto->show_in_menu ) ) {
				continue;
			}
			add_submenu_page(
				$objeto->show_in_menu,
				(string) $objeto->labels->add_new_item,
				(string) $objeto->labels->add_new_item,
				(string) $objeto->cap->create_posts,
				'post-new.php?post_type=' . $tipo
			);
		}
	}







	public static function scope_admin_query( $query ): void {
		if ( ! is_admin() || ! ( $query instanceof \WP_Query ) || ! $query->is_main_query() ) {
			return;
		}
		if ( EventPostType::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		if ( EventAccess::can_edit_all_areas() ) {
			return;
		}

		$areas = EventAccess::scope_areas();
		if ( array() === $areas ) {


			$query->set( 'post__in', array( 0 ) );
			return;
		}

		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array(
			'taxonomy'         => EventTaxonomies::AREA,
			'field'            => 'term_id',
			'terms'            => $areas,
			'include_children' => false,
		);
		$query->set( 'tax_query', $tax_query );
	}







	public static function columns( array $columns ): array {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['evt_area']  = 'Ámbito';
				$new['evt_state'] = 'Estado';
			}
		}
		return $new;
	}








	public static function column_content( string $column, int $post_id ): void {
		if ( 'evt_area' === $column ) {
			$terms = get_the_terms( EventAccess::root_id( $post_id ), EventTaxonomies::AREA );
			echo is_array( $terms ) && array() !== $terms
				? esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) )
				: '—';
			return;
		}
		if ( 'evt_state' === $column ) {
			$root  = EventAccess::root_id( $post_id );
			$state = EventState::of(
				(string) get_post_meta( $root, EventMetaKeys::START_DATE, true ),
				(string) get_post_meta( $root, EventMetaKeys::END_DATE, true ),
				current_time( 'Y-m-d' )
			);


			echo esc_html(
				EventAccess::is_archived( $post_id )
					? EventState::label( $state ) . ' · Histórico'
					: EventState::label( $state )
			);
		}
	}
}
}








namespace Evt\Admin;

use Evt\Access\EventAccess;
use Evt\Centre\CentreCatalogue;
use Evt\Centre\CentreCatalogueSync;
use Evt\Meta\RegistrationMetaKeys;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\SpeakerPostType;
use Evt\PublicFront\ExitSignal;
use Evt\Taxonomy\EventTaxonomies;
use RuntimeException;







if ( ! class_exists( 'Evt\Admin\Settings', false ) ) {
final class Settings {




	public const PAGE = 'evt-settings';




	public const NONCE_SYNC_CENTRES = 'evt_centres_manual_sync';




	public const NONCE_URLS = 'evt_root_urls';




	public const NONCE_CONSENT = 'evt_default_consent';







	public const OPTION_CONSENT_PRIVACY = 'evt_default_consent_privacy';
	public const OPTION_CONSENT_IMAGE   = 'evt_default_consent_image';




	public const NONCE_CHROME = 'evt_chrome_settings';







	public const OPTION_ORG = 'evt_chrome_org';




	public const OPTION_FOOTER_LINKS = 'evt_chrome_footer_links';




	public const FOOTER_BLANKS = 2;






	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_init', array( self::class, 'handle_actions' ) );
	}






	public static function menu(): void {
		add_submenu_page(
			'edit.php?post_type=' . EventPostType::POST_TYPE,
			'Ajustes y diagnóstico de eventos',
			'Ajustes',
			EventAccess::CAP_MANAGE,
			self::PAGE,
			array( self::class, 'render' )
		);
	}






	public static function handle_actions(): void {
		if ( ! is_admin() || ! EventAccess::is_manager() ) {
			return;
		}

		if (
			isset( $_POST['evt_action'] ) &&
			'root_urls' === $_POST['evt_action'] &&
			check_admin_referer( self::NONCE_URLS, '_evt_urls_nonce' )
		) {
			update_option( EventPostType::OPTION_ROOT_URLS, empty( $_POST['evt_root_urls'] ) ? '' : '1' );
			self::leave(
				add_query_arg(
					array(
						'post_type' => EventPostType::POST_TYPE,
						'page'      => self::PAGE,
						'updated'   => 'synced',
						'msg'       => rawurlencode( 'Guardada la forma de las direcciones de los eventos.' ),
					),
					admin_url( 'edit.php' )
				)
			);
		}

		if (
			isset( $_POST['evt_action'] ) &&
			'consent' === $_POST['evt_action'] &&
			check_admin_referer( self::NONCE_CONSENT, '_evt_consent_nonce' )
		) {
			update_option( self::OPTION_CONSENT_PRIVACY, wp_kses_post( wp_unslash( (string) ( $_POST['evt_consent_privacy'] ?? '' ) ) ), false );
			update_option( self::OPTION_CONSENT_IMAGE, wp_kses_post( wp_unslash( (string) ( $_POST['evt_consent_image'] ?? '' ) ) ), false );
			self::leave(
				add_query_arg(
					array(
						'post_type' => EventPostType::POST_TYPE,
						'page'      => self::PAGE,
						'updated'   => 'synced',
						'msg'       => rawurlencode( 'Guardados los textos de protección de datos de los eventos nuevos.' ),
					),
					admin_url( 'edit.php' )
				)
			);
		}

		if (
			isset( $_POST['evt_action'] ) &&
			'chrome' === $_POST['evt_action'] &&
			check_admin_referer( self::NONCE_CHROME, '_evt_chrome_nonce' )
		) {
			update_option( self::OPTION_ORG, sanitize_text_field( wp_unslash( (string) ( $_POST['evt_org'] ?? '' ) ) ) );
			$rotulos = isset( $_POST['evt_footer_label'] ) && is_array( $_POST['evt_footer_label'] ) ? wp_unslash( $_POST['evt_footer_label'] ) : array();
			$urls    = isset( $_POST['evt_footer_url'] ) && is_array( $_POST['evt_footer_url'] ) ? wp_unslash( $_POST['evt_footer_url'] ) : array();
			update_option( self::OPTION_FOOTER_LINKS, self::clean_links( $rotulos, $urls ) );
			self::leave(
				add_query_arg(
					array(
						'post_type' => EventPostType::POST_TYPE,
						'page'      => self::PAGE,
						'updated'   => 'synced',
						'msg'       => rawurlencode( 'Guardados la organización y los enlaces del pie.' ),
					),
					admin_url( 'edit.php' )
				)
			);
		}

		if (
			isset( $_POST['evt_action'] ) &&
			'sync_centres' === $_POST['evt_action'] &&
			check_admin_referer( self::NONCE_SYNC_CENTRES, '_evt_centres_nonce' )
		) {
			$redirect_args = array(
				'post_type' => EventPostType::POST_TYPE,
				'page'      => self::PAGE,
			);

			try {
				$result = CentreCatalogueSync::sync( true );
				$msg    = sprintf(
					'Catálogo actualizado correctamente (%d centros, %d activos). SHA-256: %s',
					$result['records'],
					$result['active'],
					substr( $result['sha256'], 0, 12 ) . '…'
				);

				$redirect_args['updated'] = 'synced';
				$redirect_args['msg']     = rawurlencode( $msg );
			} catch ( RuntimeException $e ) {
				$redirect_args['error'] = rawurlencode( $e->getMessage() );
			}

			self::leave( add_query_arg( $redirect_args, admin_url( 'edit.php' ) ) );
		}
	}











	public static function clean_links( array $labels, array $urls ): array {
		$enlaces = array();
		foreach ( $labels as $fila => $rotulo ) {
			$rotulo = sanitize_text_field( is_string( $rotulo ) ? $rotulo : '' );
			$url    = esc_url_raw( trim( is_string( $urls[ $fila ] ?? null ) ? $urls[ $fila ] : '' ), array( 'http', 'https' ) );
			if ( '' !== $rotulo && '' !== $url ) {
				$enlaces[] = array(
					'label' => $rotulo,
					'url'   => $url,
				);
			}
		}
		return $enlaces;
	}






	public static function footer_links(): array {
		$guardados = get_option( self::OPTION_FOOTER_LINKS, array() );
		return is_array( $guardados ) ? array_values( array_filter( $guardados, 'is_array' ) ) : array();
	}










	public static function default_consent(): array {
		$privacidad = get_option( self::OPTION_CONSENT_PRIVACY, null );
		$imagen     = get_option( self::OPTION_CONSENT_IMAGE, null );
		if ( null !== $privacidad || null !== $imagen ) {
			return array(
				'privacy' => (string) $privacidad,
				'image'   => (string) $imagen,
				'from'    => 0,
			);
		}

		$ultimo = get_posts(
			array(
				'post_type'        => EventPostType::POST_TYPE,
				'post_parent'      => 0,
				'post_status'      => 'any',
				'numberposts'      => 1,
				'orderby'          => 'date',
				'order'            => 'DESC',
				'fields'           => 'ids',
				'suppress_filters' => true,
				'meta_query'       => array(
					array(
						'key'     => RegistrationMetaKeys::CONSENT_PRIVACY,
						'value'   => '',
						'compare' => '!=',
					),
				),
			)
		);
		$evento = (int) ( $ultimo[0] ?? 0 );
		return array(
			'privacy' => $evento > 0 ? (string) get_post_meta( $evento, RegistrationMetaKeys::CONSENT_PRIVACY, true ) : '',
			'image'   => $evento > 0 ? (string) get_post_meta( $evento, RegistrationMetaKeys::CONSENT_IMAGE, true ) : '',
			'from'    => $evento,
		);
	}








	private static function leave( string $url ): void {
		if ( apply_filters( 'evt_exit_throws', false, $url ) ) {

			throw new ExitSignal( $url );
		}
		wp_safe_redirect( $url );
		exit;
	}






	public static function render(): void {
		if ( ! EventAccess::is_manager() ) {
			wp_die( esc_html( 'No tiene permiso para ver los ajustes del aplicativo de eventos.' ), '', array( 'response' => 403 ) );
		}

		$post_types = array(
			EventPostType::POST_TYPE    => 'Eventos y sus páginas',
			SpeakerPostType::POST_TYPE  => 'Ponentes',
			ActivityPostType::POST_TYPE => 'Actividades',
		);
		$taxonomies = array(
			EventTaxonomies::AREA   => 'Ámbito organizativo',
			EventTaxonomies::TYPE   => 'Tipología',
			EventTaxonomies::COURSE => 'Curso escolar',
		);
		?>
		<div class="wrap">
			<h1>Ajustes y diagnóstico de eventos</h1>
			<p class="description" style="max-width:46rem">
				Esta pantalla cuenta lo que el aplicativo tiene montado en este sitio.
				Si algo sale «sin registrar», es que el snippet correspondiente no está activo.
			</p>

			<?php if ( isset( $_GET['updated'] ) && 'synced' === $_GET['updated'] && ! empty( $_GET['msg'] ) ) :?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sanitize_text_field( wp_unslash( (string) $_GET['msg'] ) ) );?></p></div>
			<?php elseif ( isset( $_GET['error'] ) && ! empty( $_GET['error'] ) ) :?>
				<div class="notice notice-error is-dismissible"><p><?php echo esc_html( sanitize_text_field( wp_unslash( (string) $_GET['error'] ) ) );?></p></div>
			<?php endif; ?>

			<h2>Direcciones de los eventos</h2>
			<form method="post" action="" style="max-width:46rem">
				<?php wp_nonce_field( self::NONCE_URLS, '_evt_urls_nonce' ); ?>
				<input type="hidden" name="evt_action" value="root_urls" />
				<p>
					<label>
						<input type="checkbox" name="evt_root_urls" value="1" <?php checked( EventPostType::root_urls() ); ?> />
						Servir los eventos en la raíz del sitio: <code><?php echo esc_html( home_url( '/nombre-del-evento/' ) ); ?></code>
					</label>
				</p>
				<p class="description">
					Es la forma que tienen hoy las páginas de los eventos, y la que conservan al migrarlos.
					Sin marcar, van bajo <code><?php echo esc_html( home_url( '/evento/' ) ); ?></code>.
					Si en la raíz hay una página con la misma dirección, gana la página.
				</p>
				<?php submit_button( 'Guardar', 'secondary', 'submit', false ); ?>
			</form>

			<?php
			$enlaces = self::footer_links();
			$filas   = count( $enlaces ) + self::FOOTER_BLANKS;
			?>
			<h2>Cabecera y pie de las páginas</h2>
			<form method="post" action="" style="max-width:46rem">
				<?php wp_nonce_field( self::NONCE_CHROME, '_evt_chrome_nonce' ); ?>
				<input type="hidden" name="evt_action" value="chrome" />
				<p>
					<label for="evt-org"><strong>Nombre de la organización</strong></label><br />
					<input class="regular-text" type="text" id="evt-org" name="evt_org" value="<?php echo esc_attr( (string) get_option( self::OPTION_ORG, '' ) ); ?>" />
				</p>
				<p class="description">Sale arriba a la izquierda del aplicativo, junto a «Eventos». Por ejemplo, el nombre de la dirección general que publica. Una barra <code>|</code> marca dónde salta de línea: <code>Dirección General de Ordenación | de las Enseñanzas</code>.</p>
				<p><strong>Enlaces del pie</strong></p>
				<p class="description">Salen a la derecha del pie de cada página pública, en este orden: aviso legal, privacidad, accesibilidad… Una fila sin texto o sin dirección no se guarda; para añadir más, guarde y aparecerán huecos nuevos.</p>
				<table class="widefat striped">
					<thead><tr><th scope="col">Texto</th><th scope="col">Dirección</th></tr></thead>
					<tbody>
					<?php for ( $i = 0; $i < $filas; $i++ ) : ?>
						<tr>
							<td><input class="widefat" type="text" name="evt_footer_label[<?php echo (int) $i; ?>]" aria-label="<?php echo esc_attr( 'Texto del enlace ' . ( $i + 1 ) ); ?>" value="<?php echo esc_attr( (string) ( $enlaces[ $i ]['label'] ?? '' ) ); ?>" /></td>
							<td><input class="widefat" type="url" name="evt_footer_url[<?php echo (int) $i; ?>]" aria-label="<?php echo esc_attr( 'Dirección del enlace ' . ( $i + 1 ) ); ?>" placeholder="https://" value="<?php echo esc_attr( (string) ( $enlaces[ $i ]['url'] ?? '' ) ); ?>" /></td>
						</tr>
					<?php endfor; ?>
					</tbody>
				</table>
				<p class="description">Si un snippet contesta al filtro <code>evt_chrome</code> con estos mismos datos, manda el snippet.</p>
				<?php submit_button( 'Guardar', 'secondary', 'submit', false ); ?>
			</form>

			<?php $consent = self::default_consent(); ?>
			<h2>Protección de datos de los eventos nuevos</h2>
			<form method="post" action="" style="max-width:46rem">
				<?php wp_nonce_field( self::NONCE_CONSENT, '_evt_consent_nonce' ); ?>
				<input type="hidden" name="evt_action" value="consent" />
				<p class="description">
					Cada evento nuevo empieza con una copia de estos dos textos. Después se cambian en el propio
					evento, en «Inscripción», sin tocar estos; y cambiar estos no toca los eventos que ya existen.
				</p>
				<?php if ( $consent['from'] > 0 ) : ?>
					<div class="notice notice-info inline"><p>
						<?php echo esc_html( sprintf( 'Todavía no se han guardado: se proponen los de «%s», el evento más reciente que los tiene. Guárdelos para fijarlos.', get_the_title( $consent['from'] ) ) ); ?>
					</p></div>
				<?php endif; ?>
				<?php

				$textos = array(
					'evt_consent_privacy' => array( 'Información sobre el tratamiento de sus datos', $consent['privacy'] ),
					'evt_consent_image'   => array( 'Consentimiento informado', $consent['image'] ),
				);
				?>
				<?php foreach ( $textos as $campo => $texto ) : ?>
					<p><label for="<?php echo esc_attr( $campo ); ?>"><strong><?php echo esc_html( $texto[0] ); ?></strong></label></p>
					<?php
					wp_editor(
						(string) $texto[1],
						$campo,
						array(
							'textarea_name' => $campo,
							'textarea_rows' => 8,
							'media_buttons' => false,
						)
					);
					?>
				<?php endforeach; ?>
				<?php submit_button( 'Guardar', 'secondary', 'submit', false ); ?>
			</form>

			<h2>Tipos de contenido</h2>
			<table class="widefat striped" style="max-width:46rem">
				<tbody>
				<?php foreach ( $post_types as $slug => $label ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $label ); ?></strong><br /><code><?php echo esc_html( $slug ); ?></code></td>
						<td><?php echo post_type_exists( $slug ) ? 'Registrado' : 'Sin registrar'; ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<h2>Taxonomías</h2>
			<table class="widefat striped" style="max-width:46rem">
				<tbody>
				<?php foreach ( $taxonomies as $slug => $label ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $label ); ?></strong><br /><code><?php echo esc_html( $slug ); ?></code></td>
						<td>
							<?php
							if ( ! taxonomy_exists( $slug ) ) {
								echo 'Sin registrar';
							} else {
								$total = wp_count_terms(
									array(
										'taxonomy'   => $slug,
										'hide_empty' => false,
									)
								);
								echo esc_html( sprintf( 'Registrada, %d términos', is_wp_error( $total ) ? 0 : (int) $total ) );
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<h2>Roles del aplicativo y Editor nativo</h2>
			<?php if ( ! function_exists( 'evt_roles_status' ) ) : ?>
				<p>El snippet <code>EVT — Roles y perfiles</code> no está activo, así que no hay roles que revisar.</p>
			<?php else : ?>
				<table class="widefat striped" style="max-width:46rem">
					<tbody>
					<?php foreach ( evt_roles_status() as $slug => $estado ) : ?>
						<tr>
							<td><strong><?php echo esc_html( (string) $estado['label'] ); ?></strong><br /><code><?php echo esc_html( $slug ); ?></code></td>
							<td>
								<?php
								if ( empty( $estado['exists'] ) ) {
									echo 'Falta el rol';
								} elseif ( ! empty( $estado['forbidden'] ) ) {
									echo esc_html( 'Capacidades indebidas: ' . implode( ', ', (array) $estado['forbidden'] ) );
								} elseif ( ! empty( $estado['missing'] ) ) {
									echo esc_html( 'Sin ' . implode( ', ', (array) $estado['missing'] ) );
								} else {
									echo 'Correcto';
								}
								?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>

			<h2>Ámbitos de los perfiles editores</h2>
			<p>Diagnóstico de solo lectura. Los perfiles ambiguos o inválidos no reciben acceso hasta que administración elija un ámbito en su perfil. «Guardado en la red» es el ámbito de antes de guardarse por sitio: sigue valiendo, pero en un multisitio lo comparten todos los sitios; abrir el perfil y guardarlo lo pasa a este sitio.</p>
			<table class="widefat striped" style="max-width:46rem">
				<thead><tr><th>Usuario</th><th>Estado</th><th>IDs válidos</th><th>IDs inválidos</th><th>Formato anterior</th><th>Guardado en la red</th></tr></thead>
				<tbody>
				<?php foreach ( EventAccess::scope_diagnostics() as $row ) : ?>
					<tr>
						<td><a href="<?php echo esc_url( get_edit_user_link( $row['user_id'] ) ); ?>"><?php echo esc_html( $row['login'] ); ?></a></td>
						<td><?php echo esc_html( $row['state'] ); ?></td>
						<td><?php echo esc_html( implode( ', ', $row['ids'] ) ); ?></td>
						<td><?php echo esc_html( implode( ', ', $row['invalid'] ) ); ?></td>
						<td><?php echo $row['legacy'] ? 'Sí' : 'No'; ?></td>
						<td><?php echo ! empty( $row['network'] ) ? 'Sí' : 'No'; ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<h2>Catálogo de centros educativos</h2>
			<?php
			$status       = CentreCatalogue::status();
			$total_count  = CentreCatalogue::count();
			$active_count = CentreCatalogue::active_count();
			$is_ready     = $total_count > 0;
			$has_source   = '' !== CentreCatalogueSync::manifest_url();
			?>
			<table class="widefat striped" style="max-width:46rem">
				<tbody>
					<tr>
						<th style="width:40%;">Estado</th>
						<td>
							<?php if ( $is_ready ) : ?>
								<span class="dashicons dashicons-yes-alt" style="color:#46b450;" aria-hidden="true"></span> Disponible
							<?php else : ?>
								<span class="dashicons dashicons-warning" style="color:#dc3232;" aria-hidden="true"></span> No disponible (catálogo vacío)
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th>Fuente configurada</th>
						<td><?php echo $has_source ? 'Sí' : 'No'; ?></td>
					</tr>
					<tr>
						<th>Registros totales</th>
						<td><strong><?php echo esc_html( (string) $total_count ); ?></strong></td>
					</tr>
					<tr>
						<th>Registros activos</th>
						<td><strong style="color:#46b450;"><?php echo esc_html( (string) $active_count ); ?></strong></td>
					</tr>
					<tr>
						<th>Registros inactivos</th>
						<td><?php echo esc_html( (string) ( $total_count - $active_count ) ); ?></td>
					</tr>
					<tr>
						<th>Fecha del catálogo</th>
						<td><?php echo esc_html( '' !== $status['catalogue_updated_at'] ? $status['catalogue_updated_at'] : '—' ); ?></td>
					</tr>
					<tr>
						<th>Última comprobación</th>
						<td><?php echo esc_html( '' !== $status['last_checked_at'] ? $status['last_checked_at'] : '—' ); ?></td>
					</tr>
					<tr>
						<th>Última actualización correcta</th>
						<td><?php echo esc_html( '' !== $status['last_success_at'] ? $status['last_success_at'] : '—' ); ?></td>
					</tr>
					<tr>
						<th>SHA-256 actual</th>
						<td>
							<?php if ( '' !== $status['sha256'] ) : ?>
								<code style="font-size:0.85em;"><?php echo esc_html( $status['sha256'] ); ?></code>
							<?php else : ?>
								<em>Ninguno</em>
							<?php endif; ?>
						</td>
					</tr>
					<?php if ( '' !== $status['last_error'] ) : ?>
						<tr>
							<th style="color:#dc3232;">Último error</th>
							<td style="color:#dc3232;"><code><?php echo esc_html( $status['last_error'] ); ?></code></td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>

			<div style="margin-top:1rem;">
				<form method="post" action="">
					<?php wp_nonce_field( self::NONCE_SYNC_CENTRES, '_evt_centres_nonce' ); ?>
					<input type="hidden" name="evt_action" value="sync_centres" />
					<button type="submit" class="button button-secondary">
						Actualizar catálogo ahora
					</button>
				</form>
			</div>

			<h2>Su ámbito organizativo</h2>
			<?php
			$areas = EventAccess::user_areas();
			$names = array();
			foreach ( $areas as $term_id ) {
				$term = get_term( $term_id, EventTaxonomies::AREA );
				if ( $term instanceof \WP_Term ) {
					$names[] = $term->name;
				}
			}
			?>
			<p>
				<?php if ( EventAccess::can_edit_all_areas() ) : ?>
					Ve y edita los eventos de todos los ámbitos.
				<?php elseif ( array() === $names ) : ?>
					No tiene ningún ámbito asignado en su perfil, así que no ve ni edita ningún evento.
				<?php else : ?>
					<?php echo esc_html( 'Acotado a: ' . implode( ', ', $names ) ); ?>
				<?php endif; ?>
			</p>
		</div>
		<?php
	}
}
}








namespace Evt;

use Evt\Access\EventAccess;
use Evt\Access\SiteRest;
use Evt\Admin\EventAdmin;
use Evt\Admin\Settings;
use Evt\Centre\CentreCatalog;
use Evt\Centre\CentreCatalogueSync;
use Evt\Meta\EventMetaRegistration;
use Evt\Meta\ProgrammeMetaRegistration;
use Evt\Meta\RegistrationMetaRegistration;
use Evt\PostType\ActivityPostType;
use Evt\PostType\EventPostType;
use Evt\PostType\RegistrationPostType;
use Evt\PostType\SpeakerPostType;
use Evt\PublicFront\Assets;
use Evt\PublicFront\CustomCode;
use Evt\PublicFront\EventList;
use Evt\PublicFront\EventView;
use Evt\PublicFront\DraftNotice;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Home;
use Evt\PublicFront\PageForm;
use Evt\PublicFront\RegistrationFiles;
use Evt\PublicFront\Registrations;
use Evt\PublicFront\Captcha;
use Evt\PublicFront\ContactMap;
use Evt\PublicFront\SignupForm;
use Evt\PublicFront\Attendance;
use Evt\PublicFront\Timeline;
use Evt\PublicFront\Shell;
use Evt\Taxonomy\EventTaxonomies;









if ( ! class_exists( 'Evt\App', false ) ) {
final class App {








	public const PAGES_PARENT = 'evt_pages_parent';






	public static function boot(): void {
		static $booted = false;
		if ( $booted ) {
			return;
		}
		$booted = true;

		add_action( 'init', array( EventTaxonomies::class, 'register' ), 9 );
		add_action( 'init', array( EventPostType::class, 'register' ), 10 );
		add_action( 'init', array( SpeakerPostType::class, 'register' ), 10 );
		add_action( 'init', array( ActivityPostType::class, 'register' ), 10 );
		add_action( 'init', array( RegistrationPostType::class, 'register' ), 10 );
		add_action( 'init', array( EventPostType::class, 'grant_caps_to_roles' ), 11 );

		EventMetaRegistration::register();
		ProgrammeMetaRegistration::register();
		RegistrationMetaRegistration::register();
		EventAccess::register();
		SiteRest::register();



		add_filter( 'evt_page_slug', array( self::class, 'page_slug' ), 10, 2 );




		Assets::register();
		Shell::register();



		Registrations::register();



		RegistrationFiles::register();
		Captcha::register();
		SignupForm::register();
		Attendance::register();
		EventList::register();
		EventWorkspace::register();
		PageForm::register();
		Home::register();


		Timeline::register();





		EventView::register();
		DraftNotice::register();

		ContactMap::register();





		CustomCode::register();

		EventAdmin::register();
		CentreCatalog::register();
		CentreCatalogueSync::register_cron();
		Settings::register();
	}








	public static function page_slug( string $slug, string $section = '' ): string {
		unset( $section );
		$padre = trim( (string) get_option( self::PAGES_PARENT, '' ), '/' );
		if ( '' === $padre || '' === $slug || 0 === strpos( $slug, $padre . '/' ) ) {
			return $slug;
		}
		return $padre . '/' . $slug;
	}
}
}


\Evt\PublicFront\Assets::set_inline( array (
  'css/evt-app.css' => '/* Aplicativo de eventos: armazón (cabecera, pestañas, pie) y las piezas que
   comparten sus pantallas —tarjetas, tablas, formularios y el panel de
   apariencia—. Una sola hoja: el aplicativo tiene cinco pantallas y partirla
   en tres solo añade un sitio más donde mirar.

   Se monta encima de Bootstrap 5, que en el subsitio de eventos lo carga un
   snippet aparte. Donde Bootstrap no está, `body.evt-sin-bootstrap` pinta lo
   imprescindible por su cuenta: botones, avisos y pastillas. */

:root {
  /* Un azul sobrio como primario: es el color con el que se dibujó el diseño
     (.design/) y el que usan las capturas de la documentación. Quien despliegue
     el aplicativo lo cambia aquí, o desde su propio CSS. */
  --evt-pri: #1b4f8a;
  --evt-pri-cont: #e3ecf7;
  --evt-sup: #fff;
  --evt-sup-2: #f4f6f9;
  --evt-fondo: #f7f8fa;
  --evt-texto: #1c2024;
  --evt-texto-2: #5a6672;
  --evt-pie-fondo: #05395c;
  --evt-linea: #e4e7eb;
  --evt-ok: #1f6b45;
  --evt-ok-cont: #e4f0e8;
  --evt-esp: #8a5a12;
  --evt-esp-cont: #f9efe0;
  --evt-mal: #a8342c;
  --evt-mal-cont: #fae9e7;
  --evt-inf: #1b4f8a;
  --evt-inf-cont: #e3ecf7;
  --evt-e1: 0 1px 2px rgba(16, 24, 40, .05), 0 1px 3px rgba(16, 24, 40, .07);
  --evt-e2: 0 2px 4px rgba(16, 24, 40, .05), 0 4px 12px rgba(16, 24, 40, .09);
  --evt-e3: 0 4px 8px rgba(16, 24, 40, .08), 0 8px 24px rgba(16, 24, 40, .14);
  --evt-r: 12px;
  /* El recuadro amarillo de «Solo administración». Los contrastes están
     medidos, no supuestos (fórmula de luminancia relativa de la WCAG 2.1):

       texto  #4a3a05 sobre fondo #fdf6dd → 10,22:1   (pide 4,5:1) ✔
       marca  #ffffff sobre fondo #6b5200 →  7,42:1   (pide 4,5:1) ✔
       borde  #a67c00 sobre la caja       →  3,52:1   (pide 3:1)   ✔
       borde  #a67c00 sobre la página     →  3,59:1   (pide 3:1)   ✔

     El amarillo no es el único indicador: la etiqueta «Solo administración»
     va escrita dentro del recuadro. */
  --evt-adm-fondo: #fdf6dd;
  --evt-adm-borde: #a67c00;
  --evt-adm-texto: #4a3a05;
  --evt-adm-marca: #6b5200;
  /* Ancho completo, con margen a los lados (ADR-0041). */
  --evt-ancho: 100vw;
}

/* --- página plana -------------------------------------------------------- */

/* La cabecera y el pie los pintamos nosotros, así que los del tema sobran, y
   también el título de la entrada: lo repite nuestro `h1`. Solo en nuestras
   páginas (`body.evt-app`, que pone Shell) y por selector, no por
   `!important`: si un tema no trae estos elementos, no pasa nada.

   Algunos temas los llaman `#main-header` y `#main-footer`, y con su maquetador son
   plantillas propias (`.et-l--header`, `.et-l--footer`). Los temas de bloques
   los sacan en `wp-block-template-part`, que NO cuelga de `body`, así que aquí
   no vale el combinador `>`. */
body.evt-app #main-header,
body.evt-app #top-header,
body.evt-app .et-l--header,
body.evt-app .et-l--footer,
body.evt-app #main-footer,
body.evt-app .site-header,
body.evt-app .site-footer,
body.evt-app header.wp-block-template-part,
body.evt-app footer.wp-block-template-part,
body.evt-app .et_pb_title_container,
body.evt-app .entry-title,
body.evt-app .page-title,
body.evt-app .wp-block-post-title {
  display: none;
}

body.evt-app { background: var(--evt-fondo); overflow-x: clip; }
body.evt-app #page-container { padding-top: 0; }

/* Hay temas que reservan la columna de la barra lateral aunque no haya ninguna
   (`et_right_sidebar`): eso descentra el contenido, y con él la cabecera y las
   pestañas de ancho completo, que se calculan contra su contenedor. */
body.evt-app #main-content .container,
body.evt-app #main-content #content-area,
body.evt-app #main-content #left-area {
  width: 100%;
  max-width: none;
  padding: 0;
}
body.evt-app #main-content #sidebar { display: none; }
/* Y la raya vertical que la separaba, que algunos temas dibujan con un pseudoelemento
   absoluto y sobrevive a esconder la columna. */
body.evt-app #main-content .container::before { display: none; }

/* El tema mete el contenido en una columna estrecha con su propio relleno. La
   cabecera, las pestañas y el pie son de ancho completo, así que rompen esa
   columna y vuelven a centrarse por dentro (`--evt-ancho`).

   `left: 50%` + `translateX(-50%)` y no márgenes negativos: los márgenes se
   calculan contra el contenedor y fallan si el tema no lo tiene centrado. */
body.evt-app .evt-top,
body.evt-app .evt-tabs,
body.evt-app .evt-hoja,
body.evt-app .evt-pie {
  position: relative;
  left: 50%;
  transform: translateX(-50%);
  width: 100vw;
  max-width: 100vw;
}

/* El pie, abajo del todo: `sticky` con `top: 100vh` lo deja pegado al borde
   inferior mientras sobre sitio, y baja con la página cuando el contenido es
   largo. Con `sticky`, `left` ya no desplaza —marca el umbral de pegado—, así
   que el ancho completo lo dan los márgenes negativos de siempre. */
body.evt-app .evt-pie {
  position: sticky;
  top: 100vh;
  left: auto;
  transform: none;
  width: auto;
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
}

/* Sin la cabecera del tema, su hueco superior sobra. */
body.evt-app .wp-site-blocks,
body.evt-app .wp-site-blocks > main,
body.evt-app main.wp-block-group,
body.evt-app .site-main,
body.evt-app #content,
body.evt-app #main-content,
body.evt-app .wp-site-blocks > *,
body.evt-app .entry-content,
body.evt-app .wp-block-post-content {
  padding-top: 0;
  padding-bottom: 0;
  margin-top: 0;
  margin-bottom: 0;
}

body.evt-app .et_pb_row,
body.evt-app .et_pb_section,
body.evt-app .site-content,
body.evt-app #et-main-area {
  max-width: none;
  padding: 0;
  margin: 0;
}

/* El único `!important` del armazón, y con motivo: los temas de bloques le
   escriben al `<main>` un `style="margin-top: …"` en la propia plantilla, y
   contra un estilo en línea no gana ningún selector. */
body.evt-app main { margin-top: 0 !important; margin-bottom: 0 !important; }
body.evt-app main > .wp-block-group { padding-top: 0 !important; padding-bottom: 0 !important; }

/* Una tabla más ancha que la pantalla —aunque vaya en su caja con scroll—
   hacía crecer el viewport en el móvil. Va en <html>: en <body> no basta. */
html:has(> body.evt-app) { overflow-x: clip; }

/* --- cabecera ------------------------------------------------------------ */

/* El transform de ancho completo crea una capa: el menú de la persona debe
   quedar por encima de las pestañas y del contenido, que también la tienen. */
.evt-top { z-index: 1; background: var(--evt-sup); border-bottom: 1px solid var(--evt-linea); }

.evt-top-fila {
  max-width: var(--evt-ancho);
  margin: 0 auto;
  padding: 14px 24px;
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
}

/* El escudo institucional. Va incrustado y no enlazado: el artefacto de
   producción es un Code Snippet, no hay carpeta desde la que servir un
   fichero. */
.evt-logo {
  display: block;
  width: 104px;
  height: 60px;
  flex: 0 0 auto;
  background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAASwAAACtCAYAAAAK5kK8AAAAAXNSR0IArs4c6QAAAHhlWElmTU0AKgAAAAgABAEaAAUAAAABAAAAPgEbAAUAAAABAAAARgEoAAMAAAABAAIAAIdpAAQAAAABAAAATgAAAAAAAAEgAAAAAQAAASAAAAABAAOgAQADAAAAAQABAACgAgAEAAAAAQAAASygAwAEAAAAAQAAAK0AAAAACguiggAAAAlwSFlzAAAsSwAALEsBpT2WqQAAQABJREFUeAHtnQecHMWVxqu7J20OiqucE0hCSCKIJJGDsU2QwGBjEwVnjMHZ5/Mh7rjz2dhwYPtIEgITjIXBxkQBFiJHAQIkoYB2lbO0eXdCd9//9UyPZvOuUGBXVb/t7e7qqldV33R9/epVUko7jYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCOgEdAIaAQ0AhoBjYBGQCPQfgRcVxlytD+GDqkR0AjsSwR0ZWwB3drHs/oFYsG+8Vgill1au8SYpWItBNXeGgGNwH5CILCf0ul0yTixrOlW2L00YZg7to7IvVCprVs6XSF0hjUCXQwBTVgt/KABw+1tBtRYp17tyK1zrBaCaW+NgEZgPyKgCSsD7MoH8rrldQuUxKrjKmaoomBcKTFhxUL20OgTucXKMRKh86qWGwbe2mkENAL7HQFNWBmQh7PMk7n9vmMFVdBVA2K2qyxL5QWD6jZDBWPxhFEZ+v2wrym1KpoRTV9qBDQC+wkBTVgZQMcco2cwYIwNBV3HjjuRmG0oE6bCb6QylRsz3Gp1RkYEfakR0AjsVwQ0YWXAHXDcJYka5y/xuJFQyjgqaKrxcUfV19Y7/wiaZpWyIayKAicjir7UCGgE9iMCelhDBtiMubLUY/1CZTUBt1dW+c2RsPHD2np3W8AJHxXuk7WxrEypwZeW1WdE0ZcaAY3AfkRAa1gZYGNMt5VaXydeNfMKa7C3V5pKVVXV2/WRaZqoMqDSlxqBA4KAJqwU7HT7wVeeS/YA2mpRIuH+yTaMikBxotb/dVLhdC+hD4g+awT2IwIHbZNQptxUPFJQGFZGfsJN5JiWlS24Bwy7xjGDNfU1bmXRpeUVpXNVuEc4p8B2rfyAaeaqkBNw6+14QFk1iaBdta2mpnzwpUo3E/fjS6uTOngROCgJq+pPuT2tYHiwMu0pAQaHKkcNtB3Vkyagi5q11TRVmZNQH0cTztsR0+yrLOMI03BHxhnqwOTCbHSxqoCpNjqusVy57jv1cefTrTsq1w6/TunhDgdvXdIl3w8IdFnCcmcps2ygCg2ylFWeVxgsDJTHVJ1yq53cQQEzcKFpGOc7rjsyFDAsyAreSbby8FcQlorG3QQEthoKKw4GVHdpLzqMy5JQAprJeAdx8bjaGbDcV2zbuC/mJN7OC1TV7IwVB4uLeVi9M652qYQxUzEEVTuNgEbgiyLQ5QjLnasi9ZHC3q5llijb7hsIWHmO4xQmlLXTduOJsGFdpEz3DPjGsDGxOy1Yo4SPLIhLnguhteQkDFqaYlDpBsLcyVFqGaqQeGbCdiuU5WxzE846WqBb8i+q2sHzFlJsKQXtrxHQCPgIdBnCEptU3cNZfVU4fETAUGejB02GkAayQEyuFNZToFyj3rTciONpVEkIhJjkmU9c3r2PTsZZgPKYRv5x41noufb88Aow2zBhSy+jctHQvM4M5Drw4mbCriTKi4YTezoYq1llXKJqCKedRkAj0EEEpB52eufOwwIezxkbCoWucB33QiYtdxMSaqxBCcl4xEWJvYLzj+bcDjSobfiXcxgQViHnwYQI+WSEEoW+pDZBdFuJWot/dshSRTQQezmOEfHJziMxAmSmYUJkAYTGbdelufkW57udqP1M/rc9bavTY68LoBHYnwh49XZ/Jri30xJbVd3I/Mn08v3KMt1p0nzzm3B+4Xzi8dMWf4zoWKSM5Y4ynsTS/rKlIssjWYy/qqsfYzrOH5lDOASNySM2w3Rjjm3e5Frus0oFNysn3gu/SZZjfAWN7XjbMYp90vLTkLOk46ct16GgaHLGTuT+Jivh3GNcXLFLwmmnEdAItA8Bv063L/SXMFTlI91GhQLOPZblHhdnQk1au/FK5sZhDcd1jHBm1rE7CVu979rmL3Iu2vkSQX1e8YLVPlr4OuRyTBRTuTQRIaOaQCRxRPjr1Usz5Wx5pGevAiv+I4jySqbwFPhpSxg6HG3TMmKuoyIIl5VLPSdNR4iy1nbsn2zcUjlb9ywmcdH/NQLtQYDWTud1m/+kciyV+DHaUJqshKfQnhzsSGvo73uBXr7FXKcJSYzkNOW20OP3s9yLdr7YmKw8NAy3AS4iMx4LhBoj1euirVtq4sZ/Rm31t6AFNaWcR3LKqHJs9RzE+AFzEiv95qJobQjPNpX180E9iif6cfRZI6ARaBuBBhWz7eBfrhCFkeIpZsC8kN44T7MSYjEgKwzdH0MMN8XtxHdc13kHwpBHnrPownMc8295F1Us8P2+yLnbN3dWYlq/LWEb5YhOOs4QlJ1w7F+gaV1Vb7vz6AjYKUQmDjuWCgVU35hh/2DlHaqB9pcMof9rBDQCzSHQaQkL21UgYTsXU/GzpddPnBi4MZsvd03rR7kXls/N84YRWCP8MVNSWMdhfJVKYIvaey7nG7uWkIelaHqek/xAUN2UFeiWc2HFB7mm+aOEqx6g2Rr1Oc1ba8s0TyzpUzRy7+VES9IIdG0EOi1h1YzJkcGcx9loK+KECOCLOgaD/jZr+o5/it/SWQozt5uHn9zCZaLdqBoWZVjneeylf6JNIWqF3+wTsclrt4d3PWNXRVZe5Fe2Yy6SMVviPFIz3SIz5p6S9NH/NQIagbYQ6LSEZTuR/tij+idS2pUQAbak1VHDeNwvdF2JtBRFo0o6oS3LZGS7MukP3LuO8RC5vmE9LdmVdbWSzjhz8zaM9w8ytCFtTzOE6UzjSD+MPmsENAKtI9BpCSug7D5Bi5WMU9Xfsw85xifFaDN+kScxJcZ0zc0y3UacmMWZZpNjKnuCH2ZvnHfdVliI8MP8oQ2Smu248Yjryuj3tDPi9kfxhFvv27ogU7RCt7c7XZRD7TQCGoG2EOi0hOW6Rk5aVaGUQhKu6W5vXGAr4CwSo7w4+U9TzLCUOUM2nPA8v+A/GbQa6a3Oxpg/UJp54sSWxXir9bHs+MakT/J/veNUE6TWTfKnlyEIN7zq0mGphmJmaH2tEdAINEag0xKWN0cvg7FEu2H0wlAhkMxCJqLuy/BVld9DJ+TF6PZjzLB5mazakBnWv4ZP6GhM2qEkHgqaTzF+EO/s0sNXaxdMcC31A8KEfQ3LGzrhqldz8mtk7mDaMTy+D8b4PH+QhSh+9CJWDatelW46pgPrC42ARqAJAp32yx6MWRvsoFMNoeQKUchhmOa4ynj+EKUqV/olze5b/EntlvIF9CZ+LQYtSBOSv2DQMn6uskL5VY/kPuoEzE35SyvLjVksNIPjeS1yyyEXz1CfiLuxoGWKYd1zkGJWvSrqUWskJoQs8wbDcQ+LpihHmnuJhKpA3XvYmKbSRORNH0qYJ2WFVKg+RgriYCzm66w2ZnhG+6Sf/q8R0Ai0iECn1bBqc5yNtnKXyshxcTJvMGi6fSzTumrn3UUFSV84gaWNmY38R4zzm1jDSjQaIaWqQMCoZ7G+C4NW8NpsN3i4GtPDW8DPk+UYT0Ju98ccdR/Lx8x1DfM+DPU75dnLL6vAjkS3gXbCPZdF/H7CjmCDaQruYrBqXNQwtDcG3LuPb9q+81UJLw6SNCqcgvGBgPsNGYPlO5vh7qarXvHv9VkjoBFoHQGpY53W1fylcBaTkH8JuXjEK+tYGa5RoUznp3Yi/lR2Ze02WYsKwjDr5xX8FO3nWwnXkInOKyj4MmKV2gmrAvVsc40TXNP7ki1trqLw/t0qOLGoT0mdqu/r2k4PEuxJi3EUprHRQpicKyIqcIUxY9sqqMlQc1RuPDt7mGOGb2Le4dkyfUickCdzHlfXx7KnFV+ycW3SV//XCGgEWkOgUxNW5aPdRwRU4nlsRoMzhzcw8rwCNerOhBl/KPf86qUU0hWtK6+HM7Gq2lxV1L3bFuPM1jdDFa3osceUOX0pk3tSTcWWgHTRunatKMqJFBijo6ZTXzSj/CMJu2uuKgxEik9Ds7rOMtwpNmQl6p2AzlzFeF1M/TrvG+W/lLDaaQQ0Am0j0KkJS4pX/WjBj7NC5r/GEm6hNPZoIlbQ3NvM/RLm8j2cdcEpTxrGY2n7kw+J2JTWwxu5NYXhUCSWbYWCESPqMF8wEGIsBIsxOBFDWSGXdqNjO57m5TqJhOOasWAkXpdlBOq2VFfV96pjV/sWVhStn9d9ZMJJXMnUoJMDltErZjvdoSsxjaFdGW+awchFWedtWuPnSZ81AhqB1hHo9ITlPtk9r7Y2/pusbPPs+qi7HdJ6FZ1ovmOF382bsXmbX3xZhkYNUVk7g1nFIdvKi4QCPeKOUxIOm73icXMwQzh705wrBpBirO608owcRsgHsIs7GOCr8WdWj8HZ3UW4Tfitd2xjU0y5my0ztt6yg1WRiCpXi8ur0ch2G9ufHRauqd4+mqVoTsfmdmpO2BjGGvAQoHF11ozyV/z86bNGQCPQNgKdnrCkiNue7N6nIJ44vz5mfJAX2PVWZq+bO0fl1RcWFrOEcT+IbERIuZOhrtEM2uzH4nt9WWUhOeo9hYQ/gsFf413ky4h0rx1HO9Ezmafs5iwpw7IOxkZsY+tsw10BWX5kBN3FRsJdy24UO/NVZUVmXuof7jVEhWOn2ba5KeeCHX8X2dppBDQC7UegSxBW4+KKTammjLmGoUBfVh89nJHuU6CaIxlsOhTDPCMR0KcYByEDPf2xU41ltOdewJMJ1yKPlU7FiC7ihMDeYc2Id7D2v8eiNKUVNeXbe+tlkdsDqQ6jEWgVgS5FWGIor3s0q59jhUaZhnkSq+adicY0nOk4ERkwKiuREmafOhk0GsRKhQ3NBtwNHAtoSv4zbiTey6upWmPoPQz3Kf5aeNdGoGsRFjvm1GUXzWJqzDcgqwHy0wlJtaVF+S0+r9knkSC1xrwGD9GiTD7zgjQTRvx9JzJlmAUDVGUgaSX+r8WU8ZO8GTsbrFrqh9dnjYBGoG0EOu1I92aLNoiNaza69fTI9ZeVPRuTjsQRIpExUEJiKF0s9qeitOi20WzcyfIzFRw1iZgjG03QI5ikMGnxsRpDmN7HCHYqtg1TRbbr9GDdhUIkCicJlSU1OLnAiSYng1ll+RvGirG7tDsiqNxY8qn+rxHQCOwJAl2KsAymwtQ/GnowbkdnQC6j0Ww8JyQFqXgkAgnVQS/rYLMNkM9atKBSNrTZiCa2FR6rsOJWjeEYteyiaodTiyJHoRnLckKxuBkx7EQecweLoLoSeKqPazgDkT+IjSz6QVIlpJMatpAkTGEyeM9h8s2fwhdWrN6TH0nH0QhoBJIIdCnCkiKFL/iX0rp5tz9Ak/C/sSd5K8swHiFGz2AZRLSEHr+lsTirg5ru+oDjrt9ZmbO5pGhj1Lig/fP5xFam7pkY2FW0OjuQCJSY0vw07UEY2kcxmv1Q5geOJkw/by4iRnk77n4WSziPZjFEQr94GgGNwJ4j4DVl9jz6lzNm3Z8LB7G78/MsjdyP5twHNM0WJRzjvWBQfVrjqDWZa2btrRK8f/fE4Ii8TQXKqhtpuepQ9KopGPulh3IQ8xH/K3LBrl+jiTXXSt1bWThQckQPlQ+fnKs4mgzSxa81J7NBZV179ijyjtbC6mcHOQJdkrBEA6r9S/41IcvoyyoKC5Qb/jSXHW72128t681XDC8YkBVQE6CoCU5Mzcm6pKJ0P6Uvv6n0EYjrKHkkY7X9f7BlWbLjTzbj1fLkDGcVOE7sQa6Xtx09HaIEOWcgQ9Ymq3Ic5wXOutmchkdfNEagcxPW1FmBftGtg5If6IZFmzpgTb5lRY1/lo5Ir0DaMMT+uTtp8IqCf64fWqni6F0ZzrViJrvqlG958y7ZTfqLOqb8BIdhZ5M15Is4RGOR9ETjqWKgKgsbxsu43htpYc8LfpuPwo+RF2HFZxl4G+SAtNxv2rbd3gGxViAQ+AmDd69CRg7yotgT708kErOQta+IFtHadWYEOrUNq09VVaEbCf4Cm7avUaR/i5fWDcBeZLhUYmlyHBhHTZxfNsJhtxy2IZQOyd3OMMImo+4X4DN3t2+Hr3qioRznuubRJEUz1OxOxafn0iMQIaw6/CtJf4dhBD6EDG4Wvw6n0igCMtdDTp+C71d4lJPxOJJx3dZlgLx+FVmDJKB0jHB/Cpf/xaEJS0DRrgkCnZqwVFYgmz0mLmYEexPCwnaFY3x7ej3iJmXf9x5QButkJVfgSo58SKdp0CNgu1Ehjz0krOAENt74JkMsTqXSD0MOZEFbOEmLkLVn4M/8fQfj9xuOL0xYEN/roVBoI0046Rk9Bpm+E5Jsr2OqprGYvEO0op2xmxEzAzhrsmovggdhuMwXutMVn9UTqJ+GxUvfhLC+9IURImUsxB7mcxxa0y8hi9OQIJVdnM31Z1T6ZVzvknsOtB+jNwkNRQt7k/tajr3horFYbBnaHWkZmYTVEdkJBvjeRRl2kGe2bDM2Ie/xWMwW47t2GoFmEejUhOWViPELzZbsS++5x9nugQ3pJ5DQVymi39zFVuU+4brW05CAEImMrIcH3BDaUG/DMIdy/xm9pa2RgZB+H1qT/YiakpsQ+99aDpHXnGtJGxJZqVFsni2NueBNnBWPx5fm5Kg7ampCrK0fE1lrmoRq6JGL2EEoj7KiLGRvoC3G13G9tWEwr9NB3m3Jh3QKSFO1nENseuLE5jeAuJKvzznkLOGl3GL/Ix2P8DdzFifxIf4ghxdHOnA2cbT1I4rM/ogmnt8RktjOtZSznkO7DiLQ+QmrgwXu7MGDweDXGVd2DuVIkYo0/YwnbNu6mXq3SkbXN3KruRftqjU3CJKbRp06ijpIRfYqr5zKITumEjkLIL538GirkpEXNRBZJ9DcG8K1uBga8CcY49/g2ltmmvMQ0zTP4pxTV2dGWOAw33WDucwKeIQJBgvxb+wgkcBRGOWnGoYjTUix0+HceuKtNk33OfK3EA/JX4j0zyV9KUc2Q1sK+aShhTovkIcnMPQfB15fhcyHQ0D1th3/H2RHTNOh7KbX44m2V0CetyHzFsKMMk37eMOwxpBeCWFjxN+AvFeQN580hAibc+w4bp5MvMnE40PgE1aQFW/dj+hsWAD5fYh/01+sOWnaz0PgoCMsKruoHt6nkU80qy2wQMwevgyNZVky83nfOqYFOZdQYfxmIKm5VFjjNtuOrtrDpCegsf0LkJxEJZVKzvwA2S7NKOY6y3Ud0UqOhwQepoI+yLVoI806Kvok0wyegqxpyEKz8BwV3FwBqTxD3u/GZyOyGFhr3kA63WjGhvk9BDjqt/EJNrmFXqzd/7IIfzG3F3FM4oC8XNFu8sljEenIEthHEuauVP7AxgIjZzKy83zZhKc3M1BO2F8Q/+iUHBcCkzwd6TjmdwkvPax8CFyLcJvI0Hbkn0r2jsRPSDL1kXCZaWVOpUx9KdMf8c/EhNcpAF7GlaTNR8DtzSFNcbRVg15cN0g6p9Gkhzit2eT5KZ45HNq1A4GDirDY9EGVdMtXE8cNVtnZYfV56Va1ePla5hWKsbpjtCWyehbnqSPGD/Fkla7Zpj5YWpYkwg7KasfvlAoSRCtwJ2SGp+I8Q9Pq40y/Dlz3hax+jsyvk+Ug543g8BiV9zMq40hg+RayunFMJZ1+NDe3UcGebEG+i9YwgwqONuFWUzklGOTiEcxE+GgwBECYxH9DLqup6H+hQl9AuMEZ8hozPkGtGaT9M+QOJVwNsv+ErDeI2we/mcQXkmXpIJNmov0212t4xiqz7laefYN7ykUs15wISQiJniD3Sce800CwlClcbLiU6EE8whu9Ug9pNlo3wCVFEOlK8QMP8BeiZPqV4UK61vU8X8D9Rxy+OxScbiT0CWBKedxVYDoPbNahHYKDlyf5GHyF6xKyR/MyLvnWrh0IHDSElYBghvfrob5z7nHq+KNGqeyssFpVtlk9/Lc31XNvfNIh0hKyGtCrWF0x4wQ19ejRnqzVa7aqPz3xunrhjU/Z9cJJzglqxw/QkSBUBCErDOlph9neeZ27tmwp6QgZFybaxQVU0q/hJ5Vaeu3+bNvh38IL2x0nG1tZFG3FuEriUEGH8f/7XL7KsUv8GjnqpVOE35+5oBmp+iRlG4O4lt7LYir8lVw+gcEegs2/xTTrpOl1jTxPuUblCI4jzk8JI2QljmZd8L9p+ZVxnWuaVglyr5UHhBlFc/koyPszx4k/EA6Hacbap/PII6Bk/tVwwi8iX2vJYx7N3a319fUQhtjpcj4NBKLDSA8i8RxjzJwcwt0KMS3Ch0v7WJ5fzbWQlqTZnzSPIE2fsCJ8ACBRd6o85kD7M+627cQcrqswhc23rIR8AM7hEAeJqu/SjJf4bTW3vQgH+7+DgrCEYIb17a6+/+1T1ZknHuZpRPLD9+1dpLoX5smbqJ59/eN2kVaSrIrUtd88WZ1/1hEqi40GfVndinJVdiSo/r7gQ8Xyy3udtKggw6kwma6evEvzyHfyexZytKYuSsWg8qgSvvqXITNZAHoQacY87Dg1m3mGq6VJFJyNJiRah9h2xGHniUCa9aJVNOfmQ4I3R6PRDTk5OQV1dVE0NjWLgDTHpIKrPjw/GdsQhFWJPSv4mfi34CBUlyEranTqOU1L0a7qS1P3VWg+mzLxgIgw3nuunjysgjwoaxowIeVXCPM7tLY1lCsf7Crxq+OgSVazGWJa1xA641Xy+r+0kitEKmV6D7lHkOZUuReHPNGWUi40AlHncZPC393kOKF5xE8RvOTdeojHYr9L4e6ewfUQDiF57dpAoMsTlmhWPlmdfcrhKhyW93a3O2RUP/X9S09lXRpHvfDWp4yNYk8walZzTsL061Ggrr24IVn5YceM6Ku+BylKuKcXLt7rmhZfa7SFdAWUZONUOrGP+G40TZzLUzdUwgaBpT9VmjJrqIRU2tARVK5RfkTO5WgKXtPH9+N+mWkG0EbUISm/rEAgMZkmVEuE9aIQhYStqamBCHIeQGsR0hnny6SCH+lft3Fmqo+B0Tpd3lqalOtpkgr5kY/AKPCgsqefoyG6EE7amemr5AV4uHPFZsTR6FHzt5QbYhXbU9JRps3g8T7+U30/zukM0OKdwj2/ke+MMvhwi38nZ/L9MZqfEJgfrhu/xXjbjmnCygSqhesuTVhJsuqhbvjOaeorp0xoQlY+JmNG9lPXQ1osSaPmv7GEDna2TW1EWjYakxDfFTOmqvMyNCtfhn8eNqS3R1pigH9ywUdoWk1l+WE7eqbi0+PWIFaQSioV2HNUhp4YyeXrTbPRKOLcMDS7neH1hvjT3BmPPMuL6Hmo7ZwgmQYODU5twMcnLHnYs0GIhjeisWS4mi304r1HnU4TFklnaCQZQZteYpB3B2d4h/kJLoEwRKMsIO+HIxfS9ZyQ8wKaZ2+2QkYJCG9pK89TohqcmmM2MGzegSnaZ4NfSDBFM9ztotHwzkCgdhf59wmLGA52P+3ag0CXJSwqsjp0cIm6+sIT1VdPO5xliylq+lvYFJqxowdAWqerXLa++fvLH6j6uJ1+9cQoP3pAb68ZeMZJ41VWJNyqrFHD+qjr0LRQZ9TTr36iaqJRYYimiXbYR6bENHD0sJnpl53R50uj0fjNVHSxk1xNtofvDu1uJg+3cS9aA/C49FjtzhNhMWg3QUgQa0BixGuoohIgw+0WmPIUjQ7Zma7hXeaTjGvKEqH5nZvhBTG7NGG9sWTSnBKiJm+uEOoblO1e7FFrM8I3d9mutJuL2D4/MaJnOiPOXaM0KyGwgPhnuvSHI9NTXzdFoMsSlgxWGNoPZYCGwTMLFvPaNHpvmmBBXeNvYJ9uKi8roupi1WmSEW1rYJ/u3hLJ81/9tB2yEC5x+vZQBTkRVVUf9RYQbJJkBz2o/DQbvDaSTwxkzZmEmL+KqNraWtE+HuDA+Bs4nnOasKjQ0hS8E79qDuAwopkcyr1oPtKMEm0l04lf2hHOi5/2aPsCds90xrbMu5auya9UarG3YfhPu3fJuZRRys80B2MDhL0sEDDfoinaoDmbjtHwwsetoe9euzMybWZI9VayaIyp3DfAFHuafCy0awcCXZaw5JX+aNU69WnpJozpjetgy8hYjE6sZYU/vzILzcnbtaR0g1px/9YOyQrQBSRklZzX2HKa7X1CD9kHlhXHJiLTbZIOO88ZXN3OIRXZd1ScxpXHa5pkNE+Mz6lQfnjKKxqXN4QB+Wkn70f39B0RCLci477x5W6BySfYzVwM0bt5gu/G+40jZdyn40NAOzGObyTusNRzRDnP0Ox7KnXvSPNKjPftNEllJLNvLskgQxh2y6as8jsJ4WaSPCtTyDi6dFHjNFWXQVq7I+qrFhHosoQlr8PaTTt5LdIvRosgNH4gpMXX2/OW/yJh3eZdeySLl7GJPaxxeu2/r19Pz9qT5GimHwcCGY1d5wrGN0lzL7Ni+EH8sxQlXZ3g0neoIxLeb3bRExjABpN43o/AmaEJasjuSuhuxE72Vit2oExtSMTQq2kygDP9G2wj3VdarpsNmpsVYPc+g3N9wuInMY+CyJ5F7jIRnjFeE5udN31mh+ed/CeJphNO+Te+zwjuXTZ+3vheAjX2S99TzneAWD4K0mT1lGxOQzlQ8ZMO/MAk3ZspYZZlZWV9XFUlHbfatYVAlyUsKfjeHHm+N2W19aO08pyvsbobEjmcY3IqnNiUrjLNUJQF9P7JtQxLEOLoy5Hp0mQlntIDSLf/c9S/6alATGkxLkZb+YR70dbyqVwXkY6vYTkwxjwIY3UqfDMncyqDNxfyQGpfd+Rfh3zmJnpOJmc/Iumm7pucqPBinJd8Rzl2oHX8hfMpVP1unMWdicw4rdbnyMvqRMJgArXTDQIYLx8GmrxC2miXngMXN/P9ZiVrr4mWetzsSYgv02Vl3sg1yRSBSabz86Yikcg74PMez49JBSgGw2+RLzRFr1ODwalsratcn9jr0ZDvh6xaNORnJqSv+aQebCDIy5agVsqZCsomqA3MCR2CQ95buqj3iqz2JkyF/4hu8F9hu/opZTiCeKIMQgrOD7FbHcutNOmkyXFoI5kNCItnNRDEHZxlsCSalWhf7lmMvWL+oPMRY5L6o91cQhjPIEwaLDlt3kM4CCPtGoHnCqHAC4r1t2QitTfGSN6xWsQ/BenfSeWt82OTDvas3dmiMp9M/BjnzZDvLWhyC9AeZyPrGuLkc0i5ZOQ75XZLGbmegEKkN5HVKDyiepAw6znGkdcpnGVMmu8gLONCmpndkSsDQTOJdwD+DAo1JyLLDy+/6xT8zyH8y3jSwrem4XdCOgAX3J+I/3TCvCHDHri+HW+M78YQzjKU5GLyIva25WDKMBJHPhBSaDQx49FwODCvro49xLVrFwKduncir/+UQl7671PSRhWn+bLL3L+cSEgdNmqgGjawJ++Oq8qravlq7q40zcds6iuyskJBNX7UADV8cG9l8sqVV7EhD7WrPc5gy2jXtT+oWvfOU+0JnxmGeKtJZy1+ovWEOUtllmMkB939aixHhEMcXfOygJ85H41FmnvpGsn9Jhb2g+C8wY+9eMbIc8Xocq/iTuUaP5lXqJ6m0v0askw3bfCTso7lOJpLeY+k4KKhjCee5OEwDiqqYs0r9Rhk9XtZkga/tKMnkMnL7lF4SO8aorwyHM43pA95ewS/HZFImJHrUkxVwH0Rh8zFkw4CIYRhHBCjt1DPcka3/xVCrESrYW6keS3hJLyQgRxSbsjZnMgI+a3Ywz7g3nN8AM6EzG6CrESelEPCytGb8GMDAetVBoD2Rd4tHGPwl/fND4PWZI7lHfqMsshRBslWEU40L7EL8o4aDCExj0D+CdxTDld+O8Hkd2hkpVxr104E5Ot3UDgZR5XDvl0XnHGEOmPaeNT3kFq+cqO67/HX1JLPN3So+Siy8rMjavqpk9VpJ4xTOblhtfLzzWrOY6+oxSs3MIRC3ud96hgqZj9HBV2ZSLjYiJzDqCgDqWtSSfyPEJqQW849ldNcjTb5EteNxxXFGbD4Dyq4aGUnow2M41zMAMhsrsUovxGiWkSFm9+YbAgngyCfgkxCpN2fWwjTGxFP+m4F9xXEW82zDxnr+R7mNbSphk6al5YV/g947RziDuCpvI+s7e6KYd6zx9XV1a3HzHabZcUYsOkclVFOIRYhY8Z6GZ9DEG8Q1kuD8jIX0nk0+Zz/ux29qp7GKISRdsilGe0uxMMnIf8ZRUCaGagMhRwUc+cNHsgh4XwnYTiMrSmPWlaAeBBsysjTieR3NGUrBNMImK4iKmmbbwWD1osMw1jjC9Hn9iEgP3qndSVTfjjQNBJUrHQlbbYsMp2mOC9bXfiVo9Sl5x+n+jF0QVwsGlcL3lqm/vDAi2rRsjJlBfy63qwYz9MjK4Y9fPtrU9S3px+v+pbIx54qx7itl15fov7voZfU+0vLWFaw9VUgDCuoHDs2e+Mbd1zpCdjzf8KOeWgropVIweRenPQ+VeC/vbq6WoiLJkirLpewg0UGlSybClhN82YTpCKVO9pKzGxsNz2IJysj5HIEJF2OSiqkVOJ0E7AFGQZG5/5ob0J6DF0zKuPx7DL4TvLcgBjgxCKUMqYUOQK6R1jkcSt5hHDSa11x6Rm9W/sYS7M2s2kbJg9iq2tSH8iPzXARKYeZnZ3NEtT+WmH47HYuZClhMmXK00J6NQcTB7uXy9xEowIi2wAukLCsiqFdRxFo8gN1VMCBDN8ewhKy6pafoy5l0vMl5x2renSXltNu59K0e/nNpep3c55THyxb0ypp2YTNQzP79tePUVdcOE316imtlN1O0nrz/RXq1vueV+98vLpV0tqLhLU7A/pKI9DFEWhbpfgSA9CWDUum5nTPy1FXsarCt6cfp7p3y2tSGr56aiCrOPTpUajWb9ihNmzdxXeWhZcbUbnIKszJUt/66hR15UVNyUoEiy1sYL/uqj8rOWzcvFOt2bzD+2RLGo3dF7FhNZal7zUCBwsCranNnRoDMYr3KMhRV0yHrM4/XhUUZLdYHiGaaVPGKOwK6pZ7nlEffMZO9hgcfKKRqTndkfWts6eoS2ccr3oyAbo1d8wRI+hSomV277PqrU9XN5DVWjz9TCOgEWgdgS5JWGL4kE2Wxw3rp8YO76+Wr97UwBjSEiRhev2OnzRSrV63Te1ksQHRi4S4xCh02LD+asKYgaps/XZVytGWMyDB4yaOUMsYab+zurapcaQtAR1/LnasAeRXbEkYeF3avlYkFLLexr4idijtDiwCJr/PIXSWDCYbNratJdiyyg5sljpf6l2SsLwGGH3jW8qr1F3zXlZiW2qfoykItSUJLxlDtCyZS7gVWbPpUeSFa58oQkk+RDvz8tPuWHsWEGPuUeSNTUm9njox8NL+dSLsQvPvSNyfhJWLAbuQvBRjHBeDoRjSWbvKrMQ4LkxPm/vgcxAUS8jY/wYWgyi9TSfDO4zS+DfgkB5V7dqJQJckLL/sS0SzankeiB+s4RlyYnxMujkoD4V0Plm9AVmZnVYNozV714ysZsPtBU86r5gOYss+gTIGypsaImLplGfAWftJds+zksumrnHGGtmHMgRiGHKKoGwZ1xWAuCo5qiDV5YyTupVn3pCFPU+r88Vkg42zICs2x/DzbowOhWruicW8mQW+pz63gUCXJixLBoQyQHNvOG9EvLQNv6SOTSjehhBuokL8J1mclJHN9qqXGVE6dClLLTOqvJ6xVOoEmqKDICoZXiFVU9ZD5AeAtsTD9ZbHmcPlQUdYKPyyWYZ8ObwXkutqiL3xMAiBSbtWEOjShNVcuaUWOTQRqTz06jExWUjtCzhpbu4tWV8gGxJ1B9oL02cs+ZJnEtYXFNtqdIZBhU9j5P0PCHUsB6PuvWVhGChqLOdemjuy2N5xDK4ciJ+MvmeO38Hn+G3YMzI4BtruR+mFqBZyrOHQrgMIHFSEJcQirhc758hI913l1aqypr5Do9x9bEWWHD2Rlc267rvKa1R5dV2yd9APdEDORkdtIiHWKi+iySa2JodBkhKfuX9tOzSrI1GibgQG5vZ5jopo/AUS/zPjIlfiU8WRR7gLCfMfXMvXIfkjcJHhAkVFKicez5VR81YwWFNfXu5pYe0ZXCkEKJpLpiaZXVCgwuh1bgfkeHEYtMpaYrVxFk+QAa81GXls6VLKJHnIHJgbIv2cUEjFt21La5NLGAF/Mya93oSlXImlnFsbVJuXn6+CiQS7BARr6yoqvLmSrYVHXNpF8vJUjuPkAH1NjLgSz58Ung7UGS8OGsJKGr8NNWX8UHXWieNVPoNJS8u2qL8+/64q3biDaSbtbzomyQqVYsIIdea0caoAWWVrt6on5i9SK9dt6ZCsL/LSMPK6ROxF5If5dKbMKVQM52B+X7ukZvM2M63HGIcxnMnDrmg/cfzEQM+644m3OFe2JCk/P7+4pqb2Bp77ZCVBX09WSiXale82I+tRJmb/FA8hFZ9YyGVkEHavw9B0S6qq3O7UKRkoF4xGA5XBoLGZPC1L5SNd2ZiONAw/prvIXEmTjVJVPmbKctKFJFURGt/R2NFG1tR4Oz47yGHqjruYOBi5mxjz2MQ1MJmpPSyh4/YiDiP1o8z9C9SyQC3LGJtrbNsEhwZTaMLEmYLMQtJn5x7PXigzAxbyW3xCT+BYnp1QU+P2Rl51dnboAfwH4ce8QovyuUHiRBzH6oYR/hnylEHg+azuUDuJ/PQjP71raxVTpKJFsVhgVzI/7mp2NXpbNgghXnOOnY6syeA5sq5O0otmg2U1GMjKF8tJ70UiiXbXad1BQVhCVmJ+OmXKIWomI9QnsS9hgDFXlZW1qqR7gbrjwZdU2abt7SIaXjyM70pNO2KUt3nF4YcM8mRVoV31L+mm7njgBbVi7T4nrVwm7J4M0ZxCRRnFUcJk3rC8hVQGpq20zlhMpRlIBZ5B8DN4kb25bsSRSKxoIHMA1Soq5d8Siby7W+rFYmWCY4hzuqSZcpCKeSfXmWTlP9tAHucgW9IQrUscZsHElfifSR56IksGyklngfxUUcrDahLGSlaPeFS27cKvloNlcezpNOPP45KhGw5ahJIeUTHoSyU+FU6SOZH9uRY8+Lmcap5/SkX+IxX2afx8wmTcXXA0BH8jXhC217tK+gbLTnuVmvXsne2WZb9CHu6iV+9D4soSMr3B7pfIZNsyJ5f0JZ0ACWUhL0ga/8q9YJPDWexUEIy6jvCDSEemLoUkDvO5hUCFsNLOsmpOIN6PCdc3lR80Ny8/QtiyQxLrkcVehpTv5LdfkY7IBfkaQr5mcjmVMg3iLOnLVxjbmVNH3FJZdys5NxPfTuq6PGElycpQJx05Wv3w8tPVoaPkXU66/Pxsde6ZR4hWAmm9qNYyyt0b8OkHaHT2yIrv4XETh6sfIEs2ZPVdXm6W+hq78lBF1K1z56vVG7Z503ykhu5ll0MF+haV6Spe6kNJTn5DtrsyWZHBWxiOL39rLq97LFb3A8JeRGVAqzE2c/yFGFXImoq/yMTfRfupXMcojkd5lqEFJGWT3tcJm+unRF7WsyTMq/59o3NtIhH/DX5SgXytjTqkJpDWONLfQXwhHBuZpC2rRBj5PGPfQWcQZMTaV4n5+NN8F23BJc9qKmGkUgrkvZD1S86TuBUNQkgpNa3Bk8Omq0Yh2tkSKvrnPPMcv6ekJSTBTs6Cg0emaEtuX66ZUykrLhhDIFRJ5xp5ztgpG1vUeuIWI3Mofp7jehpENJHw5+KR+tmNclZ6rnCc4Fb8Jgim/iM+LCxz07CJDKY8l12pjWryI3FqKZdoZSVcM77OW/1hOKQtTeCfc0hZxeXEYglIUV0h1xzVHAuRszOVJhqhKoBM+Zh5y+9w6pxOXqBO69qamuOT1aloVtdfdpoaN2ZAk7JKU1CWh8ljY9WNrCq6ZWeVp2tIbcp0Ikuq7XGHD1c/vOIMNZkdnxs7GQ4xdFBvpvBEVClNxG3YyERMY1kSbw+n5hhoCudRoX6JBDQjTyPiy+/8gXSeohJ9hv8hXKcqq5fS03xhF8kVjtaCeznPf0C4Iu7rKNbvWK30j4Rh7SlrC36nc8iXHTKSyu6teiAEkOlyKOssPNCMkg6ZLFznzOGucVg/iGhWYh/zyY8lDqw8sIGsnMcl/5RrIWX4GD95LwdzCHoY7Q16G52nuYc7nNWYuT6mwo/lfiCHOPmxenO8QDjI130DGZKeEIr/jsu28h8j39OU8BdhrMRgsdOQeom0n+CYz/EWS/Fs4LH8wCktxRjMe/Is4TfiB5k4H3NPU1OdzL3Yr3DeEj1C9ow1M9ZziIb2Lqtp3CvhwUvsccdzmBIatwb/+zn7eEC8/DymIcT0D/Ihu1e/wOP3iSJkOooDDVCW13EH0oKnnAmP/CH0Iwj3a9KUcW/iFti2Mct14/ORyfI+xongm4/suyAtIcJO6+Tr3CUdLyYbPxjqtGMOZTec0xpoVo0LLJuhTmclh+5Fed7E5SWlGxuQjMgKs7bviUeNVjMvOlEdcZjUg+ZdOBRQ55wxWWWxlM1djy5guZn13hspNWovuO68fNeTHanM4ip5eVnoznmc6xgHRGLw8npNJnnewNFsGCDNBuKnXmxjKc2tuwlEJUO9sePPYGsSA22W3OPQfrxK4n/JPU/k9IzHE2my8jyVIQNC22MkTwanhpH2E9w8zyFEEE09oFKaLFLoraeFHUZY1h2H9pLNpVRQ0olTia2llFMIIOWMxegds6Ch5XhAAtZIFvgbwDVaT9JBfFKeTMc+h8bNyNuCp8gWzYWfyn6eDwPlM9BCPZcHWR3K1XscQsirhFkcx67hWvKF8zbxeJvHj/Ibif2tCOL7nAeCp6xf9jx+/8Z1K3UuwVI8Uga1jqOWQ9KCcCU/gZFcT+PAGWxIGx/B/pASToh3AmnJB8hzvPbkS5YMiq/lJ1nFNR8SYwTN0x1+mM56bgW8zlok3lZqpIxZl6kxlzPxuV/fbqoce1Vb7ujJw9WllTXqf++fr9ZvKxd1BFlSs5SaMmmYmvmNE9XIoSXtknUcW9jHWY301rnPqdJNTIJG1hd1VKIjyU+6AvISss9e4h/IFbISV0OlpHIkbxr/xw5zLHHkxU85h4qfJCvOWdjFqBBOxH+KrG1cSyVu4PhKC+HJ1z7TpTWFTM82roUoxAFOYWEkUl+MbDQq6YE1qOhpkZKnxulJZU47iPt1KudHaQ8VR7MIvJqJF2FEY8p0EHEMrdRzOXRi5EPohaQv4arFVOA7CKebf506yw+6O4DXC+f+L+Txd/yFfGXAbCZ2cp0ZntsmTshtWco3N5Wf7uQHu5pbKe9iyskqXSX+DZzGh2L3Q8Idy/phPweyNyD7T/ndHyCs4NeptSspb5ckLF4ur41A5WRj1E/V869/SlF3/6BS8OacxMM+wFhTPmq+BCq/wasp62A9//on6plXP+ZZ+2TJGC1IJi2ruTQ74kdT6FiaGSIw5Rxp3shXPtNlVpJMf9EaxWaUEd/oQ/7O4YVnSIMzGLI6n+e+dkWlc+chwCfDtCwqQJQvPpUk07kF3Mn71Mg/M0zTa5myArRoCNWj43GXZp0hcnJJW+xLvhPAWwUdGeV+4IyzT4i+VxMZeXl53RjKcRTYjMe+NZCAjM432NnGHeO/A6nIvAmtuirI9i1CCFmJ6xAOySh8NbKy+jKdip5OZzT56U9ehChlbuhhDfOze716NNX3WGRwPa9vv5ScXoS9nLf2ZIz7S2gyvo6cF/ndWnw3/PS/7OcuSVg+6G98tFK99sEK/7ZdZ187QePfHR7PtxavVm989Pluv3ZeibwGstoZr5lgvHMNdkIWLWRzc+Ga8fO8eOl5+TPKxcgMhA6AqOjl8mxAvhaxnnAvUBEeJGIDTSYlm3RlvJe3YavnRTmHYBcuxC69PRWmrZNFRaJCOTMJOJ6yUNkMsQfR5POMyeG2BDR63qBgjZ61cJvVn14zmX95OuUfRvrkX9VzvZNr0SI74oQMvhAhyORomm1Xk5+p5AHy9OxZYkCnuerlraX8fIIC/wfIiV5Xl9/B+5HFDkmZvDX7j+O3Pwr5NyH/k5aEdAb/LktY8ikVDaejjhelWSca1p64luTtiSwIIq9RvMb3jR43uW1coWSqJX4GWpW7BtJZzDXGYPtdiOQlYpc1kZD0oAI5SwgrlcNzlHNAIFB3GHYVidemQ7OaRJNrFjKOSgWm5814gXwwlMFhJwvzBvyL2hS05wEiphkXe961iBCtTux0L5EudqrEBmxCZ3IvR0fcHpBmWnwR8w1/DB4yyFbIWpqHf+Mald7ZRn4u4P64dOiGFzGasnPQljfxeTyJOKyr7w4lCJqq54r5f04i4Uhnwo84GtgkvRCd5F+XJawvij9fpLQIvnjp6wN80cAQx1eVcURer1Mmm7aYWcqBMTizBEYpTY//gCQ8mw3PKxh+sIYQGzlae6kd7HtPQjinEy7VSyaDHN1vwTFU+DZXILD4mFxMej5ZMU5I3Y3R/0/I2x4Mqj6JhHkV1/uMsNA2htOEo9nkNUFJSi0iD7NY417sB3XsJi3beXWUsETOHjnp6QO/6UT2NcsX6RC4iZ9hNX5R8jOC/LREWFnMVggwNu5RPtOvQVys8W9N5nc9E+KSjgZ5J8Qki0brdRJUcN8pnSasZn42tAtv+68gw4sT2E3FeP5FtgNrJok98WIYgFqZSTi84OOpeGNQ86WSieP3NAbxonKZdMRJkxlvLL1QToInqd/dKcJvA7aNRX74jLOEQfvKEJbxkDjzsWN9gNeRu72Nr5hmNZufqofxo1nVogvTTJ6UUZZyNISHCL1WYhhGhHQTqTx6MqRA6XJ4Pi3kK/XMP+0GIumTvoesJpASNrPUA1ctpAPjDf+ec6tG/oxw/mVatu/RxllIJDPO0dxn745jPAVZLfbv0T7RpjOD78YDgjqR8WFnQ3oPgSOzDexSfrpX8P+MMv4BGZ4mjgz5MGXi6ovvNOdOnfl9gbI0I4vYsEJGsvdlqeOdjKV6bdEKtWYL03c8A/q+SLV9MvlqvsqLeD2hI8kYRgnjfH7Iizob4qnkRR1JvZ7CS5oWCKmJXcZzENs7DDr9jK/uoUkfg00n3H/nxb4PGUsgv1288NkcbGihRtt24J8oG+tS0RufaF64t5PWrTzwKz6DKZ3rMQB352v+EjI30PSrIF9hCI7tsNyeyH6X8EKaviYhcpm/Z5GeTZOmVyAe3zkNv3x5II54uQz6LMYIXS63nqfX3Z+6Sp6sBnfN+5l+GJp+OeDg33I2BspUJwzw21LDP3ztzw/DMAevskvexQmB7gY6+awxqXoBm/vHh6SIDYogkp3VKVl+880LTplHSYcAm6zKRiJo0s7EDIIHE2+rMymP7IF2MvczOYNBHz4iG0UT38U9Y9Ya2NXkgyBNzU7rmvuRO01h2ho42tGCyLrt3SCry9iw4jssqzz1qFHqsEMGql7F+WoV8w53VNTsNU1rTwaOYlvaCTFJRRqSKptsWzWcesPUEmcKL+jXuB7AM/ldvcpExaCn0txMJayDNDbKO42ffM2lN1DCDCeeVIjRkMlhkMYpvORfhxfONU27jIqDDaV5xzM2Mw3Qxa4GIVPsJDiD8UfueM4j6dWfgEw5xK5yNmHOJP+M/XJkXNKphBmdjCN5MfqRz96mWXcc4S7Bv68ISz1nOovDztRWLWeajLLqgbqYY3DquVTgXaFQgGEetpCaJZWcs9iDDvHDkKbsBLQYGRUQVhakKnYh76NNnkuIW8hzWRX0fPxPIXnRsrw8kCeGfVjY/JzVEFsRWB7Do3N57mtiFC2wmGW2HeILCfnExiWs4gQZuOnO5DLoeaBNWVY0jsyxjhPehGjZWo3fz0/P7QdubLlm0ovqUFaDD9HuHl7yE2LwquRnCeX6Ks/RWF3WJKuFwAK9iDeJ8JdyjOUQYmMRReN2wr/Fdad1mrBSP52QVTHTay6HqC67gLFbfYq9FR0KmL4zckiJKmAfwuWy3DGkJWOq/Jq0p7/8nhAWadVRqbdyHsVRwkE2vEo1lPNoVH6mgojhWkEY6SzKBqAMMkxQSd2PILZV3FMEbxyPkIy8zGhI3qBKXnJjIvcjOGdRqd8g/Dvct+TikNISKsI2wktzBq3BIx/RAAenZGJL8Za7EeIgHfc18vEh6XMyjyQvBfiLG8QhzUt2YDZ24C+9WZRLnPQeymakBtNizHIi/pR7CGO3lgbhiAY3GKJ6DxLoCWnMggBOIgxkmHbYpdyBPP+c0f30rFmQvYclGEj+jcO5FyICX+N1rgUfKZe43sg7HJJYwOiACyjzN/EbxMFv4DlvBDqEcBia5WrOG1L+qZMt265Jnv2PjRAdtiYZM+W8yu/zPvmR8vfnQKZnW5Pf4liu+3J+laMfh094Eu5Q0nmY8oCxl2/RSg8HC8rhnko8+bhByNKRYjyMjfBe7oVMO63TTUJ+OtluvrtsBXbecWwycYIqLmqgnUNcQW/0OmSg5j7xmlq8Yt2+mifY5ovEi/0SLygvrYmB1h3JiyiVihHvCiJy/kFFXcyXfiz30jyRpgFzBI1KwseSJim1i5f895RlJX5UaNnm3bPlCHGJY0qJu5bnzO6PL/R8Wv+3kzRl41B2aDanEnccMvsjswfRpDJzuLITMs09g9UGDOwyNj249nNwVnfycAZhBxKOSczuTsJIR8A8wu2gBY72ZgziWZxnOwjPnEKL5qMthPgmR4YjBciJZmOYcxDNT37EdzMCyKUQQTiRCEBiCVnh4X+AsoL8MaXGoMnnUnaFFmqyaav7JH7n0WQ+jXi53IvmthXNCgN4gMGt3riv+SLUd/iJ/DzCSP4aO/mNbiGM/B4Qokc8MndyA78p5VbruP5Pnn2LfMjvCvm7MpcQsjHfQgN7kWa6TAfySIiwfIDS62m9RLoQmNsLP/ImZGfECIM2ZZSh373Gh+Vp0tjC0amd/Mid1rVnX8K2CieaVR9WbPgOew1efM6xqltxQ7LKjB9l49WFbLwq+w7KlJvWJkpnxmvuei/sSzgM4hqBbCEs7ETW54zxXC5p4X8WJ5dKX8MLW0V95/Be1l3yPOWEoHjJA0OpDL24tlL+dSypso44a7jv6Asu4PWnQrNUszcRW0TKO1aNzI3IRK4nU8hUHMQRPAQNwyMsISmyUUqn2Aqekb/AkeRtENfsuizPElK+OuKIZtScQ258CQ9IMygaXXPvt0sYyDrdKSAYjEphUE865DOxjOeCVX+wROv0hgdAcCZ4xD/lfgBxIJQGRjC8PSfyJf+ZWKceCcbBQylvmrBS6QmxUi4vv/K7juS6kINdpM21KXl8dBTTjazxnEXRkPwIppIf+e0G4d2bchRwLZoWJG/Ioo5lXK+Re45O75r7QTtNob4oYaFpqF5F+eq7F5/EXMIjVT72q7acDFx64dVP1C2zn/N2xKFp0FaUZp/vBcJqVq721Ah0ZQS6QpPQb8p0+HdCfVZ5OWFVF0+ox+e/3+74Xk8i+xw2+31trxRpwbAhT3uD63AaAY1AUrXstDjEo3YsElFlrmEN9mYop3u821ckDLgMV9ilbrv/eXqZYK92OpmpKG0aw9oz7YqIynDcOuUaa9qZpA6mEdAIgECn1rC2q9rtfc3cKzEqnkdZ6Iqn58sjnvaTj2hLTCfpsBMFqcNOhsm4bszEGIoR9FEj4a3x1GExOoJG4GBFYE+q3ZcLq4lXBfuYgd5mOHwIis9ZKFlnSfc2Hfdidv4S5BWIk3mpV4bxmuEa/4AfX2by17qd7/xeDKnaaQQ0Au1EoPMTll9QiKtfKHmHQeYAABG8SURBVKdnwnKHM8joZIbUneI6jC0yUqPCZVGr/eaEpDjQ9uipWYut623bsJ9njZq36mKxTbsW3UNXunYaAY1ARxHoOoSVLvl0q+eRfbpz2ytkqXGuxWA91z2aRuJQbNx0u3PVwWZjWnSLFymCgh1Fq6PnsAx+XIZJfaHjGh8knESpUR3evOXj3zLMQDuNgEZgTxHogoS1G4o+E6/KVmagGwOmWFrYOhQiGYGeNZ7RiGNcgw0GXMbXMMrSi+GZvXwyEx/PIyUsAybPeJUiqOSCkrXMSq7ELrUWHvwQc/wy1zE/cRkQaDrmtvWxmiq16J59MgZmzpw5TDfLi86YMYNBoW27efPmWWvWrIlMmjQpOm3atD2w3LWdRmaIP/7xj7k9evSwyZ+MMTrQzqD8EbV+vZrxgx98GfJzoPHolOl3aqN7W4hvXHSPjPSWY12vcT9aoXKrcwIJq9AOGvmmTc+iqfrR41fiKqcnRNOLdlwRRFaIncmCcLrRoJMBeaI3ycDLasJCDC7rHStZ83iTw5QUU6ZgmKo0FnW3B8LWrppKVVVeWFitFs7ap4Qw+/77T2IFiUvLKys/w2b3K5qeLRrsnn322fDGjRv/pbKysn+PXr2KVpaW3kt53pSy7Ss3e/bsCcz5+35FTc1WiOLGA0la5OUkdu84raqmptDNz/+cMv96X5Vby923CHRpwsqELtUckybZVvEfNPU7n5aXF7Krbh1TPUIR07AjccOJhBKhLDeAdmW62ex56alWjhuNWnY4Zphxh80Xau2AGw05Vr1KhOqjedH6bQu38cV+rEXCyMzH3romI9+I5OefwwoML990000ZKmDTFKqrq0VdjKBdfofBskG6RR9uGmrv+jBv7kwmXJ8fq6xcum3bNo/4924K7ZfmMpeHHSOmRrKyRlXX1DzZ/pg65JcNgYOGsBoDX7bw/nr85GjsUpV/esagzkOo8LP8NqJ/bhxvv96zTMP8BPPaaI4+OWvWrFbJEu0mftfcuX81bftnLCUQVeHw2n2dWeYKvhVNJB5kw7+XICzRcg+Yq6uq+iCSk8NcS2MyOynJVBbtOikCGZWyk5Zg72dbCIlDNCb/mCVdjCn/vZ/gnkik8j3PeuS/itbUvJLKW1qM2Kq4ydS63FAslkcTUiblllbv2LEuHTjj4uWXX2Ztd7dVbUjCZERp8RJN7u1ENPrfrMnwHITapIt2+vTpVntltZhIowcij7Sae6ejaFg9IXjmZ5tvN4rm3YJZy5NICbG389pcHrRf2whkvtRth9YhDjgCYhtidvPxEEFBgnWdrrriitv9TPHsUDoRvs7iS7KESg0TXz8pKCh4UIzyPPtWOBL5U21d3dyZV155mR+HiprFInFnQlTHcOTgLx0E2yHEZ6+44or0agd3z5lzrOW6p8PavQLBYCVpLLz00kuf8uX45/vuu092SpZ1r4o5s0qDMfvyyy8XG6Dn7rn//kMM2z6bjo9BpOcyUbqKcCvpPPgzzVsTEp5OnBI0RyMcDD50ySWXlErEuXPnHhYMh78aq69/6bLLLkvb3x544IFurI7wNdIbh1aXZQYCteRtC9H/QbilEvfee+/tBS5svmqqRCw2eebMmZ6GKcReXl19BnbI00ivJ9pXKbLm8fwDiSfPsfudQtyTmElexNI1O2O2/fyVl122QJ5rt/8RaO5rtP9zoVNsNwJY8vOoWOeGs7KupVl4nB9RCAUiuZOBX6fiV8VO1VMZj3aJ/5ytk8dDYrK57Du+370PPdSvsrr6NrSOm+GO4ZBRIfHPzs7J+RdIRGYPeO7euXPPZfW837My3JF84WqYAH4uu6Wf6z/PPFPhc0SG5I/wZ1dUVKQ7H4Q02V3iPsjkaxziP5w8XUFaP9i+fXtPlvkNEGcyxPA9hp5cTp5YRifpkDuDFeuuhTCG+X53zZkznmUc7oJQfsR5ABsn96DJ+03S/j5xT/LDIW8g2mV3nq0sKiraJv533HFHuKK6+mdoXr+FrLpBoAnkXAnh3UI+ZQUMgw6NmWz5dpuTSAwjv1Ew/A7ln+LL1ef9j4AmrP2P+RdKEe1kMZVzMcTTw04kVvrCaKddTcWfTKX8PzSN/6XiP879Oppe8XmzZoUgr/FUeqIkPpY4aCwRp67ulwGT3Vhs+3Eq5M+p1P8O0bGQnNmDe69z4tZbb83i+Y+Q1ZfNC28m6m2k8SIvjqel+On7ZzSS1RDa+2g5PSCDbTfccINnJ7znnnvOgVBvghRrIYd/JY3foin+nrLkcA527969fP369ZVBx3maWQDdIAbWczI2iFzIR1oCU6rr6oqCoZDXnBXNCo3vf5AzDXl3EOAX5O/fOG+Mx2K9wYClYJIOIpzI+vyyrsZStE0vPyy5fGE4ELgO4a9QlpsIeSN53kC4YwmQh3ZVhNxrKbdJb+e/szToLTz/BL9Nvlx93v8IaMLa/5h/oRRprsgo+QIquqI55S0xIRWabchGUHlDVKoRaBRbaysrH6Dy/ZpK7+4qKelGE5ItuBLr2F2lTDKApnJ6ViQyg2blR1Ta39P8+5Qm1AoILCfKTp5oPoslHBpJmOdDkZ1L5R0Kqazj2a003x6Q543dj3/84xqGEOR4RivTfFfSv/vuuwuI8yPy2RvGvGXdunWv0ZwsgwjjEGkQ+cuWLl1ajv2J9fksMxQMmhDuEpqD3kDb2X/+c0+0n8FoOpX0cHprfkFCF2dnZU2FPB+vCYcfufLKK5eRxhbSjZBGLSTzoZ83/CdBlLL4uTT1JD/drWDwe2Am5PU/NFmXk0+LMPmUsTrbNGt37drFon1GH0iuGKwGXEN+efZzyv28L1ef9z8CmrD2P+ZfKEUZUwUpHSEbMtQmErJQHC0wRo4p9SwV3whlZc1Eu7gJm1Adg0RlMTtFt/4Ymjrd8F/FJgvbIQ7WqVBiKyqkEv+dyu5pI3feeWchFX4smtgOhkKUSlxkVEMWz1PpI5DLL/v16/cjmm/rrrnmGu+5hMl0kj80rEMhEpag93ZCZop94HCaVpPQfJZBfK8JMUkc0h+JnYrcu+/5hnmI9RA0MYNz2n5m1dcPQvvrhczPIbutaD+sx25+k2apGVXq79d985venEyWAu3PRiH9KMMqiHm9pCGDVzmNgaxlaMN74kdZjoTMx2KEZ+q7Opcm4M2Q1WzSyIHsfrd27dpdmzZtKsfv3UAoVMzypb+59777rgG7xVdfffVGkaHdgUFAE9aBwX2PU0XDGUaNG0jlXZ8dCJT5gvj63w1F3IoWUkCz6QpI6fqSkhKvx48feQKVTsbof4qGFoeY8iG3CaKlGYlE2qaFZjYG8ujJszIIz2uOCbnE6e2LJxKPEL8/mssNhYWFYstp1m3ZsqWIB4dCeizn63qkhlGbtdADIUjmc7SZaj8i+T2cJqjcetqQECnXR9vsWY/ztEd5iKyxjOkKQ3BvS362bt3aH3vVSAhwV8h1PcO6hHNqa0eHQ6FsyvsuTT9vNDtl6oGNahh4bTEKCrz8EPQojhBEzOQH4ytcjyW9zyD061k0/15J48Ybb6yC/H4B6T7HszHYz/4VEjxNPg6E1+4AIaAJ6wABv6fJYlAZT7Mti2bXMr/yo3Hk0nTbwZYyv4MA/gvZuZzFaC7L5crC6OPRJESj8Xq/srKywlTiAiox3OSme/C4nhgKhwN4fkyTTZpLxkMPPZSPfWkVRPhLmo93Usl7c5w777HHZIhEE4eMgZBEd2r18v79+++UAKRbKASHH9taecNDFFrNQMji6Fg8vguNx7PFYecKE2Z8PUSEnDUSV5xoRKnzIjkjvwBtKcylbOyQHuOFvCPJGwqo44VLxRkAiYkR/f13X3rJKyuyexKPJdScf3D8hGe/IH83o4X97brLLtsGYZn3339/Adol+zjaPyRPf0F2P+ROF5naHTgENGEdOOz3KGVIRqa8KAhEKqVL5QpVVFXNKq+pGf+9yy/fSG19DI2ElhLbSBUVOUJmXI+hO182fvCaRFRYmx9etpgSJUN6FdX/zZkzkpuL5RrnjVVirmIuzaA/0DwsptlYSpzHIDNSdU1sTlw0dYx0moxMi8q99Mwzz5R8CGF9TtpyMenu2bMvggyOJ/KvIZKBaFOla6qqvGYW+ZGdb3pAsJiXHE8+QxJOQZs6gyZwXbXjLEulWIssISsZ0nCM+BHuKJp0Z0Xr66Ok5zWFxR8t7mgxuEPQH0CIcfHjORtamFL2/qS3ROx3lHOzysqSSfNqwIABg8jvfxYPG5bNR2E5mD5DJNZbNOjb0O5AItCSZn8g86TTbgUBNJM/M+zgQsZTPQuBPElF/rvFJqhUwn9CJC9ynoyt6XKub8fe8zOahT14Lj1/fWCA+9G8Hpwwbtxriz766P7sSOQi4kuv2z/x70XciRi8ZYDl36iwshPOGirqq5DknVTWz0jvdGxRZ2HnuYFKfg/xmpDWPbNn/xpj+E8wir9FHh5BG5pL2kVoUo/RxDoSmaXkfRtEgfkqeBhNzT9fcdllF5O2yxiuHhDMh5IHwj9Neju5H4V2M560ZF/AuyDEx+K5uYtClZUv0Ew8OhaNfkIe30eD7AfRHU041q427qMpNw+SfZH83EVTbiaE9CbPnhg2ZMjtq1atOhpM/kZ+AnQwPAVeZYQfzPMAcb6BUf5MpvE8VB+N/h6ZG0l3OjbAw6N1dZdjw3qCcNodIAR4J7TrVAjY9j+ppGK36UNlLqF73qVCfwJzjKWifhdtZAhfoVkQwO1ii6GpWE6z52+EL0NTGCZEwWoN8aBp/g7i+Tv+QeINxcL1Esd/QVTL8RtE/N5oL6KhLIbMvgL5XE3bLIKsH/L8MY4mZIWfND9fgfA+Jn4BJDeIgaAuBLExxlgrZN1Is3IeMm4nzQ8hAdH62FIraRcSYzdpsdWVu4RDBsjmIe8uwt6O9rSWeOMZ1pHz3RkzqrG9/Qc2uFcI353yCtk+Sh5vBYu1HKzMYYotjTnq5nOQ8qfIYfsrt/eKFSsMBsq+T9l/TH5ESz0esjqfcH1QuUQDJdsGypzzOXLOoel9GQWtJMz1EOyLIlO7A4eAVnEPHPZ7lrJlPUFl+oB2jxV2nK1oKLKx6LVoAewsbAbQhirRQjZiXN8uCci4IzSXX2PGfpAfu57pMmvFH3L4uHfv3j9BA5JmWA3Esp74jCE13+SgnlobIMMKuvFlC/QCaaJhNyqHxDakhlaImCaOuK8R59ucQ5DM9g2bNtVDnA7He2h7KxNszxyrrjby8vOvp1m7CzUrTQJCsGg3j8Ys6x3IU8Z/7SQP6yGcXPyeIk+x7HC4TBK1wuGFkMhayKoI21M5Gt06bHNZtPmeZXAqsCS8ctLbuIB0LiFuwE0ktl81c6b0UMZp7v41atvv0EdZDCGqhGlWKBZXFNnI+pB0L0N2HoeY/3aCz4bvfve76Q4DCafd/keA30M7jcC+Q0CM9hDOFRDmSrSjMlIqQFMRQrsIEvw99rEbr7vuOs/Wte9yoSV3FQS0htVVfskvaTnQtsSQPTMvO1s0FxkIGsT8TuvO+W2d696tyepL+sN9SbOlCetL+sN0lWzR3NyGXe1GbEZ9UecxJblRmnIfY39a9r1rrvGm/3SVsupy7HsEdJNw32N80KdwKyPTI9u3R1RBgbKqqx06AqqxraFoaacR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCGgGNgEZAI6AR0AhoBDQCrSDw/8eacrBAq82kAAAAAElFTkSuQmCC) center / contain no-repeat;
}

.evt-marca { line-height: 1.3; }
.evt-marca small {
  display: block;
  font-size: 11.5px;
  color: var(--evt-texto-2);
  max-width: 36ch;
  border-left: 1px solid var(--evt-linea);
  padding-left: 14px;
}

.evt-marca-app {
  margin-left: 12px;
  padding-left: 14px;
  border-left: 1px solid var(--evt-linea);
  font-size: 18px;
  font-weight: 700;
  letter-spacing: -.02em;
  color: var(--evt-pri);
  text-decoration: none;
}

/* --- quién eres y con qué área ------------------------------------------- */

/* Tres líneas —nombre, rol y área— y no una píldora: en un aplicativo acotado
   por área, saber con cuál se está mirando es media respuesta a «¿por qué no
   veo este evento?». El menú es un `details` nativo: sin guion, y se cierra
   solo al navegar. */
.evt-yo { margin-left: auto; position: relative; }
.evt-yo > summary {
  list-style: none;
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
  border-radius: 12px;
  padding: 6px 12px 6px 8px;
  background: var(--evt-sup-2);
}
.evt-yo > summary::-webkit-details-marker { display: none; }
.evt-yo > summary:hover, .evt-yo[open] > summary { background: var(--evt-linea); }
.evt-yo-ava {
  flex: none;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  font-size: 13px;
  font-weight: 700;
  background: var(--evt-sup);
  color: var(--evt-texto);
}
/* El nombre y el correo, en una línea; el ámbito, que puede ser largo, crece
   hasta dos. */
.evt-yo-txt { display: flex; flex-direction: column; min-width: 0; max-width: 20rem; line-height: 1.25; text-align: left; }
.evt-yo-n { display: flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 600; color: var(--evt-texto); }
.evt-yo-r { font-size: 12.5px; color: var(--evt-texto-2); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.evt-yo-a { font-weight: 600; color: var(--evt-pri); white-space: normal; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
.evt-yo-a::before { content: ""; display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: currentColor; margin-right: 6px; vertical-align: 1px; }
.evt-yo-menu {
  position: absolute;
  left: 0;
  right: 0;
  top: calc(100% + 6px);
  min-width: 12rem;
  padding: 6px;
  background: var(--evt-sup);
  border: 1px solid var(--evt-linea);
  border-radius: 12px;
  box-shadow: var(--evt-e2);
  z-index: 30;
  display: grid;
}
.evt-yo-menu a { padding: 10px 12px; border-radius: 8px; color: var(--evt-texto); text-decoration: none; font-size: 14px; }
.evt-yo-menu a:hover { background: var(--evt-sup-2); color: var(--evt-pri); }

/* --- pestañas ------------------------------------------------------------ */

.evt-tabs { background: var(--evt-sup); border-bottom: 1px solid var(--evt-linea); }

.evt-tabs-fila {
  max-width: var(--evt-ancho);
  margin: 0 auto;
  padding: 0 24px;
  display: flex;
  gap: 4px;
  overflow-x: auto;
}

.evt-tab {
  display: flex;
  align-items: center;
  gap: 8px;
  min-height: 48px;
  padding: 0 16px;
  font-size: 14.5px;
  color: var(--evt-texto-2);
  border-bottom: 3px solid transparent;
  white-space: nowrap;
  text-decoration: none;
}

.evt-tab:hover { color: var(--evt-pri); text-decoration: none; }
.evt-tab-on { color: var(--evt-pri); font-weight: 700; border-bottom-color: var(--evt-pri); }

.evt-tab-n {
  padding: .05em .5em;
  border-radius: 999px;
  background: var(--evt-esp-cont);
  color: var(--evt-esp);
  font-size: 12px;
  font-weight: 700;
}

/* --- lienzo -------------------------------------------------------------- */

.evt-hoja { max-width: var(--evt-ancho); margin: 0 auto; padding: 28px 24px 44px; }

/* Al romper la columna del tema, la hoja pasa a ser de ancho completo: el
   centrado del contenido lo hace este relleno lateral. */
body.evt-app .evt-hoja {
  padding-left: max(32px, calc(50% - var(--evt-ancho) / 2));
  padding-right: max(32px, calc(50% - var(--evt-ancho) / 2));
}

.evt-hoja .evt-tabs { margin: 0 0 28px; }

.evt-h1 { font-size: 27px; font-weight: 700; letter-spacing: -.02em; margin: 0 0 4px; }
.evt-sub { margin: 0 0 22px; color: var(--evt-texto-2); font-size: 14.5px; max-width: 70ch; }

/* La fila del título con su acción principal a la derecha. */
.evt-h1-fila { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; margin: 0 0 4px; }
.evt-h1-fila .evt-h1 { margin: 0; }
.evt-h1-fila .evt-acciones { margin-left: auto; }

.evt-acciones { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

/* Dentro de una tabla, los botones de acción no se parten en varias líneas:
   la columna es estrecha y dos iconos apilados se leen como dos filas. Que la
   tabla se desplace en horizontal es lo que ya hace `.evt-tabla-caja`. */
.evt-tabla td .evt-acciones { flex-wrap: nowrap; }
.evt-tabla td .evt-acciones > * { flex: 0 0 auto; }

/* --- pie ----------------------------------------------------------------- */

.evt-pie { position: sticky; top: 100vh; background: var(--evt-pie-fondo); color: #fff; }

.evt-pie div {
  max-width: var(--evt-ancho);
  margin: 0 auto;
  padding: 18px 24px;
  display: flex;
  gap: 8px 24px;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: baseline;
  font-size: 13px;
}

.evt-pie-quien { display: flex; gap: 8px 18px; flex-wrap: wrap; align-items: baseline; }
.evt-pie-ate { color: rgba(255, 255, 255, .72); }
.evt-pie-enlaces { display: flex; gap: 18px; flex-wrap: wrap; }
.evt-pie a { color: #fff; text-decoration: none; }
.evt-pie a:hover,
.evt-pie a:focus-visible { color: #fff; text-decoration: underline; }

/* --- la portada ---------------------------------------------------------- */

.evt-inicio-accesos { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr)); }
.evt-inicio-acceso {
  display: block;
  padding: 20px;
  background: var(--evt-sup);
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
  box-shadow: var(--evt-e1);
  text-decoration: none;
  color: var(--evt-texto);
}
.evt-inicio-acceso:hover { border-color: var(--evt-pri); color: var(--evt-pri); text-decoration: none; }
.evt-inicio-titulo { display: block; font-size: 17px; font-weight: 700; letter-spacing: -.01em; }
.evt-inicio-texto { display: block; margin-top: 4px; font-size: 13.5px; color: var(--evt-texto-2); }

/* --- fichas de recuento -------------------------------------------------- */

.evt-cifras { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr)); margin: 0 0 22px; padding: 0; list-style: none; }
.evt-cifra {
  padding: 18px 20px;
  background: var(--evt-sup);
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
  box-shadow: var(--evt-e1);
}
.evt-cifra strong { display: block; font-size: 30px; font-weight: 700; line-height: 1.1; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
.evt-cifra span { display: block; margin-top: 2px; font-size: 13.5px; color: var(--evt-texto-2); }

/* --- tarjetas y bloques de formulario ------------------------------------ */

.evt-tarjeta {
  padding: 20px;
  margin: 0 0 16px;
  background: var(--evt-sup);
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
  box-shadow: var(--evt-e1);
}
.evt-tarjeta > legend,
.evt-tarjeta > h2 { float: none; width: auto; margin: 0 0 14px; padding: 0; font-size: 16px; font-weight: 700; letter-spacing: -.01em; }
.evt-tarjeta > p { margin: -8px 0 14px; font-size: 13.5px; color: var(--evt-texto-2); max-width: 68ch; }

.evt-form { max-width: 100%; }
.evt-form label { display: block; margin-bottom: 4px; font-weight: 600; font-size: 14px; }
.evt-form input[type="text"],
.evt-form input[type="url"],
.evt-form input[type="email"],
.evt-form input[type="tel"],
.evt-form input[type="time"],
.evt-form input[type="date"],
.evt-form input[type="number"],
.evt-form input[type="search"],
.evt-form select,
.evt-form textarea {
  width: 100%;
  min-height: 44px;
  padding: 8px 12px;
  font: inherit;
  color: var(--evt-texto);
  background: var(--evt-sup);
  border: 1px solid #c3cad2;
  border-radius: 8px;
}
.evt-form textarea { min-height: 8rem; line-height: 1.5; }
.evt-form input::placeholder, .evt-form textarea::placeholder { color: #767676; font-style: italic; opacity: 1; }
.evt-form small, .evt-form .evt-nota { display: block; margin-top: 4px; font-size: 12.5px; color: var(--evt-texto-2); max-width: 60ch; }

/* Los campos cortos caben en una línea y se apilan solos cuando no. */
.evt-form-fila {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr));
  gap: 14px;
  align-items: start;
  margin-bottom: 14px;
}
.evt-form-fila > * { min-width: 0; }
.evt-form-campo { margin-bottom: 14px; }

/* Casillas en columna, con el rótulo pegado a su casilla. En vertical y no en
   línea porque los nombres de los ponentes son largos y desiguales: en línea,
   el nombre de uno acaba al lado de la casilla del siguiente. */
.evt-check { display: flex; gap: 8px; align-items: baseline; margin: 0 0 6px; }

/* El icono de una sección se elige entre dibujos: cada opción es un botón
   cuadrado con su radio dentro, escondido pero enfocable. */
.evt-iconos { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 6px; }
.evt-icono-opcion {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-width: 44px;
  min-height: 44px;
  padding: 6px 8px;
  justify-content: center;
  border: 1px solid var(--evt-linea);
  border-radius: 8px;
  background: var(--evt-sup);
  color: var(--evt-texto);
  cursor: pointer;
}
.evt-icono-opcion input { position: absolute; opacity: 0; inset: 0; margin: 0; cursor: pointer; }
.evt-icono-opcion:has(input:checked) { border-color: var(--evt-pri); background: var(--evt-pri-cont); color: var(--evt-pri); box-shadow: inset 0 0 0 1px var(--evt-pri); }
.evt-icono-opcion:has(input:focus-visible) { outline: 2px solid var(--evt-pri); outline-offset: 2px; }
.evt-icono-nombre { font-size: 13px; }

/* El árbol de ámbitos: cada uno sangrado bajo el suyo, con una raya que
   dice de quién cuelga. Lo que no se puede elegir sale en gris, sin casilla. */
/* `clear`: Bootstrap flota el `<legend>` a todo lo ancho, y una fila flex
   junto a un flotante se queda con cero de ancho. */
.evt-arbol { clear: both; }
.evt-arbol, .evt-arbol ul { list-style: none; margin: 0; padding: 0; }
.evt-arbol ul { margin-left: 11px; padding-left: 14px; border-left: 1px solid var(--evt-linea); }
.evt-arbol ul[hidden] { display: none; }
.evt-arbol__fila { display: flex; align-items: center; gap: 6px; min-height: 32px; }
.evt-arbol__fila label { display: flex; align-items: baseline; gap: 8px; margin: 0; font-weight: 400; }
.evt-arbol li:not(.evt-arbol__rama) > .evt-arbol__fila { padding-left: 28px; }
.evt-arbol__contexto { color: var(--evt-texto-2); font-weight: 600; }
.evt-arbol__plegar {
  flex: none;
  width: 22px;
  height: 22px;
  padding: 0;
  border: 0;
  border-radius: 4px;
  background: transparent;
  color: var(--evt-texto-2);
  cursor: pointer;
}
.evt-arbol__plegar::before { content: "▾"; display: inline-block; font-size: 18px; line-height: 22px; }
.evt-arbol__plegar[aria-expanded="false"]::before { content: "▸"; }
.evt-arbol__plegar:hover { background: var(--evt-sup-2); }
/* Sin guion no hay flecha: la rama no lleva hueco de más. */
.evt-arbol__rama > .evt-arbol__fila { padding-left: 28px; }
.evt-app-js .evt-arbol__rama > .evt-arbol__fila { padding-left: 0; }

/* Las opciones de una pregunta: el guion las esconde en los tipos sin lista. */
[data-evt-q-opciones][hidden] { display: none; }
.evt-pregunta__quitar { margin-top: 10px; color: var(--evt-mal); }

/* El rótulo de la segunda sede de un día: sin este aire queda pegado a la
   tabla de la sede anterior y parece su pie, no el encabezado del bloque
   siguiente. Solo aparece cuando el día tiene más de una sede (ADR-0024). */
.evt-tarjeta .evt-tabla-caja + h3 { margin-top: 22px; }

/* La fila del filtro de participantes: los dos formularios —el de buscar y el
   de exportar— alineados por abajo, para que «Filtrar» y «Exportar a CSV»
   queden a la misma altura. Con `evt-form-fila` el segundo se subía arriba,
   porque es más corto. */
/* --- la botonera ---------------------------------------------------------
   Botones de icono: cuadrados, con el icono centrado y el texto solo para
   lectores de pantalla. El bocadillo lo pone Bootstrap si está; si no, queda
   el `title` del navegador. El tamaño no baja de 36 px porque es el objetivo
   táctil mínimo que se puede acertar con el dedo. */
.evt-icono {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 36px;
  min-height: 36px;
  padding: 6px;
  line-height: 0;
}
.evt-icono svg { display: block; }

/* --- el interruptor de publicación --------------------------------------
   La casilla de verdad sigue ahí, invisible pero enfocable: el `:focus-visible`
   se dibuja sobre la pista, así que con teclado se ve dónde está. El rótulo va
   escrito a los dos lados —«Borrador» a la izquierda, «Publicado» a la
   derecha— y se resalta el del lado donde está la bolita, porque el color y la
   posición no pueden ser el único indicador. */
.evt-switch { display: inline-flex; align-items: center; gap: 8px; }
.evt-switch-caja { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; }
.evt-switch-input { position: absolute; opacity: 0; width: 36px; height: 20px; margin: 0; cursor: pointer; }
.evt-switch-pista {
  position: relative;
  flex: 0 0 auto;
  width: 36px;
  height: 20px;
  border-radius: 999px;
  background: var(--evt-linea);
  transition: background .15s ease-in-out;
}
.evt-switch-pista::after {
  content: "";
  position: absolute;
  top: 2px;
  left: 2px;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: #fff;
  box-shadow: var(--evt-e1);
  transition: transform .15s ease-in-out;
}
.evt-switch-input:checked + .evt-switch-pista { background: var(--evt-pri); }
.evt-switch-input:checked + .evt-switch-pista::after { transform: translateX(16px); }
.evt-switch-input:focus-visible + .evt-switch-pista { outline: 2px solid var(--evt-pri); outline-offset: 2px; }
.evt-switch-input:disabled + .evt-switch-pista { opacity: .6; }
/* El de un histórico: se ve el estado, no se toca. */
.evt-switch--fijo .evt-switch-caja { cursor: not-allowed; }
.evt-switch-txt { font-size: 13px; color: var(--evt-texto-2); }
.evt-switch-caja:has(.evt-switch-input:not(:checked)) .evt-switch-txt--off,
.evt-switch-input:checked ~ .evt-switch-txt--on { font-weight: 600; color: var(--evt-texto); }

@media ( prefers-reduced-motion: reduce ) {
  .evt-switch-pista,
  .evt-switch-pista::after { transition: none; }
}

.evt-filtro { display: flex; flex-wrap: wrap; gap: 18px; align-items: flex-end; margin-bottom: 22px; }
.evt-filtro > form { flex: 1 1 22rem; margin: 0; }
.evt-filtro > form:last-child { flex: 0 0 auto; }
.evt-check input { margin: 0; }

/* Un evento cerrado se abre entero, pero sin poder guardar. El `fieldset`
   `disabled` ya apaga los controles; esto lo hace visible, porque un botón
   apagado sin señal se lee como una avería. El borde no es el único
   indicador: arriba hay un aviso escrito que dice por qué. */
.evt-solo-lectura { margin: 0; padding: 0; border: 0; opacity: .72; }
.evt-solo-lectura button,
.evt-solo-lectura input,
.evt-solo-lectura select,
.evt-solo-lectura textarea { cursor: not-allowed; }

/* Un dato que no se puede cambiar: se enseña como lo que es, un hecho, y no
   como un campo apagado. Un `<select disabled>` invita a intentarlo y no
   explica por qué no se puede; el candado y el `<small>` de al lado sí.
   El tipo de una sección es el caso (ADR-0019). */
.evt-rotulo { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 6px; }
.evt-fijo {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	margin: 0;
	min-height: 44px;
	padding: 0 14px;
	border: 1px solid var(--evt-linea);
	border-radius: 10px;
	background: var(--evt-sup-2);
	color: var(--evt-texto);
}
.evt-fijo svg { color: var(--evt-texto-2); flex: none; }

.evt-error { display: block; margin-top: 4px; font-size: 13px; font-weight: 600; color: var(--evt-mal); }

/* Un anillo de foco visible en todo lo que se puede pulsar o escribir: sin él
   no se sabe dónde está el cursor al navegar con el tabulador. */
.evt-app a:focus-visible,
.evt-app button:focus-visible,
.evt-app input:focus-visible,
.evt-app select:focus-visible,
.evt-app textarea:focus-visible,
.evt-app summary:focus-visible {
  outline: 2px solid var(--evt-pri);
  outline-offset: 2px;
  border-radius: 4px;
}

/* --- tablas -------------------------------------------------------------- */

.evt-tabla-caja { overflow-x: auto; background: var(--evt-sup); border: 1px solid var(--evt-linea); border-radius: var(--evt-r); box-shadow: var(--evt-e1); }
.evt-tabla { width: 100%; border-collapse: collapse; font-size: 14px; }
.evt-tabla th, .evt-tabla td { padding: 12px 14px; text-align: left; vertical-align: top; border-bottom: 1px solid var(--evt-linea); }
.evt-tabla thead th { background: var(--evt-sup-2); font-size: 13px; font-weight: 700; white-space: nowrap; }
.evt-tabla tbody tr:last-child td { border-bottom: 0; }
.evt-tabla .evt-num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.evt-tabla .evt-slug { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12.5px; color: var(--evt-texto-2); }
.evt-tabla .evt-acciones { justify-content: flex-start; }
.evt-tabla [hidden] { display: none !important; }

/* En pantalla estrecha la tabla pasa a tarjetas: cada fila, un bloque, y cada
   celda rotulada con el `data-rotulo` que pinta la pantalla. */
@media (max-width: 720px) {
  .evt-tabla-caja { border: 0; background: none; box-shadow: none; }
  .evt-tabla, .evt-tabla tbody, .evt-tabla tr, .evt-tabla td { display: block; width: auto; }
  .evt-tabla thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; }
  .evt-tabla tr {
    margin-bottom: 12px;
    padding: 6px 14px;
    background: var(--evt-sup);
    border: 1px solid var(--evt-linea);
    border-radius: var(--evt-r);
    box-shadow: var(--evt-e1);
  }
  .evt-tabla td { border-bottom: 0; padding: 6px 0; display: flex; gap: 12px; }
  .evt-tabla td::before {
    content: attr(data-rotulo);
    flex: 0 0 8rem;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--evt-texto-2);
  }
  .evt-tabla td:empty { display: none; }
}

/* --- pastillas de estado ------------------------------------------------- */

.evt-state {
  display: inline-block;
  padding: .3em .72em;
  border-radius: 999px;
  font-size: .75rem;
  font-weight: 700;
  line-height: 1.4;
  white-space: nowrap;
  background: var(--evt-sup-2);
  color: var(--evt-texto-2);
}
.evt-state-abierto { background: var(--evt-ok-cont); color: var(--evt-ok); }
.evt-state-proximo { background: var(--evt-inf-cont); color: var(--evt-inf); }
.evt-state-finalizado { background: var(--evt-sup-2); color: var(--evt-texto-2); }
.evt-state-draft { background: var(--evt-esp-cont); color: var(--evt-esp); }
.evt-state-publish { background: var(--evt-ok-cont); color: var(--evt-ok); }
.evt-state-archived { background: #2b3036; color: #fff; }
.evt-state-trash { background: var(--evt-mal-cont); color: var(--evt-mal); }
.evt-state-propia { background: var(--evt-inf-cont); color: var(--evt-inf); }
.evt-propia ul { margin: 0 0 8px; padding-left: 1.2em; }
.evt-propia p { margin: 0 0 8px; }
details .evt-propia { margin: 0 0 14px; padding: 10px 14px; border-radius: 8px; background: var(--evt-inf-cont); color: #143a63; }
details > summary .evt-state { margin-left: 8px; vertical-align: middle; }

/* Lo que se dice de una fila al lado de su título: va debajo, más pequeño. */
.evt-marca-fila { display: table; margin-top: 4px; font-weight: 600; }
.evt-tipo-seccion { display: inline-flex; gap: 6px; align-items: center; }
.evt-tipo-seccion svg { flex: none; color: var(--evt-texto-2); }

/* --- avisos -------------------------------------------------------------- */

.evt-aviso { margin: 0 0 18px; }
.evt-sin-bootstrap .evt-aviso {
  padding: 12px 16px;
  border-radius: 10px;
  background: var(--evt-inf-cont);
  color: #143a63;
  font-size: 14px;
}
.evt-sin-bootstrap .evt-aviso-warning { background: var(--evt-esp-cont); color: #5f3f0e; }
.evt-sin-bootstrap .evt-aviso-success { background: var(--evt-ok-cont); color: #175034; }
.evt-sin-bootstrap .evt-aviso-danger { background: var(--evt-mal-cont); color: #7d2620; }

.evt-vacio { padding: 40px 20px; text-align: center; color: var(--evt-texto-2); font-size: 14.5px; }

/* --- botones ------------------------------------------------------------- */

/* El aspecto lo ponemos nosotros solo donde no hay Bootstrap; donde lo hay,
   `Assets::button_class()` ya trae sus clases y el botón es el del sitio. */
.evt-sin-bootstrap .evt-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 44px;
  padding: 0 18px;
  border: 0;
  border-radius: 8px;
  background: var(--evt-pri-cont);
  color: var(--evt-pri);
  font: inherit;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
}
.evt-sin-bootstrap .evt-btn-primary { background: var(--evt-pri); color: #fff; }
.evt-sin-bootstrap .evt-btn:hover { text-decoration: none; filter: brightness(.95); }

/* Con Bootstrap: solo sus variables, y solo bajo `body.evt-app`. Fuera de
   estas páginas Bootstrap sigue siendo el de siempre. `.btn-primary` no lee
   `--bs-primary` —la 5.3 le escribe el color en `--bs-btn-bg`—, así que hay
   que tocar las del botón. */
body.evt-app {
  --bs-primary: #1b4f8a;
  --bs-primary-rgb: 27, 79, 138;
  --bs-link-color: #1b4f8a;
  --bs-link-hover-color: #123a68;
}
body.evt-app .btn { border-radius: 8px; min-height: 44px; font-weight: 600; }
body.evt-app .btn-primary {
  --bs-btn-bg: var(--evt-pri);
  --bs-btn-border-color: var(--evt-pri);
  --bs-btn-hover-bg: #163f6f;
  --bs-btn-hover-border-color: #163f6f;
  --bs-btn-active-bg: #163f6f;
  --bs-btn-active-border-color: #163f6f;
}
body.evt-app .btn-light {
  --bs-btn-bg: var(--evt-pri-cont);
  --bs-btn-border-color: var(--evt-pri-cont);
  --bs-btn-color: var(--evt-pri);
  --bs-btn-hover-bg: #d6e4f3;
  --bs-btn-hover-border-color: #d6e4f3;
  --bs-btn-hover-color: var(--evt-pri);
}
/* La acción destructiva se distingue sin gritar: tonal, no roja rellena. */
body.evt-app .evt-btn-borrar { --bs-btn-bg: var(--evt-mal-cont); --bs-btn-border-color: var(--evt-mal-cont); --bs-btn-color: var(--evt-mal); }
.evt-sin-bootstrap .evt-btn-borrar { background: var(--evt-mal-cont); color: var(--evt-mal); }

/* El diálogo de confirmación (SweetAlert2) se pinta al final del `body`, así
   que sus clases —`evt-app`, `evt-sin-bootstrap`— siguen valiendo y los botones
   del diálogo son exactamente los mismos que los de la página. Con
   `buttonsStyling: false` la librería no pone los suyos, y aquí solo queda
   devolverles la separación que ella daba y darle al cuadro nuestro radio.
   Si SweetAlert2 no llega, estas reglas no aplican a nada. */
.swal2-popup { border-radius: var(--evt-r); font: inherit; }
.swal2-popup .swal2-title { font-size: 20px; color: var(--evt-texto); }
.swal2-popup .swal2-html-container { font-size: 15px; color: var(--evt-texto-2); }
.swal2-popup .swal2-actions { gap: 8px; }

/* Los botoncitos de una fila de tabla: subir, bajar, editar, borrar. */
.evt-mini { min-height: 36px; padding: 0 12px; font-size: 13px; }
.evt-mini-icono { width: 36px; min-height: 36px; padding: 0; flex: 0 0 auto; }

/* --- panel de apariencia y su vista previa ------------------------------- */

/* Un `color` nativo al lado de su campo hexadecimal: los dos escriben el mismo
   dato y el guion los mantiene a la par. Quien tenga el guion bloqueado sigue
   pudiendo teclear el hexadecimal, que es el que se guarda. */
.evt-color { display: flex; align-items: center; gap: 8px; }
.evt-color input[type="color"] { width: 44px; height: 44px; padding: 2px; border: 1px solid #c3cad2; border-radius: 8px; background: var(--evt-sup); cursor: pointer; flex: 0 0 auto; }
.evt-color input[type="text"] { max-width: 10rem; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }

/* La vista previa de la cabecera del evento, con lo elegido y en la misma
   pantalla: es la única forma de decidir un color sin publicar y mirar. */
.evt-preview {
  margin: 0 0 16px;
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
  overflow: hidden;
  box-shadow: var(--evt-e1);
}
.evt-preview-cabecera {
  position: relative;
  padding: 36px 24px 60px;
  text-align: center;
  background: var(--evt-pri);
  color: #fff;
}
.evt-preview-logo { max-height: 72px; width: auto; margin: 0 auto 14px; display: block; }
.evt-preview-titulo { margin: 0; font-size: 30px; font-weight: 700; line-height: 1.2; }
.evt-preview-lema { margin: 8px 0 0; font-size: 17px; opacity: .9; }
/* El color lo toma la silueta con `currentColor`: es el de la hoja que hay
   debajo, igual que en la página del evento. */
.evt-preview-sep { position: absolute; left: 0; right: 0; bottom: -1px; height: 44px; color: var(--evt-sup); }
.evt-preview-sep > span { display: block; height: 100%; }
.evt-preview-sep > span[hidden] { display: none; }
.evt-preview-sep svg { display: block; width: 100%; height: 100%; }
.evt-preview-cuerpo {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 18px 24px;
  background: var(--evt-sup);
  font-size: 14.5px;
  color: var(--evt-texto-2);
}
.evt-preview-cuerpo > span { flex: none; }

/* La forma de las imágenes de personas, la que elige el evento. */
.evt-shape-square img, img.evt-shape-square { border-radius: 8px; }
.evt-shape-circle img, img.evt-shape-circle { border-radius: 50%; aspect-ratio: 1; object-fit: cover; }

/* Las seis familias de `EventMetaKeys::fonts()`. Se declaran como clase y no
   en línea para que la salida siga escapada y sin `style` que revisar. La
   familia se carga fuera de aquí; si no llega, la pila de respaldo funciona. */
.evt-font-open-sans { font-family: "Open Sans", system-ui, sans-serif; }
.evt-font-lato { font-family: Lato, system-ui, sans-serif; }
.evt-font-montserrat { font-family: Montserrat, system-ui, sans-serif; }
.evt-font-source-serif { font-family: "Source Serif 4", Georgia, serif; }
.evt-font-merriweather { font-family: Merriweather, Georgia, serif; }

/* --- archivos gestionados con la biblioteca de medios -------------------- */

/* El selector de medios en vez de un `file` pelado: en una biblioteca
   grande, volver a subir el mismo cartel por no poder elegir el que ya está
   es lo que la llena de duplicados.

   La pieza se comporta como en cualquier aplicación web: vacía, una zona de
   puntos que se pulsa o recibe el fichero; puesta, la imagen grande, entera y
   con su proporción, un aspa arriba a la derecha y «Reemplazar» encima. */
.evt-media {
  display: flex;
  flex-direction: column;
  gap: 8px;
  /* Solo en su fila —el PDF del programa, la foto del ponente— no se estira
     a todo el ancho: una zona de soltar de un metro no ayuda a nadie. */
  max-width: 30rem;
  padding: 16px;
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
  background: var(--evt-sup);
}
.evt-media + .evt-media { margin-top: 12px; }
/* Los logos corporativos llevan su enlace al lado: la caja es la del hueco. */
.evt-imagenes > div > .evt-media { padding: 0; border: 0; }
.evt-media-rotulo { display: block; font-weight: 600; }
.evt-media-ayuda { display: block; margin-top: -6px; font-size: 12.5px; color: var(--evt-texto-2); }
.evt-media-marco { position: relative; }

/* Puesta. */
.evt-media-ficha { display: flex; flex-direction: column; gap: 8px; }
.evt-media-lienzo {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 200px;
  overflow: hidden;
  border-radius: 10px;
  /* Un damero, para que se vea el contorno de un PNG transparente. */
  background: repeating-conic-gradient(var(--evt-sup-2) 0% 25%, var(--evt-sup) 0% 50%) 0 0 / 16px 16px;
}
.evt-media-miniatura { max-width: 100%; max-height: 100%; object-fit: contain; }
.evt-media-quitar {
  position: absolute;
  top: 8px;
  right: 8px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  padding: 0;
  border: 0;
  border-radius: 50%;
  background: rgba(20, 24, 30, .72);
  color: #fff;
  cursor: pointer;
}
.evt-media-quitar:hover { background: var(--evt-mal); }
.evt-media-quitar svg { width: 16px; height: 16px; }
.evt-media-sobre {
  position: absolute;
  inset: auto 0 0 0;
  display: flex;
  justify-content: center;
  padding: 12px;
  background: linear-gradient(180deg, rgba(0, 0, 0, 0), rgba(0, 0, 0, .45));
  opacity: 0;
  transition: opacity .15s;
}
/* En escritorio aparece al pasar por encima o al llegar con el tabulador;
   en una pantalla táctil no hay «encima», así que está siempre. */
.evt-media-lienzo:hover .evt-media-sobre,
.evt-media-lienzo:focus-within .evt-media-sobre { opacity: 1; }
@media (hover: none) { .evt-media-sobre { opacity: 1; } }
/* Sin guion el botón sigue oculto: sin él, la franja oscura sobraría. */
.evt-media-sobre:has(> [hidden]) { display: none; }
.evt-media-reemplazar {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  height: 36px;
  padding: 0 14px;
  border: 0;
  border-radius: 8px;
  background: rgba(255, 255, 255, .95);
  color: var(--evt-texto);
  font: inherit;
  font-size: 13.5px;
  font-weight: 600;
  box-shadow: 0 2px 6px rgba(0, 0, 0, .25);
  cursor: pointer;
}
.evt-media-reemplazar svg { width: 16px; height: 16px; }
.evt-media-datos { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; min-width: 0; }
.evt-media-datos strong { font-size: 13px; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.evt-media-datos small { flex: none; font-size: 12.5px; color: var(--evt-texto-2); font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }

/* Un PDF no se mira: es una ficha de fichero, en una fila, con el aspa al
   final y «Reemplazar» debajo como un enlace. */
.evt-media--fichero .evt-media-ficha {
  display: grid;
  grid-template-columns: 40px minmax(0, 1fr) auto;
  grid-template-areas: "img datos x" "sobre sobre sobre";
  align-items: center;
  column-gap: 12px;
  row-gap: 8px;
  padding: 12px;
  border: 1px solid var(--evt-linea);
  border-radius: 10px;
  background: var(--evt-sup-2);
}
.evt-media--fichero .evt-media-lienzo { display: contents; }
.evt-media--fichero .evt-media-miniatura { grid-area: img; width: 40px; height: 48px; }
.evt-media--fichero .evt-media-datos { grid-area: datos; flex-direction: column; gap: 2px; }
.evt-media--fichero .evt-media-quitar { grid-area: x; position: static; background: transparent; color: var(--evt-texto-2); }
.evt-media--fichero .evt-media-quitar:hover { background: var(--evt-mal-cont); color: var(--evt-mal); }
.evt-media--fichero .evt-media-sobre { grid-area: sobre; position: static; justify-content: flex-start; padding: 0; background: none; opacity: 1; }
.evt-media--fichero .evt-media-reemplazar { height: auto; padding: 0; background: none; box-shadow: none; color: var(--evt-pri); }

/* Los días del evento: una línea por día, con su × para quitarlo. La línea
   quitada se esconde y no se va: «Descartar» la devuelve. */
.evt-dias__filas { display: flex; flex-direction: column; gap: 8px; margin-bottom: 8px; }
.evt-dias__filas > div { display: flex; align-items: center; gap: 8px; }
.evt-dias__filas > div[hidden] { display: none; }
.evt-dias__filas input { flex: 0 1 12rem; width: 12rem; }

/* Vacía. */
.evt-media-zona {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  min-height: 160px;
  padding: 16px;
  border: 2px dashed #c3cad3;
  border-radius: 10px;
  background: var(--evt-fondo);
  color: var(--evt-texto);
  font: inherit;
  font-size: 14px;
  text-align: center;
  cursor: pointer;
  transition: border-color .15s, background-color .15s;
}
.evt-media-zona strong { color: var(--evt-pri); }
.evt-media-zona small { font-size: 12.5px; color: var(--evt-texto-2); }
.evt-media-zona:hover,
.evt-media-zona:focus-visible { border-color: var(--evt-pri); background: var(--evt-pri-cont); }
.evt-media-zona-icono {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: var(--evt-pri-cont);
  color: var(--evt-pri);
}
/* Con la zona a la vista, el texto de «todavía no hay nada» sobra: es lo que
   se lee sin guion o sin permiso para subir. */
.evt-media-zona:not([hidden]) + .evt-media-vacia:not(.evt-media-vacia--propia) { display: none; }
/* Un texto propio del campo —«Sin foto. La ficha se ve igual, con las
   iniciales.»— sí dice algo: se queda, como ayuda debajo de la zona. */
.evt-media-zona:not([hidden]) + .evt-media-vacia--propia { margin-top: 8px; font-size: 12.5px; }
.evt-media-vacia { margin: 0; font-size: 13.5px; color: var(--evt-texto-2); }

/* Arrastrando un fichero encima: `drag-over` lo pone el cargador de WordPress. */
.evt-media.drag-over .evt-media-zona {
  border-style: solid;
  border-color: var(--evt-pri);
  background: var(--evt-pri-cont);
  box-shadow: 0 0 0 4px rgba(27, 79, 138, .15);
}
/* Con algo puesto, el aviso va en el marco: la imagen taparía un borde
   interior, y la ficha de un PDF no tiene lienzo propio. */
.evt-media.drag-over .evt-media-ficha { outline: 3px solid var(--evt-pri); outline-offset: 3px; border-radius: 10px; }

/* No vale: el borde en rojo y el motivo debajo. */
.evt-media--error .evt-media-zona { border-color: var(--evt-mal); background: var(--evt-mal-cont); }
.evt-media--error .evt-media-estado { color: var(--evt-mal); }

/* Subiendo. */
.evt-media-progreso {
  position: absolute;
  inset: auto 12px 12px 12px;
  height: 6px;
  overflow: hidden;
  border-radius: 3px;
  background: rgba(27, 79, 138, .2);
}
.evt-media-progreso > span { display: block; width: 0; height: 100%; background: var(--evt-pri); transition: width .2s; }

.evt-media-estado { margin: 0; font-size: 13px; font-weight: 600; }
/* Sin `display: none` aunque esté vacía: una región `aria-live` que no se
   pinta cuando le llega el texto no se anuncia, y el primer aviso —a veces
   el único, como «fichero no admitido»— se perdería. */
.evt-media-estado:empty { margin-top: -8px; }

/* Recién quitada: nada se borra hasta guardar, así que se puede deshacer. */
.evt-media-deshacer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin: 0;
  padding: 8px 12px;
  border-radius: 8px;
  background: var(--evt-texto);
  color: #fff;
  font-size: 13px;
}
.evt-media-deshacer button {
  padding: 4px;
  border: 0;
  background: none;
  color: #9cc3f0;
  font: inherit;
  font-weight: 700;
  cursor: pointer;
}
.evt-media noscript > label { display: block; margin-top: 8px; }
/* `hidden` lo pone y lo quita el guion, y `display:flex` le gana al valor por
   defecto del navegador: hay que decirlo aquí. */
.evt-media [hidden] { display: none; }

/* --- lo que solo ve la administración ------------------------------------ */

/* Una convención del aplicativo, no un adorno de una pantalla: todo lo que
   solo ve quien administra se pinta aquí dentro y se reconoce sin leerlo. Lo
   pinta `Shell::admin_box()`, en un sitio, para que cualquier pantalla futura
   lo reutilice. Los contrastes de estos cuatro colores están calculados arriba,
   en la paleta. */
.evt-solo-admin {
  margin: 0 0 18px;
  padding: 16px 18px 4px;
  background: var(--evt-adm-fondo);
  border: 1px solid var(--evt-adm-borde);
  border-left-width: 5px;
  border-radius: var(--evt-r);
  color: var(--evt-adm-texto);
}
.evt-solo-admin + .evt-solo-admin { margin-top: 18px; }

/* La línea: una posibilidad de más dentro de un campo que ven todos. */
.evt-solo-admin--nota {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 4px 10px;
  margin: 8px 0 12px;
  padding: 8px 12px;
  font-size: 13.5px;
}
.evt-solo-admin--nota .evt-solo-admin-marca { margin: 0; }

/* La etiqueta en texto, para quien no distingue el color. */
.evt-solo-admin-marca {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin: 0 0 10px;
  padding: 3px 10px;
  border-radius: 999px;
  background: var(--evt-adm-marca);
  color: #fff;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: .02em;
  text-transform: uppercase;
}
.evt-solo-admin-marca svg { flex: 0 0 auto; }

.evt-solo-admin-titulo { margin: 0 0 4px; font-size: 17px; font-weight: 700; color: var(--evt-adm-texto); }
.evt-solo-admin-porque { margin: 0 0 14px; font-size: 13.5px; max-width: 70ch; color: var(--evt-adm-texto); }

/* Dentro del recuadro el texto sigue siendo el oscuro sobre amarillo: si un
   rótulo o una ayuda heredara el gris de fuera, se caería del 4,5:1.

   La etiqueta «Solo administración» queda FUERA de esta regla: es un `<p>`, así
   que `.evt-solo-admin p` (0,2,0) le ganaba a `.evt-solo-admin-marca` (0,1,0) y
   la pintaba del marrón oscuro sobre su propio fondo marrón — medido en el
   navegador: 1,49:1, ilegible. Con el `:not()` no la toca y se queda con su
   blanco sobre `--evt-adm-marca`, que son 7,42:1. */
.evt-solo-admin label,
.evt-solo-admin small,
.evt-solo-admin p:not(.evt-solo-admin-marca),
.evt-solo-admin legend { color: var(--evt-adm-texto); }
.evt-solo-admin .evt-form-campo:last-child,
.evt-solo-admin .evt-code:last-child { margin-bottom: 14px; }

/* --- los campos de código ------------------------------------------------ */

/* El editor es el de WordPress (`wp_enqueue_code_editor()`, CodeMirror). Aquí
   solo se le da tamaño y se le pone el mismo marco que a los demás campos:
   su tema de color lo trae la hoja `code-editor` del núcleo. Sin él —quien
   desactiva el resaltado en su perfil— queda el `<textarea>`, y estas mismas
   reglas lo dejan legible. */
.evt-code { margin-bottom: 16px; }
.evt-code > label { display: block; margin-bottom: 4px; font-weight: 600; }

.evt-code-area {
  width: 100%;
  min-height: 12rem;
  padding: 10px 12px;
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 13px;
  line-height: 1.55;
  tab-size: 2;
  color: var(--evt-texto);
  background: var(--evt-sup);
  border: 1px solid #c3cad2;
  border-radius: 8px;
  white-space: pre;
  overflow-wrap: normal;
  overflow-x: auto;
}

/* CodeMirror sustituye el textarea por su propio bloque: el marco y la altura
   se los pone aquí, que si no sale una tira de tres líneas sin borde. */
.evt-code .CodeMirror {
  height: 20rem;
  border: 1px solid #c3cad2;
  border-radius: 8px;
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 13px;
  line-height: 1.55;
}
.evt-code .CodeMirror-focused { outline: 2px solid var(--evt-pri); outline-offset: 2px; }
/* La barra de errores de CSSLint y JSHint, debajo del editor. */
.evt-code .CodeMirror-lint-markers { width: 16px; }
.evt-code-plano { display: block; margin-top: 6px; font-size: 12.5px; font-style: italic; }

/* --- el aviso de que lo está editando otra persona ------------------------ */

/* El aviso del bloqueo (`EditLock::render()`) sale de dos maneras y tiene que
   verse igual en las dos: el servidor lo pinta como `<dialog open>` —sin
   JavaScript, que es justo el motivo de haber elegido un `<dialog>` y no
   SweetAlert2— y el Heartbeat lo abre con `showModal()` cuando el bloqueo se
   pierde sin recargar. Sin estilo, un `<dialog open>` es un bloque
   `position: absolute` sin capa ni sombreado, y la pantalla se le pinta encima:
   el aviso está en el HTML y no se lee. */
.evt-dialogo[open] {
  position: fixed;
  inset: 0;
  z-index: 100;
  width: min(560px, calc(100vw - 32px));
  max-height: calc(100vh - 32px);
  margin: auto;
  padding: 24px 26px;
  overflow: auto;
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
  background: var(--evt-sup);
  color: var(--evt-texto);
  box-shadow: 0 18px 50px rgba(0, 0, 0, .28);
}

/* El sombreado del fondo lo pone el navegador en `::backdrop`, pero solo
   cuando el diálogo se abrió con `showModal()`. El que llega abierto desde el
   servidor no lo tiene, así que se le pinta a mano; `:not(:modal)` es
   exactamente ese caso y evita oscurecer dos veces. */
.evt-dialogo[open]:not(:modal) {
  box-shadow: 0 18px 50px rgba(0, 0, 0, .28), 0 0 0 100vmax rgba(15, 23, 42, .55);
}
.evt-dialogo::backdrop { background: rgba(15, 23, 42, .55); }
.evt-dialogo h2 { margin: 0 0 14px; font-size: 20px; line-height: 1.3; }
.evt-dialogo p { margin: 0 0 12px; font-size: 14.5px; line-height: 1.55; }
.evt-dialogo .evt-accion { display: flex; flex-wrap: wrap; gap: 10px; margin: 18px 0 0; }

/* --- móvil --------------------------------------------------------------- */

/* A 400 px de ancho tiene que seguir siendo usable: es la pantalla desde la
   que se corrige una sección a mitad de una jornada. */
@media (max-width: 640px) {
  .evt-top-fila { padding: 11px 16px; gap: 10px; flex-wrap: nowrap; }
  .evt-marca { display: none; }
  .evt-marca-app { margin-left: 0; padding-left: 0; border-left: 0; font-size: 16px; }
  .evt-yo-txt { display: none; }
  .evt-yo > summary { padding: 0; }
  .evt-yo-ava { width: 40px; height: 40px; }
  .evt-logo { width: 78px; height: 45px; }
  .evt-tabs-fila { padding: 0 16px; }
  body.evt-app .evt-hoja { padding: 18px 16px 40px; }
  .evt-h1 { font-size: 23px; }
  .evt-h1-fila .evt-acciones { margin-left: 0; width: 100%; }
  .evt-tarjeta { padding: 16px; }
  .evt-preview-cabecera { padding: 24px 16px; }
  .evt-preview-titulo { font-size: 23px; }
  .evt-solo-admin { padding: 14px 14px 2px; }
  .evt-code .CodeMirror { height: 15rem; }
  /* En el móvil el pie no cabe: la pantalla es para el trabajo, y lo legal
     está a un toque en cualquier otra página del sitio. */
  .evt-pie { display: none; }
}

/* Etiqueta solo para lectores de pantalla. La trae WordPress y casi todos los
   temas, pero el aplicativo no puede darla por hecha: sin ella los rótulos de
   las casillas salen escritos en pantalla. */
.evt-app .screen-reader-text {
  position: absolute;
  width: 1px;
  height: 1px;
  margin: -1px;
  padding: 0;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}

/* Quien pide menos movimiento, menos movimiento. */
@media (prefers-reduced-motion: reduce) {
  .evt-app * { transition-duration: .01ms !important; animation-duration: .01ms !important; }
}

/* --- listado de eventos: herramientas, cuadrícula y lista ----------------- */

/*
 * Una sola línea de herramientas: el nombre, el ámbito, cómo verlo y crear.
 * Con pocos eventos por área no hace falta más (ADR-0041).
 */
.evt-herramientas {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
}
.evt-herramientas__filtros {
  display: flex;
  flex: 1 1 420px;
  flex-wrap: wrap;
  gap: 10px;
}
.evt-herramientas__buscar { flex: 1 1 240px; min-width: 0; }
.evt-herramientas__ambito { flex: 0 1 240px; width: auto; }
/* Con guion el nombre filtra al escribir y el ámbito se envía solo. */
.evt-app-js .evt-herramientas__aplicar { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
.evt-sin-bootstrap .evt-herramientas input,
.evt-sin-bootstrap .evt-herramientas select {
  min-height: 44px;
  padding: 0 12px;
  border: 1px solid #c3cad2;
  border-radius: 8px;
  background: var(--evt-sup);
  font: inherit;
}
.evt-segmentos { display: inline-flex; }
.evt-segmento svg { flex: none; margin-right: 0.35em; vertical-align: -0.2em; }
/* Los filtros de estado del listado: fichas sueltas, esquinas rectas, su
   número en una pastilla suave y la activa rellena. Igual con Bootstrap o sin él. */
.evt-fichas { display: flex; flex-wrap: wrap; gap: 10px; margin: 0 0 20px; }
.evt-fichas__una {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  min-height: 40px;
  padding: 0 14px;
  border: 1px solid #dee2e6;
  background: #fff;
  color: #212529;
  font-size: 0.9375rem;
  text-decoration: none;
}
.evt-fichas__una:hover { border-color: var(--evt-pri); color: var(--evt-pri); }
.evt-fichas__una.is-active { border-color: var(--evt-pri); background: var(--evt-pri); color: #fff; font-weight: 600; }
.evt-fichas__cifra {
  min-width: 1.9em;
  padding: 0.15em 0.5em;
  background: #f1f3f5;
  color: #495057;
  font-size: 0.8125rem;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
  text-align: center;
}
.evt-fichas__una.is-active .evt-fichas__cifra { background: rgba(255, 255, 255, 0.2); color: #fff; }
.evt-sin-bootstrap .evt-segmento {
  display: inline-flex;
  align-items: center;
  min-height: 44px;
  padding: 0 16px;
  border: 1px solid var(--evt-pri);
  color: var(--evt-pri);
  text-decoration: none;
}
.evt-sin-bootstrap .evt-segmento:first-child { border-radius: 8px 0 0 8px; }
.evt-sin-bootstrap .evt-segmento:last-child { border-radius: 0 8px 8px 0; border-left: 0; }
.evt-sin-bootstrap .evt-segmento.active { background: var(--evt-pri); color: #fff; }

.evt-rejilla {
  display: grid;
  /* Tarjetas de ancho acotado y la rejilla centrada: con pocos eventos no se
     estiran hasta hacer carteles enormes ni dejan un hueco a un lado. */
  grid-template-columns: repeat(auto-fit, minmax(200px, 250px));
  justify-content: center;
  gap: 18px;
  margin: 0 0 20px;
  padding: 0;
  list-style: none;
}
.evt-ficha {
  position: relative;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  border-radius: var(--evt-r);
  background: var(--evt-sup);
  box-shadow: var(--evt-e1);
  transition: box-shadow .15s;
}
.evt-ficha:hover, .evt-ficha:focus-within { box-shadow: var(--evt-e3); }
.evt-ficha[hidden] { display: none; }
.evt-ficha__cartel {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  aspect-ratio: 3 / 4;
  object-fit: cover;
  background: var(--evt-cartel, var(--evt-pri));
  color: var(--evt-cartel-tinta, #fff);
}
.evt-ficha__cartel--vacio span,
.evt-mini-cartel--vacio span {
  padding: 12px;
  font-weight: 700;
  line-height: 1.25;
  text-align: center;
}
.evt-ficha__cuerpo { display: flex; flex: 1 1 auto; flex-direction: column; gap: 6px; padding: 12px 14px 14px; }
.evt-ficha__chapas { display: flex; flex-wrap: wrap; gap: 4px; }
.evt-ficha__titulo { margin: 0; font-size: 1rem; line-height: 1.3; }
.evt-ficha__enlace { color: inherit; text-decoration: none; }
/* Toda la tarjeta abre el taller; el pie —publicar, ver, editar— queda por encima. */
.evt-ficha__enlace::after { content: ""; position: absolute; inset: 0; }
.evt-ficha__enlace:focus-visible { outline: none; }
.evt-ficha:has(.evt-ficha__enlace:focus-visible) { outline: 3px solid var(--evt-pri); outline-offset: 2px; }
.evt-ficha__dato { margin: 0; color: var(--evt-texto-2); font-size: .85rem; }
/* El pie va abajo del todo, para que las tarjetas de una fila lo alineen. */
.evt-ficha__pie {
  position: relative;
  z-index: 1;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-top: auto;
  padding-top: 10px;
  border-top: 1px solid var(--evt-linea);
}
.evt-ficha .evt-accion { position: relative; z-index: 1; }

.evt-tabla__cartel { width: 64px; }
.evt-mini-cartel {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 54px;
  overflow: hidden;
  border-radius: 4px;
  object-fit: cover;
  background: var(--evt-cartel, var(--evt-pri));
  color: var(--evt-cartel-tinta, #fff);
  font-size: 0;
}
.evt-tabla__titulo { font-weight: 600; }
.evt-tabla tr[hidden] { display: none; }


/* --- el taller del evento: cabecera, menú lateral y paneles -------------- */

/*
 * Un menú lateral en tres grupos en vez de nueve pestañas en fila: lo que se
 * publica, quién se apunta y cómo es el evento (ADR-0041).
 */
.evt-taller-cabecera {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
  margin-bottom: 20px;
}
.evt-taller-cabecera .evt-sub { margin-bottom: 0; }
.evt-migas { display: flex; gap: 6px; margin-bottom: 4px; font-size: 13.5px; color: var(--evt-texto-2); }
.evt-migas a { color: var(--evt-pri); }

.evt-taller {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr);
  gap: 28px;
  align-items: start;
}
.evt-taller__menu {
  position: sticky;
  top: calc(var(--wp-admin--admin-bar--height, 0px) + 16px);
  padding: 14px 10px;
  background: var(--evt-sup);
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r);
}
.evt-taller__grupo {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 12px 10px 6px;
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--evt-texto-2);
}
.evt-taller__grupo:first-child { margin-top: 0; }
/* La raya tras el nombre del grupo: dice que es una sección y la separa. */
.evt-taller__grupo::after { content: ""; flex: 1 1 auto; height: 1px; background: var(--evt-linea); }
.evt-taller__lista { margin: 0 0 6px; padding: 0; list-style: none; }
.evt-taller__enlace {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  min-height: 40px;
  padding: 6px 10px;
  border-radius: 8px;
  color: var(--evt-texto);
  text-decoration: none;
}
.evt-taller__enlace:hover { background: var(--evt-sup-2); color: var(--evt-pri); text-decoration: none; }
.evt-taller__enlace--on,
.evt-taller__enlace--on:hover { background: var(--evt-pri); color: #fff; font-weight: 600; }
.evt-taller__enlace--on .evt-tab-n { background: rgba(255, 255, 255, .22); color: #fff; }
.evt-taller__panel { min-width: 0; }

.evt-panel-cabecera {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: flex-end;
  gap: 12px;
  margin-bottom: 16px;
}
.evt-panel-cabecera .evt-sub { margin: 2px 0 0; }
.evt-panel-titulo { margin: 0; font-size: 20px; font-weight: 700; letter-spacing: -.01em; }
.evt-opcional { font-weight: 400; color: var(--evt-texto-2); }
.evt-ayuda { margin: 6px 0 12px; font-size: 13px; color: var(--evt-texto-2); max-width: 68ch; }
.evt-dos-columnas { display: grid; grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr)); gap: 16px; }
.evt-dos-columnas > .evt-tarjeta { margin: 0 0 16px; }
.evt-form-fila--2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.evt-form-fila--ancha { grid-template-columns: 2fr 1fr; }
.evt-tarjeta__titulo { margin: 0 0 6px; font-size: 16px; font-weight: 700; }

/* Interruptores: con Bootstrap son `form-switch`; sin él, una casilla. */
.evt-form .form-check-label { display: inline; margin: 0; font-weight: 500; }
.evt-interruptor { display: flex; align-items: center; gap: 8px; min-height: 36px; margin: 0 0 8px; }
.evt-sin-bootstrap .evt-interruptor input { width: 20px; height: 20px; margin: 0; }

/* Preguntas y bloques que se tocan poco: plegados, con un resumen. */
.evt-pregunta { border-top: 1px solid var(--evt-linea); }
.evt-pregunta summary,
.evt-plegable > summary {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: 8px;
  min-height: 44px;
  padding: 10px 0;
  cursor: pointer;
  list-style: none;
}
.evt-pregunta summary::-webkit-details-marker,
.evt-plegable > summary::-webkit-details-marker { display: none; }
.evt-pregunta summary::before,
.evt-plegable > summary::before { content: "›"; display: inline-block; width: 1em; color: var(--evt-texto-2); transition: transform .15s; }
.evt-pregunta[open] > summary::before,
.evt-plegable[open] > summary::before { transform: rotate(90deg); }
.evt-pregunta__rotulo { font-weight: 600; }
.evt-pregunta__tipo { font-size: 13px; color: var(--evt-texto-2); }
.evt-pregunta--nueva summary { color: var(--evt-pri); }
.evt-pregunta__cuerpo { padding: 0 0 12px 1em; }
.evt-plegable > summary { padding: 0; font-weight: 700; }
.evt-plegable[open] > summary { margin-bottom: 12px; }

/* La barra de guardar, pegada abajo mientras se baja por el formulario. */
.evt-guardar {
  position: sticky;
  bottom: 0;
  z-index: 5;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  margin: 8px -12px 0;
  padding: 12px;
  background: var(--evt-sup);
  border: 1px solid var(--evt-linea);
  border-radius: var(--evt-r) var(--evt-r) 0 0;
  box-shadow: 0 -4px 16px rgba(16, 24, 40, .08);
}
.evt-guardar__estado { font-size: 13.5px; color: var(--evt-texto-2); }
.evt-guardar--sucio .evt-guardar__estado { color: var(--evt-esp); font-weight: 600; }
.evt-guardar__botones { display: flex; gap: 8px; margin-left: auto; }

/* Lo que no tiene vuelta atrás, al final y en rojo. */
.evt-peligro { border-color: #f1c7c3; background: #fffafa; }
.evt-peligro > h2 { color: var(--evt-mal); }
.evt-peligro__fila { display: flex; justify-content: space-between; align-items: center; gap: 24px; }
.evt-peligro__fila p { margin: 0; font-size: 14px; color: var(--evt-texto-2); }
.evt-peligro__fila .evt-accion { flex-shrink: 0; }

/* Apariencia: los ajustes a la izquierda y la muestra, fija, a la derecha. */
.evt-apariencia { display: grid; grid-template-columns: minmax(0, 1fr) 360px; gap: 20px; align-items: start; }
.evt-apariencia__muestra { position: sticky; top: calc(var(--wp-admin--admin-bar--height, 0px) + 16px); }
.evt-apariencia__muestra .evt-preview { margin: 0; }
/* `auto-fill` y no `auto-fit`: un campo solo en su cuadrícula ocupa una columna, no la fila entera. */
.evt-imagenes { display: grid; grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); gap: 12px; }
.evt-imagenes > * { margin: 0; padding: 12px; border: 1px solid var(--evt-linea); border-radius: 10px; }
.evt-imagenes + .evt-ayuda { margin-top: 12px; }

/* Plazas de un taller, dentro de su fila del programa. */
.evt-plazas { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 4px; font-size: 12.5px; color: var(--evt-texto-2); }
.evt-plazas__barra { display: inline-block; width: 110px; height: 6px; overflow: hidden; border-radius: 3px; background: var(--evt-linea); }
.evt-plazas__barra > span { display: block; height: 100%; background: var(--evt-pri); }

/* El panel lateral: añadir o editar una fila sin perder la lista de vista. */
.evt-cajon-fondo {
  position: fixed;
  inset: 0;
  z-index: 100000;
  background: rgba(20, 28, 38, .45);
}
.evt-cajon {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  z-index: 100001;
  display: flex;
  flex-direction: column;
  width: min(760px, 100%);
  background: var(--evt-sup);
  box-shadow: var(--evt-e3);
}
.evt-cajon__cabecera {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 20px;
  border-bottom: 1px solid var(--evt-linea);
}
.evt-cajon__titulo { margin: 0; font-size: 18px; font-weight: 700; }
.evt-cajon__cerrar {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 8px;
  color: var(--evt-texto);
  font-size: 26px;
  line-height: 1;
  text-decoration: none;
}
.evt-cajon__cerrar:hover { background: var(--evt-sup-2); text-decoration: none; }
.evt-cajon__cuerpo { flex: 1 1 auto; overflow-y: auto; padding: 20px; }
.evt-cajon .evt-form-fila { grid-template-columns: repeat(auto-fit, minmax(10rem, 1fr)); }
body:has(.evt-cajon) { overflow: hidden; }

@media (max-width: 900px) {
  .evt-taller { grid-template-columns: 1fr; }
  .evt-taller__menu { position: static; }
  .evt-apariencia { grid-template-columns: 1fr; }
  .evt-apariencia__muestra { position: static; }
  .evt-peligro__fila { flex-direction: column; align-items: flex-start; }
  .evt-form-fila--2, .evt-form-fila--ancha { grid-template-columns: 1fr; }
}

/* Los grupos de botones y los interruptores, con el azul del aplicativo. */
.evt-segmentos .btn-outline-primary {
  --bs-btn-color: var(--evt-pri);
  --bs-btn-border-color: var(--evt-pri);
  --bs-btn-hover-color: #fff;
  --bs-btn-hover-bg: var(--evt-pri);
  --bs-btn-hover-border-color: var(--evt-pri);
  --bs-btn-active-color: #fff;
  --bs-btn-active-bg: var(--evt-pri);
  --bs-btn-active-border-color: var(--evt-pri);
  display: inline-flex;
  align-items: center;
  min-height: 44px;
}
.evt-app .form-check-input:checked { background-color: var(--evt-pri); border-color: var(--evt-pri); }
.evt-app .form-check-input:focus { border-color: var(--evt-pri); box-shadow: 0 0 0 .25rem rgba(27, 79, 138, .25); }

/* El panel lateral entra y sale deslizándose. */
.evt-cajon[hidden], .evt-cajon-fondo[hidden] { display: none; }
@keyframes evt-cajon-entra { from { transform: translateX(100%); } to { transform: none; } }
@keyframes evt-cajon-sale { from { transform: none; } to { transform: translateX(100%); } }
@keyframes evt-fondo-entra { from { opacity: 0; } to { opacity: 1; } }
@keyframes evt-fondo-sale { from { opacity: 1; } to { opacity: 0; } }
.evt-cajon { animation: evt-cajon-entra .22s ease-out; }
.evt-cajon-fondo { animation: evt-fondo-entra .22s ease-out; }
.evt-cajon.evt-cajon--saliendo { animation: evt-cajon-sale .2s ease-in forwards; }
.evt-cajon-fondo.evt-cajon--saliendo { animation: evt-fondo-sale .2s ease-in forwards; }
@media (prefers-reduced-motion: reduce) {
  .evt-cajon, .evt-cajon-fondo, .evt-cajon.evt-cajon--saliendo, .evt-cajon-fondo.evt-cajon--saliendo { animation: none; }
}

/* Un grupo de casillas se rotula como cualquier campo, no como un título. */
.evt-form .evt-form-campo > legend,
.evt-form .evt-form-campo > fieldset > legend,
.evt-form fieldset.evt-form-campo > legend {
  float: none;
  width: auto;
  margin: 0 0 6px;
  padding: 0;
  font-size: 14px;
  font-weight: 600;
  line-height: 1.4;
}

/* La edición de una página y la vista previa, en el panel lateral, con un marco. */
.evt-cajon.evt-cajon--pagina { width: min(860px, 100%); }
/* La vista previa sí es ancha: es la página pública, para navegarla. */
.evt-cajon.evt-cajon--vista { width: min(1400px, 96vw); }
.evt-cajon__fuera { margin-left: auto; margin-right: 12px; font-size: 14px; }
.evt-cajon__marco { flex: 1 1 auto; width: 100%; border: 0; background: var(--evt-fondo); }
body.evt-marco .evt-hoja { padding-top: 16px; padding-bottom: 24px; }


/* Un campo y su botón en la misma fila, a la misma altura; la ayuda, debajo. */
.evt-campo-con-boton { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
.evt-campo-con-boton > select,
.evt-campo-con-boton > input { flex: 1 1 16rem; width: auto; }
.evt-campo-con-boton > .btn,
.evt-campo-con-boton > .evt-btn { flex: 0 0 auto; }

/* Borrador, histórico o papelera: la tarjeta más clara y una banda cruzada
   en la esquina que lo dice (ADR-0041). La chapa de la lista lo repite. */
.evt-ficha__banda {
  position: absolute;
  top: 22px;
  right: -44px;
  z-index: 2;
  width: 170px;
  padding: 5px 0;
  transform: rotate(45deg);
  background: var(--evt-esp);
  color: #fff;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: .06em;
  text-align: center;
  text-transform: uppercase;
  box-shadow: 0 2px 6px rgba(16, 24, 40, .25);
  pointer-events: none;
}
.evt-ficha--historico .evt-ficha__banda { background: #2b3036; }
.evt-ficha--papelera .evt-ficha__banda { background: var(--evt-mal); }
/* Se apaga lo que cuenta el evento, no el pie: publicarlo es justo lo que
   se viene a hacer con un borrador. */
.evt-ficha--borrador .evt-ficha__cartel,
.evt-ficha--borrador .evt-ficha__cuerpo > :not(.evt-ficha__pie),
.evt-ficha--papelera .evt-ficha__cartel,
.evt-ficha--papelera .evt-ficha__cuerpo > :not(.evt-ficha__pie) { opacity: .6; }
.evt-ficha--historico .evt-ficha__cartel { filter: grayscale(1); opacity: .8; }
.evt-fila--borrador > td,
.evt-fila--papelera > td { opacity: .65; }
.evt-fila--borrador > td:last-child,
.evt-fila--papelera > td:last-child { opacity: 1; }

/* La paginación del listado, centrada bajo la cuadrícula, que también lo está. */
.evt-paginas .evt-acciones {
  justify-content: center;
  align-items: center;
  margin-top: 1.5rem;
}

/* «Publicación», encima de los datos del evento. */
.evt-publicacion {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.evt-publicacion h2 { margin: 0; font-size: 1.05rem; }
.evt-publicacion .evt-sub { margin: 2px 0 0; }

/* Borrar una inscripción pide su correo (ADR-0043). Sin guion se escribe en
   el propio formulario; con guion lo pide el diálogo y el campo sobra. */
.evt-borrar-escrito { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px; }
.evt-escribe { display: inline-flex; flex-direction: column; gap: 2px; margin: 0; font-size: .85rem; }
.evt-escribe input { max-width: 16rem; }
.evt-app-js .evt-escribe { display: none; }
.evt-form .evt-form-campo > fieldset { margin: 0; padding: 0; border: 0; min-width: 0; }
.evt-form .evt-form-campo > fieldset > label { display: block; font-weight: 400; }

/* SweetAlert2 abre por encima del panel lateral, que ya está a 100 001: un
   diálogo que se pide desde el panel no puede quedarse debajo. */
body .swal2-container { z-index: 100010; }

/* Asistencia: el QR de cada punto, grande para proyectarlo o imprimirlo (ADR-0053). */
.evt-puntos { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); }
.evt-qr svg { display: block; width: 100%; max-width: 15rem; height: auto; background: #fff; }
.evt-qr:empty { display: none; }
.evt-punto a { overflow-wrap: anywhere; }
/* Un botón que nace oculto se queda oculto aunque su clase le ponga `display`. */
.evt-punto [hidden] { display: none !important; }
.evt-qr-despues ol { margin: .25rem 0 0; padding-left: 1.2em; }
.evt-qr-despues p { margin: 0; }
.evt-ayuda-qr { margin-block: 1rem; }
.evt-ayuda-qr summary { cursor: pointer; font-weight: 600; }
.evt-ayuda-qr ul { margin: .5rem 0 0; padding-left: 1.2em; }
.evt-ayuda-qr li { margin-bottom: .4rem; }
',
  'css/evt-evento.css' => '/*
 * evt-evento.css — la hoja de la página pública de un evento.
 *
 * Mobile-first y sin una sola media query que decida una rejilla: las rejillas
 * son `repeat(auto-fit, minmax(min(Npx,100%),1fr))`, que mide el CONTENEDOR y
 * no la ventana. Ya se corrigió una vez —las `col-*` de Bootstrap creían que
 * cabían cuatro columnas dentro de un contenedor de 645 px— y no se vuelve
 * atrás.
 *
 * TODO el aspecto sale de las propiedades personalizadas de abajo. El CSS a
 * medida de un evento cambia UN token y no pelea con la especificidad de nadie:
 *
 *     :root { --evt-fondo: #7b1e3a; --evt-radio: 0; }
 *
 * Los valores que el evento elige en el panel de apariencia los escribe
 * `EventLayout::tokens()` en un `<style>` propio, después de esta hoja y antes
 * del CSS a medida. Aquí solo están los valores por defecto.
 */

:root {
	/* Los colores de la cabecera, que es lo que cada evento elige. */
	--evt-fondo: #0a3d62;
	--evt-texto: #ffffff;
	/* El acento: títulos de tarjeta, «Acerca de», rayas. Sin él, el de la cabecera. */
	--evt-acento: var(--evt-fondo);
	/* Una imagen detrás del color de la cabecera, `url(…)`; ninguna por defecto. */
	--evt-fondo-img: none;

	/* Las dos tipografías. Vacías = las del navegador. */
	--evt-tipo-titulo: system-ui, -apple-system, "Segoe UI", Roboto, "Open Sans", Arial, sans-serif;
	--evt-tipo-texto: system-ui, -apple-system, "Segoe UI", Roboto, "Open Sans", Arial, sans-serif;

	/* La página. */
	--evt-papel: #ffffff;
	/* El gris del texto y el casi negro de los títulos, los de siempre. */
	--evt-tinta: #666666;
	--evt-titulos: #333333;
	--evt-suave: #f5f9fb;
	--evt-borde: rgba(0, 0, 0, 0.12);
	--evt-enlace: #1d6fa5;
	--evt-foco: #b8860b;
	--evt-sombra: 0 2px 12px rgba(0, 0, 0, 0.14);

	/* El programa: la raya entre huecos y el color de cada familia de tipos,
	   los de siempre. */
	--evt-raya: #7193bc;
	--evt-tipo-charla: #4a70a0;
	--evt-tipo-practica: #8a5d00;
	--evt-tipo-taller: #3d7a4f;
	--evt-tipo-protocolo: #721f37;

	/* El pie: color de quien despliega; sin él, el suave de la página. */
	--evt-pie: var(--evt-suave);
	--evt-pie-texto: var(--evt-tinta);

	/* Medidas. El gutter se define AQUÍ y en ningún otro sitio. El ancho es el
	   80 % de la ventana hasta 1080 px, como la página de siempre. */
	--evt-ancho: min(1080px, 80vw + 2 * var(--evt-espacio));
	--evt-espacio: clamp(1rem, 4vw, 2rem);
	--evt-radio: 0.4rem;

	/* El avatar de quien no tiene foto: figura clara sobre gris, el de siempre. */
	--evt-avatar-fondo: #c5ccd3;
	--evt-avatar-figura: #eef1f4;

	/* Forma de las fotos de personas: 0 cuadrada, 50% redonda. */
	--evt-forma: 0;

	/* Tipografía fluida: un solo sitio donde se decide cada escalón. */
	--evt-t-titulo: clamp(2rem, 1.2rem + 3vw, 2.875rem);
	--evt-t-lema: clamp(1.05rem, 0.95rem + 0.6vw, 1.35rem);
	--evt-t-h2: clamp(1.6rem, 1.2rem + 1.6vw, 2.5rem);
	--evt-t-texto: clamp(1rem, 0.95rem + 0.2vw, 1.0625rem);
	--evt-t-portada: clamp(1.05rem, 0.95rem + 0.4vw, 1.25rem);
	--evt-t-menudo: 0.875rem;
}

/* ─── el documento ────────────────────────────────────────────────────── */

.evt-ev {
	margin: 0;
	background: var(--evt-papel);
	color: var(--evt-tinta);
	font-family: var(--evt-tipo-texto);
	font-size: var(--evt-t-texto);
	line-height: 1.65;
	/* A 320 px no se desborda nada: ni una palabra larga ni una URL pegada. */
	overflow-wrap: break-word;
}

.evt-ev * {
	box-sizing: border-box;
}

.evt-ev img,
.evt-ev svg,
.evt-ev video,
.evt-ev iframe {
	max-width: 100%;
	height: auto;
}

.evt-ev h1,
.evt-ev h2,
.evt-ev h3,
.evt-ev h4 {
	color: var(--evt-titulos);
	font-family: var(--evt-tipo-titulo);
	font-weight: 500;
	line-height: 1.3;
}

/* El nombre del evento en el «Acerca de» de la portada, y lo que lo pida. */
.evt-ev .evt-ev__acento {
	color: var(--evt-acento);
}

.evt-ev a {
	color: var(--evt-enlace);
}

/* Foco visible, siempre y sobre cualquier fondo: dos anillos, uno claro y
   otro oscuro, para que se vea igual sobre la cabecera de color y sobre el
   papel blanco. */
.evt-ev :focus-visible {
	outline: 3px solid var(--evt-foco);
	outline-offset: 2px;
	border-radius: 2px;
}

/* El único sitio donde se define el gutter lateral. */
.evt-ev__ancho {
	width: 100%;
	max-width: var(--evt-ancho);
	margin-inline: auto;
	padding-inline: var(--evt-espacio);
}

/* Saltar al contenido: fuera de la vista hasta que recibe el foco. */
.evt-ev__saltar {
	position: absolute;
	left: -9999px;
	top: 0;
	z-index: 100;
	padding: 0.6rem 1rem;
	background: var(--evt-papel);
	color: var(--evt-tinta);
	font-weight: 700;
	text-decoration: none;
}

.evt-ev__saltar:focus {
	left: 0;
}

/* Lo que solo lee quien usa un lector de pantalla. La define WordPress y la
   define Bootstrap con otro nombre; aquí también, para que la hoja aguante
   sola si no llega ninguna de las dos. */
.evt-ev .screen-reader-text {
	position: absolute;
	width: 1px;
	height: 1px;
	margin: -1px;
	padding: 0;
	border: 0;
	overflow: hidden;
	clip-path: inset(50%);
	white-space: nowrap;
}

/* ─── la barra de arriba: logo y secciones ────────────────────────────── */

.evt-ev__barra {
	background: var(--evt-papel);
}

.evt-ev__barra > div {
	position: relative;
	display: flex;
	gap: 1rem;
	align-items: center;
	min-height: 90px;
}

.evt-ev__marca {
	flex: none;
}

.evt-ev__marca img {
	display: block;
	max-height: 90px;
	width: auto;
}

/* Todo en una línea: las secciones ocupan lo que sobra, pegadas a la cuenta. */
.evt-ev__nav {
	display: flex;
	flex: 1;
	justify-content: flex-end;
}

.evt-ev__nav ul {
	display: flex;
	flex-wrap: nowrap;
	margin: 0;
	padding: 0.5rem 0;
	list-style: none;
}

/* El menú plegado, solo cuando la línea no da para todo. */
.evt-ev__menu {
	display: none;
}

.evt-ev__menu > summary {
	display: grid;
	place-items: center;
	width: 44px;
	height: 44px;
	border-radius: var(--evt-radio);
	color: var(--evt-titulos);
	list-style: none;
	cursor: pointer;
}

.evt-ev__menu > summary::-webkit-details-marker {
	display: none;
}

.evt-ev__menu[open] > summary {
	background: var(--evt-suave);
}

.evt-ev__menu > nav {
	position: absolute;
	top: 100%;
	right: 0;
	left: 0;
	z-index: 20;
	padding: 0.5rem var(--evt-espacio);
	background: var(--evt-papel);
	box-shadow: 0 6px 18px rgb(0 0 0 / 12%);
}

.evt-ev__menu ul {
	display: flex;
	flex-direction: column;
	margin: 0;
	padding: 0;
	list-style: none;
}

.evt-ev__menu a {
	padding-block: 0.75rem;
}

@media (max-width: 1280px) {
	.evt-ev__nav {
		display: none;
	}

	.evt-ev__menu {
		display: block;
	}
}

.evt-ev__nav a,
.evt-ev__menu a {
	display: flex;
	white-space: nowrap;
	align-items: center;
	gap: 0.35rem;
	padding: 0.35rem 0.6rem;
	color: var(--evt-tinta);
	font-family: var(--evt-tipo-texto);
	font-size: 0.8125rem;
	text-decoration: none;
	text-transform: uppercase;
}

.evt-ev__nav-icono {
	flex: none;
	opacity: 0.75;
}

.evt-ev__nav a:hover,
.evt-ev__nav [aria-current="page"],
.evt-ev__menu a:hover,
.evt-ev__menu [aria-current="page"] {
	color: var(--evt-titulos);
	box-shadow: inset 0 -2px 0 var(--evt-acento);
}

/* ─── portada de la cabecera ──────────────────────────────────────────── */

.evt-ev__portada {
	position: relative;
	background-color: var(--evt-fondo);
	background-image: var(--evt-fondo-img);
	background-position: top left;
	background-blend-mode: darken;
	color: var(--evt-texto);
	padding-block: 0.6rem 100px;
}

.evt-ev__portada a {
	color: inherit;
}

/* En una sección el título va en el gris de los títulos, que el degradado
   empieza en blanco; su color es para la entradilla y la raya. */
.evt-ev:not(.evt-ev--portada) .evt-ev__portada .evt-ev__titulo {
	color: var(--evt-titulos);
}

/* Las secciones: de blanco arriba a su color abajo, como siempre. La portada
   del evento se queda con el color liso. */
.evt-ev:not(.evt-ev--portada) .evt-ev__portada {
	/* Sin color de base: la fusión `darken` de la imagen se comería el blanco. */
	background-color: transparent;
	background-image: var(--evt-fondo-img), linear-gradient(180deg, var(--evt-papel), var(--evt-fondo));
}

/* Texto a la izquierda e ilustración a la derecha; en estrecho, una columna. */
.evt-ev__portada-rejilla {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr));
	gap: var(--evt-espacio);
	align-items: start;
}

.evt-ev__portada .evt-ev__titulo,
.evt-ev__portada .evt-ev__lema {
	color: inherit;
}

.evt-ev__dibujo {
	justify-self: center;
	max-height: 400px;
	width: auto;
}

.evt-ev__portada--banner {
	padding: 0;
	background: transparent;
}

.evt-ev__banner {
	display: block;
	width: 100%;
	height: auto;
}

.evt-ev__logo {
	max-height: 90px;
	width: auto;
	margin-top: 1rem;
}

.evt-ev__titulo {
	margin: 0;
	padding-top: 2.5rem;
	font-size: var(--evt-t-titulo);
	font-weight: 500;
}

.evt-ev__lema {
	margin: 0.6rem 0 0;
	font-family: var(--evt-tipo-titulo);
	font-size: var(--evt-t-lema);
	font-weight: 400;
}

.evt-ev__linea {
	width: 90px;
	height: 2px;
	margin: 1.4rem 0;
	background: currentColor;
}

.evt-ev__datos {
	display: flex;
	flex-direction: column;
	margin: 0;
	font-size: 1.125rem;
	line-height: 1.4;
}

.evt-ev__entrada {
	margin: 0;
	font-size: 1.125rem;
	font-style: italic;
	line-height: 1.3;
}

.evt-ev__acciones {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 0.6rem;
	margin: 1.1rem 0 0;
}

.evt-ev__estado {
	padding: 0.15rem 0.7rem;
	border: 1px solid currentColor;
	border-radius: 999px;
	font-size: var(--evt-t-menudo);
}

.evt-ev__hashtag {
	font-size: var(--evt-t-menudo);
	opacity: 0.9;
}

/* Los dos van con `.evt-ev__acciones` delante para poder con
   `.evt-ev__portada a{color:inherit}`, que es más específica que una clase
   sola y dejaba el botón de inscripción en blanco sobre blanco. */
.evt-ev__acciones .evt-ev__boton,
.evt-ev__acciones .evt-ev__gestion {
	display: inline-block;
	padding: 0.45rem 1rem;
	border: 1px solid currentColor;
	border-radius: 0;
	font-size: var(--evt-t-menudo);
	font-weight: 700;
	letter-spacing: 1px;
	text-decoration: none;
	text-transform: uppercase;
}

.evt-ev__acciones .evt-ev__boton {
	background: var(--evt-texto);
	color: var(--evt-fondo);
}

/* La silueta del pie de la cabecera, pegada al borde de abajo. */
.evt-ev__separador {
	position: absolute;
	left: 0;
	bottom: -1px;
	display: block;
	width: 100%;
	height: 60px;
}

/* ─── el cuerpo: los bloques ──────────────────────────────────────────────
 *
 * Cada bloque con nombre —`contenido`, `cartel`, `secciones` y los que
 * registren las pantallas que vengan— sale envuelto en
 * `<section class="evt-ev__bloque evt-ev__bloque--NOMBRE">`. Lo que viste a
 * cada uno se escribe aquí y SOLO con los tokens de arriba: ni un color, ni un
 * espacio ni un radio a fuego, para que el CSS a medida de un evento cambie un
 * token y no tenga que pelearse con la especificidad de nadie.
 */

.evt-ev__main {
	display: block;
	padding-block: calc(var(--evt-espacio) * 1.4);
}

/* La portada: la presentación en dos tercios y el cartel en el otro, como
   siempre. Con `flex-wrap` y bases, no con una media query: en estrecho el
   cartel baja solo. Todo lo demás ocupa la fila entera. */
.evt-ev--portada .evt-ev__main {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-start;
	gap: calc(var(--evt-espacio) * 1.4) calc(var(--evt-espacio) * 2);
}

.evt-ev--portada .evt-ev__main > * {
	flex: 1 1 100%;
	margin-top: 0;
}

.evt-ev--portada .evt-ev__main > .evt-ev__bloque--contenido {
	flex: 2 1 28rem;
	font-size: var(--evt-t-portada);
	line-height: 1.5;
}

.evt-ev--portada .evt-ev__main > .evt-ev__bloque--cartel {
	flex: 1 1 14rem;
}

.evt-ev--portada .evt-ev__bloque--contenido h2 {
	font-size: var(--evt-t-h2);
}

.evt-ev--portada .evt-ev__bloque--contenido h2::after {
	content: "";
	display: block;
	width: 90px;
	height: 3px;
	margin-top: 1.2rem;
	background: var(--evt-acento);
}

.evt-ev__main > .evt-ev__bloque + .evt-ev__bloque {
	margin-top: calc(var(--evt-espacio) * 1.4);
}

.evt-ev__bloque > h2 {
	font-size: var(--evt-t-h2);
	margin-top: 0;
}

/* Toda rejilla de la página, con o sin Bootstrap: mide el contenedor. */
/* `auto-fill` y no `auto-fit`: con dos secciones, dos tarjetas del ancho de
   siempre —cuatro por fila— y no dos que se estiran hasta ocuparlo todo. */
.evt-ev__rejilla {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(min(200px, 100%), 1fr));
	gap: var(--evt-espacio);
}

.evt-ev__tarjeta {
	position: relative;
	display: flex;
	flex-direction: column;
	height: 100%;
	overflow: hidden;
	background: var(--evt-suave);
	border-radius: var(--evt-radio);
}

.evt-ev__tarjeta img {
	display: block;
	width: 100%;
	aspect-ratio: 1;
	object-fit: contain;
}

/* La tarjeta sin imagen: el icono de la sección, en el color de acento y en
   el mismo cuadrado que ocuparía la imagen. */
.evt-ev__tarjeta-icono {
	display: flex;
	align-items: center;
	justify-content: center;
	aspect-ratio: 1;
	color: var(--evt-acento);
}

.evt-ev__tarjeta-icono svg {
	width: 40%;
	height: auto;
}

.evt-ev__tarjeta h3 {
	margin: 0;
	padding: 0.9rem 1rem 0;
	color: var(--evt-acento);
	font-size: 1.25rem;
	font-weight: 700;
	text-align: center;
}

.evt-ev__tarjeta h3 a {
	color: inherit;
	text-decoration: none;
}

/* El enlace del título cubre la tarjeta entera: se pulsa también en la imagen
   o en el icono, y sigue siendo un solo enlace para el lector de pantalla. */
.evt-ev__tarjeta h3 a::after {
	content: "";
	position: absolute;
	inset: 0;
}

.evt-ev__tarjeta:focus-within {
	outline: 2px solid var(--evt-acento);
	outline-offset: 2px;
}

.evt-ev__tarjeta p {
	margin: 0;
	padding: 0.6rem 1rem 1.2rem;
}

/* Las fotos de personas toman la forma que elija el evento. */
.evt-ev__retrato {
	border-radius: var(--evt-forma);
	aspect-ratio: 1;
	object-fit: cover;
}

.evt-ev__cartel {
	margin: 0 auto;
	max-width: min(520px, 100%);
	text-align: center;
}

.evt-ev__cartel img {
	border-radius: var(--evt-radio);
	box-shadow: var(--evt-sombra);
}

.evt-ev__cartel figcaption {
	margin-top: 0.5rem;
	font-size: var(--evt-t-menudo);
	opacity: 0.8;
}

/* ─── ponentes y programa (ProgrammeBlock) ────────────────────────────── */

.evt-ev__personas {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(min(180px, 100%), 1fr));
	gap: var(--evt-espacio);
	margin: 0;
	padding: 0;
	list-style: none;
	text-align: center;
}

.evt-ev__personas h3 {
	margin: 0.6rem 0 0.2rem;
	font-size: 1.05rem;
}

.evt-ev__personas h3 a,
.evt-ev__actividad h3 a,
.evt-ev__hueco h3 a {
	color: inherit;
	text-decoration: none;
}

.evt-ev__personas--fichas {
	grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr));
	text-align: left;
}

.evt-ev__personas--fichas .evt-ev__persona {
	display: grid;
	grid-template-columns: 96px minmax(0, 1fr);
	gap: 1rem;
	align-items: start;
}

.evt-ev__personas--fichas h3 {
	margin-top: 0;
}

.evt-ev__persona p {
	margin: 0.3rem 0 0;
}

.evt-ev__retrato {
	display: block;
	width: 100%;
	max-width: 180px;
	margin-inline: auto;
}

.evt-ev__retrato--vacio {
	display: flex;
	align-items: flex-end;
	justify-content: center;
	overflow: hidden;
	background: var(--evt-avatar-fondo);
	color: var(--evt-avatar-figura);
}

.evt-ev__retrato--vacio svg {
	width: 88%;
	height: 88%;
	fill: currentColor;
}

.evt-ev__cargo {
	font-size: var(--evt-t-menudo);
	opacity: 0.8;
}

.evt-ev__ficha {
	display: grid;
	grid-template-columns: minmax(0, 200px) minmax(0, 1fr);
	gap: var(--evt-espacio);
	align-items: start;
}

.evt-ev__ficha--actividad {
	grid-template-columns: minmax(0, 1fr);
}

.evt-ev__ficha h2 {
	margin: 0 0 0.3rem;
}

@media (max-width: 600px) {
	.evt-ev__ficha {
		grid-template-columns: minmax(0, 1fr);
	}
}

.evt-ev__dia {
	margin: calc(var(--evt-espacio) * 1.2) 0 0.6rem;
	padding-bottom: 0.3rem;
	border-bottom: 2px solid var(--evt-acento);
	font-size: 1.2rem;
	text-transform: uppercase;
}

/* El día con su cuenta al lado: la raya la pone la cabecera y no el título. */
.evt-prog__cab {
	display: flex;
	flex-wrap: wrap;
	align-items: baseline;
	justify-content: space-between;
	gap: 0.25rem 1rem;
	margin-top: calc(var(--evt-espacio) * 1.2);
	border-bottom: 2px solid var(--evt-acento);
}

.evt-prog__cab .evt-ev__dia {
	margin: 0;
	border-bottom: 0;
}

.evt-prog__cuenta {
	margin: 0 0 0.3rem;
	font-size: var(--evt-t-menudo);
}

/* Las pestañas del programa, cuando hay guion que las monte: una tarjeta por
   día, que en un móvil se apilan. */
.evt-ev__pestanas {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr));
	gap: 0.6rem;
	margin-bottom: 1rem;
}

.evt-ev__pestanas button {
	padding: 0.75rem 1rem;
	border: 2px solid var(--evt-borde);
	border-radius: 0.5rem;
	background: var(--evt-papel);
	color: var(--evt-titulos);
	font: inherit;
	font-weight: 700;
	text-align: start;
	cursor: pointer;
}

.evt-ev__pestanas [aria-selected="true"] {
	border-color: var(--evt-acento);
	background: var(--evt-suave);
	color: var(--evt-acento);
}

.evt-ev__programa--pestanas .evt-prog__cab {
	margin-top: 0;
}

/* La barra del programa: filtrar por tipo, plegar o desplegar las
   descripciones y buscar. La enseña el guion, que es quien la mueve. */
.evt-prog__barra {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
	margin-bottom: 1rem;
	padding: 0.9rem 1rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.5rem;
	background: var(--evt-suave);
}

.evt-prog__botones {
	display: flex;
	flex-wrap: wrap;
	gap: 0.4rem;
}

.evt-prog__boton {
	padding: 0.35rem 0.75rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.375rem;
	background: var(--evt-papel);
	color: var(--evt-titulos);
	font: inherit;
	font-size: 0.8125rem;
	cursor: pointer;
}

/* El pulsado, como la pestaña elegida: el acento en el borde y en la letra.
   No se rellena con él: el color de letra de la cabecera está pensado para
   su imagen de fondo y puede no leerse encima del acento. */
.evt-prog__boton[aria-pressed="true"] {
	border-color: var(--evt-acento);
	box-shadow: inset 0 0 0 1px var(--evt-acento);
	color: var(--evt-acento);
	font-weight: 700;
}

.evt-prog__buscar {
	flex: 1 1 100%;
	margin: 0;
}

.evt-prog__buscar input {
	width: 100%;
	padding: 0.5rem 0.75rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.375rem;
	background: var(--evt-papel);
	color: var(--evt-titulos);
	font: inherit;
	font-size: var(--evt-t-menudo);
}

.evt-prog__vacio {
	margin: 1rem 0;
	padding: 1.5rem 1rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.5rem;
	background: var(--evt-suave);
	text-align: center;
}

/* Lo que el guion esconde —una franja filtrada, la barra sin guion— se va de
   verdad: las filas tienen su `display` y le ganarían al atributo. */
.evt-ev__programa [hidden] {
	display: none !important;
}

/* El acordeón: un `<details>` por día, sin guion. */
.evt-ev__programa--acordeon summary {
	cursor: pointer;
}

.evt-ev__programa--acordeon details[open] summary {
	margin-bottom: 0.6rem;
}

.evt-ev__parrilla,
.evt-ev__actividades,
.evt-ev__gente {
	margin: 0;
	padding: 0;
	list-style: none;
}

.evt-ev__tipo,
.evt-ev__sala {
	display: inline-block;
	margin-right: 0.4rem;
	font-size: var(--evt-t-menudo);
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.03em;
	opacity: 0.75;
}

.evt-ev__sala {
	font-weight: 400;
	text-transform: none;
}

/* Cada franja del programa (ADR-0064): la hora delante, que es por donde se
   busca, y al lado qué es, dónde y quién. El color del tipo se queda en su
   rótulo. */
.evt-ev__hueco {
	--evt-tipo-color: var(--evt-tinta);
	display: grid;
	grid-template-columns: 8.5rem minmax(0, 1fr);
	gap: 0.3rem 1.5rem;
	padding: 1.25rem 0;
	border-bottom: 1px solid var(--evt-raya);
}

.evt-ev__hueco--conferencia,
.evt-ev__hueco--ponencia {
	--evt-tipo-color: var(--evt-tipo-charla);
}

.evt-ev__hueco--practicas,
.evt-ev__hueco--mesa {
	--evt-tipo-color: var(--evt-tipo-practica);
}

.evt-ev__hueco--taller,
.evt-ev__hueco--panel {
	--evt-tipo-color: var(--evt-tipo-taller);
}

.evt-ev__hueco--descanso,
.evt-ev__hueco--inauguracion,
.evt-ev__hueco--clausura {
	--evt-tipo-color: var(--evt-tipo-protocolo);
}

.evt-ev__actividad h3 {
	margin: 0 0 0.4rem;
	font-size: 1.1rem;
}

.evt-ev__hora {
	color: var(--evt-acento);
	font-size: 1.0625rem;
	font-weight: 700;
	font-variant-numeric: tabular-nums;
	white-space: nowrap;
}

.evt-ev__hueco .evt-ev__tipo {
	display: block;
	margin: 0 0 0.25rem;
	color: var(--evt-tipo-color);
	font-size: 0.75rem;
	letter-spacing: 0.06em;
	opacity: 1;
}

.evt-ev__hueco .evt-ev__sala {
	margin: 0;
	color: var(--evt-tinta);
	font-size: 0.75rem;
	letter-spacing: 0;
	opacity: 1;
}

.evt-ev__hueco .evt-ev__tipo .evt-ev__sala::before {
	content: "·";
	margin-inline: 0.4em;
}

.evt-ev__hueco h3 {
	margin: 0;
	color: var(--evt-titulos);
	font-family: var(--evt-tipo-texto);
	font-size: 1.125rem;
	font-weight: 600;
	line-height: 1.35;
}

/* Quién: en una línea, que el nombre no es lo que se busca primero. */
.evt-ev__hueco .evt-ev__gente {
	display: flex;
	flex-wrap: wrap;
	gap: 0 0.35rem;
	margin-top: 0.2rem;
	font-size: var(--evt-t-menudo);
}

.evt-ev__hueco .evt-ev__gente li {
	margin: 0;
}

.evt-ev__hueco .evt-ev__gente li:not(:last-child)::after {
	content: ",";
}

/* «Info»: la descripción, plegada. El botón va arriba a la derecha, a la
   altura del título, y lo que abre ocupa todo el ancho. */
.evt-prog__sesion {
	position: relative;
}

.evt-prog__sesion--info {
	padding-inline-end: 5.25rem;
}

.evt-prog__info > summary {
	position: absolute;
	inset-block-start: 0;
	inset-inline-end: 0;
	padding: 0.2rem 0.6rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.3rem;
	background: var(--evt-papel);
	color: var(--evt-acento);
	font-size: 0.75rem;
	font-weight: 600;
	list-style: none;
	cursor: pointer;
}

.evt-prog__info > summary::-webkit-details-marker {
	display: none;
}

.evt-prog__info > summary::before {
	content: "+ ";
}

.evt-prog__info[open] > summary::before {
	content: "− ";
}

.evt-prog__panel {
	margin: 0.6rem -5.25rem 0 0;
	padding: 0.75rem 0.9rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.375rem;
	background: var(--evt-suave);
	font-size: var(--evt-t-menudo);
	line-height: 1.55;
}

.evt-prog__panel p {
	margin: 0;
}

.evt-prog__panel .evt-prog__ficha {
	margin-top: 0.5rem;
	padding-top: 0.4rem;
	border-top: 1px solid var(--evt-borde);
	font-weight: 600;
	text-align: end;
}

/* Los talleres que van a la vez: una sola franja, y dentro su lista, colgada
   de una raya del color de los talleres. */
.evt-prog__etiqueta {
	display: inline-block;
	padding: 0.1rem 0.5rem;
	border-radius: 0.25rem;
	background: color-mix(in srgb, var(--evt-tipo-taller) 12%, transparent);
}

.evt-prog__nota {
	margin: 0.15rem 0 0;
	font-size: var(--evt-t-menudo);
}

.evt-prog__talleres {
	display: grid;
	gap: 0.5rem;
	margin: 0.9rem 0 0;
	padding: 0 0 0 1rem;
	border-inline-start: 3px solid var(--evt-tipo-taller);
	list-style: none;
	counter-reset: evt-taller;
}

.evt-prog__taller {
	padding: 0.6rem 0.9rem;
	border: 1px solid var(--evt-borde);
	border-radius: 0.375rem;
	background: var(--evt-suave);
	counter-increment: evt-taller;
}

.evt-prog__taller h4 {
	margin: 0;
	color: var(--evt-titulos);
	font-family: var(--evt-tipo-texto);
	font-size: 0.9375rem;
	font-weight: 600;
	line-height: 1.35;
}

.evt-prog__taller h4::before {
	content: counter(evt-taller) ". ";
	color: var(--evt-tipo-taller);
	font-weight: 700;
}

.evt-prog__taller h4 a {
	color: inherit;
	text-decoration: none;
}

.evt-prog__taller .evt-prog__info > summary {
	color: var(--evt-tipo-taller);
}

.evt-prog__taller .evt-prog__panel {
	background: var(--evt-papel);
}

.evt-ev__actividades {
	display: grid;
	gap: var(--evt-espacio);
}

.evt-ev__actividad {
	padding: 1rem 1.2rem;
	background: var(--evt-suave);
	border-radius: var(--evt-radio);
}

.evt-ev__actividad p {
	margin: 0.4rem 0;
}

.evt-ev__gente li {
	margin: 0.15rem 0;
}

.evt-ev__cuando {
	font-size: var(--evt-t-menudo);
	font-weight: 700;
}

.evt-ev__video {
	position: relative;
	margin: 0.8rem 0;
	aspect-ratio: 16 / 9;
}

.evt-ev__video--fichero {
	aspect-ratio: auto;
}

.evt-ev__video iframe {
	position: absolute;
	inset: 0;
	width: 100%;
	height: 100%;
}

@media (max-width: 600px) {
	.evt-ev__hueco {
		grid-template-columns: minmax(0, 1fr);
	}

	.evt-ev__hora {
		justify-self: start;
		padding: 0.1rem 0.6rem;
		border-radius: 0.25rem;
		background: var(--evt-suave);
	}

	.evt-prog__sesion--info {
		padding-inline-end: 0;
	}

	.evt-prog__info > summary {
		position: static;
		display: inline-block;
		margin-top: 0.4rem;
	}

	.evt-prog__panel {
		margin-inline-end: 0;
	}

	.evt-prog__talleres {
		padding-left: 0.6rem;
	}
}

/* La página de contacto: dónde, teléfono y correo, cada uno con su icono en
   el color de la cabecera. Salen de los campos de la página (ProgrammeBlock). */
.evt-ev__contacto {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr));
	gap: var(--evt-espacio);
	text-align: center;
}

.evt-ev__contacto > div::before {
	content: "";
	display: block;
	width: 60px;
	height: 60px;
	margin: 0 auto 1rem;
	background: var(--evt-fondo);
	mask: var(--evt-icono) center / contain no-repeat;
}

.evt-ev__contacto p {
	margin: 0 0 1rem;
}

.evt-ev__contacto-lugar {
	--evt-icono: url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\'%3E%3Cpath d=\'M12 2a7 7 0 0 0-7 7c0 5.3 7 13 7 13s7-7.7 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z\'/%3E%3C/svg%3E");
}

.evt-ev__contacto-telefono {
	--evt-icono: url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\'%3E%3Cpath d=\'M16 1H8a2 2 0 0 0-2 2v18a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zm-4 21a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm4-5H8V4h8z\'/%3E%3C/svg%3E");
}

.evt-ev__contacto-correo {
	--evt-icono: url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\'%3E%3Cpath d=\'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z\'/%3E%3C/svg%3E");
}

/* «Descargar programa»: el botón gris grande con su icono, centrado. */
.evt-ev__descarga {
	margin: 0 0 var(--evt-espacio);
	text-align: center;
}

.evt-ev .evt-ev__descargar {
	display: inline-flex;
	flex-direction: column;
	align-items: center;
	gap: 0.2rem;
	padding: 0.6rem 1.2rem;
	border-radius: var(--evt-radio);
	background: var(--evt-tinta);
	color: var(--evt-papel);
	font-size: var(--evt-t-menudo);
	text-decoration: none;
}

.evt-ev .evt-ev__descargar:hover {
	background: var(--evt-titulos);
}

/* El programa en PDF dentro de la página: a lo ancho y casi tan alto como la
   pantalla. Lo de dentro es lo que se ve donde el navegador no pinta el PDF. */
.evt-ev__visor {
	display: block;
	width: 100%;
	height: 85vh;
	border: 1px solid var(--evt-borde);
	border-radius: var(--evt-radio);
}

.evt-ev__visor img {
	width: 100%;
	height: 100%;
	object-fit: contain;
	object-position: top;
}

.evt-ev__visor p {
	padding: var(--evt-espacio);
	text-align: center;
}

/* Los logos corporativos, en fila al pie de la portada. */
.evt-ev__bloque--logos {
	padding-block: calc(var(--evt-espacio) * 2);
}

.evt-ev__logos {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	justify-content: center;
	gap: calc(var(--evt-espacio) * 1.5);
	margin: 0;
	padding: 0;
	list-style: none;
}

.evt-ev__logos img {
	display: block;
	max-height: 110px;
	width: auto;
}

/* Una tabla nunca empuja la página: se desplaza ella sola. */
.evt-ev__bloque table {
	display: block;
	max-width: 100%;
	overflow-x: auto;
	border-collapse: collapse;
}

/* La cuenta, siempre a la derecha: «Acceder» o quién ha entrado. El bloque
   de quien ha entrado es el mismo que en la cabecera del aplicativo. */
.evt-ev__acceder {
	margin-left: auto;
	padding: 0.4rem 0.9rem;
	border: 1px solid currentColor;
	border-radius: 999px;
	color: var(--evt-tinta);
	font-weight: 600;
	text-decoration: none;
}

.evt-yo {
	position: relative;
	margin-left: auto;
}

.evt-yo > summary {
	display: flex;
	gap: 0.6rem;
	align-items: center;
	padding: 0.4rem 0.8rem 0.4rem 0.5rem;
	border-radius: 12px;
	background: var(--evt-suave);
	list-style: none;
	cursor: pointer;
}

.evt-yo > summary::-webkit-details-marker {
	display: none;
}

.evt-yo > summary:hover,
.evt-yo[open] > summary {
	background: var(--evt-borde);
}

.evt-yo-ava {
	display: grid;
	flex: none;
	place-items: center;
	width: 36px;
	height: 36px;
	border-radius: 50%;
	background: var(--evt-papel);
	color: var(--evt-titulos);
	font-size: 0.8rem;
	font-weight: 700;
}

/* El nombre y el correo, en una línea; el ámbito, que puede ser largo, crece
   hasta dos. */
.evt-yo-txt {
	display: flex;
	flex-direction: column;
	overflow: hidden;
	max-width: 20rem;
	line-height: 1.25;
	text-align: left;
}

.evt-yo-n {
	display: flex;
	gap: 0.4rem;
	align-items: center;
	color: var(--evt-titulos);
	font-size: 0.9rem;
	font-weight: 600;
}

.evt-yo-r {
	overflow: hidden;
	color: var(--evt-tinta);
	font-size: 0.8rem;
	text-overflow: ellipsis;
	white-space: nowrap;
}

.evt-yo-a {
	display: -webkit-box;
	color: var(--evt-enlace);
	font-weight: 600;
	white-space: normal;
	-webkit-box-orient: vertical;
	-webkit-line-clamp: 2;
}

.evt-yo-a::before {
	display: inline-block;
	width: 8px;
	height: 8px;
	margin-right: 6px;
	border-radius: 50%;
	background: currentColor;
	content: "";
	vertical-align: 1px;
}

.evt-yo-menu {
	position: absolute;
	right: 0;
	z-index: 20;
	display: flex;
	flex-direction: column;
	width: max(100%, 12rem);
	max-width: calc(100vw - 2rem);
	margin-top: 0.3rem;
	padding: 0.4rem 0;
	background: var(--evt-papel);
	border: 1px solid var(--evt-borde);
	border-radius: 8px;
	box-shadow: 0 6px 18px rgb(0 0 0 / 12%);
}

.evt-yo-menu a {
	padding: 0.45rem 1rem;
	color: var(--evt-tinta);
	text-decoration: none;
}

.evt-yo-menu a:hover,
.evt-yo-menu a:focus-visible {
	background: var(--evt-suave);
}

@media (max-width: 600px) {
	.evt-yo-txt {
		display: none;
	}

	.evt-yo > summary {
		padding: 0.25rem;
	}
}

/* En la inscripción, lo que sale de la cuenta de quien se inscribe: en gris,
   porque no se puede cambiar. */
.evt-ins input[readonly] {
	background-color: var(--bs-secondary-bg, #e9ecef);
	color: var(--evt-tinta);
}

/* ─── el pie institucional ────────────────────────────────────────────── */

.evt-ev__pie {
	background: var(--evt-pie);
	color: var(--evt-pie-texto);
	padding-block: 0.9rem;
	font-size: var(--evt-t-menudo);
}

.evt-ev__pie > div {
	display: flex;
	flex-wrap: wrap;
	justify-content: space-between;
	gap: 0.5rem 1.5rem;
}

.evt-ev__pie a {
	color: inherit;
	text-decoration: none;
}

.evt-ev__pie a:hover,
.evt-ev__pie a:focus-visible {
	text-decoration: underline;
}

.evt-ev__pie-enlaces {
	display: flex;
	flex-wrap: wrap;
	gap: 0.5rem 1.2rem;
}

/* ─── impresión ───────────────────────────────────────────────────────── */

@media print {
	.evt-ev__barra,
	.evt-ev__menu,
	.evt-ev__saltar,
	.evt-ev__acciones {
		display: none;
	}

	.evt-ev__portada {
		color: #000;
		background: none;
	}
}

/* ─── mapa de la página de contacto (ADR-0046) ──────────────────────── */

.evt-ev__mapa-caja {
	margin-top: var(--evt-espacio);
}

/* Sin Leaflet la caja no ocupa nada: queda la lista de debajo. */
.evt-ev__mapa--listo {
	height: 380px;
	margin-bottom: 1rem;
	border-radius: var(--evt-radio);
}

.evt-ev__mapa-puntos {
	margin: 0;
	padding-left: 1.2em;
}

/* ─── la asistencia, abierta desde un QR (ADR-0053) ───────────────────── */

/* Quien escanea está en una cola con el móvil: solo el recuadro de asistencia,
   sin el texto de la página de inscripción ni el cartel. */
.evt-ev--asistencia .evt-ev__bloque:not(.evt-ev__bloque--inscripcion) {
	display: none;
}

.evt-asistencia {
	max-width: 32rem;
	margin-inline: auto;
	text-align: center;
}

.evt-asistencia__titulo {
	font-size: 1.5rem;
	margin-block: 0.5rem 1rem;
}

.evt-asistencia__evento {
	margin: 0;
	font-size: 0.95rem;
	opacity: 0.8;
}

.evt-asistencia__nombre {
	font-size: 1.15rem;
	font-weight: 600;
}

.evt-asistencia__ayuda {
	font-size: 0.95rem;
	margin-block: 0.75rem;
}

/* El botón, a todo el ancho y alto: se pulsa con el pulgar y sin apuntar. */
.evt-asistencia__boton {
	display: block;
	width: 100%;
	min-height: 3.5rem;
	font-size: 1.25rem;
}

.evt-asistencia__hecha {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 0.25rem;
	padding-block: 1.5rem;
	font-size: 1.1rem;
}

.evt-asistencia__tic {
	font-size: 3rem;
	line-height: 1;
}

.evt-asistencia__hora {
	font-size: 2.5rem;
	font-weight: 700;
	line-height: 1.1;
}

/* ─── el contador de plazas de cada taller (ADR-0056) ─────────────────── */

/* El color dice cuánto queda: verde mientras hay sitio, ámbar cuando quedan
   pocas, gris el completo. Lo pone esta hoja, esté o no Bootstrap. */
.evt-cupo {
	display: inline-block;
	margin-left: 0.35em;
	padding: 0.15em 0.55em;
	border-radius: 999px;
	font-size: 0.8em;
	font-weight: 600;
	line-height: 1.4;
	white-space: nowrap;
	vertical-align: 0.1em;
	background: #eef1f4;
	color: #1d2327;
}

.evt-cupo--hay {
	background: #e4f3e8;
	color: #1c5a2e;
}

.evt-cupo--pocas {
	background: #fdf0d8;
	color: #6f4300;
}

.evt-cupo--suya {
	background: #d1e7dd;
	color: #0f5132;
}

.evt-cupo--completo {
	background: #e3e7ec;
	color: #414b57;
}

/* ─── los talleres por franjas y en cuadrante (ADR-0060) ──────────────── */

/* Con o sin Bootstrap se tiene que leer igual: aquí va lo que Bootstrap no
   trae —el cuadrante— y lo mínimo para cuando no está. */
/* Un `fieldset` no encoge por debajo de su contenido si no se le dice: con el
   cuadrante dentro, desbordaría la página en un móvil en vez de deslizarse. */
.evt-tall fieldset {
	min-inline-size: 0;
	margin: 0 0 1rem;
	padding: 0;
	border: 0;
}

.evt-tall__fecha {
	margin: 1.25rem 0 0.75rem;
	padding-bottom: 0.35rem;
	border-bottom: 2px solid var(--evt-acento);
	font-weight: 700;
}

.evt-tall__franja > legend,
.evt-tall__tabla thead th {
	font-weight: 700;
	font-variant-numeric: tabular-nums;
}

/* El taller completo y el que ya se ha elegido en otra franja siguen a la
   vista, apagados: se lee que existen y que no se pueden marcar. */
.evt-tall input:disabled ~ .evt-tall__plazas {
	color: #5c6670;
}

/* Por franjas (ADR-0060, adenda): los pasos se numeran solos. Un contador de
   CSS no cuenta lo que no se ve, así que con la pregunta del día delante las
   franjas empiezan en el 2, y sin guion —todos los días a la vista— siguen
   seguidas. */
.evt-tall {
	counter-reset: evt-paso;
}

.evt-tall__paso {
	margin-bottom: 0.6rem;
	counter-increment: evt-paso;
	color: var(--evt-titulos);
	font-size: 1.125rem;
	font-weight: 600;
}

.evt-tall__paso::before {
	content: counter(evt-paso) ". ";
}

.evt-tall__hora {
	margin-inline-start: 0.4rem;
	color: var(--evt-acento);
	font-size: 0.85em;
	font-weight: 700;
	font-variant-numeric: tabular-nums;
	white-space: nowrap;
}

/* Elegido el día arriba, repetirlo encima de sus franjas sobra. */
.evt-tall__dias:not([hidden]) ~ .evt-tall__dia > .evt-tall__fecha {
	display: none;
}

.evt-tall__tarjetas {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(min(100%, 11rem), 1fr));
	gap: 0.75rem;
}

/* Cada taller, una tarjeta que se pulsa entera: el botón, el título y, a la
   derecha, las plazas. */
.evt-tall__opcion {
	display: grid;
	grid-template-columns: auto minmax(0, 1fr) auto;
	align-items: center;
	gap: 0.25rem 0.75rem;
	min-height: 3rem;
	margin: 0 0 0.4rem;
	padding: 0.5rem 0.75rem;
	border: 1px solid #d5dbe2;
	border-radius: 0.5rem;
	background: var(--evt-papel);
	color: var(--evt-titulos);
	cursor: pointer;
}

.evt-tall__tarjetas .evt-tall__opcion {
	min-height: 4rem;
	margin: 0;
	padding: 0.75rem 0.9rem;
	border-width: 2px;
	border-color: #c3ccd6;
}

.evt-tall__opcion input {
	float: none;
	width: 1.25rem;
	height: 1.25rem;
	margin: 0;
	accent-color: var(--evt-acento);
}

.evt-tall__texto {
	display: flex;
	flex-direction: column;
	min-inline-size: 0;
}

.evt-tall__sub,
.evt-tall__motivo,
.evt-tall .evt-taller__cuando {
	font-size: 0.8125rem;
}

.evt-tall__opcion .evt-cupo {
	margin-left: 0;
	font-size: 0.8125rem;
}

/* El elegido se ve de lejos; el que no se puede marcar, apagado. */
.evt-tall__opcion:has(input:checked) {
	border-color: var(--evt-acento);
	background: var(--evt-suave);
	background: color-mix(in srgb, var(--evt-acento) 9%, var(--evt-papel));
}

.evt-tall__opcion:has(input:checked) .evt-tall__titulo {
	font-weight: 700;
}

.evt-tall__opcion:has(input:disabled) {
	background: #f3f5f7;
	color: #56616e;
	cursor: not-allowed;
}

.evt-tall__opcion:has(input:focus-visible) {
	outline: 3px solid var(--evt-foco);
	outline-offset: 2px;
}

/* En un móvil las plazas bajan debajo del título: al lado no caben los dos. */
@media (max-width: 600px) {
	.evt-tall__opcion {
		grid-template-columns: auto minmax(0, 1fr);
	}

	.evt-tall__opcion .evt-cupo {
		grid-column: 2;
		justify-self: start;
	}
}

/* «Su elección»: lo que lleva elegido y lo que le falta, sin tener que subir. */
.evt-tall__resumen {
	margin-top: 1.25rem;
	padding-top: 1rem;
	border-top: 1px solid #d5dbe2;
	color: var(--evt-titulos);
}

.evt-tall__resumen-titulo {
	margin: 0 0 0.4rem;
	font-size: 1.125rem;
	font-weight: 600;
}

.evt-tall__resumen dl {
	display: grid;
	grid-template-columns: minmax(5.5rem, auto) minmax(0, 1fr);
	gap: 0.25rem 0.75rem;
	margin: 0;
}

.evt-tall__resumen dt {
	color: #52606d;
	font-weight: 400;
	font-variant-numeric: tabular-nums;
}

.evt-tall__resumen dd {
	margin: 0;
}

.evt-tall__estado {
	margin: 0.5rem 0 0;
	color: #8a3b00;
	font-weight: 700;
}

.evt-tall__estado--completa {
	color: #1c5a2e;
}

.evt-tall .visually-hidden {
	position: absolute;
	width: 1px;
	height: 1px;
	margin: -1px;
	padding: 0;
	overflow: hidden;
	clip: rect(0, 0, 0, 0);
	white-space: nowrap;
	border: 0;
}

/* Con muchas franjas la tabla no cabe en un móvil: se desliza ella, no la
   página. Con dos, que es lo habitual, cabe entera. */
.evt-tall__rejilla {
	overflow-x: auto;
}

.evt-tall__tabla {
	width: 100%;
	border-collapse: collapse;
}

/* Con la clase dos veces para ganarle a `.table` de Bootstrap, que trae su
   propio relleno: en 320 px de ancho, medio rem por celda es una columna. */
.evt-tall .evt-tall__tabla th,
.evt-tall .evt-tall__tabla td {
	padding: 0.5rem 0.25rem;
	border-top: 1px solid var(--evt-borde);
	vertical-align: middle;
}

.evt-tall .evt-tall__tabla thead th {
	border-top: 0;
	font-size: 0.85em;
	white-space: nowrap;
}

.evt-tall .evt-tall__tabla tbody th {
	font-weight: 400;
	text-align: left;
}

/* Las franjas, estrechas y todas iguales: lo que sobra es para el título. */
.evt-tall .evt-tall__tabla td,
.evt-tall .evt-tall__tabla thead th + th {
	width: 5.25rem;
	text-align: center;
}

/* Lo que el guion esconde —otro día, un «ninguno» que no se ofrece— se va de
   verdad: las celdas y las tarjetas tienen su `display` y le ganarían al
   atributo. */
.evt-tall [hidden] {
	display: none !important;
}

/* Toda la celda es el botón: en un móvil el círculo solo es poco blanco. */
.evt-tall__celda {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 0.2rem;
	min-height: 2.75rem;
	margin: 0;
	font-size: 0.85em;
	cursor: pointer;
}

.evt-tall__celda input {
	margin: 0;
}

.evt-tall__lugar {
	display: block;
}
',
  'css/evt-linea.css' => '/*
 * La línea del tiempo pública (`[evt_timeline]`, ADR-0041).
 *
 * Va dentro del tema del sitio, así que no cuenta con Bootstrap ni con la
 * hoja del aplicativo: todo lo que necesita está aquí, bajo `.evt-linea`,
 * y no toca nada de fuera.
 */
/* Doble clase: el diseño «constrained» del tema limita `max-width` con la
   misma especificidad y llega después. */
.evt-linea.evt-linea {
	/*
	 * Una línea del tiempo necesita ancho: se sale de la columna estrecha
	 * del tema hasta los bordes de la ventana, con su propio margen.
	 */
	position: relative;
	left: 50%;
	width: 100vw;
	max-width: 100vw;
	/* `transform` y no márgenes negativos: el diseño «constrained» de los
	   temas de bloques fuerza sus márgenes con `!important`. */
	transform: translateX(-50%);
	padding: 0 max(16px, calc((100vw - 1240px) / 2));
	box-sizing: border-box;
	--evt-linea-azul: #1d4e89;
	--evt-linea-azul-claro: #dbe5f1;
	--evt-linea-gris: #c5ccd5;
	--evt-linea-texto: #1f2328;
	--evt-linea-suave: #5b6570;
	--evt-linea-ancho: 380px;
	color: var(--evt-linea-texto);
	font-size: 1rem;
	line-height: 1.45;
}

.evt-linea__barra {
	display: flex;
	flex-wrap: wrap;
	justify-content: space-between;
	align-items: center;
	gap: 12px;
	margin-bottom: 12px;
}

.evt-linea__ayuda {
	margin: 0;
	color: var(--evt-linea-suave);
	font-size: .95rem;
}

.evt-linea__botones {
	display: flex;
	gap: 6px;
}

.evt-linea__boton {
	min-width: 44px;
	min-height: 44px;
	padding: 0 14px;
	border: 1px solid var(--evt-linea-azul);
	border-radius: 8px;
	background: #fff;
	color: var(--evt-linea-azul);
	font: inherit;
	font-size: 1.1rem;
	cursor: pointer;
}

.evt-linea__boton:hover,
.evt-linea__boton:focus-visible {
	background: var(--evt-linea-azul);
	color: #fff;
}

.evt-linea__boton--hoy {
	font-size: .95rem;
	font-weight: 600;
}

/* Sin guion los botones no hacen nada: no se enseñan. */
.evt-linea:not(.evt-linea--viva) .evt-linea__flecha,
.evt-linea:not(.evt-linea--viva) .evt-linea__botones {
	display: none;
}

.evt-linea__pista {
	overflow-x: auto;
	overflow-y: hidden;
	scroll-snap-type: x proximity;
	padding: 8px 0 20px;
	outline-offset: 4px;
}

.evt-linea--viva .evt-linea__pista {
	cursor: grab;
}

.evt-linea--arrastrando .evt-linea__pista {
	cursor: grabbing;
	scroll-snap-type: none;
	user-select: none;
}

.evt-linea__meses {
	display: flex;
	margin: 0;
	padding: 0;
	list-style: none;
}

.evt-linea__mes {
	flex: 0 0 var(--evt-linea-ancho);
	scroll-snap-align: start;
	display: flex;
	flex-direction: column;
}

.evt-linea__rotulo {
	display: flex;
	flex-wrap: wrap;
	align-items: baseline;
	gap: 8px;
	min-height: 2.5rem;
	margin: 0;
	padding: 0 20px 10px;
	font-size: 1.25rem;
	font-weight: 600;
	line-height: 1.2;
}

.evt-linea__mes--pasado .evt-linea__nombre {
	color: var(--evt-linea-suave);
}

.evt-linea__anio {
	color: var(--evt-linea-suave);
	font-size: .85rem;
	font-weight: 400;
}

.evt-linea__chapa {
	padding: 2px 8px;
	border: 1px solid #d0d6de;
	border-radius: 999px;
	font-size: .75rem;
	font-weight: 600;
}

.evt-linea__chapa--actual {
	border-color: var(--evt-linea-azul);
	background: var(--evt-linea-azul);
	color: #fff;
}

/* La marca del mes sobre la línea y el tramo hasta el siguiente. */
.evt-linea__marca {
	display: flex;
	align-items: center;
	height: 22px;
}

.evt-linea__punto {
	flex: 0 0 auto;
	width: 10px;
	height: 10px;
	margin-left: 25px;
	border-radius: 50%;
	background: var(--evt-linea-gris);
}

.evt-linea__mes--con-eventos .evt-linea__punto {
	width: 14px;
	height: 14px;
	margin-left: 23px;
	border: 3px solid var(--evt-linea-azul);
	background: #fff;
}

.evt-linea__mes--actual .evt-linea__punto {
	width: 20px;
	height: 20px;
	margin-left: 20px;
	border: 0;
	background: var(--evt-linea-azul);
	box-shadow: 0 0 0 5px var(--evt-linea-azul-claro);
}

.evt-linea__trazo {
	flex: 1 1 auto;
	height: 2px;
	margin-left: 8px;
	background: #9fb3cc;
}

.evt-linea__mes--pasado .evt-linea__trazo {
	background: var(--evt-linea-gris);
}

.evt-linea__vacio {
	margin: 16px 20px 0;
	color: var(--evt-linea-suave);
	font-size: .9rem;
}

.evt-linea__eventos {
	display: flex;
	flex-direction: column;
	gap: 14px;
	margin: 16px 20px 0;
	padding: 0;
	list-style: none;
}

.evt-linea__evento {
	display: grid;
	grid-template-columns: 110px minmax(0, 1fr);
	overflow: hidden;
	border-radius: 10px;
	background: #fff;
	box-shadow: 0 1px 3px rgba(20, 28, 38, .12);
}

.evt-linea__evento--pasado {
	opacity: .75;
}

.evt-linea__cartel {
	display: flex;
	align-items: center;
	justify-content: center;
	min-height: 150px;
	background: var(--evt-linea-color, var(--evt-linea-azul));
	color: var(--evt-linea-tinta, #fff);
	text-decoration: none;
}

.evt-linea__cartel img {
	display: block;
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.evt-linea__sin-cartel {
	padding: 10px;
	font-size: .8rem;
	font-weight: 600;
	line-height: 1.25;
	text-align: center;
}

.evt-linea__datos {
	display: flex;
	flex-direction: column;
	gap: 5px;
	padding: 12px 14px;
}

.evt-linea__fechas {
	color: var(--evt-linea-azul);
	font-size: .85rem;
	font-weight: 600;
}

.evt-linea__titulo {
	margin: 0;
	font-size: 1rem;
	line-height: 1.3;
}

.evt-linea__titulo a {
	color: inherit;
	text-decoration: none;
}

.evt-linea__titulo a:hover,
.evt-linea__titulo a:focus-visible {
	text-decoration: underline;
}

.evt-linea__sede {
	color: var(--evt-linea-suave);
	font-size: .85rem;
}

.evt-linea__estados {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 6px;
	margin-top: auto;
	padding-top: 4px;
}

.evt-linea__estado {
	padding: 2px 9px;
	border-radius: 999px;
	background: #e9eef4;
	font-size: .75rem;
	font-weight: 600;
}

.evt-linea__estado--upcoming {
	background: #d9edf7;
	color: #0b4a63;
}

.evt-linea__estado--open {
	background: #d8efe0;
	color: #185b30;
}

.evt-linea__estado--archived {
	background: #2b3036;
	color: #fff;
}

.evt-linea a.evt-linea__inscribirse {
	padding: 4px 12px;
	border-radius: 999px;
	background: var(--evt-linea-azul);
	color: #fff !important;
	font-size: .8rem;
	font-weight: 600;
	text-decoration: none;
}

.evt-linea a.evt-linea__inscribirse:hover,
.evt-linea a.evt-linea__inscribirse:focus-visible {
	background: #143a66;
	color: #fff;
}

@media (max-width: 600px) {
	.evt-linea {
		--evt-linea-ancho: 86vw;
	}

	.evt-linea__pista {
		scroll-snap-type: x mandatory;
	}
}

@media (prefers-reduced-motion: reduce) {
	.evt-linea__pista {
		scroll-behavior: auto;
	}
}

/* ─── la página propia: título y filtro ─────────────────────────────── */

.evt-linea__h1 {
	margin: 2rem 0 1rem;
	font-size: clamp(2rem, 4vw, 3rem);
}

.evt-linea__filtro {
	/* Fuera de `.evt-linea`: el botón necesita su azul aquí también. */
	--evt-linea-azul: #1d4e89;
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
	gap: 12px;
	margin-bottom: 1.5rem;
}

.evt-linea__campo {
	display: flex;
	flex-direction: column;
	gap: 4px;
	font-size: .9rem;
	font-weight: 600;
}

.evt-linea__campo input,
.evt-linea__campo select {
	min-width: min(18rem, 100%);
	max-width: 100%;
	padding: 8px 10px;
	border: 1px solid #c5ccd5;
	border-radius: 8px;
	font: inherit;
	font-weight: 400;
}

.evt-linea__boton--filtrar {
	width: auto;
	padding-inline: 18px;
}

.evt-linea__resultado {
	flex-basis: 100%;
	margin: 0;
}

/* ─── las flechas grandes a los lados de la línea ────────────────────── */

.evt-linea__marco {
	position: relative;
}

.evt-linea__flecha {
	position: absolute;
	top: 50%;
	z-index: 5;
	display: grid;
	place-items: center;
	width: 56px;
	height: 56px;
	padding: 0;
	border: 0;
	border-radius: 50%;
	background: var(--evt-linea-azul);
	color: #fff;
	box-shadow: 0 4px 14px rgb(0 0 0 / 25%);
	cursor: pointer;
	transform: translateY(-50%);
	opacity: .9;
	transition: opacity .15s, transform .15s;
}

.evt-linea__flecha:hover,
.evt-linea__flecha:focus-visible {
	opacity: 1;
	transform: translateY(-50%) scale(1.08);
}

.evt-linea__flecha:focus-visible {
	outline: 3px solid var(--evt-linea-azul-claro);
	outline-offset: 3px;
}

.evt-linea__flecha--atras {
	left: 4px;
}

.evt-linea__flecha--adelante {
	right: 4px;
}

@media (max-width: 600px) {
	.evt-linea__flecha {
		width: 44px;
		height: 44px;
	}
}

',
  'js/evt-app.js' => '/*
 * Lo mínimo que las pantallas del aplicativo no pueden hacer sin guion.
 *
 * Cuatro cosas, y las cuatro son mejora sobre algo que ya funciona sin ellas:
 * si el guion no llega, el formulario se envía igual, el slug se escribe a
 * mano, la apariencia se ve al guardar y las imágenes se suben con el campo de
 * fichero del `<noscript>`. Nada aquí valida ni autoriza: eso está en el
 * servidor, con su nonce y su comprobación de EventAccess.
 *
 * Delegado en `document`: las pantallas repintan trozos y un `addEventListener`
 * por nodo se quedaría atrás.
 */
( function () {
	\'use strict\';

	// Lo que solo tiene sentido con guion se enseña o se esconde con esta clase.
	document.documentElement.classList.add( \'evt-app-js\' );

	/* --- 1. Confirmar antes de borrar ------------------------------------ */

	/*
	 * `data-evt-confirm="¿Seguro que…?"` en el formulario que borra. Se
	 * pregunta al enviar, que es el único momento en que se pierde algo.
	 *
	 * Tres escalones, y los tres hacen la acción:
	 *   1. Con SweetAlert2 (`snippets/sweetalert.php`), un diálogo en
	 *      castellano cuyo botón dice el verbo —«Enviar a la papelera»— y no
	 *      «OK». Atrapa el foco y se cierra con Escape; lo hace la librería.
	 *   2. Sin ella —el CDN no contesta, el SRI no cuadra—, el `confirm()` del
	 *      navegador de siempre.
	 *   3. Sin guion, el botón envía el formulario y la acción se hace.
	 * Nunca se pierde una acción porque una librería no llegara.
	 *
	 * El verbo sale de `data-evt-confirm-ok` si el formulario lo pone y, si no,
	 * del `title` del botón, que ya es la acción escrita («Enviar a la
	 * papelera») porque es lo que lee quien navega con lector de pantalla.
	 */
	function verbo( form, boton ) {
		return form.getAttribute( \'data-evt-confirm-ok\' ) ||
			( boton && boton.getAttribute( \'title\' ) ) ||
			\'Sí, continuar\';
	}

	document.addEventListener( \'submit\', function ( e ) {
		var form = e.target;
		// La marca la pone el envío que sale del diálogo: se deja pasar.
		if ( ! ( form instanceof HTMLFormElement ) || \'1\' === form.dataset.evtConfirmado ) {
			return;
		}
		var pregunta = form.getAttribute( \'data-evt-confirm\' );
		if ( ! pregunta ) {
			return;
		}
		if ( form.hasAttribute( \'data-evt-confirm-escribe\' ) ) {
			confirmarEscribiendo( e, form, pregunta );
			return;
		}

		if ( ! window.Swal ) {
			if ( ! window.confirm( pregunta ) ) {
				e.preventDefault();
			}
			return;
		}

		// SweetAlert2 contesta con una promesa, así que el envío se para y se
		// repite luego; el `confirm()` de arriba, no, y por eso va aparte.
		e.preventDefault();
		var boton = e.submitter || form.querySelector( \'[type="submit"]\' );
		// «¿Enviar «X» a la papelera? Dejará de verse.» → titular y detalle.
		var corte = pregunta.indexOf( \'? \' );
		window.Swal.fire( {
			title: -1 === corte ? pregunta : pregunta.slice( 0, corte + 1 ),
			text: -1 === corte ? \'\' : pregunta.slice( corte + 2 ),
			icon: \'warning\',
			showCancelButton: true,
			confirmButtonText: verbo( form, boton ),
			cancelButtonText: \'Cancelar\',
			// Lo que no tiene vuelta atrás no se confirma sin querer.
			focusCancel: true,
			reverseButtons: true,
			// Sin tocar el alto del `html`: la barra de pestañas es pegajosa.
			heightAuto: false,
			// Los botones son los de la página, no los de la librería.
			buttonsStyling: false,
			customClass: {
				confirmButton: \'evt-btn evt-btn-borrar btn\',
				cancelButton: \'evt-btn btn btn-light\'
			}
		} ).then( function ( respuesta ) {
			if ( ! respuesta.isConfirmed ) {
				return;
			}
			form.dataset.evtConfirmado = \'1\';
			if ( form.requestSubmit ) {
				// Con el mismo botón: si algún día lleva `name`, sigue viajando.
				form.requestSubmit( boton || undefined );
			} else {
				form.submit();
			}
		} );
	} );

	/*
	 * Lo que no tiene papelera —borrar una inscripción— pide además teclear
	 * un dato: `data-evt-confirm-escribe="<lo que hay que escribir>"` y, en el
	 * formulario, el campo `[name="evt_confirm_email"]`, que sin guion se ve y
	 * se rellena a mano. Los mismos tres escalones, y el servidor comprueba lo
	 * escrito en los tres: esto solo evita el viaje de ida y vuelta.
	 */
	function normaliza( texto ) {
		return String( texto || \'\' ).trim().toLowerCase();
	}

	function confirmarEscribiendo( e, form, pregunta ) {
		var esperado = normaliza( form.getAttribute( \'data-evt-confirm-escribe\' ) );
		var campo = form.querySelector( \'[name="evt_confirm_email"]\' );
		e.preventDefault();

		function enviar( escrito ) {
			if ( campo ) {
				campo.value = escrito;
			}
			form.dataset.evtConfirmado = \'1\';
			form.submit();
		}

		if ( ! window.Swal ) {
			var escrito = window.prompt( pregunta + \'\\n\\nPara confirmar, escriba su correo: \' + esperado );
			if ( null !== escrito && normaliza( escrito ) === esperado ) {
				enviar( escrito );
			}
			return;
		}

		var corte = pregunta.indexOf( \'? \' );
		window.Swal.fire( {
			title: -1 === corte ? pregunta : pregunta.slice( 0, corte + 1 ),
			text: ( -1 === corte ? \'\' : pregunta.slice( corte + 2 ) + \' \' ) + \'Para confirmar, escriba su correo: \' + esperado,
			icon: \'warning\',
			input: \'email\',
			inputPlaceholder: esperado,
			inputAttributes: { autocomplete: \'off\', \'aria-label\': \'Correo de la persona\' },
			validationMessage: \'Escriba un correo válido.\',
			inputValidator: function ( valor ) {
				return normaliza( valor ) === esperado ? undefined : \'No coincide con el correo de esta inscripción.\';
			},
			showCancelButton: true,
			confirmButtonText: form.getAttribute( \'data-evt-confirm-ok\' ) || \'Borrar\',
			cancelButtonText: \'Cancelar\',
			focusCancel: false,
			reverseButtons: true,
			heightAuto: false,
			buttonsStyling: false,
			customClass: {
				confirmButton: \'evt-btn evt-btn-borrar btn\',
				cancelButton: \'evt-btn btn btn-light\'
			}
		} ).then( function ( respuesta ) {
			if ( respuesta.isConfirmed ) {
				enviar( respuesta.value );
			}
		} );
	}

	/* --- 2. Proponer el slug desde el título ----------------------------- */

	/*
	 * `data-evt-slug-source` en el campo del título y `data-evt-slug-target`
	 * en el del slug, dentro del mismo formulario. Se propone y no se impone:
	 * en cuanto alguien escribe en el slug, se deja de tocar, y una sección
	 * que ya tiene slug —la que se está editando— no se reescribe nunca.
	 */
	function slugify( texto ) {
		return texto
			.normalize( \'NFD\' )
			.replace( /[̀-ͯ]/g, \'\' )
			.toLowerCase()
			.replace( /[^a-z0-9]+/g, \'-\' )
			.replace( /^-+|-+$/g, \'\' )
			.slice( 0, 80 );
	}

	document.addEventListener( \'input\', function ( e ) {
		var origen = e.target;
		if ( ! origen || ! origen.hasAttribute || ! origen.hasAttribute( \'data-evt-slug-source\' ) ) {
			return;
		}
		var form = origen.form;
		var destino = form && form.querySelector( \'[data-evt-slug-target]\' );
		// `defaultValue` es el que trajo la página: si ya había slug, la
		// sección está publicada con esa dirección y corregir el título no la
		// cambia. Los enlaces compartidos seguirían llevando a un 404.
		if ( ! destino || destino.dataset.evtTocado === \'1\' || destino.defaultValue !== \'\' ) {
			return;
		}
		destino.value = slugify( origen.value );
	} );

	document.addEventListener( \'input\', function ( e ) {
		if ( e.target && e.target.hasAttribute && e.target.hasAttribute( \'data-evt-slug-target\' ) ) {
			e.target.dataset.evtTocado = \'1\';
		}
	} );

	/* --- 3. La vista previa de la cabecera ------------------------------- */

	/*
	 * El panel de apariencia lleva un `[data-evt-preview]` dentro del mismo
	 * formulario que los controles. No hace falta marcar cada control: se
	 * leen por su `name`, que es la clave de meta (`evt_header_bg`…).
	 *
	 * Dentro de la vista previa:
	 *   [data-evt-preview-header]  el bloque que toma los dos colores
	 *   [data-evt-preview-title]   el título, que toma la tipografía de títulos
	 *   [data-evt-preview-body]    el cuerpo, que toma la del texto
	 *   [data-evt-preview-tagline] el lema
	 *   [data-evt-preview-shape]   la muestra que toma la forma de imagen
	 *   [data-evt-preview-sep]     con un hijo `[data-sep="<slug>"]` por silueta
	 */
	var CAMPOS = [
		\'evt_header_bg\',
		\'evt_header_text\',
		\'evt_title_font\',
		\'evt_body_font\',
		\'evt_image_shape\',
		\'evt_separator\',
		\'evt_tagline\'
	];

	function valor( form, nombre ) {
		var campo = form.elements[ nombre ];
		return campo && typeof campo.value === \'string\' ? campo.value : \'\';
	}

	function familia( nodo, slug ) {
		if ( ! nodo ) {
			return;
		}
		nodo.className = nodo.className.replace( /\\bevt-font-\\S+/g, \'\' ).trim();
		if ( slug ) {
			nodo.classList.add( \'evt-font-\' + slug );
		}
	}

	function pintar( form ) {
		var vista = form.querySelector( \'[data-evt-preview]\' );
		if ( ! vista ) {
			return;
		}

		var cabecera = vista.querySelector( \'[data-evt-preview-header]\' );
		if ( cabecera ) {
			cabecera.style.backgroundColor = valor( form, \'evt_header_bg\' );
			cabecera.style.color = valor( form, \'evt_header_text\' );
		}

		familia( vista.querySelector( \'[data-evt-preview-title]\' ), valor( form, \'evt_title_font\' ) );
		familia( vista.querySelector( \'[data-evt-preview-body]\' ), valor( form, \'evt_body_font\' ) );

		var lema = vista.querySelector( \'[data-evt-preview-tagline]\' );
		if ( lema && form.elements.evt_tagline ) {
			lema.textContent = valor( form, \'evt_tagline\' );
		}

		var muestra = vista.querySelector( \'[data-evt-preview-shape]\' );
		if ( muestra ) {
			muestra.classList.remove( \'evt-shape-square\', \'evt-shape-circle\' );
			muestra.classList.add( \'evt-shape-\' + ( \'circle\' === valor( form, \'evt_image_shape\' ) ? \'circle\' : \'square\' ) );
		}

		var sep = vista.querySelector( \'[data-evt-preview-sep]\' );
		if ( sep ) {
			var elegido = valor( form, \'evt_separator\' );
			Array.prototype.forEach.call( sep.querySelectorAll( \'[data-sep]\' ), function ( silueta ) {
				silueta.hidden = silueta.getAttribute( \'data-sep\' ) !== elegido;
			} );
		}
	}

	/*
	 * El `<input type="color">` y su campo hexadecimal escriben el mismo dato:
	 * `data-evt-color-for="<id del campo de texto>"` los empareja. El que se
	 * envía es el de texto, así que quien tenga el selector de color bloqueado
	 * sigue pudiendo teclear el hexadecimal.
	 */
	document.addEventListener( \'input\', function ( e ) {
		var control = e.target;
		if ( ! control || ! control.hasAttribute ) {
			return;
		}

		var pareja = control.getAttribute( \'data-evt-color-for\' );
		if ( pareja ) {
			var texto = document.getElementById( pareja );
			if ( texto ) {
				texto.value = control.value;
			}
		} else if ( \'evt_header_bg\' === control.name || \'evt_header_text\' === control.name ) {
			// Al revés: el hexadecimal escrito a mano mueve la muestra de color.
			var muestra = document.querySelector( \'[data-evt-color-for="\' + control.id + \'"]\' );
			if ( muestra && /^#[0-9a-fA-F]{6}$/.test( control.value ) ) {
				muestra.value = control.value;
			}
		}

		if ( control.form && ( pareja || CAMPOS.indexOf( control.name ) !== -1 ) ) {
			pintar( control.form );
		}
	} );

	// Y una primera pasada, para que la vista previa arranque con lo guardado.
	document.addEventListener( \'DOMContentLoaded\', function () {
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-preview]\' ), function ( vista ) {
			if ( vista.form || vista.closest( \'form\' ) ) {
				pintar( vista.closest( \'form\' ) );
			}
		} );
	} );

	/* --- 4. Elegir un archivo de la biblioteca ---------------------------- */

	/*
	 * Cada archivo gestionado con la biblioteca es un `[data-evt-media]`
	 * (`PanelParts::media_field()`). Vacío es una zona que se pulsa o recibe
	 * el fichero arrastrado; puesto, la imagen grande con un aspa para quitarla
	 * y «Reemplazar» encima. La ventana nativa de WordPress aporta biblioteca,
	 * subida y previsualización.
	 *
	 *   [data-evt-media-value]    el `hidden` con el ID del adjunto: lo único que viaja
	 *   [data-evt-media-card]     lo que hay puesto ahora: imagen, nombre y medidas
	 *   [data-evt-media-thumb]    la imagen
	 *   [data-evt-media-name]     su nombre de fichero
	 *   [data-evt-media-size]     sus dimensiones
	 *   [data-evt-media-empty]    el hueco cuando no hay nada
	 *   [data-evt-media-actions]  todo lo que solo sirve con guion: nace oculto
	 *   [data-evt-media-pick]     la zona vacía y «Reemplazar»: abren la biblioteca
	 *   [data-evt-media-clear]    el aspa
	 *   [data-evt-media-undo]     «Se quitará al guardar · Deshacer»
	 *   [data-evt-media-restore]  su botón
	 *   [data-evt-media-progress] la barra de subida, con [data-evt-media-bar] dentro
	 *   [data-evt-media-status]   lo que se anuncia: progreso, éxito o error
	 *
	 * Quitar no borra nada: deja el hueco y el `hidden` a cero, y hasta
	 * guardar se puede deshacer. Por eso se guarda aparte lo que había.
	 *
	 * Sin guion no se ve ningún botón —uno que no abre nada solo estorba— y el
	 * respaldo del `<noscript>` sigue siendo la forma de subir o de quitar. Y
	 * el ID que se escribe aquí no autoriza nada: el servidor comprueba que
	 * sea un adjunto del tipo pedido y que quien lo manda edite el evento.
	 */
	var previos = typeof WeakMap === \'function\' ? new WeakMap() : null;
	var iniciales = typeof WeakMap === \'function\' ? new WeakMap() : null;

	function pieza( caja, nombre ) {
		return caja.querySelector( \'[data-evt-media-\' + nombre + \']\' );
	}

	/* Lo que el campo enseña ahora: para deshacer y para «Descartar». */
	function foto( caja ) {
		var oculto = pieza( caja, \'value\' );
		var mini = pieza( caja, \'thumb\' );
		var nombre = pieza( caja, \'name\' );
		var medidas = pieza( caja, \'size\' );
		return {
			id: oculto ? oculto.value : \'0\',
			src: mini ? mini.getAttribute( \'src\' ) || \'\' : \'\',
			alt: mini ? mini.alt : \'\',
			name: nombre ? nombre.textContent : \'\',
			size: medidas ? medidas.textContent : \'\'
		};
	}

	function hayAlgo( id ) {
		return \'\' !== id && \'0\' !== id;
	}

	/* El `hidden` cambia por guion y no avisa a nadie: sin este aviso, la barra
	 * de guardar no se entera de que hay un cambio y salir no lo pregunta. */
	function avisar( caja ) {
		var oculto = pieza( caja, \'value\' );
		if ( oculto ) {
			oculto.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
		}
	}

	function verDeshacer( caja, ver ) {
		var deshacer = pieza( caja, \'undo\' );
		if ( deshacer ) {
			deshacer.hidden = ! ver;
		}
		if ( ! ver && previos ) {
			previos.delete( caja );
		}
	}

	function marcarError( caja, error ) {
		caja.classList.toggle( \'evt-media--error\', !! error );
	}

	/* Un mensaje viejo no sobrevive a lo siguiente que se haga en el campo. */
	function limpiarEstado( caja ) {
		var estado = pieza( caja, \'status\' );
		if ( estado ) {
			estado.textContent = \'\';
		}
		marcarError( caja, false );
		progreso( caja, null );
	}

	function mostrar( caja, hay ) {
		var ficha = pieza( caja, \'card\' );
		var vacia = pieza( caja, \'empty\' );
		var aspa = pieza( caja, \'clear\' );
		if ( ficha ) {
			ficha.hidden = ! hay;
		}
		if ( vacia ) {
			vacia.hidden = hay;
		}
		if ( aspa ) {
			aspa.hidden = ! hay;
		}
	}

	function poner( caja, adjunto ) {
		var oculto = pieza( caja, \'value\' );
		var mini = pieza( caja, \'thumb\' );
		var nombre = pieza( caja, \'name\' );
		var medidas = pieza( caja, \'size\' );
		var hay = !! ( adjunto && adjunto.id );

		if ( oculto ) {
			oculto.value = hay ? String( adjunto.id ) : \'0\';
		}
		mostrar( caja, hay );
		if ( ! hay ) {
			return;
		}
		verDeshacer( caja, false );

		// La miniatura de la biblioteca si la hay, y si no el fichero entero.
		var chica = adjunto.sizes && ( adjunto.sizes.medium || adjunto.sizes.thumbnail );
		if ( mini ) {
			mini.src = chica ? chica.url : ( adjunto.icon || adjunto.url );
			mini.alt = adjunto.alt || \'\';
		}
		if ( nombre ) {
			nombre.textContent = adjunto.filename || adjunto.title || \'\';
		}
		if ( medidas ) {
			medidas.textContent = adjunto.width && adjunto.height
				? adjunto.width + \' × \' + adjunto.height + \' px\'
				: \'\';
		}
	}

	function restaurar( caja, estado ) {
		var oculto = pieza( caja, \'value\' );
		var mini = pieza( caja, \'thumb\' );
		var nombre = pieza( caja, \'name\' );
		var medidas = pieza( caja, \'size\' );
		if ( oculto ) {
			oculto.value = estado.id;
		}
		if ( mini ) {
			mini.setAttribute( \'src\', estado.src );
			mini.alt = estado.alt;
		}
		if ( nombre ) {
			nombre.textContent = estado.name;
		}
		if ( medidas ) {
			medidas.textContent = estado.size;
		}
		mostrar( caja, hayAlgo( estado.id ) );
	}

	/* El aspa: se apunta lo que había, se deja el hueco y el foco pasa a
	 * «Deshacer», porque el aspa acaba de desaparecer debajo del dedo. */
	function quitar( caja ) {
		var antes = foto( caja );
		if ( previos && hayAlgo( antes.id ) ) {
			previos.set( caja, antes );
		}
		limpiarEstado( caja );
		poner( caja, null );
		var hay = !! previos && previos.has( caja );
		verDeshacer( caja, hay );
		avisar( caja );
		var boton = hay ? pieza( caja, \'restore\' ) : pieza( caja, \'pick\' );
		if ( boton && ! boton.hidden && boton.focus ) {
			boton.focus();
		}
	}

	function deshacer( caja ) {
		var antes = previos && previos.get( caja );
		verDeshacer( caja, false );
		if ( ! antes ) {
			return;
		}
		limpiarEstado( caja );
		restaurar( caja, antes );
		avisar( caja );
		var aspa = pieza( caja, \'clear\' );
		if ( aspa && aspa.focus ) {
			aspa.focus();
		}
	}

	function elegir( caja ) {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}
		var tipo = caja.getAttribute( \'data-evt-media-type\' );
		var opciones = {
			title: caja.getAttribute( \'data-evt-media-title\' ) || \'Elegir archivo\',
			button: { text: caja.getAttribute( \'data-evt-media-button\' ) || \'Usar este archivo\' },
			multiple: false
		};
		if ( tipo ) {
			opciones.library = { type: tipo };
		}
		var marco = window.wp.media( opciones );
		marco.on( \'select\', function () {
			var elegido = marco.state().get( \'selection\' ).first();
			if ( elegido ) {
				limpiarEstado( caja );
				poner( caja, elegido.toJSON() );
				avisar( caja );
			}
		} );
		marco.open();
	}

	document.addEventListener( \'click\', function ( e ) {
		var boton = e.target && e.target.closest
			? e.target.closest( \'[data-evt-media-pick], [data-evt-media-clear], [data-evt-media-restore]\' )
			: null;
		var caja = boton && boton.closest( \'[data-evt-media]\' );
		if ( ! caja ) {
			return;
		}
		e.preventDefault();
		if ( boton.hasAttribute( \'data-evt-media-clear\' ) ) {
			quitar( caja );
		} else if ( boton.hasAttribute( \'data-evt-media-restore\' ) ) {
			deshacer( caja );
		} else {
			elegir( caja );
		}
	} );

	function mostrarBotones() {
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-media]\' ), function ( caja ) {
			if ( iniciales && ! iniciales.has( caja ) ) {
				iniciales.set( caja, foto( caja ) );
			}
		} );
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-media-actions]\' ), function ( boton ) {
			// El aspa solo cuando hay algo que quitar.
			if ( boton.hasAttribute( \'data-evt-media-clear\' ) ) {
				var caja = boton.closest( \'[data-evt-media]\' );
				var oculto = caja && pieza( caja, \'value\' );
				boton.hidden = ! oculto || ! hayAlgo( oculto.value );
				return;
			}
			boton.hidden = false;
		} );
	}

	// El guion va en el pie, así que el panel ya está leído; el segundo aviso
	// es por si algún día sube a la cabecera.
	mostrarBotones();
	document.addEventListener( \'DOMContentLoaded\', mostrarBotones );

	/* «Descartar» es un `reset` del formulario, y un `reset` no devuelve un
	 * `hidden` a su valor de origen: el valor de un `hidden` ES su atributo.
	 * Así que cada campo vuelve a como lo pintó el servidor. El `reset` llega
	 * antes de vaciar el formulario: se espera a que termine. */
	document.addEventListener( \'reset\', function ( e ) {
		var form = e.target;
		if ( ! iniciales || ! form || ! form.querySelectorAll ) {
			return;
		}
		window.setTimeout( function () {
			Array.prototype.forEach.call( form.querySelectorAll( \'[data-evt-media]\' ), function ( caja ) {
				var inicial = iniciales.get( caja );
				if ( ! inicial ) {
					return;
				}
				verDeshacer( caja, false );
				limpiarEstado( caja );
				restaurar( caja, inicial );
			} );
		}, 0 );
	} );

	function progreso( caja, porcentaje ) {
		var barra = pieza( caja, \'progress\' );
		var relleno = pieza( caja, \'bar\' );
		if ( barra ) {
			barra.hidden = null === porcentaje;
		}
		if ( relleno && null !== porcentaje ) {
			relleno.style.width = Math.max( 0, Math.min( 100, porcentaje ) ) + \'%\';
		}
	}

	/* Lo que sube tiene que ser del tipo del campo: soltar un JPG en el del
	 * programa lo sube igual, pero no se puede usar. Devuelve el motivo. */
	function motivoRechazo( archivo, tipo, minimo ) {
		if ( \'application/pdf\' === tipo && \'application/pdf\' !== archivo.mime ) {
			return \'Aquí solo vale un PDF. El fichero se ha quedado en la biblioteca, pero no se usa.\';
		}
		if ( \'image\' === tipo && archivo.type && \'image\' !== archivo.type ) {
			return \'Aquí solo vale una imagen. El fichero se ha quedado en la biblioteca, pero no se usa.\';
		}
		if ( minimo > 0 && ! archivo.width ) {
			return \'No se ha podido leer el ancho de la imagen, y aquí hacen falta al menos \' + minimo + \' px. Se ha quedado en la biblioteca, pero no se usa.\';
		}
		if ( minimo > 0 && archivo.width < minimo ) {
			return \'La imagen mide \' + archivo.width + \' px de ancho y aquí hacen falta al menos \' + minimo + \'. Se ha quedado en la biblioteca, pero no se usa.\';
		}
		return \'\';
	}

	/* El mismo cargador que usa «Medios» convierte cada campo en una zona de
	 * soltado. La subida crea el adjunto en WordPress inmediatamente; elegirlo
	 * para el evento sigue esperando a «Guardar la apariencia» o el ponente. */
	function arrancarSubidas() {
		if ( ! window.wp || ! window.wp.Uploader || ! window.jQuery ) {
			return;
		}
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-media]\' ), function ( caja ) {
			if ( \'1\' === caja.dataset.evtUploader || ! pieza( caja, \'pick\' ) ) {
				return;
			}
			caja.dataset.evtUploader = \'1\';
			var estado = pieza( caja, \'status\' );
			var tipo = caja.getAttribute( \'data-evt-media-type\' );
			var minimo = parseInt( caja.getAttribute( \'data-evt-media-min-width\' ) || \'0\', 10 );
			function decir( texto, error ) {
				if ( estado ) {
					estado.textContent = texto;
				}
				marcarError( caja, error );
			}
			var opciones = {
				container: caja,
				dropzone: caja,
				plupload: { multi_selection: false },
				added: function ( adjunto ) {
					progreso( caja, 0 );
					decir( \'Subiendo \' + ( adjunto.get( \'filename\' ) || \'el archivo\' ) + \'…\', false );
				},
				progress: function ( adjunto ) {
					var por = adjunto.get( \'percent\' ) || 0;
					progreso( caja, por );
					decir( \'Subiendo… \' + por + \'%\', false );
				},
				success: function ( adjunto ) {
					var archivo = adjunto.toJSON();
					var motivo = motivoRechazo( archivo, tipo, minimo );
					progreso( caja, null );
					if ( motivo ) {
						decir( motivo, true );
						return;
					}
					poner( caja, archivo );
					avisar( caja );
					decir( \'Archivo subido. Guarde el formulario para aplicar el cambio.\', false );
				},
				error: function ( mensaje ) {
					progreso( caja, null );
					decir( mensaje || \'No se pudo subir el archivo.\', true );
				}
			};
			if ( \'image\' === tipo ) {
				opciones.plupload.filters = {
					mime_types: [ { title: \'Imágenes\', extensions: \'jpg,jpeg,png,gif,webp\' } ]
				};
			} else if ( \'application/pdf\' === tipo ) {
				opciones.plupload.filters = {
					mime_types: [ { title: \'PDF\', extensions: \'pdf\' } ]
				};
			}
			new window.wp.Uploader( opciones );
		} );
	}

	arrancarSubidas();
	document.addEventListener( \'DOMContentLoaded\', arrancarSubidas );
	window.addEventListener( \'load\', arrancarSubidas );

	/* --- 5. El editor de código ------------------------------------------ */

	/*
	 * `CodeEditor::field()` pinta cada `<textarea data-evt-code="css|javascript">`
	 * con sus ajustes en `data-evt-code-settings`. Un atributo por campo y no
	 * `wp_localize_script`: en la misma pantalla hay dos editores —CSS y
	 * JavaScript—, con ajustes distintos, y `wp_localize_script` escribe UNA
	 * variable por identificador de guion, así que la segunda llamada pisa a
	 * la primera. Con el atributo, cada campo se describe a sí mismo y aquí no
	 * hay que emparejar nada.
	 *
	 * Si `wp.codeEditor` no está —porque quien mira desactivó el resaltado en
	 * su perfil, y entonces el atributo tampoco está— el textarea se queda como
	 * está y se sigue escribiendo y guardando igual.
	 *
	 * Se intenta varias veces (al leer el documento y al terminar de cargar)
	 * porque `code-editor` se encola al pintar el contenido, después que este
	 * guion, y en el pie se imprime detrás. La marca `data-evt-code-on` hace
	 * que las pasadas de más no cuesten nada.
	 *
	 * La pasada inmediata solo corre si el documento ya está leído: con él
	 * todavía cargando, `wp.codeEditor.initialize()` avisa por consola de que
	 * «ran too early», y no aporta nada porque `DOMContentLoaded` llega
	 * enseguida. Si el guion se carga tarde (`defer`, o inyectado), esa pasada
	 * inmediata sigue siendo la que arranca los editores.
	 */
	function arrancarEditores() {
		if ( ! window.wp || ! window.wp.codeEditor ) {
			return;
		}
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-code]\' ), function ( area ) {
			if ( \'1\' === area.dataset.evtCodeOn ) {
				return;
			}
			var ajustes;
			try {
				ajustes = JSON.parse( area.getAttribute( \'data-evt-code-settings\' ) || \'{}\' );
			} catch ( e ) {
				return;
			}
			area.dataset.evtCodeOn = \'1\';
			// `CodeMirror.fromTextArea` engancha el `submit` del formulario y
			// devuelve lo escrito al textarea, así que lo que viaja en el POST
			// es siempre lo que se ve.
			var editor = window.wp.codeEditor.initialize( area, ajustes );
			var cm = editor && editor.codemirror;
			if ( ! cm ) {
				return;
			}
			// CodeMirror escribe en su propio DOM: sin esto, el aviso de
			// «cambios sin guardar» no se entera y lo escrito se pierde al
			// cambiar de pestaña. Se vuelca al textarea y se avisa como si se
			// hubiera tecleado en él.
			var deshaciendo = false;
			cm.on( \'change\', function () {
				cm.save();
				if ( ! deshaciendo ) {
					area.dispatchEvent( new Event( \'input\', { bubbles: true } ) );
				}
			} );
			// Y «Descartar» deshace también lo que se ve, no solo el textarea.
			if ( area.form ) {
				area.form.addEventListener( \'reset\', function () {
					window.setTimeout( function () {
						deshaciendo = true;
						cm.setValue( area.value );
						deshaciendo = false;
					}, 0 );
				} );
			}
		} );
	}

	if ( \'loading\' !== document.readyState ) {
		arrancarEditores();
	}
	document.addEventListener( \'DOMContentLoaded\', arrancarEditores );
	window.addEventListener( \'load\', arrancarEditores );

	/* --- 6. El bloqueo de edición, con el Heartbeat de WordPress --------- */

	/*
	 * `EditLock::render()` pinta un `#evt-edit-lock` con el evento, el bloqueo
	 * que se tiene ahora (`data-lock`) y el nonce para soltarlo. Todo lo de
	 * aquí es el mecanismo NATIVO del escritorio, sin inventar nada:
	 *
	 *   - `wp-refresh-post-lock` viaja en cada latido del Heartbeat: renueva el
	 *     bloqueo propio y, si otra persona tomó posesión, contesta con su
	 *     nombre. Es la misma llamada que hace el editor de WordPress, así que
	 *     los dos sitios se enteran el uno del otro.
	 *   - `wp-remove-post-lock` suelta el bloqueo al cerrar la pestaña.
	 *
	 * Sin guion no se pierde nada: el aviso ya viene pintado como
	 * `<dialog open>` desde el servidor cuando el evento está cogido, y el
	 * servidor vuelve a comprobarlo con un 409 antes de escribir. Esto solo
	 * evita el susto de estar media hora escribiendo algo que ya no se puede
	 * guardar.
	 *
	 * En `DOMContentLoaded` porque el guion del aplicativo se imprime en el pie
	 * sin depender de jQuery ni del Heartbeat, y a esas alturas los dos ya
	 * están cargados.
	 */
	document.addEventListener( \'DOMContentLoaded\', function () {
		var caja = document.getElementById( \'evt-edit-lock\' );
		// Sin `data-lock` el bloqueo lo tiene otra persona: no hay nada que
		// renovar, y pedirlo sería pedir la renovación de un bloqueo ajeno.
		if ( ! caja || ! caja.dataset.lock || ! window.jQuery || ! window.wp || ! window.wp.heartbeat ) {
			return;
		}

		var $ = window.jQuery;
		var dialogo = document.getElementById( \'evt-lock-dialog\' );
		var cerradura = caja.dataset.lock;
		var perdido = false;
		var enviando = false;

		// Todo lo de la pantalla menos el propio aviso, que es lo único que
		// tiene que seguir funcionando cuando el bloqueo se pierde.
		function fuera( nodo ) {
			return ! caja.contains( nodo );
		}

		$( document ).on( \'heartbeat-send.evtLock\', function ( e, data ) {
			if ( ! perdido ) {
				data[\'wp-refresh-post-lock\'] = {
					post_id: Number( caja.dataset.postId ),
					lock: cerradura
				};
			}
		} );

		$( document ).on( \'heartbeat-tick.evtLock\', function ( e, data ) {
			var respuesta = data[\'wp-refresh-post-lock\'];
			if ( ! respuesta || perdido ) {
				return;
			}
			if ( respuesta.lock_error ) {
				perdido = true;
				// Congelado, no borrado: lo escrito sigue en pantalla para
				// poder copiarlo antes de tomar posesión o de irse.
				Array.prototype.forEach.call( document.querySelectorAll( \'form\' ), function ( form ) {
					if ( fuera( form ) ) {
						form.inert = true;
					}
				} );
				document.getElementById( \'evt-lock-owner\' ).textContent = respuesta.lock_error.name;
				if ( dialogo.showModal ) {
					dialogo.showModal();
				} else {
					dialogo.setAttribute( \'open\', \'\' );
				}
			} else if ( respuesta.new_lock ) {
				cerradura = respuesta.new_lock;
			}
		} );

		// El aviso no se cierra con Escape: no es una confirmación, es que no
		// se puede editar, y cerrarlo devolvería una pantalla que miente.
		dialogo.addEventListener( \'cancel\', function ( e ) {
			e.preventDefault();
		} );

		// En captura, antes que la confirmación de SweetAlert2: si el bloqueo
		// ya se perdió, el envío no sale ni siquiera al servidor.
		document.addEventListener( \'submit\', function ( e ) {
			if ( perdido && fuera( e.target ) ) {
				e.preventDefault();
				e.stopImmediatePropagation();
			}
		}, true );

		// Como el editor clásico: al enviar NO se suelta el bloqueo, que a
		// partir de ahí es del servidor. Soltarlo aquí volvería a crear con la
		// baliza el bloqueo que el propio guardado acaba de borrar.
		window.addEventListener( \'submit\', function ( e ) {
			if ( fuera( e.target ) && ! e.defaultPrevented ) {
				enviando = true;
			}
		} );

		window.addEventListener( \'pagehide\', function () {
			if ( perdido || enviando || ! navigator.sendBeacon || ! caja.dataset.ajaxUrl ) {
				return;
			}
			var datos = new FormData();
			datos.append( \'action\', \'wp-remove-post-lock\' );
			datos.append( \'_wpnonce\', caja.dataset.releaseNonce );
			datos.append( \'post_ID\', caja.dataset.postId );
			datos.append( \'active_post_lock\', cerradura );
			navigator.sendBeacon( caja.dataset.ajaxUrl, datos );
		} );

		// Una página restaurada del historial trae campos viejos y un bloqueo
		// que ya puede ser de otra persona: se vuelve a preguntar al servidor.
		window.addEventListener( \'pageshow\', function ( e ) {
			if ( e.persisted ) {
				window.location.reload();
			}
		} );

		window.wp.heartbeat.interval( 15 );
	} );

	/* --- 5. Bocadillos en los botones de icono --------------------------- */

	/*
	 * Un botón de icono no dice qué hace. Lo dice su `title`, y el navegador ya
	 * lo enseña al posarse encima: **esto es mejora, no requisito**. Con
	 * Bootstrap cargado se cambia por su bocadillo, que sale antes y se lee
	 * mejor; sin Bootstrap —o sin guion— queda el `title` de siempre.
	 *
	 * El texto de verdad para quien navega con lector de pantalla no es el
	 * `title` sino el `.screen-reader-text` que va dentro del botón.
	 */
	function bocadillos( raiz ) {
		if ( ! window.bootstrap || ! window.bootstrap.Tooltip ) {
			return;
		}
		var nodos = ( raiz || document ).querySelectorAll( \'[data-bs-toggle="tooltip"]\' );
		Array.prototype.forEach.call( nodos, function ( nodo ) {
			if ( ! window.bootstrap.Tooltip.getInstance( nodo ) ) {
				new window.bootstrap.Tooltip( nodo );
			}
		} );
	}
	document.addEventListener( \'DOMContentLoaded\', function () {
		bocadillos( document );
	} );

	/* --- 6. El interruptor de publicación -------------------------------- */

	/*
	 * `data-evt-switch` en la casilla. Al cambiarla se envía su formulario, que
	 * es lo que se espera de un interruptor: se toca y pasa algo.
	 *
	 * El botón de al lado hace lo mismo y es el que queda sin guion; con guion
	 * se esconde, porque teniendo el interruptor sobra. Se esconde **desde
	 * aquí** y no en el CSS a propósito: si el guion no llega, el botón se ve.
	 */
	document.addEventListener( \'change\', function ( e ) {
		var casilla = e.target.closest ? e.target.closest( \'[data-evt-switch]\' ) : null;
		if ( ! casilla ) {
			return;
		}
		var form = casilla.form;
		if ( form ) {
			casilla.disabled = true;
			form.submit();
		}
	} );
	document.addEventListener( \'DOMContentLoaded\', function () {
		var botones = document.querySelectorAll( \'.evt-switch-boton\' );
		Array.prototype.forEach.call( botones, function ( boton ) {
			boton.hidden = true;
		} );
	} );

	/* --- 7. El listado de eventos: filtrar por nombre mientras se escribe -- */

	/*
	 * `data-evt-filtro` en el campo; `data-evt-buscar="<nombre normalizado>"`
	 * en cada tarjeta o fila. Se esconden las que no contienen lo escrito, sin
	 * tildes ni mayúsculas, que es como el servidor normaliza el nombre. Solo
	 * filtra la página que se ve: Intro envía el formulario y busca en todas.
	 */
	function normalizar( texto ) {
		return String( texto ).normalize( \'NFD\' ).replace( /[̀-ͯ]/g, \'\' ).toLowerCase().trim();
	}

	document.addEventListener( \'input\', function ( e ) {
		var campo = e.target.closest ? e.target.closest( \'[data-evt-filtro]\' ) : null;
		if ( ! campo ) {
			return;
		}
		var busca = normalizar( campo.value );
		var elementos = document.querySelectorAll( \'[data-evt-buscar]\' );
		var visibles = 0;
		Array.prototype.forEach.call( elementos, function ( el ) {
			var sale = \'\' === busca || -1 !== normalizar( el.getAttribute( \'data-evt-buscar\' ) ).indexOf( busca );
			el.hidden = ! sale;
			if ( sale ) {
				visibles++;
			}
		} );
		var vacio = document.querySelector( \'[data-evt-filtro-vacio]\' );
		if ( vacio ) {
			vacio.hidden = 0 !== visibles || 0 === elementos.length;
		}
	} );

	/* Un desplegable con `data-evt-autoenvio` envía su formulario al cambiar. */
	document.addEventListener( \'change\', function ( e ) {
		var lista = e.target.closest ? e.target.closest( \'[data-evt-autoenvio]\' ) : null;
		if ( lista && lista.form ) {
			lista.form.submit();
		}
	} );

	/* --- 8. El panel lateral: se abre y se cierra deslizándose ------------ */

	/*
	 * La hoja del aplicativo se centra con `transform`, y eso hace de ella la
	 * caja de referencia de todo lo `position: fixed` que lleve dentro: el
	 * panel quedaría debajo de la cabecera y del pie. Se lleva al final del
	 * `<body>`, que es donde un panel sobre la página tiene que estar.
	 *
	 * El de alta ya está en la página, escondido: «Añadir» lo abre sin
	 * recargar. Cerrar lo esconde; el de edición, que trae los datos de una
	 * ficha, recarga la pestaña para no dejar esos datos en el alta. Sin
	 * guion, los mismos enlaces lo hacen todo por la dirección.
	 */
	function piezasCajon() {
		return {
			cajon: document.querySelector( \'[data-evt-cajon]\' ),
			fondo: document.querySelector( \'.evt-cajon-fondo\' )
		};
	}

	function enfocarCajon( cajon ) {
		var primero = cajon.querySelector( \'input:not([type=hidden]), textarea, select\' );
		if ( primero ) {
			primero.focus();
		}
	}

	function abrirCajon() {
		var p = piezasCajon();
		if ( ! p.cajon ) {
			return false;
		}
		p.cajon.classList.remove( \'evt-cajon--saliendo\' );
		p.cajon.hidden = false;
		if ( p.fondo ) {
			p.fondo.classList.remove( \'evt-cajon--saliendo\' );
			p.fondo.hidden = false;
		}
		enfocarCajon( p.cajon );
		return true;
	}

	function cerrarCajon( destino ) {
		var p = piezasCajon();
		if ( ! p.cajon || p.cajon.hidden ) {
			return;
		}
		var recargar = p.cajon.hasAttribute( \'data-evt-cajon-edita\' );
		// Se cierra también pulsando el fondo, que es un `<div>` sin `href`:
		// la dirección de vuelta es siempre la del botón de cerrar del panel.
		var boton = p.cajon.querySelector( \'.evt-cajon__cerrar\' );
		var vuelta = ( destino && destino.href ) || ( boton && boton.href ) || window.location.href;
		var reducido = window.matchMedia && window.matchMedia( \'(prefers-reduced-motion: reduce)\' ).matches;
		p.cajon.classList.add( \'evt-cajon--saliendo\' );
		if ( p.fondo ) {
			p.fondo.classList.add( \'evt-cajon--saliendo\' );
		}
		window.setTimeout( function () {
			if ( recargar ) {
				window.location.assign( vuelta );
				return;
			}
			p.cajon.hidden = true;
			if ( p.fondo ) {
				p.fondo.hidden = true;
			}
			// La dirección deja de pedir el alta: recargar no la vuelve a abrir.
			if ( window.history && window.history.replaceState ) {
				window.history.replaceState( null, \'\', vuelta );
			}
		}, reducido ? 0 : 200 );
	}

	function prepararCajon() {
		var p = piezasCajon();
		if ( ! p.cajon ) {
			return;
		}
		// Si venía de un evento en solo lectura, al sacarlo de su `fieldset`
		// desactivado sus controles volverían a estar vivos: se apagan aquí,
		// para que la pantalla no prometa una edición que el servidor rechaza.
		var soloLectura = p.cajon.closest && p.cajon.closest( \'fieldset[disabled]\' );
		if ( p.fondo ) {
			document.body.appendChild( p.fondo );
		}
		document.body.appendChild( p.cajon );
		if ( soloLectura ) {
			p.cajon.querySelectorAll( \'input, select, textarea, button[type="submit"]\' ).forEach( function ( campo ) {
				campo.disabled = true;
			} );
		}
		if ( ! p.cajon.hidden ) {
			enfocarCajon( p.cajon );
		}
	}
	if ( \'loading\' === document.readyState ) {
		document.addEventListener( \'DOMContentLoaded\', prepararCajon );
	} else {
		prepararCajon();
	}

	document.addEventListener( \'click\', function ( e ) {
		var abrir = e.target.closest ? e.target.closest( \'[data-evt-abrir-cajon]\' ) : null;
		if ( abrir && abrirCajon() ) {
			e.preventDefault();
			return;
		}
		var cerrar = e.target.closest ? e.target.closest( \'[data-evt-cerrar-cajon]\' ) : null;
		if ( cerrar ) {
			e.preventDefault();
			cerrarCajon( cerrar );
		}
	} );

	document.addEventListener( \'keydown\', function ( e ) {
		if ( \'Escape\' !== e.key || e.defaultPrevented ) {
			return;
		}
		// Solo el Escape que es para el cajón: con el foco dentro y sin otro
		// diálogo encima. El que cierra una lista de sugerencias, un selector
		// de fecha o una confirmación de SweetAlert2 no se lleva lo escrito.
		var cajon = document.querySelector( \'[data-evt-cajon]\' );
		if ( ! cajon || cajon.hidden || ! cajon.contains( document.activeElement )
			|| document.querySelector( \'.swal2-container, dialog[open]\' ) ) {
			return;
		}
		var campo = e.target;
		if ( campo && campo.matches && campo.matches( \'input[list], select, input[type="date"], input[type="time"]\' ) ) {
			return;
		}
		cerrarCajon( cajon.querySelector( \'.evt-cajon__cerrar\' ) );
	} );

	/*
	 * La edición de una página es su propia pantalla, con el editor de
	 * WordPress y el código. Se abre en el panel lateral dentro de un marco,
	 * pintada sin cabecera ni pie (`evt_marco=1`). Al cerrarlo se recarga la
	 * pestaña, que así enseña lo que se haya guardado. Sin guion, el enlace y
	 * el formulario abren la pantalla entera, como siempre.
	 */
	function abrirMarco( url, titulo, vista ) {
		var direccion = new URL( url, window.location.href );
		if ( direccion.origin !== window.location.origin ) {
			return false;
		}
		// La vista previa es la página pública tal cual, para navegarla; la
		// edición, la pantalla del aplicativo sin cabecera ni pie.
		if ( ! vista ) {
			direccion.searchParams.set( \'evt_marco\', \'1\' );
		}

		var fondo = document.createElement( \'div\' );
		fondo.className = \'evt-cajon-fondo\';
		var cajon = document.createElement( \'section\' );
		cajon.className = vista ? \'evt-cajon evt-cajon--vista\' : \'evt-cajon evt-cajon--pagina\';
		cajon.setAttribute( \'role\', \'dialog\' );
		cajon.setAttribute( \'aria-modal\', \'true\' );
		cajon.setAttribute( \'aria-label\', titulo );
		cajon.setAttribute( \'data-evt-cajon\', \'\' );
		// Cerrar la edición recarga la pestaña para enseñar lo guardado;
		// cerrar la vista previa no toca nada de lo que se estaba haciendo.
		if ( ! vista ) {
			cajon.setAttribute( \'data-evt-cajon-edita\', \'\' );
		}

		var cabecera = document.createElement( \'header\' );
		cabecera.className = \'evt-cajon__cabecera\';
		var h2 = document.createElement( \'h2\' );
		h2.className = \'evt-cajon__titulo\';
		h2.textContent = titulo;
		var cerrar = document.createElement( \'a\' );
		cerrar.className = \'evt-cajon__cerrar\';
		cerrar.href = window.location.href;
		cerrar.setAttribute( \'aria-label\', \'Cerrar\' );
		cerrar.setAttribute( \'data-evt-cerrar-cajon\', \'\' );
		cerrar.textContent = \'×\';
		fondo.setAttribute( \'data-evt-cerrar-cajon\', \'\' );
		cabecera.appendChild( h2 );
		if ( vista ) {
			var fuera = document.createElement( \'a\' );
			fuera.className = \'evt-cajon__fuera\';
			fuera.href = direccion.toString();
			fuera.target = \'_blank\';
			fuera.rel = \'noopener\';
			fuera.textContent = \'Abrir en otra pestaña\';
			cabecera.appendChild( fuera );
		}
		cabecera.appendChild( cerrar );

		var marco = document.createElement( \'iframe\' );
		marco.className = \'evt-cajon__marco\';
		marco.title = titulo;
		marco.src = direccion.toString();

		cajon.appendChild( cabecera );
		cajon.appendChild( marco );
		// Otro panel que hubiera, fuera: solo hay uno a la vez.
		var viejos = document.querySelectorAll( \'[data-evt-cajon], .evt-cajon-fondo\' );
		Array.prototype.forEach.call( viejos, function ( viejo ) {
			viejo.parentNode.removeChild( viejo );
		} );
		document.body.appendChild( fondo );
		document.body.appendChild( cajon );
		return true;
	}

	document.addEventListener( \'click\', function ( e ) {
		if ( e.metaKey || e.ctrlKey || e.shiftKey || ! e.target.closest ) {
			return;
		}
		var enlace = e.target.closest( \'a.evt-abre-marco\' );
		if ( enlace && abrirMarco( enlace.href, \'Editar la página\', false ) ) {
			e.preventDefault();
			return;
		}
		var ver = e.target.closest( \'a.evt-abre-vista\' );
		if ( ver && abrirMarco( ver.href, \'Así se ve la página\', true ) ) {
			e.preventDefault();
		}
	} );

	document.addEventListener( \'submit\', function ( e ) {
		var form = e.target;
		if ( ! form || ! form.matches || ! form.matches( \'form[data-evt-marco]\' ) ) {
			return;
		}
		var url = new URL( form.getAttribute( \'action\' ) || window.location.href, window.location.href );
		new FormData( form ).forEach( function ( valor, clave ) {
			url.searchParams.set( clave, valor );
		} );
		if ( abrirMarco( url.toString(), \'Nueva página\', false ) ) {
			e.preventDefault();
		}
	} );

	/* --- 9. La barra de guardar: avisa de los cambios sin guardar --------- */

	/*
	 * `data-evt-cambios` en el formulario. Al tocar un campo, la barra dice
	 * «Hay cambios sin guardar» y enseña «Descartar», que vuelve el formulario
	 * a como estaba. Salir de la página con cambios pide confirmación. Sin
	 * guion, la barra es solo el botón de guardar.
	 */
	function marcar( form, sucio ) {
		var barra = form.querySelector( \'[data-evt-guardar]\' );
		if ( ! barra ) {
			return;
		}
		form.evtSucio = sucio;
		barra.classList.toggle( \'evt-guardar--sucio\', sucio );
		var estado = barra.querySelector( \'[data-evt-guardar-estado]\' );
		if ( estado ) {
			estado.textContent = sucio ? \'Hay cambios sin guardar\' : \'\';
		}
		var descartar = barra.querySelector( \'[data-evt-guardar-descartar]\' );
		if ( descartar ) {
			descartar.hidden = ! sucio;
		}
	}

	function alCambiar( e ) {
		var form = e.target.closest ? e.target.closest( \'form[data-evt-cambios]\' ) : null;
		if ( form ) {
			marcar( form, true );
		}
	}
	document.addEventListener( \'input\', alCambiar );
	document.addEventListener( \'change\', alCambiar );

	document.addEventListener( \'reset\', function ( e ) {
		var form = e.target;
		if ( form && form.matches && form.matches( \'form[data-evt-cambios]\' ) ) {
			window.setTimeout( function () {
				marcar( form, false );
				form.dispatchEvent( new Event( \'evt:descartado\', { bubbles: true } ) );
			}, 0 );
		}
	} );

	document.addEventListener( \'submit\', function ( e ) {
		if ( e.target && e.target.matches && e.target.matches( \'form[data-evt-cambios]\' ) ) {
			e.target.evtSucio = false;
		}
	}, true );

	/* --- 10. Las preguntas de la inscripción ------------------------------ */

	/*
	 * Dos cosas, y las dos sobre un formulario que ya funciona sin ellas.
	 *
	 * Las opciones, una por línea, solo valen para «Una opción» y «Varias
	 * opciones»: se esconde el campo en las demás y se enseña al cambiar el
	 * tipo. Qué tipos llevan opciones lo dice el servidor en
	 * `data-evt-q-opciones`, para no repetir aquí la lista.
	 *
	 * «Añadir otra pregunta» copia la fila en blanco del final con el índice
	 * siguiente, la abre y pone el cursor en el rótulo: se pueden añadir varias
	 * antes de guardar. Sin guion, la fila en blanco de siempre, de una en una.
	 */
	function opcionesSegunTipo( fila ) {
		var campo = fila.querySelector( \'[data-evt-q-opciones]\' );
		var tipo = fila.querySelector( \'select[name^="evt_q_type"]\' );
		if ( ! campo || ! tipo ) {
			return;
		}
		var llevan = campo.getAttribute( \'data-evt-q-opciones\' ).split( \' \' );
		campo.hidden = -1 === llevan.indexOf( tipo.value );
	}

	document.addEventListener( \'change\', function ( e ) {
		var tipo = e.target.closest ? e.target.closest( \'select[name^="evt_q_type"]\' ) : null;
		var fila = tipo ? tipo.closest( \'.evt-pregunta\' ) : null;
		if ( fila ) {
			opcionesSegunTipo( fila );
		}
	} );

	function arrancarPreguntas() {
		Array.prototype.forEach.call( document.querySelectorAll( \'.evt-pregunta\' ), opcionesSegunTipo );

		var lista = document.querySelector( \'[data-evt-preguntas]\' );
		var boton = document.querySelector( \'[data-evt-pregunta-nueva]\' );
		var molde = lista ? lista.querySelector( \'.evt-pregunta--nueva\' ) : null;
		if ( ! lista || ! boton || ! molde ) {
			return;
		}
		// La copia se toma ahora, antes de que nadie escriba en la fila.
		molde = molde.cloneNode( true );
		var siguiente = lista.querySelectorAll( \'.evt-pregunta\' ).length;
		boton.hidden = false;

		boton.addEventListener( \'click\', function () {
			var fila = molde.cloneNode( true );
			var i = siguiente++;
			Array.prototype.forEach.call( fila.querySelectorAll( \'[name], [id], [for]\' ), function ( nodo ) {
				[ \'name\', \'id\', \'for\' ].forEach( function ( atributo ) {
					var valor = nodo.getAttribute( atributo );
					if ( valor ) {
						nodo.setAttribute( atributo, valor.replace( /\\[\\d+\\]$/, \'[\' + i + \']\' ).replace( /-\\d+$/, \'-\' + i ) );
					}
				} );
			} );
			fila.open = true;
			lista.appendChild( fila );
			opcionesSegunTipo( fila );
			var rotulo = fila.querySelector( \'input[name^="evt_q_label"]\' );
			if ( rotulo ) {
				rotulo.focus();
			}
		} );
	}
	document.addEventListener( \'DOMContentLoaded\', arrancarPreguntas );

	/* --- 11. El árbol de ámbitos: plegar y desplegar ramas ---------------- */

	/*
	 * Sin guion, el árbol entero abierto y sangrado, que se lee igual. Con
	 * guion, cada rama tiene su flecha y arrancan abiertas solo las que llevan
	 * algo marcado dentro: lo que ya es del evento se ve sin buscarlo.
	 */
	function plegar( boton, abierta ) {
		var rama = boton.closest( \'.evt-arbol__rama\' );
		var hijos = rama ? rama.querySelector( \':scope > ul\' ) : null;
		boton.setAttribute( \'aria-expanded\', abierta ? \'true\' : \'false\' );
		if ( hijos ) {
			hijos.hidden = ! abierta;
		}
	}

	document.addEventListener( \'click\', function ( e ) {
		var boton = e.target.closest ? e.target.closest( \'[data-evt-arbol-plegar]\' ) : null;
		if ( boton ) {
			plegar( boton, \'true\' !== boton.getAttribute( \'aria-expanded\' ) );
		}
	} );

	document.addEventListener( \'DOMContentLoaded\', function () {
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-arbol-plegar]\' ), function ( boton ) {
			var rama = boton.closest( \'.evt-arbol__rama\' );
			boton.hidden = false;
			plegar( boton, !! ( rama && rama.querySelector( \':scope > ul input:checked\' ) ) );
		} );
	} );

	/* --- 12. Filas que se repiten: «Añadir otro punto» ------------------ */

	/*
	 * `data-evt-filas` en la caja, `data-evt-fila` en cada fila y
	 * `data-evt-filas-nueva` en el botón, dentro del mismo campo. El botón
	 * copia la última fila vacía con el índice siguiente. Sin guion, la fila en
	 * blanco del final, de una en una.
	 *
	 * Si la fila trae un `data-evt-fila-quita` (nace oculto), quita la fila:
	 * la vacía y la esconde, y la última a la vista solo se vacía. Esconder y
	 * no borrar, para que «Descartar» la devuelva con su valor. Sin guion, una
	 * fila se quita vaciándola y guardando, que para el servidor es lo mismo.
	 */
	document.addEventListener( \'DOMContentLoaded\', function () {
		Array.prototype.forEach.call( document.querySelectorAll( \'[data-evt-filas-nueva]\' ), function ( boton ) {
			var campo = boton.closest( \'.evt-form-campo\' );
			var caja = campo ? campo.querySelector( \'[data-evt-filas]\' ) : null;
			var filas = caja ? caja.querySelectorAll( \'[data-evt-fila]\' ) : [];
			if ( ! filas.length ) {
				return;
			}
			Array.prototype.forEach.call( caja.querySelectorAll( \'[data-evt-fila-quita]\' ), function ( quita ) {
				quita.hidden = false;
			} );
			var molde = filas[ filas.length - 1 ].cloneNode( true );
			var siguiente = filas.length;
			boton.hidden = false;
			caja.addEventListener( \'click\', function ( e ) {
				var quita = e.target.closest ? e.target.closest( \'[data-evt-fila-quita]\' ) : null;
				var fila = quita ? quita.closest( \'[data-evt-fila]\' ) : null;
				if ( ! fila ) {
					return;
				}
				Array.prototype.forEach.call( fila.querySelectorAll( \'input\' ), function ( entrada ) {
					entrada.value = \'\';
				} );
				fila.hidden = caja.querySelectorAll( \'[data-evt-fila]:not([hidden])\' ).length > 1;
				caja.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
				boton.focus();
			} );
			var form = caja.closest( \'form\' );
			if ( form ) {
				form.addEventListener( \'reset\', function () {
					Array.prototype.forEach.call( caja.querySelectorAll( \'[data-evt-fila]\' ), function ( fila ) {
						fila.hidden = false;
					} );
				} );
			}
			boton.addEventListener( \'click\', function () {
				var fila = molde.cloneNode( true );
				var i = siguiente++;
				Array.prototype.forEach.call( fila.querySelectorAll( \'[name], [id], [for]\' ), function ( nodo ) {
					[ \'name\', \'id\', \'for\' ].forEach( function ( atributo ) {
						var valor = nodo.getAttribute( atributo );
						if ( valor ) {
							nodo.setAttribute( atributo, valor.replace( /\\[\\d+\\]$/, \'[\' + i + \']\' ).replace( /-\\d+$/, \'-\' + i ) );
						}
					} );
					if ( \'value\' in nodo && \'INPUT\' === nodo.tagName ) {
						nodo.value = \'\';
					}
				} );
				caja.appendChild( fila );
				var primero = fila.querySelector( \'input\' );
				if ( primero ) {
					primero.focus();
				}
			} );
		} );
	} );

	window.addEventListener( \'beforeunload\', function ( e ) {
		var formularios = document.querySelectorAll( \'form[data-evt-cambios]\' );
		for ( var i = 0; i < formularios.length; i++ ) {
			if ( formularios[ i ].evtSucio ) {
				e.preventDefault();
				e.returnValue = \'\';
				return;
			}
		}
	} );
}() );
',
  'js/evt-evento.js' => '/*
 * evt-evento.js — el programa en la página pública de un evento.
 *
 * Sin guion, los días salen uno debajo de otro y se leen igual. Con él, cada
 * panel `.evt-ev__dia-panel` es una pestaña con el rótulo de su `<h2>`, y las
 * flechas, Inicio y Fin se mueven entre ellas como manda el patrón de pestañas
 * de WAI-ARIA.
 *
 * La barra del programa —filtrar por tipo, plegar o desplegar las descripciones
 * y buscar— viene oculta del servidor: aquí se enseña y se mueve. Lo que no
 * casa se esconde, y cada día vuelve a contar lo que le queda a la vista.
 */
( function () {
	document.querySelectorAll( \'[data-evt-programa]\' ).forEach( function ( caja ) {
		var barra = caja.querySelector( \'[data-evt-programa-barra]\' );
		if ( ! barra ) {
			return;
		}
		var buscar = barra.querySelector( \'[data-evt-programa-buscar]\' );
		var tipo = \'\';

		// «sesión» y «sesion» son la misma búsqueda.
		function llano( texto ) {
			return texto.normalize( \'NFD\' ).replace( /[\\u0300-\\u036f]/g, \'\' ).toLowerCase();
		}

		function pulsa( atributo, valor ) {
			barra.querySelectorAll( \'[\' + atributo + \']\' ).forEach( function ( boton ) {
				boton.setAttribute( \'aria-pressed\', boton.getAttribute( atributo ) === valor ? \'true\' : \'false\' );
			} );
		}

		// Se busca en el título y en quién la da, no en la descripción.
		function casa( sesion, que ) {
			var donde = \'\';
			sesion.querySelectorAll( \'.evt-prog__titulo, .evt-ev__gente\' ).forEach( function ( trozo ) {
				donde += \' \' + trozo.textContent;
			} );
			return llano( donde ).indexOf( que ) >= 0;
		}

		function filtra() {
			var que = buscar ? llano( buscar.value.trim() ) : \'\';
			caja.querySelectorAll( \'.evt-ev__dia-panel\' ).forEach( function ( panel ) {
				var franjas = 0;
				var sesiones = 0;
				panel.querySelectorAll( \'[data-evt-programa-franja]\' ).forEach( function ( franja ) {
					var deTipo = ! tipo || franja.getAttribute( \'data-evt-tipo\' ) === tipo;
					var vistas = 0;
					franja.querySelectorAll( \'[data-evt-programa-sesion]\' ).forEach( function ( sesion ) {
						sesion.hidden = ! deTipo || ( \'\' !== que && ! casa( sesion, que ) );
						vistas += sesion.hidden ? 0 : 1;
					} );
					franja.hidden = 0 === vistas;
					franjas += vistas ? 1 : 0;
					sesiones += vistas;
				} );
				var cuenta = panel.querySelector( \'[data-evt-programa-cuenta]\' );
				var vacio = panel.querySelector( \'[data-evt-programa-vacio]\' );
				if ( cuenta ) {
					cuenta.textContent = ( 1 === franjas ? \'1 franja horaria\' : franjas + \' franjas horarias\' ) +
						\' · \' + ( 1 === sesiones ? \'1 sesión\' : sesiones + \' sesiones\' );
				}
				if ( vacio ) {
					vacio.hidden = franjas > 0;
				}
			} );
		}

		caja.addEventListener( \'click\', function ( e ) {
			var boton = e.target.closest( \'button\' );
			if ( ! boton ) {
				return;
			}
			if ( boton.hasAttribute( \'data-evt-detalles\' ) ) {
				var abrir = \'1\' === boton.getAttribute( \'data-evt-detalles\' );
				caja.querySelectorAll( \'.evt-prog__info\' ).forEach( function ( info ) {
					info.open = abrir;
				} );
				pulsa( \'data-evt-detalles\', abrir ? \'1\' : \'0\' );
				return;
			}
			if ( boton.hasAttribute( \'data-evt-filtro\' ) ) {
				tipo = boton.getAttribute( \'data-evt-filtro\' );
			} else if ( boton.hasAttribute( \'data-evt-programa-todo\' ) ) {
				tipo = \'\';
				if ( buscar ) {
					buscar.value = \'\';
				}
			} else {
				return;
			}
			pulsa( \'data-evt-filtro\', tipo );
			filtra();
		} );
		if ( buscar ) {
			buscar.addEventListener( \'input\', filtra );
		}
		barra.hidden = false;
	} );

	document.querySelectorAll( \'[data-evt-pestanas]\' ).forEach( function ( caja, n ) {
		var paneles = Array.prototype.slice.call( caja.querySelectorAll( \':scope > .evt-ev__dia-panel\' ) );
		if ( paneles.length < 2 ) {
			return;
		}
		var lista = document.createElement( \'div\' );
		lista.className = \'evt-ev__pestanas\';
		lista.setAttribute( \'role\', \'tablist\' );
		lista.setAttribute( \'aria-label\', \'Días del programa\' );

		var botones = paneles.map( function ( panel, i ) {
			var rotulo = panel.querySelector( \'.evt-ev__dia\' );
			var boton = document.createElement( \'button\' );
			boton.type = \'button\';
			boton.id = \'evt-pestana-\' + n + \'-\' + i;
			boton.textContent = rotulo ? rotulo.textContent : String( i + 1 );
			boton.setAttribute( \'role\', \'tab\' );
			boton.setAttribute( \'aria-controls\', panel.id = panel.id || \'evt-dia-\' + n + \'-\' + i );
			panel.setAttribute( \'role\', \'tabpanel\' );
			panel.setAttribute( \'aria-labelledby\', boton.id );
			panel.tabIndex = 0;
			lista.appendChild( boton );
			return boton;
		} );

		function elige( i, foco ) {
			botones.forEach( function ( boton, j ) {
				boton.setAttribute( \'aria-selected\', i === j ? \'true\' : \'false\' );
				boton.tabIndex = i === j ? 0 : -1;
				paneles[ j ].hidden = i !== j;
			} );
			if ( foco ) {
				botones[ i ].focus();
			}
		}

		lista.addEventListener( \'click\', function ( e ) {
			var i = botones.indexOf( e.target.closest( \'[role="tab"]\' ) );
			if ( i >= 0 ) {
				elige( i, false );
			}
		} );
		lista.addEventListener( \'keydown\', function ( e ) {
			var i = botones.indexOf( document.activeElement );
			var ultimo = botones.length - 1;
			var destino = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: ultimo }[ e.key ];
			if ( i < 0 || undefined === destino ) {
				return;
			}
			e.preventDefault();
			elige( ( destino + botones.length ) % botones.length, true );
		} );

		caja.classList.add( \'evt-ev__programa--pestanas\' );
		caja.insertBefore( lista, caja.firstChild );
		elige( 0, false );
	} );
}() );
',
  'js/evt-linea.js' => '/*
 * La línea del tiempo pública (`[evt_timeline]`, ADR-0041).
 *
 * Todo es mejora sobre algo que ya funciona sin guion: la tira se desplaza
 * con la barra, la rueda o el dedo. Aquí se añade que abra en el mes actual,
 * los botones ‹ Hoy › y arrastrar con el ratón.
 */
( function () {
	\'use strict\';

	var UMBRAL = 5;

	function iniciar( linea ) {
		var pista = linea.querySelector( \'.evt-linea__pista\' );
		var meses = linea.querySelectorAll( \'.evt-linea__mes\' );
		if ( ! pista || ! meses.length ) {
			return;
		}
		linea.classList.add( \'evt-linea--viva\' );

		var actual = parseInt( linea.getAttribute( \'data-actual\' ), 10 ) || 0;
		var suave = window.matchMedia && ! window.matchMedia( \'(prefers-reduced-motion: reduce)\' ).matches;

		function ancho() {
			return meses[ 0 ].getBoundingClientRect().width || 1;
		}

		// El mes anterior a la izquierda: se abre viendo de dónde se viene.
		function irAHoy( animado ) {
			var destino = Math.max( 0, actual - ( ancho() * 3 <= pista.clientWidth ? 1 : 0 ) );
			pista.scrollTo( { left: destino * ancho(), behavior: animado && suave ? \'smooth\' : \'auto\' } );
		}

		linea.addEventListener( \'click\', function ( evento ) {
			var boton = evento.target.closest( \'[data-evt-linea]\' );
			if ( ! boton ) {
				return;
			}
			var que = boton.getAttribute( \'data-evt-linea\' );
			if ( \'hoy\' === que ) {
				irAHoy( true );
				return;
			}
			pista.scrollBy( { left: ( \'atras\' === que ? -1 : 1 ) * ancho(), behavior: suave ? \'smooth\' : \'auto\' } );
		} );

		/*
		 * Arrastrar con el ratón. Con el dedo ya se desplaza solo, así que
		 * solo se atiende al puntero de ratón. Un clic que no llega a mover
		 * nada sigue siendo un clic y abre el evento.
		 */
		var inicioX = 0;
		var inicioScroll = 0;
		var agarrado = false;
		var movido = false;

		pista.addEventListener( \'pointerdown\', function ( evento ) {
			if ( \'mouse\' !== evento.pointerType || 0 !== evento.button ) {
				return;
			}
			agarrado = true;
			movido = false;
			inicioX = evento.clientX;
			inicioScroll = pista.scrollLeft;
		} );

		pista.addEventListener( \'pointermove\', function ( evento ) {
			if ( ! agarrado ) {
				return;
			}
			var dx = evento.clientX - inicioX;
			if ( ! movido && Math.abs( dx ) < UMBRAL ) {
				return;
			}
			if ( ! movido ) {
				movido = true;
				linea.classList.add( \'evt-linea--arrastrando\' );
				pista.setPointerCapture( evento.pointerId );
			}
			pista.scrollLeft = inicioScroll - dx;
		} );

		function soltar() {
			agarrado = false;
			linea.classList.remove( \'evt-linea--arrastrando\' );
		}
		pista.addEventListener( \'pointerup\', soltar );
		pista.addEventListener( \'pointercancel\', soltar );

		// Tras arrastrar, el clic que cierra el gesto no abre nada.
		pista.addEventListener( \'click\', function ( evento ) {
			if ( movido ) {
				evento.preventDefault();
				evento.stopPropagation();
				movido = false;
			}
		}, true );

		irAHoy( false );
	}

	function arrancar() {
		var lineas = document.querySelectorAll( \'.evt-linea\' );
		for ( var i = 0; i < lineas.length; i++ ) {
			iniciar( lineas[ i ] );
		}
	}

	if ( \'loading\' === document.readyState ) {
		document.addEventListener( \'DOMContentLoaded\', arrancar );
	} else {
		arrancar();
	}
}() );
',
  'js/evt-mapa.js' => '/*
 * evt-mapa.js — el mapa de la página de contacto de un evento (ADR-0046).
 *
 * Lee los puntos de `data-evt-mapa`, que escribe el servidor ya limpios, y los
 * pinta con Leaflet sobre las teselas que diga el mismo dato. Si Leaflet no
 * llega, no hace nada: debajo del mapa está la lista de puntos con su enlace,
 * que se lee igual.
 */
( function () {
	\'use strict\';

	if ( ! window.L ) {
		return;
	}

	document.querySelectorAll( \'[data-evt-mapa]\' ).forEach( function ( caja ) {
		var datos;
		try {
			datos = JSON.parse( caja.getAttribute( \'data-evt-mapa\' ) );
		} catch ( e ) {
			return;
		}
		if ( ! datos || ! datos.points || ! datos.points.length || ! datos.tiles || ! datos.tiles.url ) {
			return;
		}

		// La altura, antes de crear el mapa: Leaflet mide la caja al centrarlo.
		caja.classList.add( \'evt-ev__mapa--listo\' );
		var mapa = window.L.map( caja, { scrollWheelZoom: false } );
		window.L.tileLayer( datos.tiles.url, {
			maxZoom: 19,
			attribution: datos.tiles.attribution
		} ).addTo( mapa );

		var marcas = datos.points.map( function ( punto ) {
			var marca = window.L.marker( [ punto.lat, punto.lng ], { title: punto.text || \'\' } ).addTo( mapa );
			if ( punto.text || punto.url ) {
				// Se arma con nodos y no con HTML: el texto lo escribe quien organiza.
				var globo = document.createElement( \'div\' );
				if ( punto.text ) {
					var titulo = document.createElement( \'strong\' );
					titulo.textContent = punto.text;
					globo.appendChild( titulo );
				}
				if ( punto.url ) {
					var enlace = document.createElement( \'a\' );
					enlace.href = punto.url;
					enlace.textContent = \'Más información\';
					if ( punto.text ) {
						globo.appendChild( document.createElement( \'br\' ) );
					}
					globo.appendChild( enlace );
				}
				marca.bindPopup( globo );
			}
			return marca;
		} );

		if ( 1 === marcas.length ) {
			mapa.setView( marcas[ 0 ].getLatLng(), 16 );
		} else {
			mapa.fitBounds( window.L.featureGroup( marcas ).getBounds(), { padding: [ 30, 30 ] } );
		}
	} );
}() );
',
  'js/evt-qr.js' => '/*
 * evt-qr.js — los códigos QR de los puntos de asistencia (ADR-0053).
 *
 * Cada `[data-evt-qr]` lleva la dirección que tiene que abrir el móvil. Con la
 * librería `qrcode-generator` se pinta el código dentro, en SVG, para que se
 * imprima o se proyecte nítido a cualquier tamaño. Si la librería no llega, no
 * se pinta nada: debajo está la dirección escrita, que se puede copiar o
 * pegar en cualquier generador de QR.
 *
 * Cada punto tiene además un botón `[data-evt-qr-descargar]` que baja un
 * cartel en PNG —el evento, el punto, el código y los tres pasos— listo para
 * imprimir o proyectar, y enseña después qué hacer con él. El botón nace
 * oculto y solo aparece si hay con qué pintar el cartel.
 */
( function () {
	\'use strict\';

	var ANCHO = 1240; // Un A4 a 150 ppp: se imprime nítido y pesa poco.
	var MARGEN = 90;

	function codigo( url ) {
		// Tipo 0: el más pequeño en el que quepa la dirección. Corrección
		// M: aguanta un proyector con reflejos sin hacer el código enorme.
		var qr = window.qrcode( 0, \'M\' );
		qr.addData( url );
		qr.make();
		return qr;
	}

	// Parte un texto en las líneas que caben en `ancho`.
	function lineas( ctx, texto, ancho ) {
		var out = [];
		var linea = \'\';
		String( texto ).split( /\\s+/ ).forEach( function ( palabra ) {
			var prueba = linea ? linea + \' \' + palabra : palabra;
			if ( linea && ctx.measureText( prueba ).width > ancho ) {
				out.push( linea );
				linea = palabra;
			} else {
				linea = prueba;
			}
		} );
		if ( linea ) {
			out.push( linea );
		}
		return out;
	}

	// El cartel: título del evento, nombre del punto, el código y los pasos.
	function cartel( url, evento, titulo, pasos ) {
		var lienzo = document.createElement( \'canvas\' );
		var ctx = lienzo.getContext ? lienzo.getContext( \'2d\' ) : null;
		if ( ! ctx ) {
			return null;
		}
		var util = ANCHO - 2 * MARGEN;
		var fuente = \'system-ui, -apple-system, "Segoe UI", Arial, sans-serif\';
		var bloques = [];
		var y = MARGEN;

		function texto( cadena, px, negrita, interlinea ) {
			if ( ! cadena ) {
				return;
			}
			ctx.font = ( negrita ? \'bold \' : \'\' ) + px + \'px \' + fuente;
			lineas( ctx, cadena, util ).forEach( function ( l ) {
				y += px * interlinea;
				bloques.push( { font: ctx.font, texto: l, y: y } );
			} );
		}

		texto( evento, 44, false, 1.3 );
		y += 20;
		texto( titulo, 68, true, 1.2 );
		y += 50;
		var qr = codigo( url );
		var n = qr.getModuleCount();
		var celda = Math.floor( ( util - 160 ) / ( n + 8 ) ); // 4 módulos de margen por lado.
		var lado = celda * ( n + 8 );
		// En píxeles enteros: con decimales cada módulo sale con el borde gris.
		var qrY = Math.round( y );
		y = qrY + lado + 50;
		pasos.forEach( function ( paso ) {
			texto( paso, 40, false, 1.5 );
		} );

		lienzo.width = ANCHO;
		lienzo.height = y + MARGEN;
		ctx.fillStyle = \'#fff\';
		ctx.fillRect( 0, 0, lienzo.width, lienzo.height );
		ctx.fillStyle = \'#000\';
		ctx.textAlign = \'center\';
		bloques.forEach( function ( b ) {
			ctx.font = b.font;
			// El ancho máximo encoge una palabra que sola no quepa, en vez de cortarla.
			ctx.fillText( b.texto, ANCHO / 2, b.y, util );
		} );
		var qrX = Math.round( ( ANCHO - lado ) / 2 );
		for ( var f = 0; f < n; f++ ) {
			for ( var c = 0; c < n; c++ ) {
				if ( qr.isDark( f, c ) ) {
					ctx.fillRect( qrX + ( c + 4 ) * celda, qrY + ( f + 4 ) * celda, celda, celda );
				}
			}
		}
		return lienzo;
	}

	// «Entrada principal» → «asistencia-entrada-principal.png».
	function nombre( punto ) {
		var limpio = String( punto )
			.normalize( \'NFD\' )
			.replace( /[̀-ͯ]/g, \'\' )
			.toLowerCase()
			.replace( /[^a-z0-9]+/g, \'-\' )
			.replace( /^-+|-+$/g, \'\' );
		return \'asistencia-\' + ( limpio || \'qr\' ) + \'.png\';
	}

	function descargar( boton ) {
		var caja = boton.closest( \'.evt-punto\' );
		var qr = caja ? caja.querySelector( \'[data-evt-qr]\' ) : null;
		if ( ! qr ) {
			return;
		}
		var punto = qr.getAttribute( \'data-evt-qr-label\' ) || \'\';
		// Los textos vienen del servidor: el cartel dice lo mismo que la página.
		var lienzo = cartel(
			qr.getAttribute( \'data-evt-qr\' ),
			qr.getAttribute( \'data-evt-qr-event\' ) || \'\',
			qr.getAttribute( \'data-evt-qr-heading\' ) || punto,
			( qr.getAttribute( \'data-evt-qr-steps\' ) || \'\' ).split( \'|\' ).filter( Boolean )
		);
		if ( ! lienzo ) {
			return;
		}
		var enlace = document.createElement( \'a\' );
		enlace.href = lienzo.toDataURL( \'image/png\' );
		enlace.download = nombre( punto );
		document.body.appendChild( enlace );
		enlace.click();
		enlace.remove();

		// Lo que viene después de tenerlo: dónde ponerlo y qué no olvidar.
		var despues = caja.querySelector( \'[data-evt-qr-despues]\' );
		if ( despues ) {
			despues.hidden = false;
		}
	}

	function pintar() {
		if ( typeof window.qrcode !== \'function\' ) {
			return;
		}
		document.querySelectorAll( \'[data-evt-qr]\' ).forEach( function ( caja ) {
			var url = caja.getAttribute( \'data-evt-qr\' );
			if ( ! url ) {
				return;
			}
			caja.innerHTML = codigo( url ).createSvgTag( {
				cellSize: 8,
				margin: 4,
				scalable: true,
				alt: caja.getAttribute( \'data-evt-qr-alt\' ) || \'Código QR\',
			} );
			caja.classList.add( \'evt-qr--listo\' );
		} );

		// Sin lienzo no hay cartel que bajar, y el botón se queda oculto.
		var prueba = document.createElement( \'canvas\' );
		if ( ! prueba.getContext || ! prueba.getContext( \'2d\' ) ) {
			return;
		}
		document.querySelectorAll( \'[data-evt-qr-descargar]\' ).forEach( function ( boton ) {
			boton.hidden = false;
			boton.addEventListener( \'click\', function () {
				descargar( boton );
			} );
		} );
	}

	if ( document.readyState === \'loading\' ) {
		document.addEventListener( \'DOMContentLoaded\', pintar );
	} else {
		pintar();
	}
}() );
',
  'js/evt-talleres.js' => '/*
 * evt-talleres.js — elegir taller por franjas, en la página pública de un evento.
 *
 * Sin guion salen todos los días, uno debajo de otro, y manda el servidor: lo
 * que no cumpla las reglas se rechaza al enviar. Con él se quitan los dos
 * errores más fáciles de cometer antes de enviar nada:
 *
 * - si se asiste un solo día, se pregunta primero cuál y solo salen sus
 *   franjas; lo marcado en otro día se desmarca;
 * - un taller que se da en varias franjas se hace en una: al elegirlo, deja de
 *   poder marcarse en las demás;
 * - donde elegir es obligatorio (`data-evt-talleres-obligatorio` en el día), el
 *   «ninguno» de cada franja no se ofrece y el navegador pide un taller en cada
 *   una antes de enviar. La franja que no tiene nada que se pueda marcar se
 *   queda en «ninguno» y no pide nada: obligatorio no es imposible.
 *
 * Y, por franjas, dice lo que pasa: en el taller que apaga escribe por qué
 * («Ya lo ha elegido a las 15:15») y debajo de todo lleva «Su elección», con
 * lo elegido en cada franja y lo que falta.
 */
( function () {
	document.querySelectorAll( \'[data-evt-talleres]\' ).forEach( function ( caja ) {
		var dias = Array.prototype.slice.call( caja.querySelectorAll( \'[data-evt-talleres-dia]\' ) );
		var selector = caja.querySelector( \'[data-evt-talleres-dias]\' );

		function talleres() {
			return Array.prototype.slice.call( caja.querySelectorAll( \'input[data-evt-taller]\' ) );
		}

		// Un taller completo ya viene apagado del servidor y así se queda.
		function repetidos() {
			var todos = talleres();
			var elegidos = {};
			todos.forEach( function ( campo ) {
				if ( campo.checked ) {
					elegidos[ campo.getAttribute( \'data-evt-taller\' ) ] = campo;
				}
			} );
			todos.forEach( function ( campo ) {
				var otro = campo.checked ? null : elegidos[ campo.getAttribute( \'data-evt-taller\' ) ];
				if ( ! campo.hasAttribute( \'data-evt-completo\' ) ) {
					campo.disabled = !! otro;
				}
				motivo( campo, otro );
			} );
			exige( todos );
			resumen();
		}

		// Por qué no se puede marcar: ya se tiene, y a qué hora.
		function motivo( campo, otro ) {
			var hueco = campo.closest( \'.evt-opcion\' );
			hueco = hueco && hueco.querySelector( \'.evt-tall__motivo\' );
			if ( ! hueco ) {
				return;
			}
			var hora = otro ? otro.getAttribute( \'data-evt-hora\' ) : \'\';
			hueco.hidden = ! otro;
			hueco.textContent = otro ? \'Ya lo ha elegido\' + ( hora ? \' a las \' + hora : \' en otra franja\' ) : \'\';
		}

		// «Su elección»: el día, lo elegido en cada franja que se ve y lo que
		// falta. Solo está por franjas; en el cuadrante no hay hueco y no hace nada.
		function resumen() {
			var hueco = caja.querySelector( \'[data-evt-talleres-resumen]\' );
			if ( ! hueco ) {
				return;
			}
			var lista = hueco.querySelector( \'dl\' );
			var estado = hueco.querySelector( \'[data-evt-talleres-estado]\' );
			var pregunta = selector && ! selector.hidden;
			var dia = pregunta ? selector.querySelector( \'input:checked\' ) : null;
			var faltan = 0;
			var piden = 0;

			function fila( que, cual ) {
				var dt = document.createElement( \'dt\' );
				var dd = document.createElement( \'dd\' );
				dt.textContent = que;
				dd.textContent = cual;
				lista.appendChild( dt );
				lista.appendChild( dd );
			}

			lista.textContent = \'\';
			if ( dia ) {
				fila( \'Día\', dia.getAttribute( \'data-evt-rotulo\' ) );
			}
			caja.querySelectorAll( \'[data-evt-talleres-dia]:not([hidden]) .evt-tall__franja\' ).forEach( function ( franja ) {
				var suyo = franja.querySelector( \'input[data-evt-taller]:checked\' );
				var pide = Array.prototype.some.call( franja.querySelectorAll( \'input\' ), function ( campo ) {
					return campo.required;
				} );
				fila(
					franja.querySelector( \'.evt-tall__hora\' ).textContent,
					suyo ? suyo.closest( \'.evt-opcion\' ).querySelector( \'.evt-tall__titulo\' ).textContent : \'Sin elegir todavía\'
				);
				piden += pide ? 1 : 0;
				faltan += pide && ! suyo ? 1 : 0;
			} );

			var texto = \'\';
			if ( pregunta && ! dia ) {
				texto = \'Elija primero el día.\';
			} else if ( faltan ) {
				texto = 1 === faltan ? \'Le falta elegir un taller.\' : \'Le falta elegir \' + faltan + \' talleres.\';
			} else if ( piden ) {
				texto = \'Elección completa.\';
			}
			estado.textContent = texto;
			estado.classList.toggle( \'evt-tall__estado--completa\', \'Elección completa.\' === texto );
			hueco.hidden = false;
		}

		// Donde elegir es obligatorio, cada franja pide su taller y deja de
		// ofrecer «ninguno». Menos la que no tiene nada que marcar —todo completo,
		// o solo queda otra sesión de lo ya elegido—: esa se queda en «ninguno»,
		// a la vista, y no pide nada. Si pidiera, el navegador no dejaría enviar
		// y no tendría dónde decir por qué: «ninguno» sigue siendo de su grupo.
		function exige( todos ) {
			dias.forEach( function ( seccion ) {
				var obligatorio = seccion.hasAttribute( \'data-evt-talleres-obligatorio\' );
				seccion.querySelectorAll( \'input[type="radio"][value="0"]\' ).forEach( function ( ninguno ) {
					var franja = todos.filter( function ( campo ) {
						return campo.name === ninguno.name;
					} );
					var hay = franja.some( function ( campo ) {
						return ! campo.disabled;
					} );
					var pide = obligatorio && ! seccion.hidden && hay;
					franja.forEach( function ( campo ) {
						campo.required = pide;
					} );
					if ( ! obligatorio ) {
						return;
					}
					ninguno.closest( \'.evt-tall__celda, .evt-opcion\' ).hidden = hay;
					if ( pide ) {
						ninguno.checked = false;
					} else if ( ! hay ) {
						ninguno.checked = true;
					}
				} );
				// En el cuadrante «ninguno» es una fila: se va cuando no queda ninguna celda.
				seccion.querySelectorAll( \'.evt-tall__ninguno\' ).forEach( function ( fila ) {
					fila.hidden = ! fila.querySelector( \'.evt-tall__celda:not([hidden])\' );
				} );
			} );
		}

		function elige( dia ) {
			dias.forEach( function ( seccion ) {
				var suyo = seccion.getAttribute( \'data-evt-talleres-dia\' ) === dia;
				seccion.hidden = ! suyo;
				if ( ! suyo ) {
					// Lo de otro día no viaja: cada franja vuelve a «ninguno».
					seccion.querySelectorAll( \'input[type="radio"][value="0"]\' ).forEach( function ( ninguno ) {
						ninguno.checked = true;
					} );
				}
			} );
			repetidos();
		}

		if ( selector && dias.length > 1 ) {
			var marcado = selector.querySelector( \'input:checked\' );
			selector.hidden = false;
			// Si algún día pide taller, primero hay que decir cuál se viene.
			selector.querySelectorAll( \'input\' ).forEach( function ( campo ) {
				campo.required = !! caja.querySelector( \'[data-evt-talleres-obligatorio]\' );
			} );
			elige( marcado ? marcado.value : \'\' );
			selector.addEventListener( \'change\', function ( e ) {
				elige( e.target.value );
			} );
		}

		caja.addEventListener( \'change\', repetidos );
		repetidos();
	} );
}() );
',
) );

if ( \class_exists( \Evt\App::class ) ) {
	\Evt\App::boot();
}

// phpcs:enable
