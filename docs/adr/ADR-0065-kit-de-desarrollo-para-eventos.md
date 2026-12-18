---
id: ADR-0065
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

# ADR-0065. El kit de desarrollo empaqueta y sincroniza Eventos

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
roles, `Evt\App`, cinco shortcodes y el segundo guardado de los cuatro snippets.
`evt_speaker_list` está reservado en `Shell` y aún no registra una pantalla.
Le siguen los roles, el vocabulario, las páginas y la demo. `scripts/check-provision.mjs`
verifica el orden y qué pasos deben interrumpir el proceso.

Se mantiene `EVT_BUNDLE_LOADED` tras el primer namespace. Cada declaración
lleva ahora su propio `class_exists( …, false )`, como comprueba
`tests/unit/test-bundle.php`. En seis consultas de `CentreCatalogueSync` y
`Registrations` se interpola `$wpdb->options` sin llaves para que el
empaquetador acepte las consultas. La primera comparación de la versión
0.3.2 está en `git diff 9959245 b7a5531 -- snippets/ src/Evt/`. Al incorporar
[la versión 0.3.3](https://github.com/ateeducacion/wp-eventos/commit/d991ca4dcdb400bff14a1a77a8384aac55f0e11a)
se repitió la comparación con la nueva dirección del evento y el CSS de
las tarjetas. Para reproducirla, genere el bundle con `make bundle` y examine
`git diff d991ca4 -- snippets/ src/Evt/ assets/`.
Se conservan ámbito, prioridad y versión. Cambian la orden de regeneración de
la descripción, los espacios del generador y las guardas de las 75 clases.
Los recursos se comparan byte a byte con `assets/` en PHPUnit.

El borrador ensaya el [commit del kit](https://github.com/ateeducacion/wp-snippet-app-kit/commit/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b).
`make check-kit` verifica la referencia de Composer, la del workflow y la
del ZIP de Playground. Con `wp-env-checks: true`, CI ejecuta `make check-wp-env`
entre `make up` y `make coverage` en el mismo entorno. Eventos reserva el nombre
`evt-eventos` para el plugin temporal y usa `check-plugin` del kit.
La [primera ejecución en GitHub](https://github.com/ateeducacion/wp-eventos/actions/runs/50235693081/job/154936040515)
agotó los 256 MiB de PHP al tokenizar el bundle con Plugin Check 2.2.0.
Solo el proceso que realiza ese análisis dispone de 1024 MiB.
El análisis rechaza avisos, errores e informes ilegibles. Los 31 casos del
[guion anterior](https://github.com/ateeducacion/wp-eventos/blob/0a40554affea065fe9d0e3268027499ad8b23cf8/tests/shell/test-check-plugin-report.sh)
dieron el mismo resultado con el veredicto compartido. El kit cubre el proceso
y los informes en [PluginCheckTest y PluginReportTest](https://github.com/ateeducacion/wp-snippet-app-kit/tree/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b/tests/Make).
`summary` exige el éxito del
workflow del kit, las comprobaciones propias con Chromium, el informe PHPMD
y la verificación de ambos artefactos de cobertura. Cuando hay token y la
ejecución no procede de un fork, también exige el envío de ambos informes
a Codecov. `codecov.yml` conserva sus objetivos del 90 %.

El workflow `phpmd.yml` genera SARIF y guarda el artefacto `phpmd-results`
con permisos de lectura en cada PR, en `main` y semanalmente. Otro runner
efímero de GitHub recibe el informe sin descargar el código del PR. El envío
a Code Scanning sigue siendo opcional y conserva la categoría
`.github/workflows/phpmd.yml:PHPMD` para comparar con la rama base.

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
[Unit/Dev](https://github.com/ateeducacion/wp-snippet-app-kit/tree/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b/tests/Unit/Dev)
y [WordPress](https://github.com/ateeducacion/wp-snippet-app-kit/tree/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b/tests/WordPress).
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
