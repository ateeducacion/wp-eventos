---
id: ADR-0060
title: "Los talleres se eligen en lista, por franjas o en cuadrante, y asistir un solo día es una regla del evento"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0033, ADR-0050, ADR-0056]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0060: Los talleres se eligen en lista, por franjas o en cuadrante, y asistir un solo día es una regla del evento

## Estado

Propuesta

## Contexto

La [ADR-0050](ADR-0050-varios-talleres-por-persona-sin-repetir-ni-solapar.md)
dejó elegir varios talleres con dos reglas —no repetir taller y no solaparse—
y los enseña en **una lista**, todos seguidos, por fecha y hora
(`src/Evt/PublicFront/Block/SignupBlock.php`, `workshops()`). Entre sus
consecuencias negativas ya decía que «el tope es por evento, no por franja».

La jornada para la que se escribió ha crecido: se repite en dos sedes, cada
una en su fecha, con los mismos talleres en dos franjas cada día. En la lista
eso son cuarenta casillas iguales de cuatro en cuatro, sin nada que separe un
día de otro ni una franja de la siguiente. Al prepararla, quien organiza pidió
verlos «como un horario», y dijo dos cosas que la lista no sabe:

- **cada persona va un solo día**, el de su sede; nadie tiene un taller en cada
  una;
- lo que se elige es **un taller por franja**, no «dos de la lista».

Se dibujaron dos maneras de enseñarlo y la lista de hoy con los mismos
talleres, en escritorio y en móvil, para compararlas una al lado de otra. Ese
material no está en el repositorio.

## Problema

¿Cómo se enseñan los talleres a quien elige cuando hay varios días y varias
franjas, y qué reglas nuevas hacen falta para que el servidor no dependa de
cómo se pinten?

## Alternativas consideradas

### Opción A: solo por franjas

Primero el día; debajo, una lista de talleres por cada franja.

- Pros: se lee de arriba abajo, igual en un móvil que en un escritorio. «Uno
  por franja» lo hace el propio formulario, con un grupo de botones de radio
  por franja. Es un solo dibujo que mantener.
- Contras: cada taller sale una vez por franja; con diez talleres y dos
  franjas son veinte líneas.

### Opción B: solo en cuadrante

Una fila por taller y una columna por franja.

- Pros: es el horario que se pidió, y la mitad de líneas: se ve de un vistazo
  que el mismo taller se da en las dos franjas.
- Contras: con más de dos o tres franjas no cabe en un móvil. Lo que significa
  cada botón depende de la cabecera de su columna, que al bajar deja de verse.

### Opción C: las dos, a elegir en cada evento, y la lista como estaba

- Pros: quien organiza elige según su evento —pocas franjas, cuadrante;
  muchas, listas—, y ningún evento que ya exista cambia.
- Contras: **son tres dibujos de lo mismo**, y los tres hay que probarlos y
  mantenerlos. Quien configura tiene una decisión más que tomar, y puede
  tomarla mal.

### Opción D: un desplegable por franja

- Pros: es lo más corto: tres campos.
- Contras: esconde los títulos y las plazas hasta que se abre, justo lo que se
  pedía ver de un vistazo. La guía de formularios que se consultó
  (`modern-web-guidance`, matriz de controles de selección) lo deja para cuando
  el espacio vertical es escaso, que no es el caso.

### «Un solo día»: parte del dibujo o regla aparte

Se podía dar por hecho en los dos dibujos nuevos. Se descarta: es una **regla
del evento**, no una manera de pintar. Un congreso de tres días con talleres
cada día quiere las franjas y no quiere esa regla; y una jornada en dos sedes
la quiere aunque siga usando la lista.

## Decisión

Se adopta la **opción C**, por decisión de quien dirige el proyecto, y «un solo
día» va como regla aparte.

1. **`evt_workshop_view`**, ajuste del evento con lista cerrada en
   `src/Evt/Meta/RegistrationMetaKeys.php` (`workshop_views()`): `lista` —el
   valor por defecto, lo de siempre—, `franjas` y `cuadrante`. Se elige en
   «Formulario y plazos», junto a dónde se eligen los talleres.
2. **La franja no se guarda en ningún sitio.** Sale del día y de las horas que
   cada taller ya tiene: una franja es un inicio y un fin iguales
   (`src/Evt/Domain/WorkshopChoice.php`, `slots()`). No hay nada nuevo que
   rellenar en «Programa».
