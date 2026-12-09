---
id: ADR-0061
title: "Un evento puede admitir solo unos tipos de centro, y el tipo lo dice el catálogo"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0031, ADR-0037, ADR-0039, ADR-0052]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0061: Un evento puede admitir solo unos tipos de centro, y el tipo lo dice el catálogo

## Estado

Propuesta

## Contexto

En la inscripción el centro **nunca se teclea**: se elige de un catálogo
([ADR-0031](ADR-0031-el-formulario-de-inscripcion-es-nucleo-fijo-mas-preguntas.md))
que el aplicativo pregunta con el filtro `evt_centres` y que, de serie,
contesta una copia local de un catálogo externo
([ADR-0037](ADR-0037-el-catalogo-de-centros-es-externo-y-se-cachea-localmente.md)).
Esa copia guarda de cada centro algo más que el nombre: entre otras cosas su
**tipo** (`type`), tal como lo publica el catálogo
(`src/Evt/Centre/CentreCatalogueSync.php`, donde se normaliza cada registro).
Hasta ahora ese dato no se usaba para nada.

Al preparar un evento real, la organización pidió que solo pudieran inscribirse
los centros de unas etapas: en el desplegable sobraban todos los demás, y nada
impedía que se apuntara alguien de un centro al que el evento no va dirigido.

## Problema

Hace falta que un evento pueda decir **a qué tipos de centro va dirigido**, que
el formulario no ofrezca los demás y que el servidor rechace el envío que se
los salte, sin que el aplicativo se invente una clasificación de centros que no
es suya.

## Alternativas consideradas

### Opción A: una pregunta más del evento

«¿De qué tipo es su centro?», con las preguntas por evento que ya existen.

- A favor: no hay que escribir nada.
- En contra: pregunta lo que el catálogo ya sabe, y deja la respuesta en manos
  de quien se inscribe. No quita ningún centro del desplegable ni rechaza nada:
  solo permite filtrar después, a mano, a quien no debió inscribirse.

### Opción B: una lista de centros admitidos, uno a uno

- A favor: es exacta; admite «estos doce centros».
- En contra: con un catálogo de más de mil centros, marcar uno a uno todos los
  de una etapa es una tarde de trabajo por evento y una lista que se queda
  vieja cuando el catálogo cambia. Lo que se pidió es una clase de centros, no
  una lista.

### Opción C: una lista cerrada de tipos, escrita en el código

Como los tipos de sección o los tipos de pregunta.

- A favor: los valores serían conocidos, se podrían traducir y probar.
- En contra: los tipos de centro **no son del aplicativo**. Son un dato del
  catálogo, como los términos de `evt_area` son datos y no identificadores. Una
  lista en el código se desajusta el día que el catálogo añade un tipo, y
  obliga a publicar una versión para algo que es configuración de otro.

### Opción D: los tipos que traiga el catálogo, a marcar en cada evento

El evento guarda qué tipos admite; el panel ofrece los que tengan los centros
del catálogo en ese momento.

- A favor: no hay clasificación propia que mantener; lo que se marca es lo que
  el catálogo dice.
- En contra: los tipos son texto libre de un tercero. Si el catálogo cambia la
  forma de escribir uno, lo guardado en el evento deja de coincidir.

### De dónde sale el tipo: leer la copia local o preguntarlo

`Registrations` no conoce la copia local: pregunta los centros con
`evt_centres`, y un despliegue puede contestar ese filtro desde otra fuente.
Si el tipo se leyera directamente de la copia local, ese despliegue no podría
usar el límite, o lo usaría con tipos de centros que no son los suyos.

## Decisión

**Opción D, y el tipo se pregunta con un filtro, igual que los centros.**

- **El ajuste.** La meta `evt_signup_centre_types` del evento guarda los tipos
  admitidos, separados por comas; vacía, se admite cualquier centro, que es
  como estaba (`src/Evt/Meta/RegistrationMetaKeys.php`). En «Formulario y
  plazos», dentro de «Inscripción», hay una casilla por tipo
  (`src/Evt/PublicFront/View/EventSignupPanel.php`, `centre_types()`). Si nadie
  dice el tipo de ningún centro, el ajuste no se enseña.
- **El tipo de cada centro** se pregunta con el filtro `evt_centre_types`, que
  devuelve un mapa de código de centro a tipo
  (`src/Evt/PublicFront/CentreTypes.php`, que es donde vive toda la regla). De serie contesta la copia local
  (`src/Evt/Centre/CentreCatalog.php`, `provide_types()`), con el mismo
  contrato que `provide_centres()`: si alguien contestó antes, manda ese.
