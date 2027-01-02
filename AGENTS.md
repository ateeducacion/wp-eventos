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

Cada pieza del sistema anterior —formularios, vistas, la taxonomía `convocatoria`, las inscripciones— tiene
su sustituto y su motivo en [docs/arquitectura.md](docs/arquitectura.md#en-una-línea-cada-cosa). Léelo antes
de proponer otro modelo de datos: evita repetir los errores de entonces. **No se lee nada del gestor de
formularios anterior** ni se añade dependencia de él.

---

## Mapa del repositorio

| Ruta | Contenido |
|------|-----------|
| `src/Evt/` | Aplicativo (fuente; `make bundle`) |
| `src/Evt/load-order.php` | Orden de carga: lista única, la usan bootstrap y el bundler |
| `src/Evt/bootstrap.php` | Define `EVT_SRC_DIR`, recorre la lista y llama `App::boot()` |
| `snippet-app.json` | Manifiesto del kit de desarrollo para generar el bundle y verificar las activaciones |
| `snippets/` | Snippets sueltos + bundle generado; sync a Code Snippets |
| `scripts/` | Aprovisionamiento (`wp eval-file` / Playground) |
| `vendor/bin/snippet-app` | CLI del kit que instalan las dependencias de desarrollo de Composer |
| `scripts/mu-plugins/` | mu-plugin solo de desarrollo |
| `tests/` | PHPUnit sobre un WordPress vivo; `tests/js/`, Vitest para los guiones de `assets/js` |
| `docs/arquitectura.md` | Cómo está hecho: qué sustituye, modelo de datos, roles, comandos y cobertura. El README remite ahí |
| `docs/convenciones.md`, `docs/anatomia.md` | Idiomas, ADR y CI; qué hace cada fichero de `src/Evt/` |
| `docs/adr/`, `docs/sdd/` | ADR y SDD |
| `assets/css/`, `assets/js/` | Hojas y guiones propios; viajan en línea dentro del bundle |
| `.agents/skills/` | Skills de agentes (`.claude/skills/` lleva una copia; `make skills-sync`) |
| `CHANGELOG.md` | Versión y cambios; `make bundle` lee de ahí el `@version` |
| `.env.dist` | Plantilla de configuración de despliegue (copiar a `.env`); la lee `npm run snippets` |
| `blueprint.json` / `blueprint-local.json` | Playground remoto / local |
| `.wp-env.json` / `Makefile` | Docker / comandos |
| `.local/` | Descargas de producción. **Ignorado. No lo abras ni lo cites en un commit** |

### Anatomía de `src/Evt/`

Todo son `final class` con métodos `static`, sin contenedor de inyección, interfaces, factorías ni capa de
servicios: es lo que permite concatenarlo en un fichero. Qué hace cada fichero está en
[docs/anatomia.md](docs/anatomia.md): léelo para saber dónde va un cambio, y actualízalo al añadir, mover
o quitar un fichero de `src/Evt/`.

Ni una capa más. Si crees que hace falta otra, escribe la ADR primero.

---

## Qué comando ejecutar

| Situación | Comando |
|-----------|---------|
| Primera vez | `make install && make up` |
| Cambio en `src/Evt/` | `make bundle && make sync-snippets` (+ `make lint` / `make test`) |
| Cambio en un snippet suelto | `make sync-snippets` |
| Tras `make bundle`, con wp-env arrancado | `make check-snippets` (los snippets sobreviven al guardado de Code Snippets) |
| Un test concreto | `make test FILE=tests/unit/test-event-access.php` o `make test FILTER=nombre_del_metodo` |
| Cambio en un guion de `assets/js/` | `make test-js` (Vitest y jsdom; la cobertura queda en `artifacts/coverage-js/`) |
| Cambio en una confirmación o en `assets/js/evt-app.js` | `make test-browser` (los tres escalones: SweetAlert2, `confirm()` y sin JavaScript) |
| Ver la cobertura | `make coverage` (reinicia wp-env con Xdebug) |
| Medir el rendimiento o comparar dos ramas | `make profile` y `make profile-compare A=main B=mi-rama` (SPX; skill `profiler`) |
| Entorno raro | `make clean` |
| Empezar de cero | `make destroy && make up` |
| Probar sin Docker | `make playground` |
| Antes de commit/PR | `make check` |
| Validar Composer, el workflow, Playground, el manifiesto, el bundle y las skills | `make check-kit` |
| Comprobar el código como lo revisaría WordPress.org | `make check-plugin` (errores **y avisos**) |
| Ver cómo queda todo después de un cambio | `make capturas` y el artefacto `capturas` de GitHub Actions |
| Publicar una versión | `make release` (tras cerrar el bloque del CHANGELOG) |
| Copiar los datos antes de desplegar | `npm run backup`: los deja en `.local/backups/`, que no se versiona. Solo lee. El sitio necesita una vez el snippet «Copia de datos (solo lectura)», que viene en el paquete del cliente |
| Llevar un snippet al sitio de destino | `npm run backup` y después `npm run snippets -- …`, siguiendo la skill `wp-code-snippets`: `list` → `pull` → `diff` con la versión desplegada, que dice el `@version` del bundle que hay en el sitio y se saca con `git show vX.Y.Z:snippets/…` (si no coincide, parar: alguien lo ha editado en el sitio) → `diff` con la nueva → `push --dry-run` → `push --yes` solo con aprobación expresa → comprobar `active`, `code_error` y que la web responde |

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

**El primer fichero del load-order** abre con `namespace`. El kit inserta
`EVT_BUNDLE_LOADED` tras él para evitar el segundo arranque y rodea cada
clase de su propia guarda `class_exists( …, false )`. Tras `make bundle`,
`make sync-snippets` comprueba la activación en otra petición de WordPress
([ADR-0067](docs/adr/ADR-0067-kit-de-desarrollo-para-eventos.md)).
Para actualizar el kit sigue la [guía](docs/arquitectura.md#actualizar-el-kit).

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
  Cubre `src/`, `snippets/`, `scripts/` y `tests/`.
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
- **Workflows, CI y protección de `main`:** lee [docs/convenciones.md](docs/convenciones.md#workflows-y-ci)
  antes de tocar `.github/workflows/`. `main` solo recibe PR con el CI en verde.

### Idiomas

**Lo que lee una máquina, en inglés; lo que lee una persona, en castellano.** En inglés: clases, métodos,
variables, ficheros, slugs, claves de meta y sus valores, roles, opciones, hooks, tests y docblocks. En
castellano: la interfaz, los mensajes, las URL de las páginas, la documentación, los commits y los PR, y
los comentarios que explican una regla del dominio. La tabla completa está en
[docs/convenciones.md](docs/convenciones.md#idiomas).

---

## Política ADR/SDD

Toda decisión no trivial de IA se registra en `docs/adr/` o `docs/sdd/` con `ai_assistance` (tool, model)
y una fuente verificable para cada afirmación técnica. El ID es `max(existentes) + 1` y nunca se reutiliza.
Una ADR con commit **no se reescribe**: adenda, o ADR nueva con `supersedes` / `superseded_by` y
`registro.md` al día. El detalle está en [docs/convenciones.md](docs/convenciones.md#política-adrsdd).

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
3. `make bundle` genera un bundle que pasa `php -l`, y `make check-snippets`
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

El kit aporta nueve skills compartidas con sus licencias. Eventos mantiene
`changelog`, `profiler` y la copia de terceros `wp-project-triage` en
`.agents/skills/`. `make skills-sync` sincroniza ambos destinos y `make
check-skills` comprueba las copias. Consulta [el índice y la procedencia](.agents/skills/README.md).

| Para | Skills |
|---|---|
| Seguridad | `wp-plugin-security`, `github-actions-hardening` |
| WordPress | `wp-plugin-development`, `wp-performance`, `wp-wpcli-and-ops`, `wp-project-triage`, `wp-playground`, `blueprint` |
| Pruebas | `playwright-cli` |
| Despliegue | `wp-code-snippets` |
| Propias | `changelog` — el bloque de versión y `make release`; `profiler` — rendimiento con SPX |

Crea las skills propias en `.agents/skills/<nombre>/` y ejecuta
`make skills-sync`. Para las compartidas, actualiza el kit. Conserva el
contenido y la licencia originales de cada skill de terceros.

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
