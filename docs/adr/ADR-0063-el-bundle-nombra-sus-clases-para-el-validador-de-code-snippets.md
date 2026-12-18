---
id: ADR-0063
title: "El bundle nombra sus clases dentro de la guarda, para el validador de Code Snippets 4"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0002, ADR-0035]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0063: El bundle nombra sus clases dentro de la guarda, para el validador de Code Snippets 4

## Estado

Propuesta

## Contexto

Code Snippets, al **guardar un snippet activo**, comprueba su código en la
misma petición en la que ya lo ejecutó: `save_snippet()` llama a
`test_snippet_code()` y, si esta deja un error, guarda el snippet
**desactivado** (`php/snippet-ops.php` del plugin). Para el bundle eso es todo
el aplicativo apagado: sin tipos de contenido, las páginas de los eventos dan
404.

`test_snippet_code()` hace dos cosas, en este orden:

1. Pasa un **validador estático** por los tokens del código, que busca clases
   y funciones que ya existan.
2. Si no encuentra nada, **evalúa** el código otra vez.

Contra lo segundo el bundle ya tenía su guarda: la constante
`EVT_BUNDLE_LOADED`, puesta detrás del primer `namespace`, hace que la segunda
evaluación salga sin declarar nada (`build/pack-snippet.php`). Es una
constante y no un `class_exists()` porque PHP resuelve pronto las clases sin
padre, y `App` ya existiría en la primera pasada.

Contra lo primero no hacía falta nada, por una casualidad: hasta la serie 3
el validador comparaba el nombre **corto** de la clase con
`get_declared_classes()`, que guarda los nombres **completos**; una clase con
espacio de nombres no coincidía nunca (`php/class-validator.php`,
`check_duplicate_identifier()`, leído en la 3.8.2 y en la 3.9.6). En la serie 4
el validador sigue los `namespace` y compara el nombre completo, en minúsculas
(`php/Utils/Validator.php`, leído en la 4.2.0). Con el bundle ya cargado,
**todas** sus clases son duplicadas: el validador contesta «Cannot redeclare
class EventMetaKeys.» en la primera, no se llega a evaluar nada —la constante
ni se entera— y el snippet se guarda desactivado.

Se vio porque `make snippet-check` salió en rojo: el entorno local instala la
última versión estable del plugin, y había pasado a la 4.2.0. El CI no corría
esa comprobación.

## Problema

El bundle tiene que **sobrevivir al guardado** con el validador viejo y con el
nuevo, sin renunciar a la guarda por constante y sin que desplegar pase a ser
«desactivar, subir y volver a activar».

La única excepción que el validador entiende, en las dos series, es un
`class_exists( '…' )` o `function_exists( '…' )` escrito en el código antes de
la declaración: apunta ese nombre —uno por llamada, leído tal cual está
escrito— y deja de considerarlo duplicado.

## Alternativas consideradas

### Opción A: fijar en el entorno local una versión antigua del plugin

- A favor: `make snippet-check` vuelve a verde sin tocar el bundle.
- En contra: esconde el fallo. El día que el sitio de destino actualice el
  plugin, el siguiente despliegue apaga el aplicativo.

### Opción B: cambiar la guarda por `class_exists( App )`

- A favor: es la forma que el validador reconoce.
- En contra: exime a **una** clase, y hay setenta y tantas. Y devuelve el
  problema que la constante resolvía: `App` existe ya al compilar, y el bundle
  saldría antes de arrancar nada en la primera pasada.

### Opción C: envolver cada clase en `if ( ! class_exists( … ) ) { … }`

- A favor: es la forma de excepción que el validador reconoce, y no deja
  código sin efecto.
- En contra: una declaración condicional se resuelve al ejecutarse y no al
  compilar, así que cambia cuándo existe cada clase de las setenta; el
  empaquetador tendría que reescribir cada unidad, y lo que se despliega
  dejaría de ser el código que se prueba.

### Opción D: desplegar desactivando antes y activando después

- A favor: no toca el bundle.
- En contra: tres escrituras donde había una, con el aplicativo apagado entre
  la primera y la última. Y no arregla el caso de quien pulse «Guardar» en el
  editor del plugin.

### Opción E: nombrar cada clase, una vez, dentro de la guarda

