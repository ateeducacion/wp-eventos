---
id: ADR-0057
title: "Los días del evento se dan uno a uno"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0005, ADR-0058]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0057: Los días del evento se dan uno a uno

## Estado

Propuesta

## Contexto

Un evento guardaba dos fechas, `evt_start_date` y `evt_end_date`, y todo lo
que las escribe —la cabecera de la página pública, la línea del tiempo, «Mis
eventos», el correo de confirmación— decía «Del 6 al 13 de febrero de 2027»
(`Domain/DateRange::of()`).

Hay eventos que no son un intervalo: dos sábados, o una sede cada semana. Con
inicio y fin, quien lo organiza solo puede anunciar una semana entera de un
evento que ocupa dos días, y quien lee la página entiende que hay actividad
los ocho.

El estado del evento —próximo, abierto, finalizado— sale de esas dos fechas
(`Domain/EventState::of()`, ADR-0005), igual que el orden de los listados y el
filtro por año del escritorio.

## Problema

¿Cómo se dice qué días hay evento sin romper lo que ya se deriva de la fecha
de inicio y de la de fin?

## Factores de decisión

- Lo que se anuncia tiene que ser verdad: los días con evento, y solo esos.
- El estado, el orden y los filtros ya funcionan con inicio y fin, y tienen
  tests; no hay razón para tocarlos.
- Los eventos ya guardados no tienen que cambiar de texto sin que nadie los
  edite.
- Tiene que funcionar sin JavaScript, como el resto del taller.

## Alternativas consideradas

### Opción 1: dejar el intervalo y añadir un texto libre para las fechas

Un campo «Fechas, como quiere que se lean». Descartada: son dos verdades. El
texto diría «6 y 13 de febrero» y el estado seguiría saliendo de un intervalo
que nadie mira; el día que alguien cambie una y no la otra, la página dice una
cosa y el aplicativo hace otra. Además, el texto libre no se puede ordenar ni
filtrar.

### Opción 2: sacar los días del programa

Los días con actividades son los días del evento. Descartada: el evento se
anuncia, con sus fechas, semanas antes de que exista el programa, y hay
eventos que nunca cargan actividades.

### Opción 3: una lista de días en una sola meta, y el inicio y el fin, derivados (elegida)

Una meta nueva, `evt_days`, con los días en `AAAA-MM-DD` separados por comas,
como ya se guardan los talleres elegidos en una inscripción. El inicio y el
fin siguen existiendo y son el primer día y el último.

### Opción 4: una meta repetida, un valor por día

Lo mismo con `add_post_meta()` y varios valores. Descartada por tamaño: todas
las metas del evento se registran con `single => true` y se leen con una sola
llamada; esta sería la única que no, para guardar lo mismo.

## Decisión

Haremos la opción 3.

- **`evt_days`** guarda los días, ordenados y sin repetir. La sanea
  `EventMetaRegistration::sanitize_days()` con `DateRange::days()`: lo que no
  es un día del calendario no entra.
- **`evt_start_date` y `evt_end_date` se quedan** y los escribe
  `Domain/EventInput` con el primer día y el último. El estado, el orden y los
  filtros no cambian ni se enteran.
- **`evt_days` vacía es el intervalo de antes.** Un evento que no se ha vuelto
  a guardar se sigue escribiendo igual.
- **El texto** lo da `DateRange::text()`: los días seguidos son el intervalo de
  siempre («Del 6 al 8 de febrero de 2027»); los sueltos se enumeran y el mes y
  el año se dicen una vez («6 y 13 de febrero de 2027», «27 de febrero y 6 de
  marzo de 2027»).
- **En «Datos»**, el inicio y el fin dan paso a una línea por día, cada una con
  su campo de fecha (ADR-0058), y un botón «Añadir otro día», con el mismo
  mecanismo de filas que ya usan los enlaces de una sección (`data-evt-filas`
  en `assets/js/evt-app.js`). Cada línea lleva una × (`data-evt-fila-quita`)
  que vacía el día y esconde la línea; se esconde y no se borra para que
  «Descartar» la devuelva. Sin JavaScript hay siempre una línea en blanco al
  final y la × no sale: un día se quita vaciando su casilla, que para el
  servidor es lo mismo.
- **Un evento de antes se abre con su intervalo desplegado día a día.**
  Guardarlo tal cual no cambia lo que se anuncia, porque los días seguidos se
  escriben como intervalo; quitar los de en medio lo convierte en días sueltos.

## Consecuencias

### Positivas

- La página, la línea del tiempo, el listado y el correo dicen los días que
  hay evento.
- Nada de lo que dependía de inicio y fin se ha tocado.
- El formulario de una actividad puede ofrecer los días del evento
  (ADR-0058).

### Negativas

- **Un evento largo son muchas casillas.** Quince días seguidos son quince
  casillas donde antes había dos fechas. El formulario ya no ofrece el
  intervalo; el servidor sí lo sigue aceptando si llegan inicio y fin sin
  lista, pero ninguna pantalla los manda.
- **Un intervalo de más de 62 días se abre solo con el primero y el último**
  (`DateRange::between()`), para no pintar cientos de casillas, y guardarlo así
  lo convertiría en dos días sueltos. No hay ningún evento tan largo; si llega
  a haberlo, hace falta devolverle al formulario el modo «del… al…».
- **Entre dos días sueltos el evento sigue «abierto».** El estado mira el
  primer día y el último, así que la semana de en medio cuenta como en curso.
  Es lo que se quiere para una misma edición, pero no es exacto.
- El mismo dato está en tres metas. Solo `EventInput` las escribe, juntas; un
  guion que escriba `evt_start_date` a mano y deje `evt_days` con otra cosa las
  descuadra.

### Neutras

- La semilla de demostración sigue escribiendo inicio y fin: es el camino de
  los eventos de antes, y así queda probado.

## Referencias

- `src/Evt/Domain/DateRange.php` (`text()`, `of_days()`, `days()`,
  `between()`), `src/Evt/Domain/EventInput.php`,
  `src/Evt/Meta/EventMetaKeys.php` (`DAYS`).
- `src/Evt/PublicFront/View/EventDataPanel.php` (`days()`).
- `tests/unit/test-date-range.php`, `tests/unit/test-event-input.php`,
  `tests/unit/test-event-workspace.php`
  (`test_the_days_of_the_event_are_saved_one_by_one`).
