<?php
/**
 * The «Programa» panel of the event workshop: the parrilla.
 *
 * @package Evt
 */

namespace Evt\PublicFront\View;

use Evt\Meta\EventMetaKeys;
use Evt\PublicFront\Assets;
use Evt\PublicFront\EventWorkspace;
use Evt\PublicFront\Shell;

/**
 * La parrilla del evento: **por día y, dentro del día, por sede**.
 *
 * Esa forma es la decisión de ADR-0024: la sede es un dato de cada actividad y
 * un mismo día puede tener dos —la mañana en una sede y la tarde en un centro
 * educativo—. Un día con una sola sede se pinta como un bloque **y sin rótulo
 * de sede**, que no aportaría nada; uno con dos, como dos bloques con su
 * rótulo. Y no hay ninguna pantalla donde «dar de alta una sede»: la lista
 * sale de las actividades, y añadir una es escribirla.
 *
 * Solo pinta: no lee la petición, no consulta, no decide.
 */
final class EventProgrammePanel {

	/**
	 * Paint the panel.
	 *
	 * @param array<string, mixed> $m What EventWorkspace::model() returned.
	 * @return string
	 */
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

		<?php echo self::file( $m ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>

		<?php echo PanelParts::trash_link( $m, EventWorkspace::PANEL_PROGRAMME ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>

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
		echo $cajon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado.
		?>

		<?php if ( array() === $dias ) : ?>
			<div class="evt-tabla-caja">
				<p class="evt-vacio"><?php echo esc_html( $solo ? 'Este evento no tiene talleres. Un taller es una actividad de tipo «Taller», con su aforo.' : 'El programa está vacío. Añada la primera actividad con «Añadir actividad».' ); ?></p>
			</div>
		<?php else : ?>
			<?php foreach ( $dias as $dia ) : ?>
				<?php echo self::day( $m, (array) $dia ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
			<?php endforeach; ?>
		<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * The PDF of the programme, and whether the page shows it instead of the parrilla.
	 *
	 * Aquí y no en «Apariencia»: es contenido del programa, y es donde se
	 * busca. Plegado mientras no hay PDF, para que quien no lo usa no lo tenga
	 * delante de la parrilla.
	 *
	 * @param array<string, mixed> $m Model.
	 * @return string
	 */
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
					<?php echo $campo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
				</div>
				<label class="evt-check">
					<input type="checkbox" name="<?php echo esc_attr( EventMetaKeys::PROGRAMME_EMBED ); ?>" value="1" <?php checked( true === ( $m['programme_embed'] ?? false ) ); ?> />
					Mostrar el PDF dentro de la página del programa, en lugar de la parrilla
				</label>
				<p class="evt-ayuda">
					Marcada, la página del programa enseña el PDF y la parrilla de abajo deja de verse ahí.
					Las actividades siguen haciendo falta: de ellas salen los talleres de la inscripción y la página de actividades.
				</p>

				<?php echo PanelParts::save_bar( 'Guardar el programa en PDF' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
			</form>
		</details>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * The parrilla with only the workshops, dropping empty sedes and days.
	 *
	 * @param array<int, array<string, mixed>> $dias Days of $m['grid'].
	 * @return array<int, array<string, mixed>>
	 */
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

	/**
	 * Seats taken and offered, over every workshop with a limit.
	 *
	 * @param array<int, array{taken:int, seats:int}> $talleres Workshop ID => seats.
	 * @return array{taken:int, seats:int}
	 */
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

	/**
	 * One day of the parrilla, with its one or more sedes.
	 *
	 * @param array<string, mixed> $m   Model.
	 * @param array<string, mixed> $dia One day of $m['grid'].
	 * @return string
	 */
	private static function day( array $m, array $dia ): string {
		$sedes = (array) $dia['venues'];
		// Con una sola sede el rótulo sobra: repetir el mismo sitio encima de
		// cada bloque es ruido, y ADR-0024 lo dice con esas palabras.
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
								<?php echo self::row( $m, (array) $fila ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endforeach; ?>
		</section>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * The heading of the side panel: adding, editing or duplicating.
	 *
	 * Con datos y sin identificador es la copia de otra actividad.
	 *
	 * @param array<string, mixed> $valores Values the form opens with.
	 * @return string
	 */
	private static function drawer_title( array $valores ): string {
		if ( array() === $valores ) {
			return 'Añadir actividad';
		}
		return (int) ( $valores['id'] ?? 0 ) > 0 ? 'Editar actividad' : 'Duplicar actividad';
	}

	/**
	 * One activity row.
	 *
	 * @param array<string, mixed> $m    Model.
	 * @param array<string, mixed> $fila Activity row.
	 * @return string
	 */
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
				<?php echo self::occupancy( (array) ( $m['workshop_seats'][ $id ] ?? array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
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
					echo $editar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado.
					$duplicar = PanelParts::icon_link(
						EventWorkspace::url( (int) $m['event_id'], EventWorkspace::PANEL_PROGRAMME, array( EventWorkspace::ARG_COPY => $id ) ),
						'duplicar',
						'Duplicar esta actividad'
					);
					echo $duplicar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado.
					?>
					<?php echo $borrar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
				</span>
			</td>
		</tr>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * How full a workshop is, as a bar and in words.
	 *
	 * El número es el que hace cumplir el candado al inscribirse (ADR-0033).
	 *
	 * @param array<string, int> $plazas taken and seats; empty when this is not a workshop.
	 * @return string
	 */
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

	/**
	 * The form that adds an activity, or edits the one asked for.
	 *
	 * @param array<string, mixed> $m Model.
	 * @return string
	 */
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
					<?php echo PanelParts::date_input( 'evt-ac-date', 'evt_ac_date', (string) ( $valores['date'] ?? '' ), 'required list="evt-dias"' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
					<datalist id="evt-dias">
						<?php foreach ( array_filter( explode( ',', (string) ( $m['values'][ EventMetaKeys::DAYS ] ?? '' ) ) ) as $dia ) : ?>
							<option value="<?php echo esc_attr( (string) $dia ); ?>" label="<?php echo esc_attr( PanelParts::day( (string) $dia ) ); ?>"></option>
						<?php endforeach; ?>
					</datalist>
					<small>Los días del evento salen en la lista del campo.</small>
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-start">Hora de inicio</label>
					<?php echo PanelParts::time_input( 'evt-ac-start', 'evt_ac_start', (string) ( $valores['start'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
					<small>Se puede dejar vacía si todavía no está fijada.</small>
				</div>
				<div class="evt-form-campo">
					<label for="evt-ac-end">Hora de fin</label>
					<?php echo PanelParts::time_input( 'evt-ac-end', 'evt_ac_end', (string) ( $valores['end'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>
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

			<?php echo self::speakers( $m, $suyos ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- construido escapado. ?>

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

	/**
	 * Which speakers of this event take part in this activity.
	 *
	 * Casillas y no un desplegable múltiple: se marcan varias sin saber que
	 * hay que dejar pulsada una tecla, que es el fallo de siempre del
	 * `<select multiple>`.
	 *
	 * @param array<string, mixed> $m     Model.
	 * @param int[]                $suyos Speaker IDs already linked.
	 * @return string
	 */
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
