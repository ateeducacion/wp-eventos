# AGENTS.md — Eventos: instrucciones para agentes

Este es el **fichero de instrucciones canónico** para todos los agentes de
código (GitHub Copilot, Claude Code, Gemini Code Assist, Codex, Aider y otros)
que trabajen en este repositorio. Los demás ficheros de agentes (`CLAUDE.md`)
apuntan aquí.

---

## Qué es este proyecto (y qué NO es)

**Eventos** es el repositorio de trabajo de un aplicativo que gestiona
encuentros, jornadas y congresos. En producción se activa con **Code
Snippets** y **WPFront User Role Editor** —este, para ver los roles y suplantar
a alguien al probar; los roles y sus capacidades salen del código—; dónde, lo
dice el `.env` y **no el repositorio**
([ADR-0030](docs/adr/ADR-0030-el-repositorio-se-publica-sin-nada-de-nadie.md)).
El dominio son cuatro CPT —`evt_event`,
`evt_speaker`, `evt_activity` y `evt_registration`— y tres taxonomías
—`evt_area`, `evt_type`, `evt_course`—.

- **NO es un plugin de WordPress** instalable en producción. No crees fichero
  principal de plugin, ni `readme.txt`, ni `register_activation_hook()`, ni
  uses `plugin_dir_path()` / `plugin_dir_url()` / `plugins_url()`. Ese
  WordPress no admite despliegue de ficheros: solo pegar código en Code
  Snippets. Todo lo demás sale de ahí.
- Fuente de verdad:
  - `src/Evt/` → código del aplicativo (**editar aquí**);
  - `make bundle` → genera `snippets/evt-eventos-app.bundle.php`;
  - `snippets/*.php` → `make sync-snippets` los lleva al entorno local;
    `npm run snippets` (el cliente `@erseco/code-snippets-client`) los lleva al
    sitio de destino, con las credenciales del `.env`.
- El repo se monta en el contenedor en `wp-content/evt-dev`.
- `.local/` es material descargado de producción con datos personales: **no se
  versiona y no se toca**.

### Lo que sustituye, en una línea cada cosa

Hace falta saberlo para no reinventar los errores de la casa:

| En el sistema anterior | Aquí |
|---|---|
| `page` jerárquica creada por la acción «Crear Página» de un formulario de 146 campos | CPT `evt_event` **jerárquico**: la raíz es el evento, las hijas son las secciones. Conserva las URL |
| El contenido de la página lo interpola una vista del gestor de formularios: 42 KB y 193 condicionales anidados dentro de un campo de texto | Código en `src/Evt/`, con tests y con diff |
| Un campo del formulario, «Tipo de página» | Meta `evt_section_type` con lista cerrada en PHP |
| Una taxonomía `convocatoria` con 50 términos que mezcla estado, tipología, curso y área, separados con listas de exclusión de IDs a mano | `evt_type` (tipología), `evt_course` (curso), `evt_area` (área). El estado **se deriva de las fechas**, no es un término |
| El área es un rol, y ningún rol de área tiene capacidades de escritura | El área es un término de `evt_area` asignado al usuario, por sitio, en la opción de usuario `evt_area` (ADR-0054); los permisos los decide un único guardián |
| `post_parent` lo fija un snippet leyendo `$_POST` sin comprobar nada | `Domain/EventInput` valida y `Access/EventAccess` autoriza |

**Las inscripciones también se sustituyen**, y es lo último que quedaba fuera:
el formulario es un núcleo fijo más unas pocas preguntas por evento (ADR-0031),
una inscripción es un `evt_registration` colgado del evento (ADR-0032) y elegir
taller tiene aforo duro y cambio hasta el cierre (ADR-0033); cada persona
puede elegir varios talleres, sin repetir taller ni solaparse (ADR-0050), en
lista, por franjas o en cuadrante según diga el evento (ADR-0060), y elegir es
obligatorio mientras queden plazas salvo que el evento lo haga opcional
(ADR-0062). Al
inscribirse llega un correo con el enlace personal (ADR-0051), la organización
puede inscribir a alguien (ADR-0052) y la asistencia se marca con un QR por
punto de control (ADR-0053). **No se lee nada del gestor de formularios
anterior** ni se añade dependencia de él: las inscripciones de los eventos ya
celebrados se importaron una sola vez como `evt_registration` al sitio nuevo,
con un importador que no se versiona (ADR-0045, adenda).