El empaquetador escribe un `class_exists( 'Nombre\Completo', false );` por
cada clase que declara el bundle, dentro del `if` de la constante, antes de su
`return`.

- A favor: la guarda sigue siendo la constante; las llamadas solo se ejecutan
  en la segunda pasada, que es justo cuando son verdad; el código de las
  clases no se toca.
- En contra: es escribir código **para un analizador**, no para PHP.

## Decisión

**Opción E.**

- **Dónde.** Dentro de `if ( \defined( 'EVT_BUNDLE_LOADED' ) ) { … return; }`.
  En una petición normal esa rama no se ejecuta; al guardar, se ejecuta una
  vez y no hace nada. Va antes de la primera clase, que es lo que el validador
  necesita: lee el código de arriba abajo.
- **Con qué forma**, que no es de estilo sino lo que el validador lee:
  `class_exists` **sin barra delante** —busca la palabra suelta; con la barra
  es otro token y no la ve—, el nombre entre comillas simples y con **barras
  simples** —lee la cadena como está escrita, sin interpretarla— y `false` de
  segundo argumento, para no despertar ningún cargador automático.
- **De dónde sale la lista.** Del analizador léxico, unidad a unidad, en
  `evt_declared_classes()` (`build/pack-snippet.php`): `Foo::class` y
  `new class` llevan la palabra y no declaran nada. Si la guarda se queda sin
  su lista, `make bundle` falla.
- **Cómo se vigila.** `tests/unit/test-bundle.php` comprueba que cada clase
  cargada de `src/Evt/` está nombrada, y ni una más. Y `ci.yml` corre
  `make snippet-check` después de aprovisionar, contra el plugin que se acabe
  de instalar.

## Consecuencias

### Positivas

- El mismo bundle pasa el guardado en las dos series. Comprobado con el plugin
  real en la 4.2.0 (`make snippet-check`) y pasando el bundle, con sus clases
  ya declaradas, por los validadores de la 3.8.2 y la 3.9.6.
- Desplegar sigue siendo una escritura.
- El siguiente cambio del validador se verá en el CI de un PR cualquiera, no
  al desplegar.

### Negativas

- **Depende de un detalle de implementación de otro**: cómo reconoce el
  validador una excepción no es una interfaz documentada. Ya cambió una vez
  sin aviso y puede volver a cambiar.
- **Apaga el validador para esas clases.** Si el bundle declarase dos veces
  una clase suya, Code Snippets ya no lo diría; lo diría PHP, con un error
  fatal. Lo cubre que los tests cargan `src/Evt/` unidad a unidad.
- El bundle crece unos 5 KB, y abre con setenta y tantas líneas que no hacen
  nada.
- **El CI solo prueba la versión que instala**, la última estable. Un sitio de
  destino con otra versión del plugin no queda cubierto por él: para esta
  decisión se leyeron los validadores de las dos series a mano.
- Un snippet suelto que declare clases con espacio de nombres tendría el mismo
  problema; hoy ninguno lo hace.

## Referencias

- `build/pack-snippet.php` — `evt_declared_classes()` y la guarda.
- `scripts/snippet-check.php` — la comprobación, que usa
  `Code_Snippets\test_snippet_code()`.
- `tests/unit/test-bundle.php` —
  `test_the_guard_names_every_class_of_the_bundle()`.
- `.github/workflows/ci.yml` — el paso que corre `make snippet-check`.
- Code Snippets, `php/snippet-ops.php` (`test_snippet_code()`,
  `save_snippet()`), `php/class-validator.php` (3.8.2, 3.9.6) y
  `php/Utils/Validator.php` (4.2.0): `check_duplicate_identifier()` y
  `validate()`.
- [ADR-0002](ADR-0002-sincronizacion-snippets-eval-file.md),
  [ADR-0035](ADR-0035-sincronizacion-de-snippets-por-contenido.md).

## Adenda propuesta el 2026-12-18

El kit conserva la guarda temprana `EVT_BUNDLE_LOADED` y coloca cada `class_exists` junto a la declaración correspondiente. El test del bundle comprueba los nombres a partir de las clases que carga `src/Evt/`.
Véase la [ADR-0065](ADR-0065-kit-de-desarrollo-para-eventos.md).

`ai_assistance: { tool: "Codex", model: "GPT-6" }`
