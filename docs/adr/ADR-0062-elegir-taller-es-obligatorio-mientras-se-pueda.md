---
id: ADR-0062
title: "Elegir taller es obligatorio mientras se pueda, salvo que el evento lo haga opcional"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0033, ADR-0050, ADR-0052, ADR-0056, ADR-0060]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0062: Elegir taller es obligatorio mientras se pueda, salvo que el evento lo haga opcional

## Estado

Propuesta

## Contexto

Elegir taller tiene aforo duro y cambio hasta el cierre
([ADR-0033](ADR-0033-elegir-taller-aforo-duro-y-cambio-hasta-el-cierre.md)),
admite varios talleres por persona
([ADR-0050](ADR-0050-varios-talleres-por-persona-sin-repetir-ni-solapar.md))
y se puede enseñar en lista, por franjas o en cuadrante
([ADR-0060](ADR-0060-los-talleres-se-eligen-en-lista-por-franjas-o-en-cuadrante.md)).
En las tres formas **no elegir era una respuesta válida**: la lista de un solo
taller abría con «No elijo taller» marcado, y cada franja traía su «ninguno».

La ADR-0060 lo dejó escrito como pendiente: «Elegir taller sigue sin ser
obligatorio […] Hacerlo obligatorio pide decidir antes qué pasa cuando una
franja se llena». Al preparar un evento real la organización lo pidió: quien se
inscribe viene a los talleres, y una inscripción sin taller —casi siempre por
enviar el formulario con lo que venía marcado— es una persona a la que luego
hay que perseguir.

## Problema

Hace falta que el formulario **no deje enviar sin taller**, sin que eso
convierta un taller lleno en una inscripción imposible, y sin quitarle la
opción al evento en el que el taller es de verdad voluntario.

## Alternativas consideradas

### Opción A: seguir como estaba

- A favor: nada que escribir.
- En contra: el fallo se repite en cada evento, y se arregla a mano después.

### Opción B: obligatorio sin condiciones

El envío sin taller se rechaza siempre.

- A favor: una regla de una línea.
- En contra: cuando se acaban las plazas, **nadie más puede inscribirse**. El
  aforo del evento pasaría a ser, sin decirlo, la suma de los aforos de los
  talleres.

### Opción C: un mínimo de talleres por evento

Un número más junto a «Talleres por persona».

- A favor: dice exactamente cuántos.
- En contra: otro ajuste que casar con el máximo, con la forma de enseñarlos y
  con «un solo día»; y sigue sin contestar qué pasa cuando no quedan plazas.

### Opción D: obligatorio mientras a esa persona le quepa otro taller

No se cuenta: se prueba a añadir cada taller con plaza a lo que la persona ha
elegido, con las mismas reglas de siempre. Si alguno cabría y aún no ha
elegido los que le tocan, le falta; si no cabría ninguno, no le falta nada.

- A favor: «obligatorio» nunca es «imposible»: sin plazas, o con lo que queda
  chocando con lo suyo o siendo de otro día, la inscripción entra.
- En contra: la regla ya no se lee en una línea, y depende de las plazas que
  haya en el momento de enviar.

## Decisión

**Opción D, con un ajuste por evento para volver a hacerlo opcional.**

- **Por defecto es obligatorio, también en los eventos que ya existían.** La
  meta `evt_workshop_optional` (`src/Evt/Meta/RegistrationMetaKeys.php`) está
  escrita al revés a propósito: sin ella, se exige. En «Formulario y plazos» →
  «Elegir taller» es la casilla «Elegir taller es opcional»
  (`src/Evt/PublicFront/View/EventSignupPanel.php`).
- **Cuántos se piden** lo dice la forma de enseñarlos, no un número nuevo: en
  lista, **al menos uno** —ahí «Talleres por persona» es un tope—; por franjas
  y en cuadrante, **uno por franja hasta ese tope**
  (`src/Evt/PublicFront/WorkshopRule.php`, `error()`).
- **La regla es pura** y vive con las demás:
  `WorkshopChoice::missing()` (`src/Evt/Domain/WorkshopChoice.php`) recibe los
  talleres, lo elegido, cuántos se piden y cuáles tienen plaza, y contesta con
  `WorkshopChoice::check()`, la misma que decide si una elección vale. Lo que
  hay que leer del evento para llamarla lo junta `WorkshopRule`, una clase
  aparte y pequeña: `SignupForm` y `Registrations` ya son las más largas del
  aplicativo.
