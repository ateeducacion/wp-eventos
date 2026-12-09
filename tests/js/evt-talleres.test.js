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
	return `<fieldset><input type="radio" name="evt_workshop[${ name }]" value="0" checked>${ options }</fieldset>`;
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

	it( 'without the day question every day stays in view', async () => {
		document.body.innerHTML = picker( '', false );
		await load();

		expect( days().map( ( day ) => day.hidden ) ).toEqual( [ false, false ] );
		choose( input( 11 ) );
		expect( input( 13 ).disabled ).toBe( true );
	} );
} );
