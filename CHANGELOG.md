# Changelog

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/)
y versionado [SemVer](https://semver.org/lang/es/).

La versión de este fichero es la **única** fuente de verdad: `make bundle` la
lee de la cabecera superior y la escribe en el `@version` del bundle.
`make release` crea el tag y la release en GitHub; el despliegue de los snippets
en el subsitio `eventos` se hace después.

## [0.3.8] — 2027-01-02

### Cambiado

- **El desarrollo pasa al kit `wp-snippet-app-kit`** (1.1.1). El empaquetador, la sincronización con Code Snippets, el `Makefile` común, los presets de PHPCS, PHPMD y PHPUnit, Plugin Check, el workflow de CI y las skills compartidas son los del kit (ADR-0067). En el bundle cambian la descripción de la cabecera y la guarda de cada clase, que ahora comprueba si ya está cargada. El nombre, el ámbito, la prioridad y el comportamiento no cambian
- `summary` exige el CI del kit, las comprobaciones propias, el informe de PHPMD y la cobertura

### Eliminado

- `build/pack-snippet.php`, `scripts/sync-snippets.php`, `scripts/snippet-check.php`, `scripts/lib/snippet-sync.php` y su test: los sustituyen `make bundle`, `make sync-snippets` y `make check-snippets`
- El workflow de actualización de skills: las compartidas vienen con el kit

## [0.3.7] — 2026-12-24

### Seguridad

- **El mapa del sitio de usuarios ya no enseña a quien solo publica eventos.** Quien firma entradas del sitio sigue saliendo

## [0.3.6] — 2026-12-24

### Seguridad

- **Las rutas de WordPress ya no dicen sin sesión quién ha publicado un evento.** Quien solo publica eventos deja de salir en la lista de cuentas de la REST, la tarjeta que se incrusta en otras webs la firma el sitio, y la búsqueda de la REST no da las áreas. Tampoco hay tarjeta para la sección de un evento en borrador

## [0.3.5] — 2026-12-24

### Seguridad

- **Los eventos, los ponentes y las actividades ya no se leen por la REST de WordPress sin sesión.** Hace falta una cuenta que gestione eventos; antes salía cualquier ficha publicada. Y las de un evento en borrador —sus secciones, sus ponentes y sus actividades— solo las lee quien puede abrirlo, no otra área. Las páginas públicas se ven igual que siempre, y el captcha de la inscripción sigue abierto

## [0.3.4] — 2026-12-22

### Cambiado

- Línea del tiempo: los meses sin eventos dejan de salir, y «Hoy» lleva al mes actual si tiene eventos, al siguiente que los tenga o, si ya han pasado todos, al último

### Corregido

- Página pública: al compartir el enlace de un evento, la vista previa lleva el cartel en tamaño grande o, si no hay cartel, la imagen destacada del evento
- Línea del tiempo: «Inscribirse» conserva el texto blanco sobre el fondo azul aunque el tema tenga su propio color para los enlaces

## [0.3.3] — 2026-12-18

### Añadido

- **«Datos del evento»: el campo «Dirección del evento».** Se propone a partir del título mientras no se escriba otra, y se puede fijar con el evento todavía en borrador: debajo sale la dirección completa que tendrá al publicarlo. Si otro evento ya la tiene, se numera al guardar —`jornadas-2`— y no al publicar, para que la que se anuncia sea la buena

### Cambiado

- Página pública: las tarjetas de las secciones de la portada se pulsan enteras, también en su imagen o en su icono, y no solo en el título

## [0.3.2] — 2026-12-14

### Corregido

- **Página pública: con «Fondo de la cabecera», la cabecera de una sección deja de pintar su imagen encima.** La imagen de la tarjeta de cada sección —la que sale a la derecha del título— quedaba suelta sobre el fondo, en el ordenador y en el móvil. Con fondo de cabecera, en las secciones manda el fondo; sin él, todo sigue como estaba. La tarjeta de la portada conserva su imagen

## [0.3.1] — 2026-12-09

### Añadido

- **Programa: «Duplicar» una actividad.** Cada fila de «Programa y talleres» tiene, entre editar y enviar a la papelera, un botón que abre el alta con los datos de esa actividad: para el taller que se repite en otra franja basta con cambiar la hora. No se crea nada hasta guardar
- Inscripción: la casilla «Elegir taller es opcional», en «Formulario y plazos» → «Elegir taller», para el evento en el que se puede asistir sin taller
- **Programa: la sede se puede poner a todo un día de una vez.** En el formulario de una actividad, debajo de «Sede», la casilla «Poner esta sede a todas las actividades de ese día» la escribe en todas las de esa fecha. Es la sede la que da nombre al día en las pestañas del programa y en «¿Qué día viene?» de la inscripción: «Sede Norte – 6 de febrero de 2027»
- **Página pública, programa: «Info» en cada actividad con descripción**, que la despliega allí mismo con el enlace a su ficha, y una barra encima para ver solo las ponencias o solo los talleres, desplegar o plegar todas las descripciones y buscar por título o por ponente. La barra sale por piezas: el buscador, a partir de ocho sesiones
- Inscripción, por franjas: debajo de los talleres va «Su elección», con el día, lo elegido en cada franja y lo que falta, y el taller que ya se tiene en otra franja dice por qué no se puede marcar («Ya lo ha elegido a las 15:15»)

### Cambiado

- **Inscripción: elegir taller pasa a ser obligatorio mientras queden plazas.** «No elijo taller» y el «Ninguno en esta franja» dejan de ofrecerse: en lista hay que elegir al menos un taller, y por franjas o en cuadrante, uno en cada franja hasta completar «Talleres por persona». Si a esa persona ya no le cabe ninguno —no quedan plazas, o lo que queda coincide con lo que tiene—, la inscripción se envía igual. La organización sigue pudiendo inscribir a alguien sin taller
- **Inscripción, por franjas: cada taller es una tarjeta que se pulsa entera**, con sus plazas a la derecha —debajo, en un móvil—, y los pasos van numerados: «1. ¿Qué día viene?», «2. Primer taller», «3. Segundo taller». La pregunta del día son dos tarjetas, con la sede y la fecha
- Inscripción: las plazas de cada taller dicen cuánto queda con el color: verde mientras hay sitio, ámbar cuando quedan pocas y gris el completo
- **Página pública: el programa se lee por franjas.** La hora va delante, a la izquierda, y al lado el tipo, la sala, el título y quién; los talleres que van a la vez son una sola franja, «Talleres simultáneos», con su lista dentro, en vez de una fila por taller. Cada día dice cuántas franjas y sesiones tiene, y las pestañas de los días son tarjetas. Vale para todos los eventos, también los ya publicados; pestañas o acordeón y el PDF en lugar de la parrilla siguen como estaban (ADR-0064)
- El captcha de la inscripción sin sesión pasa a `altcha@3.8.0`: la casilla conserva el foco después de pulsarla con el ratón

### Corregido

- El snippet del aplicativo sobrevive al guardado con Code Snippets 4, que lo daba por «Cannot redeclare class» y lo guardaba desactivado

### Pendiente antes de desplegar

- Elegir taller pasa a ser obligatorio **también en los eventos que ya tienen la inscripción abierta**: el que deba seguir admitiendo inscripciones sin taller tiene que marcar «Elegir taller es opcional»
- El programa cambia de disposición en **todos** los eventos: el que tenga CSS a medida escrito contra la parrilla de tres columnas (`.evt-ev__hueco`) tiene que repasarlo en «Código»

## [0.3.0] — 2026-12-09

### Añadido

- **Programa: el PDF del programa puede verse dentro de la página, en lugar de la parrilla.** En «Programa y talleres» hay una tarjeta «Programa en PDF» con el fichero y una casilla, «Mostrar el PDF dentro de la página del programa, en lugar de la parrilla». Marcada, la página del programa enseña el documento con el visor del navegador y deja el botón «Descargar programa» encima; donde el navegador no sabe pintar un PDF —casi todos los móviles— sale su primera página, y pulsarla lo abre. Las actividades siguen haciendo falta: de ellas salen los talleres de la inscripción (ADR-0059)
- **Datos del evento: los días se dan uno a uno, con «Añadir otro día».** Un evento de dos sábados se anuncia «6 y 13 de febrero de 2027» y no «Del 6 al 13»; los días seguidos se siguen anunciando como intervalo. Vale para la página pública, la línea del tiempo, «Mis eventos» y el correo de confirmación. Cada día va en su línea, con una × para quitarlo (ADR-0057)
- Al añadir una actividad, el campo del día ofrece los días del evento, con su día de la semana
- **Inscripción: los talleres se pueden enseñar por franjas o en cuadrante.** En «Formulario y plazos» → «Elegir taller» se elige cómo los ve quien se inscribe: en una lista, todos seguidos, como hasta ahora; por franjas, con una lista de talleres bajo cada franja horaria; o en cuadrante, con una fila por taller y una columna por franja. En las dos nuevas se elige uno por franja, y un taller completo sigue a la vista, apagado, en vez de desaparecer. Una franja son los talleres del mismo día que empiezan y acaban a la misma hora: no hay nada nuevo que rellenar en «Programa» (ADR-0060)
- **Inscripción: «Cada persona asiste un solo día».** Para la jornada que se repite en varias sedes, cada una en su fecha: con la casilla marcada, todos los talleres de una persona tienen que ser del mismo día, se enseñen como se enseñen. Por franjas y en cuadrante el formulario pregunta primero qué día viene y solo enseña los talleres de ese día (ADR-0060)
- **Inscripción: un evento puede admitir solo unos tipos de centro.** En «Formulario y plazos» → «Inscripción» hay una casilla por cada tipo de centro que traiga el catálogo —CEIP, CEO, IES…—. Sin marcar ninguna se admite cualquier centro, como hasta ahora; con alguna marcada, el formulario solo ofrece los centros de esos tipos y lo dice debajo, y a quien su cuenta trae un centro de otro tipo se le explica que no puede inscribirse, en lugar de enseñarle el formulario. La organización puede seguir inscribiendo a quien haga falta desde «Participantes». De qué tipo es cada centro se pregunta con el filtro `evt_centre_types`, que de serie contesta el catálogo local (ADR-0061)

### Cambiado

- **Las páginas del aplicativo se declaran en castellano (`lang="es"`), sea cual sea el idioma del sitio**: las pantallas del taller, la página pública del evento y la línea del tiempo. Los campos de fecha y de hora siguen siendo los del navegador, con su calendario; **cómo se escriben lo decide el idioma del navegador de cada cual, no la página**: con el navegador en español, día/mes/año y 24 horas; con uno en inglés, mes/día/año y «AM/PM». Está medido en Chromium, Firefox y WebKit (ADR-0058)
- El programa en PDF se sube en la pestaña «Programa», no en «Apariencia». El que ya estuviera subido sigue puesto
- Un evento ya guardado con fecha de inicio y de fin se abre con todos sus días, uno por línea; mientras sean seguidos se anuncia igual que antes
- Asistencia: un punto de control se elimina con su botón «Eliminar», que pregunta antes y dice qué se pierde —su código QR deja de servir y sus marcas dejan de verse—, en lugar de con la casilla «Quitar este punto al guardar», que se leía como cerrarlo. Para dejar de registrar sin eliminarlo se apaga «Abierto»
- El formulario de una sección de programa dice qué enseña la página —la parrilla, o el PDF si está marcado— y enlaza a «Programa y talleres», que es donde se prepara

## [0.2.6] — 2026-12-04

### Cambiado

- **Eventos y secciones: el interruptor de publicar dice los dos estados.** «Borrador» a la izquierda y «Publicado» a la derecha, con el lado donde está la bolita resaltado; antes un solo rótulo al lado no dejaba claro si era el estado o lo que pasaría al tocarlo (#147)

## [0.2.5] — 2026-11-24

### Cambiado

- **Apariencia y ponentes: el campo de imagen es una zona donde se pulsa o se suelta la imagen.** Ya puesta, se ve grande y entera, con un aspa para quitarla y «Reemplazar» encima —al pasar el ratón, y siempre en pantallas táctiles—. El PDF del programa se ve como una ficha de fichero. La subida enseña una barra de progreso, y una imagen que no vale pone la zona en rojo con el motivo (#139)
- Quitar una imagen no la borra hasta guardar: sale «Se quitará al guardar» con «Deshacer» (#139)
- En pantallas anchas el campo ya no se estira a todo el ancho (#139)

### Corregido

- Quitar o cambiar una imagen cuenta como cambio sin guardar: la barra lo avisa, salir lo pregunta y «Descartar» la devuelve a como estaba (#139)
- El campo del programa en PDF solo acepta un PDF (#139)

## [0.2.4] — 2026-11-18

### Añadido

- Inscripción: en «Formulario y plazos», «Dónde se eligen los talleres»: en el formulario de inscripción, como hasta ahora, o aparte, después de inscribirse, con el enlace del correo o con la cuenta. Con «aparte», el formulario lo explica en lugar de la lista
- Cada taller dice cuántas plazas le quedan —«Quedan 7 de 20 plazas», «Queda 1 plaza»—, tanto en el formulario como en la elección aparte; en el propio, «Usted ocupa una de las 20 plazas», y sin aforo, «Sin límite de plazas»

## [0.2.3] — 2026-11-17

### Añadido

- Asistencia: cada punto de control tiene un botón «Descargar el QR» que baja un cartel listo para imprimir o proyectar —el evento, el punto, el código y los tres pasos—, y después dice qué hacer con él
- Asistencia: una ayuda desplegable explica dónde colocar el QR, a qué tamaño, cuándo abrir el punto y qué hacer si algo falla

### Cambiado

- La página que abre el QR en el móvil dice de qué evento es, el botón pasa a llamarse «Confirmar asistencia» y deja cerrar la sesión a quien haya entrado con la cuenta de otra persona
- El enlace del QR va por el identificador de la página y no por su dirección: un cartel impreso sigue valiendo aunque después cambie el nombre del evento o de la página
- Sin la página de inscripción publicada no se ofrece descargar el cartel, porque no llevaría a ningún sitio
- Un evento en borrador ya no dice «No se encontró la página»: avisa de que está en borrador y se publicará, con un acceso para responsables, y con la sesión iniciada dice con qué cuenta se ha entrado si esa cuenta no puede verlo
- El ámbito de cada persona se guarda por sitio y no en toda la red: en un multisitio, cambiarlo en un subsitio ya no lo cambia en los demás, y el número de un ámbito no se confunde con el de otro sitio. Lo de antes se sigue leyendo hasta que se vuelve a guardar el perfil, y «Ajustes» enseña quién sigue así

### Corregido

- Las secciones, los ponentes y las actividades de un evento en borrador o en la papelera ya no se ven fuera: ni su página, ni la REST, ni el mapa del sitio, ni el buscador. Quien prepara el evento los sigue viendo
- Borrar definitivamente un evento se lleva sus secciones, ponentes, actividades e inscripciones con sus documentos; antes las secciones quedaban sueltas como eventos y las inscripciones sin pantalla que las borrase
- Asistencia: guardar las marcas a mano ya no borra las marcas por QR que llegaron con la pestaña abierta
- Participantes: las respuestas a las preguntas del evento salen en la lista, en el filtro y en el CSV
- Un evento histórico, o abierto por otra persona, se puede seguir exportando: participantes y asistencia
- El enlace personal del correo abre la inscripción sin pedir sesión, también en los eventos que la piden
- No se puede cambiar de taller en un evento despublicado o histórico
- Un correo con tildes o eñes se pide revisar en vez de guardarse mutilado, y un DNI o NIE sin los ceros de delante cuenta como el mismo documento
- Dos personas a la vez ya no pueden quedarse con la misma última plaza: el candado del evento es atómico
- Corregir una inscripción no le quita un taller a quien tenía más de los que hoy se permiten
- La pestaña «Código» guarda las barras invertidas del CSS y del JavaScript
- Corregir el título de una sección ya publicada no le cambia la dirección
- Biografías, descripciones y «Otros participantes» conservan sus saltos de línea
- Restaurar un ponente o una actividad de la papelera la deja publicada, como estaba
- «Formulario y plazos» no guarda nada si rechaza un cambio de preguntas, como dice el aviso
- Guardar la apariencia sin tocar el acento no lo fija: sigue al fondo de la cabecera
- El logo de una sección tiene que ser una imagen de la biblioteca
- Los vídeos incrustados y los formularios pegados en el contenido de una página ya no desaparecen, y una página con contraseña la pide
- Los ponentes en borrador o en la papelera no salen por su nombre en el programa
- Línea del tiempo: busca también por sede, y el filtro funciona con enlaces simples
- El estado de un evento (próximo, abierto, finalizado) se calcula con el día del sitio en todas las pantallas
- «Mis eventos» lista todos los eventos, sin el tope de 200
- Un área no puede sacar una sección de su evento y dejarla como evento suelto
- En el taller, Escape solo cierra el panel lateral cuando es para él, y en un evento de solo lectura el panel no se puede editar
- Lo escrito en el editor de código avisa de «cambios sin guardar», y «Descartar» lo deshace
- Una descarga de un documento no falla si otra persona lo está descargando a la vez
- Source Serif 4 en la misma versión en desarrollo y en producción

### Pendiente antes de desplegar

- En un multisitio, abrir y guardar el perfil de cada persona con ámbito en el sitio del aplicativo, para pasarlo de la red al sitio: el diagnóstico de «Ajustes» dice quién falta

## [0.2.0] — 2026-11-17

### Añadido

- **Varios talleres por persona.** En «Formulario y plazos», «Talleres por persona» dice cuántos elige cada una (uno, si no se toca) y un campo nuevo deja escribir instrucciones encima de la lista
- Un taller que se repite en dos horarios se crea dos veces con el mismo título: nadie puede apuntarse a las dos sesiones ni elegir dos talleres que coincidan en hora, y el formulario lo explica siempre
- En «Participantes» y en el CSV cada persona lleva todos sus talleres, y las sesiones de un taller repetido salen con su hora
- **Correo de confirmación** al inscribirse, con el enlace personal para volver a la inscripción y elegir o cambiar taller
- En la página de inscripción, «¿Ya se inscribió? Le reenviamos el enlace» manda de nuevo el enlace al correo inscrito, sin decir si existe la inscripción
- Con la sesión iniciada no hace falta el enlace: la cuenta encuentra su propia inscripción
- **«Inscribir a una persona»** en «Participantes»: la organización da de alta a quien no sabe inscribirse, declara su consentimiento y le llega el mismo correo
- **Pestaña «Asistencia»** en el taller del evento: puntos de control con su código QR que se marcan desde el móvil con la propia cuenta y solo mientras están abiertos, marcas a mano, exportación a CSV y hoja de firmas para imprimir, de todo el evento o de un taller

### Cambiado

- Un mismo documento de identidad ya no puede inscribirse dos veces en el mismo evento, ni al inscribirse ni al corregir una inscripción
- Al corregir una inscripción, los talleres se eligen con casillas y pasan por las mismas reglas que en el formulario público
- Bootstrap 5.3.9, Bootstrap Icons 1.13.2 y Tom Select 2.7.0 en las pantallas que los cargan

### Corregido

- En un evento en borrador, los enlaces a sus páginas —programa, ponentes, inscripción, multimedia, contacto— llevaban a otro sitio: ahora van a cada página, y al publicarlo recuperan su dirección de siempre

### Pendiente antes de desplegar

- Actualizar también los snippets sueltos «Bootstrap 5» y «Roles y perfiles», que cambian de versión de librería
- Comprobar en el sitio que llega el correo de confirmación: sale con el remitente que tenga configurado WordPress, y se puede cambiar con el filtro `evt_mail`
- Para controlar la asistencia, la página de inscripción del evento tiene que estar publicada: es la que abren los códigos QR

## [0.1.9] — 2026-10-07

### Añadido

- **`make profile` y `make profile-compare A=main B=mi-rama`** miden el rendimiento del aplicativo con SPX y comparan dos ramas: tiempo, memoria y llamadas de las pantallas principales, y qué funciones pesan más (skill `profiler`)

### Cambiado

- **Members sale del entorno y del despliegue.** No lo usa nada del aplicativo: los roles y sus capacidades los crea y los repone el código en cada carga, y WPFront User Role Editor ya enseña los mismos roles y sirve para cambiar de usuario al probar. Se quita de wp-env, de los blueprints y de la documentación
- Dependabot agrupa en un solo PR lo que comparte lockfile (`vite`, `vitest` y `@vitest/coverage-v8`); utillaje de desarrollo y skills de agentes al día

### Pendiente antes de desplegar

- Desactivar Members en el sitio de destino. El bundle solo cambia de versión

## [0.1.8] — 2026-09-29

### Cambiado

- **«Mis eventos» abre con «Todos» marcado**, en vez de «Activos»: se ven de golpe los borradores y los históricos, cada estado sigue a un clic con su número
- **El nombre de la organización salta de línea donde lleve una barra `|`**: «Dirección General de Ordenación | de las Enseñanzas, Inclusión | e Innovación» sale en tres líneas en la cabecera del aplicativo

### Corregido

- **Los enlaces del pie del aplicativo salen sin subrayar**, en blanco, y se subrayan al pasar el ratón o con el foco del teclado, igual que en el pie de las páginas públicas

## [0.1.7] — 2026-09-29

### Añadido

- **«Cabecera y pie de las páginas» en Ajustes** ([ADR-0049](docs/adr/ADR-0049-la-organizacion-y-el-pie-se-escriben-en-ajustes.md)).
  - El nombre de la organización, que sale arriba a la izquierda del aplicativo, junto a «Eventos».
  - Los enlaces del pie de las páginas públicas, con su texto y su dirección; una fila a medias no se guarda.
  - Si un snippet pone el mismo dato con el filtro `evt_chrome`, manda el snippet

### Cambiado

- **Los textos de protección de datos se escriben con el editor visual de WordPress**, en Ajustes y en la «Inscripción» de cada evento.
  - En el formulario de inscripción salen con sus párrafos, los de antes y los nuevos.
  - Cambiar solo el formato también sube la versión del texto

## [0.1.6] — 2026-09-29

### Añadido

- **La imagen de la tarjeta de cada sección se elige en su formulario** ([ADR-0044](docs/adr/ADR-0044-la-pagina-publica-se-parece-a-la-de-siempre.md), adenda).
  - Es el campo «Imagen de la tarjeta» del bloque «En la portada y en el menú del evento», con la biblioteca de medios, arrastrar y soltar, y subida sin JavaScript.
  - Es la misma imagen que sale junto al título de la sección; sin imagen, la tarjeta lleva el icono.
  - Las secciones importadas enseñan ya la suya en el campo y se pueden cambiar.
  - Lo que no es una imagen de la biblioteca no se pone: el resto se guarda y sale un aviso
- **Casilla «Mostrar el icono de cada sección en el menú de arriba»** en la «Apariencia» del evento

### Cambiado

- **Página pública: el menú de arriba va sin iconos salvo que el evento marque la casilla.** Las secciones conservan su icono en la tarjeta de la portada y en el taller
- **Página pública: bajo el título solo sale «Gestionar este evento».** Dentro de la vista previa del taller no sale ninguno

### Eliminado

- **El botón «Editar esta página» de la página pública**: la sección se edita desde la pestaña de secciones del taller

## [0.1.5] — 2026-09-28

### Añadido

- **Cada sección decide por separado si sale en el menú de arriba y si tiene tarjeta en la portada del evento.**
  - Son dos casillas en el formulario de la sección: «Mostrar esta sección en el menú de arriba del evento» y «Mostrar una tarjeta de esta sección en la portada del evento».
  - Vienen marcadas, así que las secciones que ya existen se ven igual.
  - Sin ninguna de las dos, a la sección solo se llega con su enlace.
  - En la tabla de secciones, las etiquetas «Fuera del menú» y «Sin tarjeta en la portada» dicen cuál es cuál
- **Con la sesión iniciada, la inscripción ya viene con los datos de la cuenta** ([ADR-0048](docs/adr/ADR-0048-con-sesion-la-inscripcion-toma-los-datos-de-la-cuenta.md)).
  - Nombre, apellidos, correo y centro salen rellenos y en gris, y no se pueden cambiar en el formulario; el documento de identidad y el teléfono se siguen escribiendo.
  - El centro sale del catálogo por el código que la cuenta tiene guardado; si el código no está en el catálogo, se elige como siempre.
  - Lo que falte en la cuenta se escribe a mano.
  - Sin sesión, la página de una inscripción que la pide lleva directamente a iniciar sesión y vuelve a ella
- **«Código de centro» en el perfil de cada usuario**, con el nombre del centro sacado del catálogo.
  - Lo cambia administración, que solo guarda códigos de 8 cifras; los demás lo ven de solo lectura.
  - Es el código con el que se rellena el centro de la inscripción
- **Textos de protección de datos por defecto** ([ADR-0020](docs/adr/ADR-0020-el-consentimiento-es-una-casilla.md), adenda).
  - En «Ajustes» del aplicativo, la «Información sobre el tratamiento de sus datos» y el «Consentimiento informado» con los que empieza cada evento nuevo.
  - Al crear un evento se copian en él; después se cambian en la «Inscripción» del propio evento, y cambiar los de «Ajustes» no toca los eventos que ya existen.
  - Mientras no se guarden, «Ajustes» propone los del evento más reciente que los tiene
- **Iconos en las secciones.** Cada tipo de sección trae el suyo (un calendario el programa, un sobre el contacto…) y quien organiza puede elegir otro entre catorce dibujos. Salen junto al nombre en el menú del evento, en la tabla de secciones del taller y en la tarjeta de la portada cuando la sección no tiene imagen destacada
- **Mapa en la página de contacto** ([ADR-0046](docs/adr/ADR-0046-el-mapa-de-contacto-es-leaflet-con-puntos-propios.md)).
  - En «Datos de contacto», cada punto lleva sus coordenadas, tal como las copia cualquier mapa de internet (`28.4636, -16.2518`), un texto y, si se quiere, un enlace.
  - «Añadir otro punto» añade los que hagan falta.
  - En la página, un mapa con un marcador por punto y, debajo, la misma lista enlazada a OpenStreetMap, que es lo que queda si el mapa no carga.
  - El mapa se dibuja con Leaflet, desde jsDelivr con SRI, y solo se carga en la página de contacto que tiene puntos.
  - El servidor de teselas se cambia con el filtro `evt_map_tiles`
- **Se avisa de las secciones que no siguen la apariencia del evento.** Si una sección tiene su propio color, tipografía, separador, forma de imágenes o logo:
  - lleva la etiqueta «Apariencia propia» en la tabla de secciones;
  - la pestaña «Apariencia» del evento dice cuáles son y en qué, con el enlace para abrirlas;
  - dentro de la sección, «Apariencia de esta sección» se abre sola, explica qué no sigue al evento y ofrece «Volver a la apariencia del evento», que vacía esos campos de una vez al guardar
- **Lo que solo puede hacer administración se marca en amarillo también dentro de los formularios**, con la misma etiqueta «Solo administración» del recuadro de siempre:
  - en «Datos del evento», que puede asignar cualquier ámbito;
  - en un evento histórico, que lo sigue pudiendo editar

### Cambiado

- **Arriba a la derecha, quien ha entrado se ve igual en el aplicativo y en las páginas públicas.**
  - Sale su nombre y apellidos —no el alias de la cuenta—, su correo y, si organiza eventos, su ámbito, que ocupa hasta dos líneas si es largo.
  - Al lado, su imagen de perfil, la misma que en la barra de WordPress; si el sitio no las enseña, sus iniciales.
  - El menú que abre trae «Mis eventos» —si gestiona eventos—, «Ajustes del aplicativo» —si administra— y «Salir».
  - Sin sesión, sigue saliendo «Acceder»
- **La barra de arriba de las páginas públicas cabe en una línea**: el logo, las secciones y la cuenta.
  - Cuando la pantalla no da para todo, las secciones pasan a un menú plegado, con el botón de las tres rayas a la derecha.
  - Funciona sin JavaScript
- **El menú «Eventos» del escritorio de WordPress solo lo ve administración.** Quien organiza gestiona su evento entero desde el aplicativo, así que en el escritorio ya no ve:
  - el menú «Eventos», con sus ponentes y actividades;
  - «Evento», «Ponente» y «Actividad» en el «+ Nuevo» de la barra de arriba.

  Si llega a esas pantallas con un enlace guardado, va a «Mis eventos». Lo que cada uno puede editar no cambia: sigue decidiéndolo el mismo guardián
- **Los ámbitos de «Datos del evento» se eligen en un árbol.** Antes eran una lista de rutas largas («A › B › C»); ahora:
  - cada ámbito va sangrado bajo el suyo, con una raya que dice de quién cuelga;
  - los que están por encima de lo que uno puede elegir salen en gris y sin casilla, para saber de dónde cuelga cada cosa;
  - las ramas se pliegan y se despliegan con una flecha, y arrancan abiertas solo las que tienen algo marcado;
  - la ruta entera sale al pasar el ratón.

  Sin JavaScript, el árbol sale entero y abierto
- **El editor de preguntas de la inscripción es más claro.**
  - El campo «Opciones, una por línea» solo aparece en las preguntas de «Una opción» y «Varias opciones», y sale al cambiar el tipo.
  - El botón «Añadir otra pregunta» añade tantas como se quiera antes de guardar.
  - Cada pregunta guardada tiene la casilla «Quitar esta pregunta al guardar», en vez de tener que borrar su rótulo.
  - Sin JavaScript, todo sigue como antes

### Corregido

- **Al guardar varias preguntas nuevas a la vez, solo se guardaba la primera.** Llegaban todas sin identificador y se tomaban por repetidas
- **Al repintar el formulario de una sección tras un envío rechazado, se perdían los campos propios de su tipo**, como los de contacto

### Pendiente antes de desplegar

- Actualizar los dos snippets: el aplicativo y «EVT — Roles y perfiles», que es donde vive el campo «Código de centro» del perfil
- Revisar y guardar en «Ajustes» los textos de protección de datos por defecto

## [0.1.4] — 2026-09-28

### Añadido

- **Dos flechas grandes a los lados de la línea del tiempo** de la portada, para ir al mes anterior y al siguiente sin tener que arrastrar. Los botones pequeños de arriba siguen ahí
- **Columna «Ámbito» en el listado de usuarios**, detrás del rol, con el nombre del ámbito y la ruta entera al pasar el ratón. Los perfiles con varios ámbitos o con uno que ya no existe salen como «Pendiente de resolver»
- **Filtrar el listado de usuarios por ámbito**, con el mismo árbol que el perfil y la opción «Sin ámbito». Un ámbito trae también a quien está en los que cuelgan de él, y se combina con el filtro por rol y con la búsqueda. La columna y el filtro solo los ve administración

### Pendiente antes de desplegar

- Actualizar los dos snippets: el aplicativo y «EVT — Roles y perfiles»

## [0.1.3] — 2026-09-28

### Cambiado

- **El ámbito del perfil de usuario se elige como en un árbol.** El campo enseña solo el nombre del ámbito elegido; al abrirlo sale una caja de búsqueda y, debajo, los ámbitos en árbol, cada uno sangrado bajo el suyo. Se busca también por la ruta: escribir el nombre de un servicio encuentra lo que cuelga de él. La ruta entera sale al pasar el ratón por encima
- El filtro por ámbito de la portada y el perfil de usuario usan el mismo árbol

### Pendiente antes de desplegar

- Actualizar los dos snippets: el aplicativo y «EVT — Roles y perfiles»

## [0.1.2] — 2026-09-28

### Corregido

- **El ámbito del perfil de usuario se puede elegir otra vez.** Con el árbol de ámbitos completo, cada opción lleva su ruta entera y el desplegable se hacía inmanejable. Ahora se escribe para buscar, y las rutas largas se parten en varias líneas. Si la librería del buscador no llega, el campo sigue siendo el desplegable de siempre

### Pendiente antes de desplegar

- Actualizar también el snippet «EVT — Roles y perfiles», que es donde vive el campo: no va dentro del aplicativo

## [0.1.1] — 2026-09-28

### Añadido

- **La portada del sitio es la línea del tiempo de eventos, con su propia cabecera y su propio pie.** Se pinta como la página de un evento, sin nada del tema: el logo de quien publica arriba a la izquierda y el pie institucional abajo
- **Arriba a la derecha, «Acceder»** para iniciar sesión; con la sesión iniciada, el nombre de quien ha entrado, con «Gestión de eventos» —si puede gestionarlos— y «Salir». Sale también en la página de cada evento
- **Filtrar eventos en la portada** por texto (título, sede…) y por ámbito. Un ámbito incluye los que cuelgan de él: elegir un servicio trae los eventos de sus áreas. La línea abre en el mes con resultados más cercano, y el enlace filtrado se puede compartir

### Cambiado

- Al preparar el sitio, la línea del tiempo pasa a ser la página de inicio si no se había elegido otra

## [0.1.0] — 2026-09-12

### Añadido

- Arranque del repositorio: entorno de desarrollo (wp-env en los puertos 8798 y 8799), empaquetado del aplicativo en un Code Snippet y herramientas de calidad (PHPCS, PHPMD, PHPUnit)
- Modelo de datos de la fase 1: los tipos de contenido `evt_event` (jerárquico: el evento y sus páginas satélite), `evt_speaker` y `evt_activity`, con las taxonomías `evt_area`, `evt_type` y `evt_course`
- Rol `evt_organiser` (organización de eventos de su área), con el acotado por área en el perfil de cada persona. Coordinar todas las áreas es cosa del `administrator` de siempre, que es quien lleva `evt_edit_all_areas` y `evt_manage_app`: no se crea un rol intermedio para eso
- CSS y JavaScript a medida por evento y por página satélite, con **dos capacidades distintas** porque el riesgo no es el mismo: el **CSS** cambia cómo se ve una página y lo escribe el área de su evento (`evt_edit_custom_css`); el **JavaScript** ejecuta código en el navegador de cada visitante y se queda en administración (`evt_edit_custom_js`), que en multisitio necesita además `unfiltered_html`
- **Una pregunta de la inscripción puede pedir un archivo.** Al tipo de pregunta se le suma «Archivo», junto a las cuatro que ya había (casilla, una opción, varias opciones y texto corto), para pedir una autorización firmada, un justificante o un certificado sin tener que sacar a la persona del formulario. Una pregunta de archivo admite **un solo documento**, y no se configura nada más en ella: qué formatos y qué tamaño se admiten es del aplicativo entero y no de cada pregunta. Se aceptan PDF, JPG, PNG, DOCX y ODT, con un máximo de 10 MiB o el límite del servidor si es menor, y no se admite nada que un navegador pueda ejecutar. No basta con cambiarle la extensión a un fichero: se comprueba lo que hay dentro
- **Los documentos que aporta quien se inscribe se guardan de forma privada y no entran en la Biblioteca de medios.** No son adjuntos de WordPress: no salen en el selector de medios de ninguna pantalla, no tienen página propia ni dirección pública, y no se pueden reutilizar desde la biblioteca. Se guardan en una carpeta aparte con un nombre inventado que no dice ni quién los subió ni cómo se llamaba el fichero, y **solo se descargan desde el aplicativo**: la persona inscrita con el enlace de su inscripción, y quien pueda abrir ese evento desde la pestaña «Participantes», donde aparece el nombre del documento con su botón de descarga. Un evento marcado como histórico deja de editarse, pero sus documentos se siguen pudiendo consultar. Si al inscribirse falta un documento obligatorio o el que se envía no se admite, no se registra la inscripción; y al borrar definitivamente una inscripción se borran sus documentos, aunque mandarla a la papelera no (ADR-0036)
- **Los eventos conservan sus direcciones de hoy.** Con «Servir los eventos en la raíz del sitio» (Ajustes), un evento responde en `/<evento>/<sección>/`, como las páginas a las que sustituye; si en la raíz hay una página con la misma dirección, gana la página. Los enlaces `?page_id=<N>` llevan al evento, y cada ponente y cada actividad tienen su ficha en `<sección>/entry/<N>/`, que es la dirección que tienen hoy (ADR-0042)
- **La página pública pinta ponentes, programa, actividades y multimedia.** Cada sección pinta lo de su tipo: la de ponentes, la lista con foto, cargo y «Leer más»; la de programa, la parrilla por sede y día; la de actividades, cada una con su descripción y quién participa; la de multimedia, las actividades con vídeo. La portada enseña «Personas comunicadoras» con los ponentes destacados. Un ponente sin foto sale con una silueta
- En el panel lateral, el ponente gana «Destacar en la portada», y la actividad, «Vídeo» y «Otros participantes» (quien presenta, modera o inaugura sin ser ponente)
- Seis tipos de actividad más (Conferencia, Buenas prácticas, Experiencia, Encuentro, Actuación y Proyección audiovisual), cinco siluetas de separador más (ondas, nubes, montañas, gráfica y flecha) y las tipografías que usan hoy los eventos publicados
- **El cartel puede ser un PDF:** se ofrece para descargar y la imagen que se ve es la destacada del evento
- **El cartel, el logo y las fotos de ponentes no cambian:** siguen siendo imágenes normales de la Biblioteca de medios, con su dirección pública. Lo privado es lo que aporta quien se inscribe, no la biblioteca entera

- **La página pública de un evento se parece a la de siempre.** Cada sección pinta su cabecera con su propio color —de blanco arriba a su color abajo—, con su ilustración grande a la derecha del título y su entradilla debajo; el logo del evento se queda en la portada. La portada pone la presentación en dos tercios y el cartel en el otro, y las tarjetas de sección van a cuatro por fila con la imagen cuadrada y el título en el color de acento. El texto se lee en gris sobre blanco con los títulos casi en negro, y el menú va en mayúsculas pequeñas (ADR-0044)
- **Color de acento y fondo de cabecera.** En «Apariencia», el evento elige el color de los títulos de las tarjetas, del nombre en «Acerca de» y de las rayas, y una imagen detrás del color de la cabecera
- **El programa, en pestañas por día o en acordeón.** Se elige en «Apariencia» («Diseño del programa»). Cada actividad va en tres columnas —tipo, qué y cuándo— con el color de su familia de tipos. Sin JavaScript, los días salen uno debajo de otro
- **El logo de quien publica, arriba a la izquierda, y el color del pie**, desde la configuración (`evt_chrome`: `brand_logo`, `brand_alt`, `brand_url`, `footer_bg`). Sin configurar, no se pinta ningún logo
- **Los logos corporativos, abajo del todo en la portada.** Tienen su campo en «Apariencia» —cada logo con su enlace, tantos como hagan falta— y dejan de ir dentro del texto
- **El programa en PDF tiene su campo** y sale como botón «Descargar programa» en la página del programa, después del texto
- **«Editar esta página»** en la cabecera de cada sección para quien puede editarla, junto a «Gestionar este evento»
- **«Mis eventos» filtra por estado**: Activos, Borradores, Históricos y Todos, cada uno con su número. Por defecto, los activos: publicados y no históricos
- **La página de contacto tiene sus campos** —dirección (una o varias sedes), teléfono, correo y enlace al mapa— en su formulario, y los pinta en tres columnas, cada una con su icono en el color de la cabecera

### Cambiado

- **La sincronización de snippets deja de guardar lo que no cambió.** `scripts/lib/snippet-sync.php` volvía a llamar a `Code_Snippets\save_snippet()` en cada ejecución de `make sync-snippets`, aunque el snippet ya existiera idéntico; guardarlo reescribe la fila, le cambia `modified`, lo desactiva y reactiva, lo revalida —lo que puede llegar a ejecutar el código— e invalida la caché, sin que haya cambiado nada. Ahora compara un fingerprint SHA-256 del estado que gestiona el repositorio (código normalizado, descripción, ámbito, prioridad y etiquetas) y solo guarda cuando ese fingerprint cambia, partiendo de un **clon** del `Snippet` existente para conservar lo que no gestiona (`active`, `locked`, `condition_id`, `revision`, `cloud_id`...) sin modificar la instancia que el plugin tiene cacheada y que él mismo relee como estado anterior; un snippet idéntico pero inactivo se reactiva sin reescribirse. Tras guardar se relee la fila persistida: si quedó activa no se vuelve a activar —activar una ya activa es un `UPDATE` de cero filas que Code Snippets da por fallido, y salía un aviso que no correspondía a ningún problema—, y si quedó inactiva se intenta recuperar. La autoridad es esa relectura, no el objeto que devuelve el guardado, que sale de la caché del plugin antes de limpiarla. Un snippet **bloqueado** en Code Snippets cuyo código difiere del repositorio da error explícito en vez de un «actualizado» falso: el plugin restauraría el código guardado, así que no se toca nada y se avisa para que lo desbloquee quien corresponda; si solo difiere su metadatos, se actualiza con normalidad y sigue bloqueado. La versión del aplicativo EVT no interviene en esta decisión, y las librerías de terceros siguen con su versión exacta y su SRI, sin tocar (ADR-0035)
- **La publicación remota queda fijada en `@erseco/code-snippets-client` 0.1.7** (antes 0.1.6, versión exacta en `package.json`). Esa versión protege las actualizaciones sobre snippets bloqueados —comprueba `code` y `name` antes de escribir, verifica después de escribir, y solo envía `locked` cuando quien llama lo pide, para no borrar un candado puesto por otra persona— y hace condicional la recuperación de la activación. El reparto no cambia: `make sync-snippets` sincroniza el wp-env local con la librería PHP del repositorio y `npm run snippets` publica en el sitio de destino con el cliente, cuya lógica REST no se duplica aquí
- **Se retira el rol `evt_coordinator`.** Se distinguía de `evt_organiser` en una sola capacidad, `evt_edit_all_areas`, y un rol que solo se diferencia en saltarse el ámbito no nombra una función sino la ausencia de ámbito, que en WordPress ya se llama `administrator`. Quien necesite llegar a todas las áreas sin administrar el subsitio recibe `evt_edit_all_areas` desde WPFront, sin rol nuevo. El rol viejo **no se queda**: `evt_retire_coordinator_role()` corre una sola vez, pasa a `evt_organiser` a quien lo tuviera —para que nadie se quede sin rol— y borra el rol, dejando puesta la opción de guarda `evt_coordinator_role_retired` para no repetirse ni deshacer lo que se conceda después a mano. Al actualizar, quien tuviera el rol pierde `evt_edit_all_areas` y no edita nada hasta que se le rellene su área en el perfil: el acotado falla en cerrado
- **El CSS a medida pasa de administración al área.** Estaba reservado junto al JavaScript y no le correspondía: un CSS mal escrito deja la página fea y se deshace recargando; un JavaScript mal copiado se lleva la sesión de quien visita. En la pantalla, el CSS deja el recuadro amarillo de «Solo administración» y pasa a ser un campo normal de la pestaña «Código», que ahora ve también el área; el recuadro amarillo se queda **solo** para el JavaScript

- **Las inscripciones se corrigen y se borran desde «Participantes».** El lápiz abre el panel lateral con los datos de la persona, sus respuestas y su taller, con el mismo aforo que cuando lo elige ella; el consentimiento y los documentos no se tocan. La papelera borra la inscripción **del todo**, con sus documentos, y para que no se haga por error pide escribir el correo de la persona, que el diálogo enseña. Si tenía taller, su plaza queda libre (ADR-0043)

### Corregido

- **En la demostración no se podían corregir ni borrar participantes.** Las personas de «Participantes» eran filas inventadas por el entorno de desarrollo, de solo lectura. Ahora `scripts/seed-demo.php` las crea como inscripciones de verdad, con su taller y respetando el aforo, así que salen el lápiz y la papelera en el wp-env y en Playground
- **La silueta de un ponente sin foto casi no se veía.** Ahora es el avatar de siempre: figura clara sobre fondo gris
- **En desarrollo y en Playground, la página del evento no enseñaba ningún logo arriba a la izquierda.** El entorno de desarrollo pone uno de ejemplo, sin marca de nadie, para ver dónde va el de verdad

- **Con banner, la portada no enseñaba «Gestionar este evento».** El banner sustituye la cabecera y se llevaba el enlace; ahora va debajo
- **Los colores propios de una sección no salían.** El formulario de la página los guardaba, pero la página pública solo leía los del evento
- **El programa salía dos veces** en los eventos que lo escribieron a mano: su CSS a medida escondía la parrilla por la clase `programa-estandar`, que la parrilla nueva no llevaba. Y las actividades sin fecha ya no salen en un bloque «Sin fecha»
- **El texto de la cabecera de una sección se comprobaba contra el color equivocado.** Va sobre la parte blanca del degradado, así que el contraste se mide contra el blanco

- **Cerrar la edición de una página pulsando fuera del panel llevaba a `…/evento/undefined`.** El fondo oscuro no tiene dirección y el guion la tomaba de él; ahora vuelve siempre a donde apunta el botón de cerrar del panel

- **En «Mis eventos» y en la línea del tiempo, un evento con el cartel en PDF salía sin imagen.** Ahora sale su imagen destacada. Y el nombre del evento que no tiene ninguna imagen se escribe en un color que se lee sobre el de su cabecera, también cuando es claro
- **El filtro de ámbitos de «Mis eventos» es una lista única y en árbol:** cada ámbito sale una vez, con sus subámbitos sangrados debajo, y elegir uno trae también lo de sus subámbitos. Administración ve todos los ámbitos del sitio; el resto, los de su ámbito en los que tiene eventos
- La paginación de «Mis eventos» sale centrada bajo la cuadrícula
- **«Datos del evento» publica y despublica el evento**, con el mismo interruptor que el listado, en su propia tarjeta «Publicación» encima de los datos: no hace falta volver a «Mis eventos». Publicar el evento no toca sus páginas
- **En cuadrícula, cada tarjeta lleva su pie:** el interruptor de publicado/borrador y los botones de ver (ojo) y editar (lápiz), como en la lista
- **Un evento histórico no se publica ni se despublica:** se queda como estaba. El interruptor sale apagado en el listado, en las tarjetas y en «Datos», y el servidor rechaza el cambio aunque llegue a mano, también para administración

- **Las tipografías elegidas en «Apariencia» no se cargaban:** se guardaban, pero ningún fichero las traía, y solo se veían en el ordenador que las tuviera instaladas. Ahora se cargan desde jsDelivr, con SRI y la versión clavada, como el resto de librerías

- **La URL pública de un evento respondía «Página no encontrada» tras provisionar de cero.** Las reglas de enlaces permanentes se guardan al instalar WordPress, cuando el aplicativo todavía no existe, y nada las refrescaba: el botón «Ver la página» del taller llevaba a un 404 hasta que alguien entrara en Ajustes → Enlaces permanentes. `scripts/setup-pages.php` las regenera al terminar
- La cuenta de demostración `coordinacion` había desaparecido de `scripts/seed-demo.php` al retirar el rol, y el README la seguía prometiendo. Vuelve como una organización más, la única que pertenece a **dos** áreas, que es el caso que enseña el filtro por área del listado
- `wp.codeEditor.initialize()` se llamaba con el documento aún cargando y WordPress avisaba por consola de que «ran too early», dos veces por pantalla. La primera pasada solo corre si el documento ya está leído; las de `DOMContentLoaded` y `load` no cambian
- Las iniciales del avatar de la cabecera salían del nombre partido por espacios, así que «Organización (Innovación)» se leía «O(». Ahora se parte por lo que no es letra ni número
- Tres mensajes en pantalla seguían mandando a «la coordinación de eventos», un rol que ya no existe: el aviso de evento de otra área del listado y las dos ayudas del panel «Datos». Ahora dicen «quien administra el aplicativo», como el resto
- «Añadir ponente» y «Añadir actividad» respondían «Lo siento, no tienes permisos para acceder a esta página» a todo el que no fuera administración, aunque tuviera las capacidades: los dos tipos cuelgan del menú de Eventos y WordPress solo les registra el listado en el submenú. Ahora el alta está en el menú y un área da de alta sus ponentes y sus actividades