- **Dónde se exige**: al inscribirse, si el formulario lleva los talleres
  (`SignupForm::signup()`), y al cambiarlos después (`SignupForm::workshop()`),
  que es también donde se eligen cuando van «aparte»
  ([ADR-0056](ADR-0056-los-talleres-se-eligen-en-el-formulario-o-aparte-y-dicen-sus-plazas.md)). **No** en
  `Registrations::seat()`, que comparte la organización: quien organiza sigue
  inscribiendo y corrigiendo con los talleres que haga falta, o con ninguno
  ([ADR-0052](ADR-0052-la-organizacion-inscribe-a-una-persona.md)).
- **Qué ve quien se inscribe.** En la lista de un taller, «No elijo taller» no
  se ofrece y los botones llevan `required`
  (`src/Evt/PublicFront/Block/SignupBlock.php`, `workshops()`). En el horario,
  el día cuyas franjas caben en el tope va marcado con
  `data-evt-talleres-obligatorio`
  (`src/Evt/PublicFront/Block/WorkshopTimetable.php`), y el guion quita ahí el
  «ninguno» y pide un taller en cada franja (`assets/js/evt-talleres.js`). La
  franja en la que no queda nada que marcar vuelve a «ninguno» y no pide nada.
- **Sin JavaScript manda el servidor.** El «ninguno» sigue en el HTML: un
  botón de radio marcado no se desmarca solo, y sin guion no habría forma de
  dejar una franja libre cuando toca. Quien envíe de menos recibe el motivo y
  no pierde lo escrito.

## Consecuencias

### Positivas

- Ya no entra una inscripción sin taller por descuido.
- Un taller lleno no cierra la inscripción del evento.
- La organización conserva la excepción, y el evento con talleres voluntarios
  la recupera con una casilla.

### Negativas

- **Cambia el comportamiento de los eventos ya abiertos** al desplegar: el que
  admitía inscripciones sin taller deja de admitirlas hasta que alguien marque
  la casilla. Va escrito en el CHANGELOG como pendiente antes de desplegar.
- **No garantiza que todo el mundo tenga taller.** La comprobación mira las
  plazas al enviar; si entre ese momento y el de tomarla se llena, la
  inscripción se guarda sin ese taller, como ya pasaba (ADR-0033). Y con los
  talleres «aparte», nada obliga a volver a elegirlos: se exige al elegir, no
  al inscribirse.
- En lista con varios talleres por persona se pide **uno**, no todos: quien
  quiera exigir el tope entero tiene que enseñarlos por franjas.
- Por franjas, si un día tiene **más franjas que el tope**, el navegador no
  puede pedir «una en cada»: el día no se marca, el «ninguno» sigue a la vista
  y la cuenta la hace solo el servidor, con un aviso tras enviar.
- El texto de la regla depende de las plazas: dos personas con el mismo
  formulario pueden recibir respuestas distintas con minutos de diferencia.
- Quien ya estaba inscrito sin taller **sigue inscrito**: la regla se aplica al
  enviar, no revisa lo guardado.

## Referencias

- `src/Evt/Domain/WorkshopChoice.php` — `missing()`, `MISSING`, `rules_text()`.
- `src/Evt/PublicFront/WorkshopRule.php` — `required()`, `error()`.
- `src/Evt/PublicFront/SignupForm.php` — `signup()`, `workshop()`.
- `src/Evt/PublicFront/Block/SignupBlock.php` — `workshops()`,
  `no_workshop()`, `required_mark()`.
- `src/Evt/PublicFront/Block/WorkshopTimetable.php` — `compulsory_marks()`.
- `src/Evt/PublicFront/View/EventSignupPanel.php` — `workshops()`.
- `assets/js/evt-talleres.js` — `exige()`.
- `tests/unit/test-workshop-choice.php`, `tests/unit/test-signup-return.php`,
  `tests/unit/test-event-workspace.php` y `tests/js/evt-talleres.test.js`.
- [ADR-0033](ADR-0033-elegir-taller-aforo-duro-y-cambio-hasta-el-cierre.md),
  [ADR-0050](ADR-0050-varios-talleres-por-persona-sin-repetir-ni-solapar.md),
  [ADR-0052](ADR-0052-la-organizacion-inscribe-a-una-persona.md),
  [ADR-0056](ADR-0056-los-talleres-se-eligen-en-el-formulario-o-aparte-y-dicen-sus-plazas.md),
  [ADR-0060](ADR-0060-los-talleres-se-eligen-en-lista-por-franjas-o-en-cuadrante.md).
