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
 *   poder marcarse en las demás;
 * - donde elegir es obligatorio (`data-evt-talleres-obligatorio` en el día), el
 *   «ninguno» de cada franja no se ofrece y el navegador pide un taller en cada
 *   una antes de enviar. La franja que no tiene nada que se pueda marcar se
 *   queda en «ninguno» y no pide nada: obligatorio no es imposible.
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
			exige( todos );
		}

		// Donde elegir es obligatorio, cada franja pide su taller y deja de
		// ofrecer «ninguno». Menos la que no tiene nada que marcar —todo completo,
		// o solo queda otra sesión de lo ya elegido—: esa se queda en «ninguno»,
		// a la vista, y no pide nada. Si pidiera, el navegador no dejaría enviar
		// y no tendría dónde decir por qué: «ninguno» sigue siendo de su grupo.
		function exige( todos ) {
			dias.forEach( function ( seccion ) {
				var obligatorio = seccion.hasAttribute( 'data-evt-talleres-obligatorio' );
				seccion.querySelectorAll( 'input[type="radio"][value="0"]' ).forEach( function ( ninguno ) {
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
					ninguno.closest( '.evt-tall__celda, .evt-opcion' ).hidden = hay;
					if ( pide ) {
						ninguno.checked = false;
					} else if ( ! hay ) {
						ninguno.checked = true;
					}
				} );
				// En el cuadrante «ninguno» es una fila: se va cuando no queda ninguna celda.
				seccion.querySelectorAll( '.evt-tall__ninguno' ).forEach( function ( fila ) {
					fila.hidden = ! fila.querySelector( '.evt-tall__celda:not([hidden])' );
				} );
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
			// Si algún día pide taller, primero hay que decir cuál se viene.
			selector.querySelectorAll( 'input' ).forEach( function ( campo ) {
				campo.required = !! caja.querySelector( '[data-evt-talleres-obligatorio]' );
			} );
			elige( marcado ? marcado.value : '' );
			selector.addEventListener( 'change', function ( e ) {
				elige( e.target.value );
			} );
		}

		caja.addEventListener( 'change', repetidos );
		repetidos();
	} );
}() );