La pestaña «Participantes» **pregunta** con el filtro `evt_participants`
(ADR-0027), y quien contesta de serie es el propio aplicativo con sus
`evt_registration` (`Registrations::participants()`, ADR-0032). El filtro se
queda como costura: un despliegue puede sumar filas de otra fuente desde un
snippet, y esas filas son de solo lectura. Lo que sí es del aplicativo —el
filtro de búsqueda y la exportación a CSV— es puro y se prueba sin WordPress.
En el wp-env y en Playground, `scripts/seed-demo.php` crea inscripciones de
verdad en el evento de demostración, que son las que se corrigen y se borran.

---

## Mapa del repositorio

| Ruta | Contenido |
|------|-----------|
| `src/Evt/` | Aplicativo (fuente; `make bundle`) |
| `src/Evt/load-order.php` | Orden de carga: lista única, la usan bootstrap y el bundler |
| `src/Evt/bootstrap.php` | Define `EVT_SRC_DIR`, recorre la lista y llama `App::boot()` |
| `build/pack-snippet.php` | Empaquetador `src/Evt/` → bundle |
| `snippets/` | Snippets sueltos + bundle generado; sync a Code Snippets |
| `scripts/` | Aprovisionamiento (`wp eval-file` / Playground) |
| `scripts/lib/snippet-sync.php` | Librería de sincronización con Code Snippets |
| `scripts/mu-plugins/` | mu-plugin solo de desarrollo |
| `tests/` | PHPUnit sobre un WordPress vivo; `tests/js/`, Vitest para los guiones de `assets/js` |
| `docs/arquitectura.md` | Cómo está hecho: qué sustituye, modelo de datos, roles, comandos y cobertura. El README remite ahí |
| `docs/adr/`, `docs/sdd/` | ADR y SDD |
| `assets/css/`, `assets/js/` | Hojas y guiones propios; viajan en línea dentro del bundle |
| `.agents/skills/` | Skills de agentes (`.claude/skills/` lleva una copia; `make skills-sync`) |
| `CHANGELOG.md` | Versión y cambios; `make bundle` lee de ahí el `@version` |
| `.env.dist` | Plantilla de configuración de despliegue (copiar a `.env`); la lee `npm run snippets` |
| `blueprint.json` / `blueprint-local.json` | Playground remoto / local |
| `.wp-env.json` / `Makefile` | Docker / comandos |
| `.local/` | Descargas de producción. **Ignorado. No lo abras ni lo cites en un commit** |

### Anatomía de `src/Evt/`

Todo son `final class` con métodos `static` —la única que extiende algo es
`PublicFront/ExitSignal`, una excepción—. Sin contenedor de inyección, sin
interfaces, sin factorías, sin capa de servicios: es lo que permite
concatenarlo en un fichero. El orden de carga es el de `load-order.php`; aquí
van agrupados por carpeta.

