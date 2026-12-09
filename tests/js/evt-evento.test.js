/**
 * Unit tests for assets/js/evt-evento.js: the programme days as tabs.
 */
import { describe, expect, it, vi } from 'vitest';

async function load() {
	vi.resetModules();
	await import( '../../assets/js/evt-evento.js' );
}

const PROGRAMME = `<div data-evt-pestanas>
	<section class="evt-ev__dia-panel"><h2 class="evt-ev__dia">Lunes</h2></section>
	<section class="evt-ev__dia-panel" id="martes"><h2 class="evt-ev__dia">Martes</h2></section>
	<section class="evt-ev__dia-panel"><p>Sin rótulo</p></section>
</div>`;

function tabs() {
	return Array.from( document.querySelectorAll( '[role="tab"]' ) );
}

function panels() {
	return Array.from( document.querySelectorAll( '.evt-ev__dia-panel' ) );
}

function key( name ) {
	const event = new KeyboardEvent( 'keydown', { key: name, bubbles: true, cancelable: true } );
	document.activeElement.dispatchEvent( event );
	return event;
}

describe( 'programme tabs', () => {
	it( 'turns each day into a tab labelled by its heading, with the first one open', async () => {
		document.body.innerHTML = PROGRAMME;
		await load();

		const list = document.querySelector( '[role="tablist"]' );
		expect( list.parentElement.firstElementChild ).toBe( list );
		expect( list.getAttribute( 'aria-label' ) ).toBe( 'Días del programa' );
		expect( tabs().map( ( tab ) => tab.textContent ) ).toEqual( [ 'Lunes', 'Martes', '3' ] );
		expect( tabs()[ 1 ].getAttribute( 'aria-controls' ) ).toBe( 'martes' );
		expect( panels()[ 0 ].id ).toBe( 'evt-dia-0-0' );
		expect( panels()[ 0 ].getAttribute( 'aria-labelledby' ) ).toBe( tabs()[ 0 ].id );

		expect( tabs().map( ( tab ) => tab.getAttribute( 'aria-selected' ) ) ).toEqual( [ 'true', 'false', 'false' ] );
		expect( tabs().map( ( tab ) => tab.tabIndex ) ).toEqual( [ 0, -1, -1 ] );
		expect( panels().map( ( panel ) => panel.hidden ) ).toEqual( [ false, true, true ] );
	} );

	it( 'opens the day that is clicked', async () => {
		document.body.innerHTML = PROGRAMME;
		await load();
		tabs()[ 1 ].dispatchEvent( new MouseEvent( 'click', { bubbles: true } ) );
		expect( panels().map( ( panel ) => panel.hidden ) ).toEqual( [ true, false, true ] );
		expect( tabs()[ 1 ].getAttribute( 'aria-selected' ) ).toBe( 'true' );
	} );

	it( 'moves between days with the arrows, Home and End, wrapping around', async () => {
		document.body.innerHTML = PROGRAMME;
		await load();
		tabs()[ 0 ].focus();

		expect( key( 'ArrowLeft' ).defaultPrevented ).toBe( true );
		expect( document.activeElement ).toBe( tabs()[ 2 ] );
		expect( panels()[ 2 ].hidden ).toBe( false );
		key( 'ArrowRight' );
		expect( document.activeElement ).toBe( tabs()[ 0 ] );
		key( 'End' );
		expect( document.activeElement ).toBe( tabs()[ 2 ] );
		key( 'Home' );
		expect( document.activeElement ).toBe( tabs()[ 0 ] );
		expect( key( 'Enter' ).defaultPrevented ).toBe( false );
	} );

	it( 'leaves a single day as it is', async () => {
		document.body.innerHTML = '<div data-evt-pestanas><section class="evt-ev__dia-panel"></section></div>';
		await load();
		expect( tabs() ).toHaveLength( 0 );
		expect( panels()[ 0 ].hidden ).toBe( false );
	} );
} );

const BAR = `<div data-evt-programa-barra hidden>
	<button data-evt-filtro="" aria-pressed="true">Todo</button>
	<button data-evt-filtro="sesion" aria-pressed="false">Sesiones</button>
	<button data-evt-filtro="taller" aria-pressed="false">Talleres</button>
	<button data-evt-detalles="0" aria-pressed="true">Compacta</button>
	<button data-evt-detalles="1" aria-pressed="false">Detalles</button>
	<input type="search" data-evt-programa-buscar>
</div>`;

const DAYS = `<section class="evt-ev__dia-panel">
	<h2 class="evt-ev__dia">Lunes</h2>
	<p data-evt-programa-cuenta></p>
	<ol>
		<li data-evt-programa-franja data-evt-tipo="sesion"><div data-evt-programa-sesion>
			<h3 class="evt-prog__titulo">Sesión inaugural</h3>
			<ul class="evt-ev__gente"><li>Ana Pérez</li></ul>
			<details class="evt-prog__info"><summary>Info</summary><p>Con música</p></details>
		</div></li>
		<li data-evt-programa-franja data-evt-tipo="taller"><ol>
			<li data-evt-programa-sesion><h4 class="evt-prog__titulo">Música</h4></li>
			<li data-evt-programa-sesion><h4 class="evt-prog__titulo">Juego</h4>
				<details class="evt-prog__info"><summary>Info</summary><p>Jugar</p></details></li>
		</ol></li>
	</ol>
	<p data-evt-programa-vacio hidden><span>Nada.</span> <button data-evt-programa-todo>Quitar los filtros</button></p>
</section>
<section class="evt-ev__dia-panel">
	<h2 class="evt-ev__dia">Martes</h2>
	<ol><li data-evt-programa-franja data-evt-tipo="sesion"><div data-evt-programa-sesion>
		<h3 class="evt-prog__titulo">Clausura</h3>
	</div></li></ol>
</section>`;

