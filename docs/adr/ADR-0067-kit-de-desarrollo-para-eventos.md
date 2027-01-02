---
id: ADR-0067
title: "El kit de desarrollo empaqueta y sincroniza Eventos"
status: Propuesta
date: 2026-12-18
related:
  issues: []
  prs: []
  sdds: []
  adrs: [ADR-0001, ADR-0002, ADR-0011, ADR-0034, ADR-0063]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Codex"
  model: "GPT-6"
---

# ADR-0067. El kit de desarrollo empaqueta y sincroniza Eventos

## Estado

Propuesta

## Contexto

En `99592453096330f5d72b8f5888f27fb47d07835c`, `build/pack-snippet.php`,
`scripts/lib/snippet-sync.php` y los dos guiones de `wp eval-file` mantenían
localmente el empaquetado y la sincronización. El
[kit v1.0.0](https://github.com/ateeducacion/wp-snippet-app-kit/tree/v1.0.0)
ya ofrece ambas operaciones, los estándares y el arranque de PHPUnit.
La [ADR-0002](ADR-0002-sincronizacion-snippets-eval-file.md) mantiene la
sincronización mediante la API de Code Snippets.

## Problema

¿Cómo compartir estas herramientas sin cambiar lo que se pega en WordPress,
el orden de provisión o la comprobación de cada activación?

## Factores de decisión

- El bundle incorpora los recursos propios y debe sobrevivir a una segunda
  evaluación (pruebas en `tests/unit/test-bundle.php`).
- La provisión necesita otra petición para comprobar el código recién activado.
  Las páginas dependen de los shortcodes y la demo del vocabulario.
- El código del PR necesita ejecutar WordPress y Chromium. Escribir en
  `capturas` y actualizar una descripción requiere permisos adicionales.
  Ambas operaciones compartían el mismo proceso de CI en `9959245`.

## Alternativas consideradas

### Mantener las copias

Evita coordinar versiones con el kit. Obliga a repetir cada corrección del
validador y de la sincronización en los consumidores.

### Instalar el kit para desarrollo y conservar las operaciones propias

Exige Composer para generar el bundle y para abrir el Playground local.
Permite probar los mismos comandos en el entorno de desarrollo y en CI
sin cargar el kit al ejecutar el snippet desplegado.

## Decisión

`composer.json` incorpora el kit en `require-dev`. `snippet-app.json` define el
bundle, su cabecera, los recursos, el montaje, los puertos y las comprobaciones.
El `Makefile` incluye `make/common.mk` del kit. La sincronización comprueba
en otra petición cuatro tipos de contenido, tres taxonomías, la función de
roles, `Evt\App` y el segundo guardado de los cuatro snippets. Le siguen los
roles, el vocabulario, las páginas y la demo. `scripts/check-provision.mjs`
verifica el orden y qué pasos deben interrumpir el proceso.

Se mantiene `EVT_BUNDLE_LOADED` tras el primer namespace. Cada declaración
lleva ahora su propio `class_exists( …, false )`, como comprueba
`tests/unit/test-bundle.php`. En seis consultas de `CentreCatalogueSync` y
`Registrations` se interpola `$wpdb->options` sin llaves para que el
empaquetador acepte las consultas. Para reproducir la comparación, genere el
bundle con `make bundle` y examine `git diff 9959245 -- snippets/ src/Evt/`.
Se conservan ámbito, prioridad y versión. Cambian la orden de regeneración de
la descripción, los espacios del generador y las guardas de las 75 clases.
Los recursos se comparan byte a byte con `assets/` en PHPUnit.

El workflow reutilizable ejecuta `make up` y después `make coverage`.
Con la versión 1.0.0, CI antepone `check-plugin` a `coverage` en el mismo
entorno. El análisis rechaza avisos, errores e informes ilegibles
(`tests/shell/test-check-plugin-report.sh`). `summary` exige el éxito del
workflow y de las comprobaciones de Eventos, incluidos ambos artefactos de
cobertura y las pruebas de navegador. El envío a Codecov queda separado.
`codecov.yml` conserva sus objetivos del 90 %.

El workflow de capturas ejecuta el PR con permisos de lectura. El de publicación
se ejecuta en otra máquina de GitHub, usa los scripts de la base y solo recibe
el informe como datos. `scripts/gallery.cjs` verifica la asociación del PR,
las rutas, los tamaños, la estructura de los bloques PNG y sus CRC. El texto se
escapa y se vuelve a leer la descripción antes de cambiar la galería. Al cerrar
el PR, se retira su directorio. `tests/scripts/gallery.test.cjs` prueba este
comportamiento contra un repositorio efímero.

## Consecuencias

### Positivas

Las pruebas de sincronización compartidas cubren las decisiones de actualización,
bloqueo, reactivación y huellas en
[Unit/Dev](https://github.com/ateeducacion/wp-snippet-app-kit/tree/v1.0.0/tests/Unit/Dev)
y [WordPress](https://github.com/ateeducacion/wp-snippet-app-kit/tree/v1.0.0/tests/WordPress).
Eventos conserva sus pruebas de autorización, inscripción y avisos de correo
interceptados mediante `pre_wp_mail` en `tests/unit/test-signup-return.php`.

### Negativas

Hay que coordinar el lock de Composer, la referencia del workflow y el archivo
del Playground remoto al actualizar el kit. La publicación y la limpieza solo
se activan cuando su workflow existe en la rama predeterminada. Validar la
estructura de una imagen no garantiza que sus píxeles sean los esperados.

### Neutras

Para esta migración se propone sustituir `lint` y `test` en la protección de
`main` por `summary` y conservar la aprobación de otra persona. El PR no cambia
esa regla ni publica una versión.

## Adenda — 2026-12-18: comprobaciones del kit y comparación de las dos versiones

Esta adenda actualiza la propuesta de `13df465` en el
[PR de migración](https://github.com/ateeducacion/wp-eventos/pull/173).

### Qué se comparó

El comando de la propuesta correspondía a Eventos 0.3.2. Para aislar los
cambios de la migración en cada versión, use las dos comparaciones siguientes.

| Eventos | Comando | Bundle de partida | Bundle con el kit |
|---|---|---:|---:|
| [0.3.2](https://github.com/ateeducacion/wp-eventos/actions/runs/50243454536) | `git diff 9959245 b7a5531 -- snippets/ src/Evt/ assets/` | 942 232 B | 942 800 B |
| [0.3.3](https://github.com/ateeducacion/wp-eventos/actions/runs/50294621642) | `git diff d991ca4 0a40554 -- snippets/ src/Evt/ assets/` | 944 465 B | 945 033 B |

La segunda base incorpora el [cambio de las direcciones de los eventos y
las tarjetas](https://github.com/ateeducacion/wp-eventos/pull/174). Los
cuatro snippets de `0a40554` se conservan byte a byte con la nueva revisión
del kit. Para comprobarlo, ejecute `make bundle` dos veces y, tras cada una,
`git diff --exit-code 0a40554 -- snippets/`.

### Qué cambia en el borrador

- Se ensaya el [commit integrado del kit](https://github.com/ateeducacion/wp-snippet-app-kit/commit/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b).
  `make check-kit` verifica que la restricción de Composer, el lock, la
  instalación, el workflow y el ZIP del Playground identifican el mismo
  commit (`Makefile:4-7`, `.github/workflows/ci.yml:20-24,51`).
  Para pasar a una versión publicada, véase la
  [guía de actualización](../arquitectura.md#actualizar-el-kit).
- La comprobación de la activación incluye los cinco shortcodes de las
  páginas existentes (`snippet-app.json:67-73`). `Shell` reserva
  `evt_speaker_list`, pero la provisión omite la pantalla mientras ese
  shortcode no esté registrado (`src/Evt/PublicFront/Shell.php:57-63`,
  `scripts/setup-pages.php:76-96`).
- Con `wp-env-checks: true`, el [workflow del kit](https://github.com/ateeducacion/wp-snippet-app-kit/blob/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b/.github/workflows/app-ci.yml#L183-L195)
  ejecuta `make check-wp-env` entre `make up` y `make coverage`. Se retira la
  dependencia temporal de `coverage`. Eventos reserva `evt-eventos` para
  el plugin y delega el análisis en `check-plugin` (`Makefile:4,87`).
  La [primera ejecución](https://github.com/ateeducacion/wp-eventos/actions/runs/50235693081/job/154936040515)
  agotó los 256 MiB de PHP al tokenizar el bundle con Plugin Check 2.2.0.
  El [guion compartido](https://github.com/ateeducacion/wp-snippet-app-kit/blob/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b/make/check-plugin.sh#L80-L85)
  concede 1024 MiB solo al analizador.
- El [guion de pruebas anterior](https://github.com/ateeducacion/wp-eventos/blob/0a40554affea065fe9d0e3268027499ad8b23cf8/tests/shell/test-check-plugin-report.sh)
  dio los mismos resultados en sus 31 casos al sustituir la ruta del
  veredicto por `vendor/ateeducacion/wp-snippet-app-kit/scripts/check-plugin-report.php`.
  Se retiran de Eventos las copias de la receta, el envoltorio, el
  veredicto y las pruebas de Plugin Check.
  El kit cubre el análisis y los informes en
  [PluginCheckTest y PluginReportTest](https://github.com/ateeducacion/wp-snippet-app-kit/tree/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b/tests/Make).
- Se corrige la afirmación sobre Codecov. `summary` exige el éxito de
  `ci`, `checks`, `phpmd` y `coverage`, incluidas las pruebas de Chromium,
  la generación de SARIF y la verificación de los dos informes de cobertura.
  Las dos subidas a Codecov son obligatorias cuando hay token y la ejecución
  no procede de un fork (`.github/workflows/ci.yml:70-146`). La
  [adenda de ADR-0011](ADR-0011-ci-y-politica-de-pruebas.md) detalla las
  condiciones de publicación de los informes.

`ai_assistance: { tool: "Codex", model: "GPT-6" }`

## Adenda — 2026-12-18 (2): identificadores cortos en Plugin Check

El borrador fija [la corrección del kit #85](https://github.com/ateeducacion/wp-snippet-app-kit/pull/85)
en Composer, el workflow y el ZIP de Playground. La
[prueba del commit `d0bbc6b0`](https://github.com/ateeducacion/wp-snippet-app-kit/actions/runs/50324613159)
completó las tres comprobaciones. El kit añade «Snippets - » al nombre
visible del envoltorio temporal para cumplir el mínimo de Plugin Check.
Eventos conserva el identificador `evt-eventos` y la política de avisos
(`Makefile:4,87`).

`ai_assistance: { tool: "Codex", model: "GPT-6" }`

## Adenda — 2027-01-02: regla de `main` y publicación

El cambio propuesto en «Neutras» ya está aplicado: la regla de `main` exige
`summary` y conserva la aprobación de otra persona
([ADR-0034](ADR-0034-main-solo-se-mezcla-con-revision-y-ci-en-verde.md)). La
migración se publicó en la 0.3.8.

`ai_assistance: { tool: "Claude Code", model: "claude-opus-5-6" }`
