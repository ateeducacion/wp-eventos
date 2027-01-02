# Cómo está hecho el aplicativo de eventos

Lo que el [README](../README.md) no cuenta para no ser largo: qué sustituye,
dónde está el código, el modelo de datos, los roles, los comandos y la
política de cobertura. Las reglas para trabajar en el repositorio —convenciones,
idiomas, qué no se publica— están en [AGENTS.md](../AGENTS.md).

## Qué viene a sustituir

Explica casi todas las decisiones de diseño, así que conviene decirlo sin
adornos.

Hoy cada evento es un **formulario enorme** cuya acción «Crear Página» genera
una `page` jerárquica por cada sección. El contenido de esas páginas no lo
escribe nadie: lo interpola **una vista del gestor de formularios llena de
condicionales anidados**, un motor de plantillas dentro de un campo de texto,
sin control de versiones, sin tests y sin forma de revisar un cambio. La
jerarquía del sitio depende de un fragmento de código pegado a mano que lee
`post_parent` de `$_POST` sin comprobar nada.

Alrededor de eso:

- Páginas **sin convención de slugs**, la firma de la creación manual.
- **Una sola taxonomía**, `convocatoria`, que mezcla cuatro ejes distintos
  —estado, tipología, curso escolar y área organizadora— y que se separa con
  listas de exclusión de IDs mantenidas a mano.
- **El área modelada como rol**: cada área nueva es un rol nuevo, ningún rol
  sabe expresar «los eventos de esta área» y ninguno tiene capacidades de
  escritura, porque las áreas no editan WordPress: rellenan el formulario.

El aplicativo se lleva a `src/Evt/` **la estructura**:

| Hoy | En el aplicativo |
|---|---|
| `page` jerárquica creada por un formulario | `evt_event` **jerárquico**: la raíz es el evento y las hijas, sus secciones. Mismo árbol, **mismas URL** (ADR-0042) |
| Una vista con el contenido interpolado | Código en `src/Evt/`, con tests y con diff |
| El tipo de página, un campo del formulario | La meta `evt_section_type`, con lista cerrada en PHP |
| `convocatoria`, cuatro ejes en una taxonomía | `evt_area` (ámbito), `evt_type` (tipología), `evt_course` (curso). El estado **se deriva de las fechas** |
| El área como rol | Un término de `evt_area` en el perfil de la persona, y un único guardián de permisos |
| `post_parent` leído de `$_POST` | `Domain/EventInput` valida y `Access/EventAccess` autoriza |
| Las inscripciones en el gestor de formularios | `evt_registration`, colgada del evento: un núcleo fijo más unas pocas preguntas por evento (ADR-0031, ADR-0032), y elegir taller con aforo duro (ADR-0033) |

El aplicativo no lee el gestor de formularios. Las inscripciones de los
eventos ya celebrados se importaron una sola vez como `evt_registration` al
sitio nuevo, con un importador que no se versiona (ADR-0045, adenda). La
pestaña «Participantes» **pregunta** con el filtro `evt_participants`
(ADR-0027) y quien contesta de serie es el propio aplicativo, con sus
inscripciones (`Registrations::participants()`); el filtro se queda como
costura para sumar filas de otra fuente desde un snippet, de solo lectura.

### En una línea cada cosa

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

## Dónde está el código

**Este repositorio no es un plugin de WordPress.** En producción solo se puede
pegar código en Code Snippets, así que el artefacto es un único fichero PHP:

| Ruta | Contenido |
|------|-----------|
| `src/Evt/` | El aplicativo, por módulos: **se edita aquí** |
| `src/Evt/load-order.php` | Orden de carga: lista única, la usan el arranque y el empaquetador |
| `snippet-app.json` | Manifiesto del kit de desarrollo para generar el bundle y provisionar WordPress |
| `snippets/` | El bundle generado (`make bundle`) y los snippets sueltos, como los roles |
| `assets/` | Hojas y guiones; viajan dentro del bundle |
| `scripts/` | Provisión idempotente (`wp eval-file` y Playground) |
| `scripts/mu-plugins/` | mu-plugin **solo de desarrollo** |
| `tests/` | PHPUnit sobre un WordPress vivo; `tests/js/`, Vitest para los guiones de `assets/js` |
| `docs/` | Requisitos, ADR, SDD y planes |
| `blueprint.json` / `blueprint-local.json` | Playground remoto / local |
| `.env.dist` | Plantilla del destino de despliegue; el `.env` no se sube (ADR-0030) |
| `.local/` | Material descargado de producción. **No se versiona**: lleva datos personales |

