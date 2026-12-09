/*
 * evt-talleres.js — elegir taller por franjas, en la página pública de un evento.
 *
 * Sin guion salen todos los días, uno debajo de otro, y manda el servidor: lo
 * que no cumpla las reglas se rechaza al enviar. Con él se quitan los dos
 * errores más fáciles de cometer antes de enviar nada:
 *
 * - si se asiste un solo día, se pregunta primero cuál y solo salen sus
 *   franjas; lo marcado en otro día se desmarca;
 * - un taller que se da en varias franjas se hace en una: al elegirlo, deja de
 *   poder marcarse en las demás.
 */
( function () {
	document.querySelectorAll( '[data-evt-talleres]' ).forEach( function ( caja ) {
		var dias = Array.prototype.slice.call( caja.querySelectorAll( '[data-evt-talleres-dia]' ) );
		var selector = caja.querySelector( '[data-evt-talleres-dias]' );

		function talleres() {
			return Array.prototype.slice.call( caja.querySelectorAll( 'input[data-evt-taller]' ) );
		}

		// Un taller completo ya viene apagado del servidor y así se queda.
		function repetidos() {
			var todos = talleres();
			var elegidos = todos.filter( function ( campo ) {
				return campo.checked;
			} ).map( function ( campo ) {
				return campo.getAttribute( 'data-evt-taller' );
			} );
			todos.forEach( function ( campo ) {
				if ( ! campo.hasAttribute( 'data-evt-completo' ) ) {
					campo.disabled = ! campo.checked && elegidos.indexOf( campo.getAttribute( 'data-evt-taller' ) ) >= 0;
				}
			} );
		}

		function elige( dia ) {
			dias.forEach( function ( seccion ) {
				var suyo = seccion.getAttribute( 'data-evt-talleres-dia' ) === dia;
				seccion.hidden = ! suyo;
				if ( ! suyo ) {
					// Lo de otro día no viaja: cada franja vuelve a «ninguno».
					seccion.querySelectorAll( 'input[type="radio"][value="0"]' ).forEach( function ( ninguno ) {
						ninguno.checked = true;
					} );
				}
			} );
			repetidos();
		}

		if ( selector && dias.length > 1 ) {
			var marcado = selector.querySelector( 'input:checked' );
			selector.hidden = false;
			elige( marcado ? marcado.value : '' );
			selector.addEventListener( 'change', function ( e ) {
				elige( e.target.value );
			} );
		}

		caja.addEventListener( 'change', repetidos );
		repetidos();
	} );
}() );
