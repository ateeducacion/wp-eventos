/**
 * Unit tests for assets/js/evt-talleres.js: choosing workshops by time slot.
 */
import { describe, expect, it, vi } from 'vitest';

async function load() {
	vi.resetModules();
	await import( '../../assets/js/evt-talleres.js' );
}

// Dos días, dos franjas cada uno; «Radio» se da en las dos franjas del día 6.
function slot( name, options ) {
	return `<fieldset><div class="evt-opcion"><input type="radio" name="evt_workshop[${ name }]" value="0" checked></div>${ options }</fieldset>`;
}

function option( name, id, key, more = '' ) {
	return `<input type="radio" name="evt_workshop[${ name }]" value="${ id }" data-evt-taller="${ key }" ${ more }>`;
}

function picker( day = '', withChooser = true ) {
	const chooser = withChooser
		? `<fieldset data-evt-talleres-dias hidden>
			<input type="radio" name="evt_workshop_day" value="2027-02-06" ${ '2027-02-06' === day ? 'checked' : '' }>
			<input type="radio" name="evt_workshop_day" value="2027-02-13" ${ '2027-02-13' === day ? 'checked' : '' }>
		</fieldset>`
		: '';
	return `<fieldset data-evt-talleres>${ chooser }
		<section data-evt-talleres-dia="2027-02-06">
			${ slot( 0, option( 0, 11, 'radio' ) + option( 0, 12, 'robotica', 'disabled data-evt-completo' ) ) }
			${ slot( 1, option( 1, 13, 'radio' ) + option( 1, 14, 'robotica' ) ) }
		</section>
		<section data-evt-talleres-dia="2027-02-13">
			${ slot( 2, option( 2, 15, 'radio' ) ) }
		</section>
	</fieldset>`;
}

function input( id ) {
	return document.querySelector( `input[value="${ id }"]` );
}

function choose( field ) {
	field.checked = true;
	field.dispatchEvent( new Event( 'change', { bubbles: true } ) );
}

function days() {
	return Array.from( document.querySelectorAll( '[data-evt-talleres-dia]' ) );
}

function none( name ) {
	return document.querySelector( `input[name="evt_workshop[${ name }]"][value="0"]` );
}

// Elegir es obligatorio en los días que el servidor marca.
function compulsory() {
	days().forEach( ( day ) => day.setAttribute( 'data-evt-talleres-obligatorio', '' ) );
}