```
src/Evt/
├── load-order.php                 Lista única y ordenada
├── bootstrap.php                  EVT_SRC_DIR + require de la lista + App::boot()
├── App.php                        Idempotente. Registra CPT, taxonomías y el register() de cada módulo
│
├── Meta/                          Claves de meta y su registro (tipo, sanitize, auth_callback)
│   ├── EventMetaKeys.php          Del evento y sus secciones; listas cerradas (tipos de sección, estados)
│   ├── EventMetaRegistration.php  register_post_meta de evt_event
│   ├── ProgrammeMetaKeys.php      De ponentes y actividades, y los tipos de actividad
│   ├── ProgrammeMetaRegistration.php  register_post_meta de evt_speaker y evt_activity
│   ├── RegistrationMetaKeys.php   De la inscripción (evt_reg_*) y de la inscripción del evento (evt_signup_*, evt_workshop_*, evt_attendance_points, evt_consent_*); los cinco tipos de pregunta
│   └── RegistrationMetaRegistration.php  register_post_meta de evt_registration y de esos ajustes
│
├── Domain/                        Reglas puras, sin WordPress
│   ├── DateRange.php              Un intervalo de días escrito en castellano
│   ├── EventInput.php             Valida y normaliza el alta/edición de un evento
│   ├── EventState.php             Estado derivado de las fechas: próximo | abierto | finalizado
│   ├── ActivityInput.php          Valida el alta/edición de ponentes y actividades
│   ├── RegistrationInput.php      Valida el núcleo fijo de la inscripción (ADR-0031)
│   ├── SignupQuestions.php        Las preguntas de cada evento y sus respuestas
│   └── WorkshopChoice.php         Cuántos talleres, sin repetir taller ni solaparse (ADR-0050); por franjas y un solo día (ADR-0060); obligatorio mientras se pueda (ADR-0062)
│
├── Access/EventAccess.php         Único guardián: quién abre y edita qué, acotado por ámbito (map_meta_cap)
│
├── PostType/                      Los cuatro tipos de contenido
│   ├── EventPostType.php          evt_event jerárquico + reparto de capacidades
│   ├── SpeakerPostType.php        evt_speaker
│   ├── ActivityPostType.php       evt_activity
│   └── RegistrationPostType.php   evt_registration, cerrado: sin escritorio, REST ni archivo (ADR-0032)
├── Taxonomy/EventTaxonomies.php   evt_area, evt_type, evt_course
│
├── Centre/                        Catálogo externo de centros, cacheado (ADR-0037)
│   ├── CentreCatalogue.php        La copia local
│   ├── CentreCatalogueSync.php    La sincronización con manifiesto y SHA-256
│   └── CentreCatalog.php          Contesta a los filtros evt_centres y evt_centre_types desde la copia local (ADR-0061)
│
├── PublicFront/                   Todo lo que se pinta fuera del escritorio
│   ├── ExitSignal.php             Sustituye a exit() en los tests
│   ├── Assets.php                 La hoja y el guion propios, en línea dentro del bundle; detecta Bootstrap
│   ├── Fonts.php                  Las tipografías que pide una página de evento
│   ├── Shell.php                  El armazón común de las pantallas del aplicativo
│   ├── SectionIcons.php           Los dibujos de los iconos de sección
│   ├── EditLock.php               El bloqueo de edición nativo de WordPress (ADR-0023)
│   ├── CodeEditor.php             El editor de código de WordPress, para el CSS y el JS a medida
│   ├── CustomCode.php             Imprime el CSS y el JS a medida en la página pública
│   ├── EventList.php              «Mis eventos»: lo que cada cual gestiona, con filtros y recuentos
│   ├── Programme.php              Ponentes y actividades de un evento: leer y escribir
│   ├── Participants.php           Inscritos: el filtro evt_participants, la búsqueda y el CSV
│   ├── Registrations.php          Inscripciones: guardar, leer, corregir, borrar y tomar plaza de taller
│   ├── CentreTypes.php            Los tipos de centro que admite un evento, tal como los nombra el catálogo (ADR-0061)
│   ├── RegistrationFiles.php      Documentos de una inscripción: fuera de la biblioteca de medios (ADR-0036)
│   ├── Captcha.php                ALTCHA para la inscripción sin sesión (ADR-0040)
│   ├── WorkshopRule.php           Si elegir taller es obligatorio en un evento, y cuándo a una elección le falta alguno (ADR-0062)
│   ├── SignupForm.php             El formulario público de inscripción y su envío
│   ├── SignupMail.php             El único sitio que manda correo: la confirmación con el enlace (ADR-0051)
│   ├── Attendance.php             Asistencia: puntos con QR, marcas a mano, CSV y hoja de firmas (ADR-0053)
│   ├── EventWorkspace.php         El taller de un evento: decide qué se ve y procesa cada envío
│   ├── PageForm.php               El formulario de una sección del evento
│   ├── EventLayout.php            El documento HTML entero de la página pública (ADR-0022)
│   ├── EventView.php              La vista pública del evento y de cada sección
│   ├── ContactMap.php             El mapa de la página de contacto, con Leaflet (ADR-0046)
│   ├── Home.php                   La entrada del aplicativo
│   ├── Timeline.php               La línea del tiempo pública de eventos (ADR-0041)
│   ├── Block/                     Los bloques de la página pública
│   │   ├── ContentBlock.php       contenido
│   │   ├── PosterBlock.php        cartel
│   │   ├── ProgrammeBlock.php     ponentes y programa, en sus secciones
│   │   ├── ProgrammeGrid.php      No es un bloque: la parrilla de la sección `programa`, por franjas (ADR-0064)
│   │   ├── SectionsBlock.php      secciones (las tarjetas de la portada)
│   │   ├── SignupBlock.php        inscripcion
│   │   ├── SponsorsBlock.php      logos
│   │   └── WorkshopTimetable.php  No es un bloque: el horario de talleres del de inscripción, por franjas o en cuadrante (ADR-0060)
│   └── View/                      Solo pintan lo que ya decidió su modelo
│       ├── EventListView.php      «Eventos»
│       ├── EventWorkspaceView.php El taller del evento
│       ├── PanelParts.php         Piezas comunes de los paneles: acciones de fila, papelera de fichas
│       ├── EventSectionsPanel.php     «Secciones»
│       ├── EventDataPanel.php         «Datos»
│       ├── EventAppearancePanel.php   «Apariencia»
│       ├── EventCodePanel.php         «Código»
│       ├── EventSpeakersPanel.php     «Ponentes»
│       ├── EventProgrammePanel.php    «Programa» (la parrilla y los talleres)
│       ├── EventSignupPanel.php       «Formulario y plazos»
│       ├── EventParticipantsPanel.php «Participantes»
│       ├── EventAttendancePanel.php   «Asistencia»
│       ├── PageFormView.php       El formulario de una sección
│       ├── EventChrome.php        Cabecera, navegación, separador y pie de la página pública (filtro evt_chrome)
│       └── TimelineView.php       La línea del tiempo
│
└── Admin/                         Escritorio de WordPress
    ├── EventAdmin.php             Columnas, filtro por ámbito y acotado del listado
    ├── Settings.php               Ajustes y diagnóstico (capacidad evt_manage_app)
    └── Backup.php                 GET /evt/v1/backup: los datos del aplicativo, antes de desplegar
```

