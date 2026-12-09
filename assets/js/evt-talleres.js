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
 *
 * Y, por franjas, dice lo que pasa: en el taller que apaga escribe por qué
 * («Ya lo ha elegido a las 15:15») y debajo de todo lleva «Su elección», con
 * lo elegido en cada franja y lo que falta.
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
			var elegidos = {};
			todos.forEach( function ( campo ) {
				if ( campo.checked ) {
					elegidos[ campo.getAttribute( 'data-evt-taller' ) ] = campo;
				}
			} );
			todos.forEach( function ( campo ) {
				var otro = campo.checked ? null : elegidos[ campo.getAttribute( 'data-evt-taller' ) ];
				if ( ! campo.hasAttribute( 'data-evt-completo' ) ) {
					campo.disabled = !! otro;
				}
				motivo( campo, otro );
			} );
			exige( todos );
			resumen();
		}

		// Por qué no se puede marcar: ya se tiene, y a qué hora.
		function motivo( campo, otro ) {
			var hueco = campo.closest( '.evt-opcion' );
			hueco = hueco && hueco.querySelector( '.evt-tall__motivo' );
			if ( ! hueco ) {
				return;
			}
			var hora = otro ? otro.getAttribute( 'data-evt-hora' ) : '';
			hueco.hidden = ! otro;
			hueco.textContent = otro ? 'Ya lo ha elegido' + ( hora ? ' a las ' + hora : ' en otra franja' ) : '';
		}

		// «Su elección»: el día, lo elegido en cada franja que se ve y lo que
		// falta. Solo está por franjas; en el cuadrante no hay hueco y no hace nada.
		function resumen() {
			var hueco = caja.querySelector( '[data-evt-talleres-resumen]' );
			if ( ! hueco ) {
				return;
			}
			var lista = hueco.querySelector( 'dl' );
			var estado = hueco.querySelector( '[data-evt-talleres-estado]' );
			var pregunta = selector && ! selector.hidden;
			var dia = pregunta ? selector.querySelector( 'input:checked' ) : null;
			var faltan = 0;
			var piden = 0;

			function fila( que, cual ) {
				var dt = document.createElement( 'dt' );
				var dd = document.createElement( 'dd' );
				dt.textContent = que;
				dd.textContent = cual;
				lista.appendChild( dt );
				lista.appendChild( dd );
			}

			lista.textContent = '';
			if ( dia ) {
				fila( 'Día', dia.getAttribute( 'data-evt-rotulo' ) );
			}
			caja.querySelectorAll( '[data-evt-talleres-dia]:not([hidden]) .evt-tall__franja' ).forEach( function ( franja ) {
				var suyo = franja.querySelector( 'input[data-evt-taller]:checked' );
				var pide = Array.prototype.some.call( franja.querySelectorAll( 'input' ), function ( campo ) {
					return campo.required;
				} );
				fila(
					franja.querySelector( '.evt-tall__hora' ).textContent,
					suyo ? suyo.closest( '.evt-opcion' ).querySelector( '.evt-tall__titulo' ).textContent : 'Sin elegir todavía'
				);
				piden += pide ? 1 : 0;
				faltan += pide && ! suyo ? 1 : 0;
			} );

			var texto = '';
			if ( pregunta && ! dia ) {
				texto = 'Elija primero el día.';
			} else if ( faltan ) {
				texto = 1 === faltan ? 'Le falta elegir un taller.' : 'Le falta elegir ' + faltan + ' talleres.';
			} else if ( piden ) {
				texto = 'Elección completa.';
			}
			estado.textContent = texto;
			estado.classList.toggle( 'evt-tall__estado--completa', 'Elección completa.' === texto );
			hueco.hidden = false;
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