3. **Cada franja es un grupo de botones de radio con su «ninguno»**
   (`SignupBlock::workshops_by_slot()`). Uno por franja lo hace el formulario;
   en el servidor no hace falta regla nueva, porque dos talleres de la misma
   franja ya chocaban por la hora (`WorkshopChoice::clash()`). Lo que llega
   sigue siendo la lista de talleres de siempre.
4. **En estos dos dibujos el taller completo no desaparece**: sale apagado y
   dice «Completo» (`Registrations::choices()`, con `$with_full`). En la lista
   sigue dejando de salir, como decidió la ADR-0056.
5. **`evt_workshop_one_day`** añade a `WorkshopChoice::check()` el error
   `OTHER_DAY`. Se comprueba donde ya se comprobaban las demás: antes de crear
   la inscripción (`SignupForm::signup()`) y dentro del candado al cambiar de
   taller (`Registrations::seat()`), así que vale también en la lista y para
   lo que cambie la organización.
6. **La pregunta «¿Qué día viene?»** sale con esa regla y talleres en más de un
   día. Nace oculta y la enseña el guion (`assets/js/evt-talleres.js`), que
   deja a la vista solo ese día y desmarca lo de los demás. **Sin JavaScript
   salen todos los días**, uno debajo de otro, y quien rechaza una elección de
   dos días es el servidor.
7. **El cuadrante es una tabla por día**, no una sola con todas las columnas de
   todos los días: cuatro columnas más la de los títulos no caben en un móvil,
   y con la pregunta del día solo hay un día a la vista.
8. El mismo guion apaga, al elegir un taller, sus otras sesiones. Es una ayuda:
   la regla sigue siendo la del servidor.

## Consecuencias

### Positivas

- La jornada de dos sedes y dos franjas se elige en tres pasos —día, primera
  franja, segunda— en vez de buscar en cuarenta casillas.
- Elegir dos talleres de dos días deja de revisarse a mano.
- Ningún evento existente cambia: sin ajuste, la lista.
- El servidor no depende del dibujo: las reglas son las mismas en los tres.

### Negativas

- **Tres dibujos que mantener.** Cualquier cambio en cómo se enseña un taller
  —una etiqueta, el contador de plazas— hay que mirarlo en los tres.
- **«Talleres por persona» sigue siendo un número que se pone a mano.** Con dos
  franjas y un 1, el formulario deja marcar dos y el servidor rechaza el
  segundo. La pantalla de ajustes lo avisa, pero no lo impide.
- **La franja es el inicio y el fin exactos.** Un taller de 15:15 a 16:30 y
  otro de 15:15 a 16:45 son dos franjas —dos listas, dos columnas— aunque no
  se puedan hacer los dos; lo rechaza el servidor al enviar, no el dibujo.
- **Elegir taller sigue sin ser obligatorio**: cada franja tiene su «ninguno».
  Hacerlo obligatorio pide decidir antes qué pasa cuando una franja se llena, y
  no se decide aquí.
- Sin JavaScript, quien asiste un solo día ve los talleres de todos los días y
  se entera del error al enviar.
- En el cuadrante las sesiones se reúnen por el título, como en la ADR-0050: un
  título mal escrito abre una fila de más.

## Referencias

- `src/Evt/Domain/WorkshopChoice.php` — `check()`, `slots()`, `slot_label()`,
  `rules_text()`.
- `src/Evt/Meta/RegistrationMetaKeys.php` — `WORKSHOP_VIEW`, `workshop_views()`,
  `WORKSHOP_ONE_DAY`.
- `src/Evt/PublicFront/Block/SignupBlock.php` — `workshops_by_slot()`,
  `slots_lists()`, `slots_grid()`, `day_question()`.
- `src/Evt/PublicFront/Registrations.php` — `choices()`, `one_day()`, `seat()`.
- `assets/js/evt-talleres.js` y `tests/js/evt-talleres.test.js`.
- `tests/unit/test-workshop-choice.php` y `tests/unit/test-signup-return.php`.
- [ADR-0033](ADR-0033-elegir-taller-aforo-duro-y-cambio-hasta-el-cierre.md),
  [ADR-0050](ADR-0050-varios-talleres-por-persona-sin-repetir-ni-solapar.md),
  [ADR-0056](ADR-0056-los-talleres-se-eligen-en-el-formulario-o-aparte-y-dicen-sus-plazas.md).