Ni una capa más. Si crees que hace falta otra, escribe la ADR primero.

---

## Qué comando ejecutar

| Situación | Comando |
|-----------|---------|
| Primera vez | `make install && make up` |
| Cambio en `src/Evt/` | `make bundle && make sync-snippets` (+ `make lint` / `make test`) |
| Cambio en un snippet suelto | `make sync-snippets` |
| Tras `make bundle`, con wp-env arrancado | `make snippet-check` (los snippets sobreviven al guardado de Code Snippets) |
| Un test concreto | `make test FILE=tests/unit/test-event-access.php` o `make test FILTER=nombre_del_metodo` |
| Cambio en un guion de `assets/js/` | `make test-js` (Vitest y jsdom; la cobertura queda en `artifacts/coverage-js/`) |
| Cambio en una confirmación o en `assets/js/evt-app.js` | `make test-browser` (los tres escalones: SweetAlert2, `confirm()` y sin JavaScript) |
| Ver la cobertura | `make coverage` (reinicia wp-env con Xdebug) |
| Medir el rendimiento o comparar dos ramas | `make profile` y `make profile-compare A=main B=mi-rama` (SPX; skill `profiler`) |
| Entorno raro | `make clean` |
| Empezar de cero | `make destroy && make up` |
| Probar sin Docker | `make playground` |
| Antes de commit/PR | `make check` |
| Comprobar el código como lo revisaría WordPress.org | `make check-plugin` (errores **y avisos**) |
| Ver cómo queda todo después de un cambio | `make capturas` — y en cada PR sale solo, comentado |
| Publicar una versión | `make release` (tras cerrar el bloque del CHANGELOG) |
| Llevar un snippet al sitio de destino | `npm run snippets -- …`, siguiendo la skill `wp-code-snippets`: `list` → `diff` → `pull` → `push --dry-run` → `npm run backup` → `push --yes` solo con aprobación expresa |
| Copiar los datos del sitio de destino | `npm run backup` (ver [Antes de desplegar](#antes-de-desplegar-copia-de-los-datos)) |

### Antes de desplegar: copia de los datos

El `pull` del snippet guarda el **código**; los **datos** —opciones `evt_*`,
términos de las tres taxonomías, los cuatro tipos de contenido en cualquier
estado, papelera incluida, con sus metadatos, y las opciones de usuario
`evt_*`— los guarda `npm run backup`. Pide `GET /evt/v1/backup`
(`Admin/Backup`, solo `manage_options`) con las credenciales del `.env` y lo
escribe en `.local/backups/datos-AAAAMMDD-HHMM.json`.

**Antes de cualquier `push --yes`** se ejecuta `npm run backup` y se comprueba
que el fichero existe y que los recuentos que imprime tienen sentido. Si falla,
no se despliega. Los documentos de las inscripciones (ADR-0036) son ficheros en
disco y no van en esa copia.

Excepción única: la versión que trae el endpoint. Hasta que esté desplegada,
`npm run backup` da 404 y ese primer despliegue se respalda, como hasta ahora,
con el `pull` del snippet.

Sitio local: <http://localhost:8798> (`admin` / `password`). Tests en el 8799.

---

## Cuando quien te dirige no viene de desarrollo

Parte del equipo trabaja en este repositorio **a través de un agente**, sin
experiencia previa en desarrollo. Para esa persona está
[`docs/desarrollo-para-empezar.md`](docs/desarrollo-para-empezar.md): instalación
en macOS y en Windows, `git pull` antes de empezar, `make install` / `make up`,
el ciclo rama → `make check` → `gh pr create` → **revisión de otra persona**, y
qué mirar cuando algo falla.

Si es tu caso, dos consecuencias para ti:

- **Explica en castellano llano qué has tocado y por qué**, y qué tiene que ver
  en pantalla para comprobarlo. Un resumen que solo entiende quien ya sabe no
  sirve de nada.
- **No propongas ni ejecutes nada que se salte la revisión**: ni `push` a
  `main`, ni fusionar el PR, ni desactivar una comprobación para que `make
  check` pase. Si `make check` está en rojo, se arregla; no se rodea.

---

## Añadir código al aplicativo

**¿Clase o función suelta?** Dominio de eventos → `src/Evt/` (acaba inlineado
en el bundle). Helpers que otros snippets puedan usar por su cuenta → un
`snippets/*.php` propio con su cabecero `Snippet Name: EVT — …`. El bundle
llama a los sueltos con `function_exists()`: si el snippet no está desplegado,
degrada en silencio, no peta. Los roles son el caso canónico:
`snippets/roles-and-profiles.php` **no entra en el bundle**.

**Fichero nuevo en `src/Evt/`** → añádelo a `src/Evt/load-order.php`, después
de todo lo que extienda o implemente. Es la única lista; `make bundle` falla si
un fichero de `src/Evt/` no está en ella. Sin esa guarda, el fichero
simplemente no llegaría a producción, en silencio.

**El primer fichero del load-order** tiene que abrir con `namespace`: ahí es
donde el bundler inyecta la guarda `EVT_BUNDLE_LOADED`, que evita que el
segundo `eval()` de Code Snippets muera con «Cannot redeclare class». Es una
constante y no un `class_exists()` a propósito: PHP resuelve pronto las clases
sin padre y `App` ya existiría en la primera pasada. Dentro de esa guarda el
bundler escribe además un `class_exists( '…', false )` por cada clase del
bundle: no es código para PHP sino para el validador de Code Snippets 4, que
sin eso guarda el snippet **desactivado**
([ADR-0063](docs/adr/ADR-0063-el-bundle-nombra-sus-clases-para-el-validador-de-code-snippets.md)).

**El bundle sale sin comentarios**: el empaquetador se los quita con el
analizador léxico de PHP —no con expresiones regulares— para que el snippet sea
más pequeño y manejable en el editor de Code Snippets. Los comentarios se leen
en `src/Evt/`, que es donde están enteros. La **cabecera no se toca**: de ella
salen el nombre, el ámbito y la prioridad del snippet, y el `@version` que mira
`make release`.

**Al bundle solo lo miran sus propios tests** (`tests/unit/test-bundle.php`):
`tests/bootstrap.php` carga los módulos de `src/Evt/` y se salta `*.bundle.php`. Por eso `make bundle` hace `php -l` del
resultado — un `declare(strict_types=1)` es legal por fichero y **fatal** al
concatenar. Por eso también está prohibido.

**Permisos**: toda decisión de «puede o no puede» pasa por
`Access/EventAccess`. Esconder algo en el listado con `pre_get_posts` **no es
protegerlo**: quedan abiertos el enlace directo a `post.php?post=N`, la edición
rápida, la REST API y las acciones en bloque. La capa que protege es
`map_meta_cap`. Se hacen las dos, en ese orden de importancia.

**Verlo funcionando:** `make bundle && make sync-snippets` y recarga
<http://localhost:8798/wp-admin/edit.php?post_type=evt_event>.

---

## Convenciones

- **Idiomas:** ver [más abajo](#idiomas); en corto, identificadores en
  **inglés** y todo lo que lee una persona en **castellano**.
- **Prefijo:** `evt_` / `EVT_`; namespace `Evt`; snippets `EVT — …`.
- **Estilo:** WPCS (`wp-coding-standards/wpcs`, `<rule ref="WordPress">`),
  tabuladores, Yoda conditions, escape de salida. `make lint` / `make fix`.
  Cubre `src/`, `snippets/`, `scripts/`, `tests/` **y `build/`**; en `build/` se
  apagan solo las reglas que exigen `WP_Filesystem`, porque esos guiones corren
  desde la línea de órdenes y ahí no hay WordPress.
- **`declare(strict_types=1)` está prohibido** (ver arriba).
- **Aplicativo:** editar solo `src/Evt/`; no editar a mano
  `snippets/*.bundle.php` (regenerar con `make bundle`).
- **Librerías de terceros:** en producción desde **jsDelivr con SRI**
  (`cdn.jsdelivr.net/npm/<paquete>@<versión>/…`, con `integrity` y
  `crossorigin`); en desarrollo y en los tests desde **`node_modules`**, que el
  mu-plugin reescribe. Van en `package.json` con la versión **exacta**, y esa
  versión es la misma en los tres sitios: `package.json`, la URL y el `$ver` del
  encolado. **Nunca se inlinean en el bundle.** El CDN **no** es un problema en
  este proyecto: es el camino
  ([ADR-0015](docs/adr/ADR-0015-librerias-de-terceros-desde-cdn-con-sri.md)).
- **Workflows:** `make check` compila el JavaScript de `github-script`, que va
  dentro de una cadena YAML y que si no nadie mira hasta que el job corre. **No**
  valida las expresiones `${{ … }}`: un `if` que lea un contexto inexistente
  —`secrets`, por ejemplo— es YAML válido, pasa aquí, y GitHub rechaza el fichero
  entero al recibirlo: rojo a los cero segundos y sin un job que abrir. Eso solo
  lo dice GitHub.
- **`main` está protegida** por una regla de rama de GitHub
  ([ADR-0034](docs/adr/ADR-0034-main-solo-se-mezcla-con-revision-y-ci-en-verde.md)):
  solo se mezcla por PR con una aprobación y con los checks `lint` y `test` de
  `ci.yml` en verde. Si esos jobs cambian de nombre, hay que cambiar también la
  regla, o ningún PR se podrá mezclar. Por eso mismo `ci.yml` corre en todos
  los PR, también en los de solo documentación.
- **Scripts de `scripts/`:** idempotentes, **sin `WP_CLI`** (corren también
  bajo Playground), raíz con `dirname( __DIR__ )`, y lanzan `RuntimeException`
  cuando algo falla, para que `make provision` se caiga en vez de seguir a
  medias.
- **Listas cerradas en código, no en taxonomía:** los tipos de sección
  (`programa`, `ponentes`, `inscripcion`, `multimedia`, `contacto`,
  `actividades`, `encuesta`, `participacion`, `preguntas`, `directo`, `otra`) y
  los estados viven en `Meta/EventMetaKeys.php`, y los cinco tipos de pregunta
  de la inscripción —`check`, `one`, `many`, `text`, `file`— en
  `Meta/RegistrationMetaKeys.php`. La lección de `convocatoria` es que una
  taxonomía abierta acaba mezclando cuatro ejes.

### Idiomas

Qué va en cada idioma. Si algo no está en esta tabla, va en castellano: es lo
que lee una persona.

| Qué | Idioma |
|--|--|
| Identificadores que se llaman: clases, métodos, funciones, nombres de fichero | **inglés** |
| Variables y parámetros locales | **inglés** |
| Slugs, claves de meta y sus valores, roles, opciones y hooks | **inglés** |
| Nombres de test | **inglés** (son funciones) |
| Docblocks (`/** … */`) | **inglés** |
| Comentarios sueltos (`// …`) | **castellano** si explican una regla del dominio o una decisión; inglés si son puramente técnicos |
| Cadenas de la interfaz, etiquetas, mensajes de error y avisos | **castellano** |
| ADR, SDD, requisitos, planes, `CHANGELOG`, `README`, este fichero | **castellano** |
| Mensajes de commit, títulos y descripciones de PR | **castellano** |
| `Makefile`: `help` y comentarios | **castellano** |
| URL de las páginas | **castellano** |

**La raya está entre lo que lee una máquina y lo que lee una persona**: en
inglés los slugs de los tipos de contenido y de las taxonomías, las claves de
meta y sus valores (`evt_section_type`, `programa`), los roles
(`evt_organiser`), las opciones, los hooks y las clases que los reflejan. En
castellano las cadenas, las etiquetas, los rótulos de rol y las URL de las
páginas, que se comparten y se teclean.

Los términos de `evt_area`, `evt_type` y `evt_course` son **datos**, no
identificadores: sus nombres van en castellano y sus slugs, como los escriba
quien los cree.

**Por qué los comentarios del dominio van en castellano:** quien los lee
—persona o agente— tiene que enlazarlos con el requisito y con la cadena que
sale en pantalla, y ambos están en castellano. Los docblocks no: describen la
API, sus etiquetas ya son inglesas y las revisa WPCS.

---

## Política ADR/SDD

Toda decisión no trivial de IA se registra en `docs/adr/` o `docs/sdd/` con
`ai_assistance` (tool, model). Plantillas e índices en esos directorios; el ID
es `max(existentes) + 1`, con ceros a la izquierda, y nunca se reutiliza.

Una ADR aceptada **no se reescribe**: se le añade una `## Adenda — AAAA-MM-DD`,
o se crea una ADR nueva con `supersedes` / `superseded_by` y se actualiza
`registro.md`.

La raya está en **publicado**. Mientras una ADR no haya salido del repositorio
—sin commit, sin enlace compartido— no es todavía la dirección de nadie y se
corrige en su propio texto; ahí es donde se consolida y se renumera. En cuanto
hay commit, el identificador y el texto se congelan y toda corrección es adenda
o ADR nueva.

Evidencia antes que preferencia: cada afirmación técnica lleva su fuente
verificable (ruta del repo con línea, documentación oficial, experimento
reproducible, PR o ADR previa). Los contras se escriben con la misma dureza
que los pros.

---

## Este repositorio se publica en abierto

Va a ser **software libre**, así que **nada de lo que se versiona puede decir
de quién es el despliegue, dónde está, qué infraestructura usa ni cómo era por
dentro el sistema que se sustituye**
([ADR-0030](docs/adr/ADR-0030-el-repositorio-se-publica-sin-nada-de-nadie.md)).

Lo que **no** se escribe en `src/`, `docs/`, `scripts/`, `tests/`, `README.md`
ni en este fichero:

| Qué | Dónde va |
|---|---|
| URL de analítica, de avisos de cookies o de servicios de una organización, y sus identificadores | Configuración: el filtro `evt_chrome`, vacío por defecto |
| El nombre, el escudo, el rótulo o los enlaces legales de una organización | Lo mismo |
| El nombre de la red, del sitio o del subsitio de destino | El `.env`, que no se sube. `.env.dist` los trae **vacíos** |
| Cómo era la instalación anterior por dentro: sus formularios, vistas, campos, fragmentos de código y sus números | `.local/`, que está en el `.gitignore` |
| Cuánta gente hay, en qué áreas y con qué rol | `.local/`, o se escribe la decisión sin la cifra |
| El nombre de otro repositorio del equipo, sus rutas, sus opciones o sus prefijos | `.local/`. **Son privados**: citarlos publica código de otro |
| Rutas absolutas de un portátil | En ningún sitio |

**La razón de una decisión se queda; el dato que la sostenía puede irse.** Se
puede escribir por qué se eligió algo sin publicar el inventario de una
instalación ajena. Vale igual para el argumento de autoridad: «se hace así en
tal repositorio» no es una razón, es una cita —**y además privada**—; lo que
convence es el motivo, escrito entero aquí. Cuando una ADR se apoye en una medición, se dice que está
medida y se deja el material en `.local/`.

**Se comprueba**, no se confía: `make check-public` recorre lo que git
versionaría y falla con el motivo escrito. Si añade una regla nueva, añádala
también a `scripts/check-public.mjs`: esa lista es donde vive lo aprendido.

---

## Reglas duras

- **No convertir el repo en plugin de producción.** Ni cabecera, ni
  `readme.txt`, ni hooks de activación, ni rutas de plugin.
- **Código del aplicativo en `src/Evt/`** → bundle → Code Snippets. No dejar
  cambios solo en el admin de Snippets.
- **Nada de `declare(strict_types=1)`.**
- **No tocar nada del WordPress de producción.** Este repositorio es de solo
  escritura hacia dentro: lo que se escribe, se escribe aquí.
- **No versionar ni citar `.local/`**: son datos personales reales y el mapa
  del sistema anterior.
- **Nada de ninguna organización concreta en lo que se versiona** (ADR-0030):
  ni marca, ni infraestructura, ni destino de despliegue. `make check-public`.
- `evt_registration` **sí** se registra: una inscripción es un contenido que
  cuelga de su evento (ADR-0032). `evt_session` **no**: elegir taller es el ID
  de la actividad guardado en la inscripción, no un tipo de contenido (ADR-0033).
- **Un documento aportado en una inscripción NO es un adjunto de WordPress**
  (ADR-0036): no se llama a `wp_insert_attachment()`, `media_handle_upload()`
  ni `media_handle_sideload()`, no se guardan IDs de adjunto y **no se
  instalan filtros** para esconder la biblioteca de medios, la REST de medios
  ni las páginas de adjunto. Vive en `PublicFront/RegistrationFiles`, con
  nombre físico opaco y descarga autorizada por `EventAccess::can_open()` o
  por el testigo de la inscripción. Los assets editoriales del evento —cartel,
  logo, fotos de ponentes— siguen siendo adjuntos normales, con su URL pública.
- El mu-plugin de `scripts/mu-plugins/` es solo desarrollo.
- Diffs pequeños y enfocados. No inventar ficheros que nadie ha pedido.

---

## Definición de hecho

1. `make lint` sin errores.
2. `make test` sin fallos, y `make check-plugin` sin errores de Plugin Check.
3. `make bundle` genera un bundle que pasa `php -l`, y `make snippet-check`
   pasa con el entorno arrancado.
4. `make up` / provisión OK (<http://localhost:8798>, `admin` / `password`).
5. Docs actualizadas si aplica; ADR/SDD con `ai_assistance` si hubo decisión.

---

## Referencia de herramientas

- `make help` y el `Makefile` son la referencia de targets.
- wp-env: **Code Snippets + WPFront User Role Editor + SQL Buddy**
  (ningún gestor de formularios). Puertos `8798` / `8799`.
- El destino en producción **puede ser un subsitio de un multisitio**, a
  diferencia del entorno local, que es un sitio único. Cualquier cosa que
  construya el nombre de una tabla o invoque `wp eval-file` sin `--url=` merece
  una mirada antes de darla por buena.

---

## Skills (`.agents/skills/`)

Viven en:

- `.agents/skills/` — GitHub Copilot, Codex, Cursor y el resto de agentes que
  comparten esa ruta
- `.claude/skills/` — Claude Code

Las copias canónicas viven en `.agents/skills/`, y `.claude/skills/` lleva una
**copia** de cada una. Copia y no enlace porque **en Windows los enlaces
simbólicos no funcionan** sin habilitarlos a mano, y `gh skill` tampoco enlaza.
Las dos carpetas se igualan con `make skills-sync`, y `make check` falla si
difieren.

**Las que hay hoy** —todas de terceros y verbatim, con su índice y su origen en
[`.agents/skills/README.md`](.agents/skills/README.md)—:

| Para | Skills |
|---|---|
| Seguridad | `wp-plugin-security`, `github-actions-hardening` |
| WordPress | `wp-plugin-development`, `wp-performance`, `wp-wpcli-and-ops`, `wp-project-triage`, `wp-playground`, `blueprint` |
| Pruebas | `playwright-cli` |
| Despliegue | `wp-code-snippets` |
| Propias | `changelog` — el bloque de versión y `make release`; `profiler` — rendimiento con SPX |

Skills propias: créalas en `.agents/skills/<nombre>/` y ejecuta
`make skills-sync`. Las de terceros, instálalas solo para Copilot y sincroniza
igual:

```bash
gh skill add WordPress/agent-skills wp-performance --agent github-copilot
gh skill update --all
make skills-sync
```

`gh skill` mete la procedencia en el frontmatter del `SKILL.md`. No instales
`--agent claude-code` ni `--agent grok` en este repo: escribirían en
`.claude/skills/` por su cuenta y la canónica dejaría de ser la de `.agents/`. Las de terceros van
**verbatim**: no las reformatees, divergir de upstream complica
`gh skill update`.

### Compatibilidad de skills

Las skills genéricas de WordPress orientan la implementación, pero este
repositorio **no es un plugin distribuible**. La arquitectura del repositorio
siempre prevalece sobre las recomendaciones de una skill:

- No crear un fichero bootstrap de plugin ni cabeceras de plugin ni
  `readme.txt`.
- El código del aplicativo pertenece a `src/Evt/`.
- Los artefactos de producción son Code Snippets generados con `make bundle`.
- No introducir hooks de activación/desactivación de plugin.
- No asumir rutas o URL relativas a un plugin (`plugin_dir_path()`,
  `plugin_dir_url()`, `plugins_url()`, `register_activation_hook()`).

`wp-plugin-development` se usa para **patrones de desarrollo WordPress**
(hooks, CPT, admin, shortcodes, capabilities, enqueue), no para packaging ni
estructura de plugin.