El ciclo es editar `src/Evt/`, `make bundle && make sync-snippets` y recargar.
El bundle no se edita a mano: se regenera.

## Modelo de datos

| Tipo de contenido | Qué es |
|---|---|
| `evt_event` | **Jerárquico**: la raíz es el evento y las hijas, sus secciones (programa, ponentes, inscripción, contacto…), con el tipo en `evt_section_type` |
| `evt_speaker` | Ponente o persona comunicadora, colgada del evento |
| `evt_activity` | Actividad del programa: ponencia, mesa redonda, taller… Un taller es una actividad de tipo `taller` con plazas (`evt_activity_seats`) |
| `evt_registration` | Una inscripción, colgada del evento. Elegir taller es guardar en ella los ID de las actividades, no otro tipo de contenido. Lleva también la cuenta que la hizo, quién de la organización la creó si no fue la persona, y sus marcas de asistencia |

| Taxonomía | Eje | Ejemplos |
|---|---|---|
| `evt_area` | Ámbito organizativo jerárquico. **Es el eje de los permisos** | `ambito-1`, `subambito-1` |
| `evt_type` | Tipología | `jornadas`, `encuentro`, `congreso` |
| `evt_course` | Curso escolar | `2025-2026` |

### La inscripción, clave a clave

Todas las claves están en `src/Evt/Meta/RegistrationMetaKeys.php`, y se
registran en `Meta/RegistrationMetaRegistration.php`. Son dos grupos que no hay
que confundir: lo que cuelga de **cada inscripción** y lo que el **evento**
dice de su inscripción.

| En cada `evt_registration` | Qué guarda |
|---|---|
| `evt_reg_tax_id`, `evt_reg_name`, `evt_reg_surname`, `evt_reg_email`, `evt_reg_phone` | El núcleo fijo (ADR-0031) |
| `evt_reg_centre_code`, `evt_reg_centre` | El código oficial del centro y su nombre como foto de ese momento (ADR-0037) |
| `evt_reg_consent_version`, `evt_reg_consent_at` | Qué versión de los textos de consentimiento se aceptó y cuándo (ADR-0020) |
| `evt_reg_workshop` | Los ID de los talleres elegidos, separados por comas (ADR-0033, ADR-0050) |
| `evt_reg_answers` | Las respuestas a las preguntas del evento, en JSON por ID de pregunta |
| `evt_reg_files` | Los documentos aportados, en JSON por ID de pregunta, sin rutas ni URL (ADR-0036) |
| `evt_reg_token` | El testigo del enlace personal para volver a la inscripción (ADR-0033, ADR-0051) |
| `evt_reg_user` | La cuenta que se inscribió; 0 si no había sesión (ADR-0051) |
| `evt_reg_by` | Quién de la organización hizo la inscripción; 0 si la hizo la persona (ADR-0052) |
| `evt_reg_attendance` | Las marcas de asistencia, en JSON por punto de control: cuándo y si fue por QR o a mano (ADR-0053) |

| En el evento raíz | Qué guarda |
|---|---|
| `evt_signup_open`, `evt_signup_start`, `evt_signup_end` | Si la inscripción está abierta y su plazo, opcional |
| `evt_signup_public` | Si se puede inscribir quien no ha iniciado sesión; apagado por defecto (ADR-0039) |
| `evt_signup_centre_types` | Los tipos de centro que pueden inscribirse, separados por comas y tal como los nombra el catálogo; vacío, cualquier centro (ADR-0061) |
| `evt_signup_questions` | Las preguntas del evento, en JSON; cinco tipos: `check`, `one`, `many`, `text`, `file` |
| `evt_workshop_open`, `evt_workshop_start`, `evt_workshop_end` | El plazo propio para elegir taller |
| `evt_workshop_max`, `evt_workshop_help` | Cuántos talleres elige cada persona (uno si está vacío) y las instrucciones de encima de la lista (ADR-0050) |
| `evt_workshop_where` | Dónde se eligen los talleres: `inscripcion` (en el formulario, por defecto) o `aparte` (después, desde la inscripción hecha) (ADR-0056) |
| `evt_workshop_view` | Cómo se enseñan los talleres a quien elige: `lista` (todos seguidos, por defecto), `franjas` (una lista por franja horaria) o `cuadrante` (una fila por taller y una columna por franja) (ADR-0060) |
| `evt_workshop_one_day` | Si cada persona asiste un solo día: todos sus talleres tienen que ser del mismo (ADR-0060) |
| `evt_workshop_optional` | Si se puede enviar la inscripción sin taller. Sin marcar, elegir es obligatorio mientras a esa persona le quepa alguno (ADR-0062) |
| `evt_attendance_points` | Los puntos de control de asistencia, en JSON (ADR-0053) |
| `evt_consent_privacy`, `evt_consent_image`, `evt_consent_version` | Los dos textos de consentimiento del evento y su versión |

