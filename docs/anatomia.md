# Anatomía de `src/Evt/`

Qué hace cada fichero del aplicativo. Las reglas para tocarlo están en [AGENTS.md](../AGENTS.md).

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
├── Access/SiteRest.php            Lo del aplicativo que no cuentan las rutas REST del sitio: cuentas, oEmbed y búsqueda (ADR-0066)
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
    └── Settings.php               Ajustes y diagnóstico (capacidad evt_manage_app)
```