## Adenda — 2026-12-09: el horario se pinta en su propia clase

Lo que esta ADR sitúa en `SignupBlock::workshops_by_slot()` y sus métodos
vive en `src/Evt/PublicFront/Block/WorkshopTimetable.php`, con `html()` de
entrada; `slots_lists()`, `slots_grid()` y `day_question()` conservan el
nombre. No cambia nada de lo decidido ni de lo que se ve.

El motivo es de tamaño: con el horario dentro, `SignupBlock` pasaba del tope
de complejidad por clase que fija `phpmd.xml`, y el método de entrada, de los
dos topes por método. Partirlo en dos clases es lo que el analizador pedía y
además lo que se lee mejor: una pinta el formulario y la otra, el horario.
`WorkshopTimetable` está en `Block/` porque es parte de ese bloque, pero **no
es un bloque**: no tiene nombre ni prioridad, y a la página no se engancha.

## Adenda — 2026-12-09: por franjas, cada taller es una tarjeta, y debajo va «Su elección»

Enseñados los dos dibujos a la organización del evento que los pidió, se quedó
con «por franjas», y con una condición: que se viera como la maqueta que se le
enseñó y no como una lista de botones de radio con su texto al lado. La
decisión de esta ADR no cambia —siguen los tres dibujos y la misma regla—;
cambia cómo se pinta uno.

Qué se pinta ahora en `WorkshopTimetable::slots_lists()` y `day_question()`:

- **Cada taller es una tarjeta que se pulsa entera.** La etiqueta envuelve al
  botón de radio, al título y a las plazas, con 3 rem de alto mínimo: en un
  móvil el círculo solo es poco blanco. La elegida se distingue por el borde y
  el fondo, con `:has(input:checked)`; la que no se puede marcar va apagada.
- **Las plazas dicen cuánto queda con el color**: verde mientras hay sitio,
  ámbar cuando quedan pocas —el mismo umbral que ya había— y gris el completo.
  Los pone `assets/css/evt-evento.css` y no las clases `text-bg-*` de
  Bootstrap, que daban a cada estado un peso distinto según estuviera o no en
  la página. Vale también para la lista.
- **Los pasos van numerados**: «1. ¿Qué día viene?», «2. Primer taller»,
  «3. Segundo taller». El número lo pone un contador de CSS, que no cuenta lo
  que no se ve: sin guion —todos los días a la vista— las franjas se numeran
  seguidas, y con la pregunta del día delante empiezan en el 2, sin una línea
  de código que lo calcule. «Primer taller» y «Segundo taller» solo se dicen
  en el día en que a cada persona le cabe un taller por franja
  (`one_in_each()`, la misma cuenta que decide si el día es obligatorio,
  ADR-0062); con más franjas que talleres se pueden elegir, es «Franja».
- **La pregunta del día son tarjetas**, con la sede arriba cuando todo el día
  es en una y la fecha debajo.
- **«Ya lo ha elegido a las 15:15»**: el taller que el guion apaga porque ya se
  tiene en otra franja dice por qué. Antes solo se apagaba.
- **«Su elección»**, debajo de todo: el día, lo elegido en cada franja que se
  ve y lo que falta. Lo escribe `assets/js/evt-talleres.js` leyendo el propio
  formulario; el servidor solo deja el hueco, oculto. El estado —«Le falta
  elegir un taller.», «Elección completa.»— va en un `role="status"`, y solo
  juzga donde elegir es obligatorio.

Contras, dichos igual de alto:

- El resumen y el motivo **necesitan el guion**. Sin él no salen, y quien dice
  qué falta es el servidor, como hasta ahora: es una ayuda, no un control.
- `:has()` es lo que pinta la tarjeta elegida. En un navegador que no lo
  entienda, la tarjeta no se resalta; el botón de radio marcado se sigue viendo.
- El cuadrante **no** lleva resumen ni motivo. No se pidieron, y la tabla ya
  enseña las dos franjas a la vez.

Comprobado en un navegador real contra el wp-env, a 1100 y a 390 px, con el
evento de dos días y dos franjas: numeración, motivo, resumen y sin desborde.
Las pruebas son `tests/js/evt-talleres.test.js` y
`tests/unit/test-signup-return.php`.