describe( 'workshops by slot', () => {
	it( 'asks for the day first and shows nothing until it is chosen', async () => {
		document.body.innerHTML = picker();
		await load();

		expect( document.querySelector( '[data-evt-talleres-dias]' ).hidden ).toBe( false );
		expect( days().map( ( day ) => day.hidden ) ).toEqual( [ true, true ] );

		choose( input( '2027-02-13' ) );
		expect( days().map( ( day ) => day.hidden ) ).toEqual( [ true, false ] );
	} );

	it( 'opens on the day somebody already had', async () => {
		document.body.innerHTML = picker( '2027-02-06' );
		await load();

		expect( days().map( ( day ) => day.hidden ) ).toEqual( [ false, true ] );
	} );

	it( 'drops what was chosen on the day that is left', async () => {
		document.body.innerHTML = picker( '2027-02-06' );
		await load();

		choose( input( 11 ) );
		choose( input( '2027-02-13' ) );

		expect( input( 11 ).checked ).toBe( false );
		expect( document.querySelector( 'input[name="evt_workshop[0]"][value="0"]' ).checked ).toBe( true );
	} );

	it( 'turns off the other sessions of a workshop once one is chosen', async () => {
		document.body.innerHTML = picker( '2027-02-06' );
		await load();

		choose( input( 11 ) );
		expect( input( 13 ).disabled ).toBe( true );
		expect( input( 15 ).disabled ).toBe( true );
		expect( input( 14 ).disabled ).toBe( false );

		// Al soltarlo, vuelven a poder elegirse.
		choose( document.querySelector( 'input[name="evt_workshop[0]"][value="0"]' ) );
		expect( input( 13 ).disabled ).toBe( false );
	} );

	it( 'never turns a full workshop back on', async () => {
		document.body.innerHTML = picker( '2027-02-06' );
		await load();

		choose( input( 14 ) );
		choose( document.querySelector( 'input[name="evt_workshop[1]"][value="0"]' ) );

		expect( input( 12 ).disabled ).toBe( true );
	} );

	it( 'where choosing is compulsory, hides «none» and asks for a workshop in each slot in view', async () => {
		document.body.innerHTML = picker( '2027-02-06' );
		compulsory();
		await load();

		expect( none( 0 ).closest( '.evt-opcion' ).hidden ).toBe( true );
		expect( none( 0 ).checked ).toBe( false );
		expect( input( 11 ).required ).toBe( true );
		expect( input( 14 ).required ).toBe( true );
		// El día que no se ve no pide nada, y su «ninguno» sigue marcado: es lo que vacía la franja.
		expect( input( 15 ).required ).toBe( false );
		expect( none( 2 ).checked ).toBe( true );
		// Y primero hay que decir qué día se viene.
		expect( input( '2027-02-06' ).required ).toBe( true );

		// Al cambiar de día, cambia quién pide.
		choose( input( '2027-02-13' ) );
		expect( input( 11 ).required ).toBe( false );
		expect( input( 15 ).required ).toBe( true );
		expect( none( 2 ).checked ).toBe( false );
		expect( none( 0 ).checked ).toBe( true );
	} );

	it( 'a slot with nothing left to choose falls back to «none» and asks for nothing', async () => {
		document.body.innerHTML = picker( '', false );
		compulsory();
		await load();

		expect( input( 15 ).required ).toBe( true );
		expect( none( 2 ).closest( '.evt-opcion' ).hidden ).toBe( true );

		// «Radio» elegido en la primera franja: en el otro día solo quedaba esa sesión.
		choose( input( 11 ) );
		expect( input( 15 ).disabled ).toBe( true );
		expect( input( 15 ).required ).toBe( false );
		expect( none( 2 ).checked ).toBe( true );
		expect( none( 2 ).closest( '.evt-opcion' ).hidden ).toBe( false );
		// La franja que aún tiene otro taller libre lo sigue pidiendo.
		expect( input( 14 ).required ).toBe( true );
	} );

	it( 'in the grid, the «none» row goes only when no slot needs it', async () => {
		document.body.innerHTML = `<fieldset data-evt-talleres><section data-evt-talleres-dia="2027-02-06" data-evt-talleres-obligatorio><table>
			<tr><td>${ option( 0, 11, 'radio' ) }</td><td>${ option( 1, 13, 'radio' ) }</td></tr>
			<tr class="evt-tall__ninguno">
				<td><label class="evt-tall__celda"><input type="radio" name="evt_workshop[0]" value="0" checked></label></td>
				<td><label class="evt-tall__celda"><input type="radio" name="evt_workshop[1]" value="0" checked></label></td>
			</tr></table></section></fieldset>`;
		await load();

		expect( document.querySelector( '.evt-tall__ninguno' ).hidden ).toBe( true );
		expect( none( 0 ).checked ).toBe( false );

		// La otra sesión se apaga: su franja vuelve a «ninguno», y la fila con ella.
		choose( input( 11 ) );
		expect( document.querySelector( '.evt-tall__ninguno' ).hidden ).toBe( false );
		expect( none( 1 ).closest( '.evt-tall__celda' ).hidden ).toBe( false );
		expect( none( 0 ).closest( '.evt-tall__celda' ).hidden ).toBe( true );
		expect( none( 1 ).checked ).toBe( true );
	} );

	it( 'where choosing is optional, nothing is required and «none» stays', async () => {
		document.body.innerHTML = picker( '2027-02-06' );
		await load();

		expect( input( 11 ).required ).toBe( false );
		expect( input( '2027-02-06' ).required ).toBe( false );
		expect( none( 0 ).closest( '.evt-opcion' ).hidden ).toBe( false );
		expect( none( 0 ).checked ).toBe( true );
	} );

	// Por franjas, como lo pinta el servidor: cada taller en su tarjeta y, al
	// final, el hueco de «Su elección».
	function card( name, id, key, title, hour ) {
		return `<label class="evt-opcion">${ option( name, id, key, `data-evt-hora="${ hour }"` ) }
			<span class="evt-tall__titulo">${ title }</span><span class="evt-tall__motivo" hidden></span></label>`;
	}

	function cards( day = '2027-02-06' ) {
		const tick = ( value ) => ( value === day ? 'checked' : '' );
		return `<fieldset data-evt-talleres>
			<fieldset data-evt-talleres-dias hidden>
				<input type="radio" name="evt_workshop_day" value="2027-02-06" data-evt-rotulo="Sede Norte – 6 de febrero de 2027" ${ tick( '2027-02-06' ) }>
				<input type="radio" name="evt_workshop_day" value="2027-02-13" data-evt-rotulo="13 de febrero de 2027" ${ tick( '2027-02-13' ) }>
			</fieldset>
			<section data-evt-talleres-dia="2027-02-06">
				<fieldset class="evt-tall__franja"><legend>Primer taller <span class="evt-tall__hora">15:15–16:30</span></legend>
					<label class="evt-opcion"><input type="radio" name="evt_workshop[0]" value="0" checked></label>
					${ card( 0, 11, 'radio', 'Radio escolar', '15:15' ) }${ card( 0, 12, 'robotica', 'Robótica', '15:15' ) }
				</fieldset>
				<fieldset class="evt-tall__franja"><legend>Segundo taller <span class="evt-tall__hora">16:45–18:00</span></legend>
					<label class="evt-opcion"><input type="radio" name="evt_workshop[1]" value="0" checked></label>
					${ card( 1, 13, 'radio', 'Radio escolar', '' ) }${ card( 1, 14, 'robotica', 'Robótica', '16:45' ) }
				</fieldset>
			</section>
			<section data-evt-talleres-dia="2027-02-13">
				<fieldset class="evt-tall__franja"><legend>Taller <span class="evt-tall__hora">10:00–11:00</span></legend>
					<label class="evt-opcion"><input type="radio" name="evt_workshop[2]" value="0" checked></label>
					${ card( 2, 15, 'huerto', 'Huerto', '10:00' ) }
				</fieldset>
			</section>
			<div data-evt-talleres-resumen hidden><dl></dl><p data-evt-talleres-estado></p></div>
		</fieldset>`;
	}

	function why( id ) {
		return input( id ).closest( '.evt-opcion' ).querySelector( '.evt-tall__motivo' );
	}

	function summary() {
		const box = document.querySelector( '[data-evt-talleres-resumen]' );
		return {
			hidden: box.hidden,
			rows: Array.from( box.querySelectorAll( 'dt' ) ).map( ( dt ) => dt.textContent + ' → ' + dt.nextElementSibling.textContent ),
			state: box.querySelector( '[data-evt-talleres-estado]' ),
		};
	}

	it( 'says why a workshop is off: it is already taken, and at what time', async () => {
		document.body.innerHTML = cards();
		await load();
		expect( why( 13 ).hidden ).toBe( true );

		choose( input( 11 ) );
		expect( why( 13 ).hidden ).toBe( false );
		expect( why( 13 ).textContent ).toBe( 'Ya lo ha elegido a las 15:15' );
		expect( why( 11 ).hidden ).toBe( true );

		// La sesión que no tiene hora se dice sin ella.
		choose( none( 0 ) );
		choose( input( 13 ) );
		expect( why( 11 ).textContent ).toBe( 'Ya lo ha elegido en otra franja' );
		expect( why( 13 ).textContent ).toBe( '' );
	} );

	it( 'writes «Su elección» with the day and what each slot in view has', async () => {
		document.body.innerHTML = cards();
		compulsory();
		await load();

		expect( summary().hidden ).toBe( false );
		expect( summary().rows ).toEqual( [
			'Día → Sede Norte – 6 de febrero de 2027',
			'15:15–16:30 → Sin elegir todavía',
			'16:45–18:00 → Sin elegir todavía',
		] );
		expect( summary().state.textContent ).toBe( 'Le falta elegir 2 talleres.' );

		choose( input( 11 ) );
		expect( summary().rows[ 1 ] ).toBe( '15:15–16:30 → Radio escolar' );
		expect( summary().state.textContent ).toBe( 'Le falta elegir un taller.' );
		expect( summary().state.classList.contains( 'evt-tall__estado--completa' ) ).toBe( false );

		choose( input( 14 ) );
		expect( summary().state.textContent ).toBe( 'Elección completa.' );
		expect( summary().state.classList.contains( 'evt-tall__estado--completa' ) ).toBe( true );

		// El otro día trae sus franjas, y lo del primero ya no cuenta.
		choose( input( '2027-02-13' ) );
		expect( summary().rows ).toEqual( [ 'Día → 13 de febrero de 2027', '10:00–11:00 → Sin elegir todavía' ] );
	} );

	it( 'in «Su elección», asks for the day before anything else', async () => {
		document.body.innerHTML = cards( '' );
		compulsory();
		await load();

		expect( summary().rows ).toEqual( [] );
		expect( summary().state.textContent ).toBe( 'Elija primero el día.' );
	} );

	it( 'where choosing is optional, «Su elección» lists without judging', async () => {
		document.body.innerHTML = cards();
		await load();

		choose( input( 11 ) );
		expect( summary().rows[ 1 ] ).toBe( '15:15–16:30 → Radio escolar' );
		expect( summary().state.textContent ).toBe( '' );
	} );

	it( 'without the day question every day stays in view', async () => {
		document.body.innerHTML = picker( '', false );
		await load();

		expect( days().map( ( day ) => day.hidden ) ).toEqual( [ false, false ] );
		choose( input( 11 ) );
		expect( input( 13 ).disabled ).toBe( true );
	} );
} );