- **Qué ve quien se inscribe.** `Registrations::centres( $evento )` devuelve
  solo los centros de los tipos admitidos (`CentreTypes::admitted()`); el
  desplegable lleva debajo «Este evento es solo para centros de tipo…». A
  quien su cuenta trae un centro de otro tipo no se le enseña el formulario:
  se le dice por qué no puede inscribirse
  (`src/Evt/PublicFront/Block/SignupBlock.php`, `html()`).
- **Qué hace el servidor.** `SignupForm::signup()` rechaza el envío con un
  centro del catálogo que no es de un tipo admitido, antes de validar nada más
  y con el motivo escrito (`CentreTypes::refusal()`). Esconder el centro en el
  desplegable no es protegerlo.
- **Un centro sin tipo no es de ningún tipo.** Con el límite puesto, el centro
  del que nadie dice el tipo no se admite. Si con eso no queda ninguno, el
  formulario lo dice en lugar de enseñar un desplegable vacío.
- **La organización no está limitada.** Inscribir a alguien desde
  «Participantes» ([ADR-0052](ADR-0052-la-organizacion-inscribe-a-una-persona.md))
  sigue usando el catálogo entero: el límite es sobre quién se apunta solo, y
  la excepción la decide quien organiza.

## Consecuencias

### Positivas

- El desplegable de un evento dirigido a unas etapas pasa de todo el catálogo a
  los centros que le tocan.
- No hay una clasificación de centros propia que mantener ni que publicar.
- Un despliegue que contesta `evt_centres` desde otra fuente puede usar el
  límite contestando también `evt_centre_types`.
- Los eventos que no marcan nada siguen exactamente como estaban.

### Negativas

- **El límite vale lo que vale la identidad de quien se inscribe.** Con sesión
  y el centro en la cuenta, se cumple. En la inscripción pública sin sesión
  ([ADR-0039](ADR-0039-inscribirse-pide-sesion-salvo-que-el-evento-la-abra.md))
  el centro lo elige la persona: quien no es de un centro admitido puede elegir
  uno que sí lo sea. Ahí el límite ordena el desplegable, no comprueba nada.
- **Los tipos son texto de un tercero.** Si el catálogo reescribe un tipo, el
  que el evento tenía guardado deja de coincidir con ningún centro y esos
  centros dejan de poder inscribirse, sin aviso. El panel sigue enseñando el
  tipo guardado, para poder desmarcarlo, pero nadie avisa de que ya no existe.
- **Fallar cerrado tiene coste**: si el catálogo deja de traer tipos, un evento
  con el límite puesto no admite a nadie hasta que alguien lo quite.
- Cambiar el límite **no revisa las inscripciones ya hechas**: quien se
  inscribió antes sigue inscrito.
- Quien sustituya el catálogo tiene ahora **dos filtros** que contestar, y nada
  comprueba que los dos hablen de los mismos centros.
- Un tipo no puede llevar comas: la coma es lo que los separa al guardarlos, y
  la que venga se cambia por un espacio.

## Referencias

- `src/Evt/Meta/RegistrationMetaKeys.php` — `SIGNUP_CENTRE_TYPES`.
- `src/Evt/Meta/RegistrationMetaRegistration.php` — `sanitize_centre_types()`.
- `src/Evt/Centre/CentreCatalog.php` — `provide_types()`.
- `src/Evt/PublicFront/CentreTypes.php` — `of_event()`, `options()`,
  `admitted()`, `text()`, `refusal()`.
- `src/Evt/PublicFront/Registrations.php` — `centres()`.
- `src/Evt/PublicFront/SignupForm.php` — `signup()`.
- `src/Evt/PublicFront/Block/SignupBlock.php` — `html()`, `centre()`.
- `src/Evt/PublicFront/View/EventSignupPanel.php` — `centre_types()`.
- `tests/unit/test-signup-form.php`, `tests/unit/test-centres.php` y
  `tests/unit/test-event-workspace.php`.
- [ADR-0031](ADR-0031-el-formulario-de-inscripcion-es-nucleo-fijo-mas-preguntas.md),
  [ADR-0037](ADR-0037-el-catalogo-de-centros-es-externo-y-se-cachea-localmente.md),
  [ADR-0039](ADR-0039-inscribirse-pide-sesion-salvo-que-el-evento-la-abra.md),
  [ADR-0052](ADR-0052-la-organizacion-inscribe-a-una-persona.md).