El `post_title` de una inscripción es una referencia, no el nombre de la
persona, y el tipo se registra cerrado: sin escritorio, sin REST, sin búsqueda
y sin archivo (`PostType/RegistrationPostType.php`, ADR-0032).

### Centros, correo, talleres y asistencia

El catálogo de centros educativos no es un tipo de contenido: es un dato
maestro externo con una copia local cacheada. La inscripción guarda el código
oficial del centro y su nombre como foto de ese momento (ADR-0037).

Con sesión, el nombre, los apellidos, el correo y el centro salen de la cuenta
de quien se inscribe —`first_name`, `last_name`, `user_email` y la meta de
usuario `codigo`— y no se pueden cambiar en el formulario: el servidor los
vuelve a poner al recibirlo. Se da por hecho que esos datos de la cuenta son
correctos. El código de centro sale en el perfil como «Código de centro»: lo
cambia administración y los demás lo ven de solo lectura (ADR-0048).

Cada evento dice cuántos talleres elige cada persona (uno, si no dice nada).
Dos actividades con **el mismo título** son sesiones del mismo taller y no se
eligen juntas, y tampoco dos que se solapen en hora (ADR-0050). El evento elige
además cómo se enseñan —en lista, por franjas horarias o en cuadrante— y si se
asiste un solo día, de modo que todos los talleres de una persona sean del
mismo (ADR-0060). Un documento de identidad se inscribe una sola vez por evento
(ADR-0051).

Al inscribirse sale un **correo en texto plano** con el enlace personal a la
inscripción, para volver a elegir o cambiar taller; si se pierde, se pide otra
vez escribiendo el correo. Con sesión no hace falta el enlace: la cuenta
encuentra su inscripción. El único sitio que manda correo es
`PublicFront/SignupMail`, con el remitente de WordPress y el filtro `evt_mail`
(ADR-0051). La organización puede inscribir a una persona desde
«Participantes», y entonces el consentimiento queda como declarado por ella
(ADR-0052).

La **asistencia** se controla con puntos —«Entrada», «Salida»…— que tienen
cada uno un QR. Quien asiste lo escanea, inicia sesión y pulsa un botón; solo
marca con el punto abierto. La organización marca a mano a quien no pudo, y
hay hoja de firmas para imprimir y exportación a CSV (ADR-0053).

Los documentos que aporta quien se inscribe **no son adjuntos de WordPress**:
se guardan aparte, con nombre opaco, y solo se descargan desde el aplicativo
(ADR-0036).

## Roles

| Rol | Quién |
|---|---|
| `editor` | El actor recomendado. Edita los eventos de su ámbito y sus descendientes, y puede compartir un evento con otros ámbitos |
| `evt_organiser` | Rol anterior, conservado para las cuentas que ya lo tienen, con el mismo acotado |
| `administrator` | Todo, en todos los ámbitos; asigna el ámbito de cada persona |

El ámbito de una persona es un término de `evt_area` en su perfil, más todos
sus descendientes. Un evento puede llevar varios ámbitos, y cualquiera de ellos
lo edita. Sin ámbito válido no se edita nada: el acotado **falla en cerrado**.
Toda decisión de «puede o no puede» pasa por `Access/EventAccess`.

El CSS a medida lo escribe el ámbito y el JavaScript solo administración: uno
cambia cómo se ve una página y el otro ejecuta código en el navegador de cada
visitante (ADR-0014).

El detalle, capacidad a capacidad: [roles-y-permisos.md](roles-y-permisos.md).

## El entorno

| Plugin | Uso |
|--------|-----|
| Code Snippets | Ejecuta el bundle y los snippets auxiliares |
| WPFront User Role Editor | Ver los roles y las capacidades `evt_*`, y cambiar de usuario para probar |
| SQL Buddy | Inspección de datos en local |

El gestor de formularios **no se instala**: nada de `src/Evt/` depende de él.

Puertos: **8798** (desarrollo, `admin` / `password`) y **8799** (tests), fuera
de los habituales para que convivan con otros entornos.

## Comandos

`make help` los lista todos. Los de cada día:

| Comando | Qué hace |
|---------|----------|
| `make install` / `make up` | Dependencias / arranca wp-env y lo provisiona |
| `make bundle && make sync-snippets` | Regenera el bundle y lo lleva a Code Snippets |
| `make seed-demo` | Rehace los datos de demostración: usuarios, eventos e inscripciones |
| `make test` | PHPUnit (admite `FILE=…` y `FILTER=…`) |
| `make test-js` | Tests unitarios de `assets/js` con Vitest; cobertura en `artifacts/coverage-js/` |
| `make test-browser` | Los tres escalones de una confirmación en un navegador real |
| `make lint` / `make fix` | PHPCS / PHPCBF |
| `make check` | Estilo, PHPMD, `make check-kit`, provisión, publicación, galería, Vitest y PHPUnit |
| `make check-kit` | Referencias del kit en Composer, el workflow y Playground, manifiesto, bundle, wp-env y skills |
| `make check-public` | Que no se versiona nada de nadie (ADR-0030); solo necesita node |
| `make check-wp-env` | Ejecuta `make check-plugin` sobre los cuatro snippets y falla con errores o avisos |
| `make check-snippets` | Verifica que cargan y sobreviven al guardado. `make sync-snippets` ya incluye esta comprobación |
| `make capturas` | Recorre las pantallas y deja `capturas/informe.html` |
| `make coverage` | Cobertura de `src/Evt` (reinicia wp-env con Xdebug) |
| `make profile` / `make profile-compare` | Perfil de rendimiento con SPX y comparación entre dos ramas |
| `make clean` / `make destroy` | Resetea el entorno / lo destruye |
| `make playground` | WordPress Playground local, sin Docker |
| `make release` | Etiqueta la versión del CHANGELOG y publica la release |
| `npm run snippets -- …` | Lleva un snippet al sitio de destino con las credenciales del `.env`; sin `--yes` no escribe |

## Actualizar el kit

Consulta la [ADR-0067](adr/ADR-0067-kit-de-desarrollo-para-eventos.md).
El kit solo se instala para desarrollo. `make install` usa el lock de Composer
y `npm ci`. En una actualización, revisa el rango de `composer.json`,
ejecuta `composer update ateeducacion/wp-snippet-app-kit --minimal-changes`
y comprueba la versión instalada con `composer show ateeducacion/wp-snippet-app-kit`.
En un borrador se puede ensayar un commit ya integrado con `dev-main#SHA`
en Composer, `app-ci.yml@SHA` en `.github/workflows/ci.yml` y
`/archive/SHA.zip` en `blueprint.json`. Sustituye `SHA` por los 64 caracteres
del mismo commit en los tres sitios. Antes de integrar la migración usa una
versión publicada que incluya esos cambios. En Composer vuelve a un rango
compatible, actualiza el lock y emplea la etiqueta instalada en el workflow
y en `/archive/refs/tags/vX.Y.Z.zip`. El Playground local lee `vendor/`.

Ejecuta `make skills-sync bundle` y revisa las licencias, la cabecera, la
versión y el diff de los cuatro snippets. Repite `make bundle` y ejecuta
`make check-kit`. Con un entorno de desarrollo reservado, ejecuta
`make up`, `make check`, `make check-wp-env` y `make test-browser`. Comprueba
que repetir `make provision` deja los cuatro snippets activos y sin cambios.

## Integración continua

`summary` reúne los controles obligatorios del kit y de Eventos. El job de
pruebas ejecuta `make check-wp-env` después de `make up` y antes de
`make coverage`. Los PR desde forks, Chromium y las capturas usan máquinas
efímeras de GitHub. Si se configura
`EVT_RUNNER` con `self-hosted`, los trabajos del kit con wp-env se serializan
por repositorio. Dedica esos puertos y contenedores a ese repositorio. El
grupo de concurrencia no coordina otras instalaciones.

El artefacto `capturas` contiene el informe HTML. Cuando el workflow de
publicación esté en `main`, otra máquina procesará su índice y publicará las
imágenes validadas en la rama `capturas`. El cierre del PR retira la galería.

## Cobertura

Los artefactos de cobertura de PHP y JavaScript son obligatorios en CI.
CI exige las dos subidas a Codecov cuando hay token y la ejecución no
procede de un fork. El objetivo del
**90 %** del parche y del proyecto se configura en [`codecov.yml`](../codecov.yml), y la decisión, en la
[ADR-0011](adr/ADR-0011-ci-y-politica-de-pruebas.md).

Los guiones de `assets/js` se miden con Vitest (`make test-js`) y su informe
sube a Codecov con el flag `js`, sumado al de PHP: el suelo cuenta los dos
(ADR-0011, adendas del 2026-09-29).

`src/Evt/App.php` no sale en el mapa del README porque está excluido de la
medición: su cuerpo corre en el arranque, antes de que PHPUnit empiece a medir,
y lo que hace se comprueba en `test-load-order.php`.
