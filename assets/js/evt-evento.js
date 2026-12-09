/*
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
	document.querySelectorAll( '[data-evt-programa]' ).forEach( function ( caja ) {
		var barra = caja.querySelector( '[data-evt-programa-barra]' );
		if ( ! barra ) {
			return;
		}
		var buscar = barra.querySelector( '[data-evt-programa-buscar]' );
		var tipo = '';

		// «sesión» y «sesion» son la misma búsqueda.
		function llano( texto ) {
			return texto.normalize( 'NFD' ).replace( /[\u0300-\u036f]/g, '' ).toLowerCase();
		}

		function pulsa( atributo, valor ) {
			barra.querySelectorAll( '[' + atributo + ']' ).forEach( function ( boton ) {
				boton.setAttribute( 'aria-pressed', boton.getAttribute( atributo ) === valor ? 'true' : 'false' );
			} );
		}

		// Se busca en el título y en quién la da, no en la descripción.
		function casa( sesion, que ) {
			var donde = '';
			sesion.querySelectorAll( '.evt-prog__titulo, .evt-ev__gente' ).forEach( function ( trozo ) {
				donde += ' ' + trozo.textContent;
			} );
			return llano( donde ).indexOf( que ) >= 0;
		}

		function filtra() {
			var que = buscar ? llano( buscar.value.trim() ) : '';
			caja.querySelectorAll( '.evt-ev__dia-panel' ).forEach( function ( panel ) {
				var franjas = 0;
				var sesiones = 0;
				panel.querySelectorAll( '[data-evt-programa-franja]' ).forEach( function ( franja ) {
					var deTipo = ! tipo || franja.getAttribute( 'data-evt-tipo' ) === tipo;
					var vistas = 0;
					franja.querySelectorAll( '[data-evt-programa-sesion]' ).forEach( function ( sesion ) {
						sesion.hidden = ! deTipo || ( '' !== que && ! casa( sesion, que ) );
						vistas += sesion.hidden ? 0 : 1;
					} );
					franja.hidden = 0 === vistas;
					franjas += vistas ? 1 : 0;
					sesiones += vistas;
				} );
				var cuenta = panel.querySelector( '[data-evt-programa-cuenta]' );
				var vacio = panel.querySelector( '[data-evt-programa-vacio]' );
				if ( cuenta ) {
					cuenta.textContent = ( 1 === franjas ? '1 franja horaria' : franjas + ' franjas horarias' ) +
						' · ' + ( 1 === sesiones ? '1 sesión' : sesiones + ' sesiones' );
				}
				if ( vacio ) {
					vacio.hidden = franjas > 0;
				}
			} );
		}

		caja.addEventListener( 'click', function ( e ) {
			var boton = e.target.closest( 'button' );
			if ( ! boton ) {
				return;
			}
			if ( boton.hasAttribute( 'data-evt-detalles' ) ) {
				var abrir = '1' === boton.getAttribute( 'data-evt-detalles' );
				caja.querySelectorAll( '.evt-prog__info' ).forEach( function ( info ) {
					info.open = abrir;
				} );
				pulsa( 'data-evt-detalles', abrir ? '1' : '0' );
				return;
			}
			if ( boton.hasAttribute( 'data-evt-filtro' ) ) {
				tipo = boton.getAttribute( 'data-evt-filtro' );
			} else if ( boton.hasAttribute( 'data-evt-programa-todo' ) ) {
				tipo = '';
				if ( buscar ) {
					buscar.value = '';
				}
			} else {
				return;
			}
			pulsa( 'data-evt-filtro', tipo );
			filtra();
		} );
		if ( buscar ) {
			buscar.addEventListener( 'input', filtra );
		}
		barra.hidden = false;
	} );

	document.querySelectorAll( '[data-evt-pestanas]' ).forEach( function ( caja, n ) {
		var paneles = Array.prototype.slice.call( caja.querySelectorAll( ':scope > .evt-ev__dia-panel' ) );
		if ( paneles.length < 2 ) {
			return;
		}
		var lista = document.createElement( 'div' );
		lista.className = 'evt-ev__pestanas';
		lista.setAttribute( 'role', 'tablist' );
		lista.setAttribute( 'aria-label', 'Días del programa' );

		var botones = paneles.map( function ( panel, i ) {
			var rotulo = panel.querySelector( '.evt-ev__dia' );
			var boton = document.createElement( 'button' );
			boton.type = 'button';
			boton.id = 'evt-pestana-' + n + '-' + i;
			boton.textContent = rotulo ? rotulo.textContent : String( i + 1 );
			boton.setAttribute( 'role', 'tab' );
			boton.setAttribute( 'aria-controls', panel.id = panel.id || 'evt-dia-' + n + '-' + i );
			panel.setAttribute( 'role', 'tabpanel' );
			panel.setAttribute( 'aria-labelledby', boton.id );
			panel.tabIndex = 0;
			lista.appendChild( boton );
			return boton;
		} );

		function elige( i, foco ) {
			botones.forEach( function ( boton, j ) {
				boton.setAttribute( 'aria-selected', i === j ? 'true' : 'false' );
				boton.tabIndex = i === j ? 0 : -1;
				paneles[ j ].hidden = i !== j;
			} );
			if ( foco ) {
				botones[ i ].focus();
			}
		}

		lista.addEventListener( 'click', function ( e ) {
			var i = botones.indexOf( e.target.closest( '[role="tab"]' ) );
			if ( i >= 0 ) {
				elige( i, false );
			}
		} );
		lista.addEventListener( 'keydown', function ( e ) {
			var i = botones.indexOf( document.activeElement );
			var ultimo = botones.length - 1;
			var destino = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: ultimo }[ e.key ];
			if ( i < 0 || undefined === destino ) {
				return;
			}
			e.preventDefault();
			elige( ( destino + botones.length ) % botones.length, true );
		} );

		caja.classList.add( 'evt-ev__programa--pestanas' );
		caja.insertBefore( lista, caja.firstChild );
		elige( 0, false );
	} );
}() );