const one = ( selector ) => document.querySelector( selector );
const click = ( selector ) => one( selector ).dispatchEvent( new MouseEvent( 'click', { bubbles: true } ) );
const slots = () => Array.from( document.querySelectorAll( '[data-evt-programa-franja]' ) ).map( ( slot ) => slot.hidden );
const sessions = () => Array.from( document.querySelectorAll( '[data-evt-programa-sesion]' ) ).map( ( session ) => session.hidden );
const pressed = ( attribute ) => Array.from( document.querySelectorAll( '[' + attribute + ']' ) ).map( ( button ) => button.getAttribute( 'aria-pressed' ) );
const count = () => one( '[data-evt-programa-cuenta]' ).textContent;

function search( text ) {
	one( '[data-evt-programa-buscar]' ).value = text;
	one( '[data-evt-programa-buscar]' ).dispatchEvent( new Event( 'input', { bubbles: true } ) );
}

describe( 'programme toolbar', () => {
	it( 'shows the bar under the tabs, and does nothing where there is none', async () => {
		document.body.innerHTML = `<div data-evt-programa data-evt-pestanas>${ BAR }${ DAYS }</div><div data-evt-programa id="sin-barra">${ DAYS }</div>`;
		await load();

		const bar = one( '[data-evt-programa-barra]' );
		expect( bar.hidden ).toBe( false );
		expect( bar.previousElementSibling.getAttribute( 'role' ) ).toBe( 'tablist' );
		expect( one( '#sin-barra [data-evt-programa-cuenta]' ).textContent ).toBe( '' );
	} );

	it( 'filters by kind and counts again what is left of each day', async () => {
		document.body.innerHTML = `<div data-evt-programa>${ BAR }${ DAYS }</div>`;
		await load();

		click( '[data-evt-filtro="taller"]' );
		expect( slots() ).toEqual( [ true, false, true ] );
		expect( count() ).toBe( '1 franja horaria · 2 sesiones' );
		expect( pressed( 'data-evt-filtro' ) ).toEqual( [ 'false', 'false', 'true' ] );

		click( '[data-evt-filtro="sesion"]' );
		expect( slots() ).toEqual( [ false, true, false ] );
		expect( count() ).toBe( '1 franja horaria · 1 sesión' );

		click( '[data-evt-filtro=""]' );
		expect( slots() ).toEqual( [ false, false, false ] );
		expect( count() ).toBe( '2 franjas horarias · 3 sesiones' );
	} );

	it( 'searches titles and speakers without minding accents, not the descriptions', async () => {
		document.body.innerHTML = `<div data-evt-programa>${ BAR }${ DAYS }</div>`;
		await load();

		search( ' musica ' );
		expect( sessions() ).toEqual( [ true, false, true, true ] );
		expect( slots() ).toEqual( [ true, false, true ] );
		expect( count() ).toBe( '1 franja horaria · 1 sesión' );

		search( 'PEREZ' );
		expect( sessions() ).toEqual( [ false, true, true, true ] );
	} );

	it( 'says so when nothing matches, and one button brings everything back', async () => {
		document.body.innerHTML = `<div data-evt-programa>${ BAR }${ DAYS }</div>`;
		await load();
		const empty = one( '[data-evt-programa-vacio]' );

		click( '[data-evt-filtro="taller"]' );
		search( 'clausura' );
		expect( count() ).toBe( '0 franjas horarias · 0 sesiones' );
		expect( empty.hidden ).toBe( false );

		click( '[data-evt-programa-todo]' );
		expect( empty.hidden ).toBe( true );
		expect( one( '[data-evt-programa-buscar]' ).value ).toBe( '' );
		expect( pressed( 'data-evt-filtro' ) ).toEqual( [ 'true', 'false', 'false' ] );
		expect( slots() ).toEqual( [ false, false, false ] );
	} );

	it( 'unfolds and folds every description at once', async () => {
		document.body.innerHTML = `<div data-evt-programa>${ BAR }${ DAYS }</div>`;
		await load();
		const open = () => Array.from( document.querySelectorAll( '.evt-prog__info' ) ).map( ( info ) => info.open );

		click( '[data-evt-detalles="1"]' );
		expect( open() ).toEqual( [ true, true ] );
		expect( pressed( 'data-evt-detalles' ) ).toEqual( [ 'false', 'true' ] );

		click( '[data-evt-detalles="0"]' );
		expect( open() ).toEqual( [ false, false ] );
		expect( pressed( 'data-evt-detalles' ) ).toEqual( [ 'true', 'false' ] );
	} );

	it( 'works with a bar that has no search box, and ignores every other click', async () => {
		const bar = BAR.replace( '<input type="search" data-evt-programa-buscar>', '<button id="otro">Otro</button>' );
		document.body.innerHTML = `<div data-evt-programa>${ bar }${ DAYS }</div>`;
		await load();

		click( '#otro' );
		click( '.evt-ev__dia' );
		expect( count() ).toBe( '' );

		click( '[data-evt-filtro="taller"]' );
		expect( slots() ).toEqual( [ true, false, true ] );
		click( '[data-evt-programa-todo]' );
		expect( slots() ).toEqual( [ false, false, false ] );
	} );
} );
