---
id: ADR-0058
title: "Las fechas y las horas se piden con los campos del navegador, y la página se declara en castellano"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0015, ADR-0022, ADR-0047, ADR-0057]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0058: Las fechas y las horas se piden con los campos del navegador, y la página se declara en castellano

## Estado

Propuesta

## Contexto

El taller del evento pide los días con `<input type="date">` y las horas con
`<input type="time">`. Cómo se ve ese campo no lo decide la página: lo decide
el navegador con el idioma de la persona o de su sistema. La documentación de
MDN lo dice de los dos: la fecha se muestra «según la configuración regional
del navegador» y la hora en 12 o 24 horas «según la configuración del sistema»
(<https://developer.mozilla.org/es/docs/Web/HTML/Reference/Elements/input/date>,
<https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/time>).

Con un navegador en inglés, quien organiza un evento ve `mm/dd/yyyy` y «AM/PM»
en una pantalla que está entera en castellano. Se reportó, y la primera
respuesta fue cambiar los campos por texto tecleado (opción 2, que se llegó a
construir). Quien decide prefirió volver a los campos del navegador y declarar
la página en castellano, con la idea de que así salieran en español.

Además, el documento se escribía con `language_attributes()`, es decir, con el
idioma del sitio: en un WordPress en inglés, una pantalla con todas sus cadenas
en castellano se anunciaba como inglesa.

### Lo que se midió

Antes de decidir se comprobó qué manda de verdad. Una página con
`<input type="date" value="2027-02-06">` y `<input type="time" value="16:45">`,
abierta con Playwright 1.65.1 en un equipo con el sistema en español, variando
el `lang` del documento (`es` y `en`) y el idioma del navegador:

| Navegador | Idioma del navegador | Con `lang="es"` | Con `lang="en"` |
|---|---|---|---|
| Chromium 159 de pruebas (aplicación en inglés) | contexto emulado `en-US` | `02/06/2027` · `04:45 PM` | igual |
| Chromium 159 de pruebas (aplicación en inglés) | contexto emulado `es-ES` | `02/06/2027` · `04:45 PM` | igual |
| Chrome 158 instalado | el del sistema, español | `06/02/2027` · `16:45` | igual |
| Firefox 159 de pruebas (aplicación en inglés) | contexto emulado `en-US` | `02/06/2027` · `04:45 PM` | igual |
| Firefox 159 de pruebas (aplicación en inglés) | contexto emulado `es-ES` | `02/06/2027` · `04:45 PM` | igual |
| Firefox 159 de pruebas, con `intl.regional_prefs.use_os_locales` | el regional del sistema, español | sin probar | `06/02/2027` · `16:45` |
| WebKit 27.2 | `en-US` | `02/06/2027` · `04:45 PM` | igual |
| WebKit 27.2 | `es-ES` | `06/02/2027` · `16:45` | igual |

Tres cosas salen de ahí:

- **El `lang` de la página no cambia el campo en ningún motor.** En las siete
  parejas en que se probaron los dos valores, el campo se pintó igual.
- **Manda el idioma del navegador o del sistema.** En WebKit basta el idioma
  del contexto; en Chromium y en Firefox ni siquiera ese: `navigator.language`
  y `Intl` decían `es-ES` y el campo seguía en inglés, porque lo pinta la
  aplicación con su propio idioma. En Chromium, en macOS, tampoco lo cambió arrancarlo con
  `--lang=es-ES`.
- Quien tiene el navegador en castellano ya lo ve como día/mes/año y en 24
  horas, diga lo que diga la página.

La prueba se repite en un minuto: la página de arriba con `page.setContent()`,
un contexto por cada `locale`, y una captura de los dos campos. El texto de un
campo de fecha no se puede leer desde el DOM; hay que mirarlo.

## Problema

¿Con qué se piden las fechas y las horas del taller, y en qué idioma se declara
el documento?

## Factores de decisión

- Quien decide quiere los campos de fecha y de hora del navegador.
- Sin librerías nuevas si no hacen falta (ADR-0015 pide CDN con SRI para cada
  una, y una versión que mantener en tres sitios).
- Tiene que funcionar sin JavaScript.
- Lo guardado no cambia: `AAAA-MM-DD` y `HH:MM`.

## Alternativas consideradas

### Opción 1: los campos del navegador, y el documento en castellano (elegida)

`<input type="date">` y `<input type="time">`, y `<html lang="es">` fijo.

- Pros: calendario emergente, selector del sistema en el móvil, validación del
  propio navegador —no deja escribir un 31 de febrero—, y es lo que la gente
  espera de un campo de fecha. Ni una línea de JavaScript.
- Contras: el formato no lo controla la página (ver «Lo que se midió»). Con el
  navegador en inglés salen mes/día/año y «AM/PM», y declarar la página en
  castellano no lo arregla.

### Opción 2: un campo de texto con el formato a la vista

`<input type="text">` con `placeholder="dd/mm/aaaa"` o `hh:mm`, un `pattern` y
un servidor que entiende lo tecleado. **Se llegó a construir** y se descartó el
mismo día.

- Pros: el mismo formato para todo el mundo, tenga el navegador que tenga. Es
  la única de las cuatro que lo consigue sin dependencias.
- Contras: se pierde el calendario emergente; en el móvil sale el teclado
  completo; el `pattern` deja pasar un `31/02/2027`, que solo rechaza el
  servidor; y un campo de fecha que no parece un campo de fecha.

### Opción 3: un selector de fechas de terceros

Un calendario en JavaScript con su idioma. Da calendario y formato, pero es una
dependencia más por CDN, con su hoja de estilos, su accesibilidad por revisar y
un segundo camino sin JavaScript que habría que hacer igualmente.

### Opción 4: tres desplegables (día, mes, año) y dos para la hora

Sin ambigüedad y sin JavaScript, pero son cinco controles por actividad.

## Decisión

Haremos la opción 1.

- `View/PanelParts::date_input()` pinta `<input type="date">` y
  `time_input()`, `<input type="time">`. Se usan en los días del evento
  (ADR-0057), en el día y las horas de una actividad y en los plazos de
  inscripción y de elección de taller.
- El día de una actividad lleva un `<datalist>` con los días del evento,
  rotulados con su día de la semana.
- **El servidor sigue entendiendo lo tecleado.** `DateRange::iso()` convierte
  `6/2/2027`, `06-02-2027` o `6.2.27` en `2027-02-06`, y `ActivityInput`
  convierte `9:30`, `16.45` o `1645` en `HH:MM`. Con los campos del navegador
  no hace falta —mandan ya `AAAA-MM-DD` y `HH:MM`—; es la red para el navegador
  que degrade el campo a uno de texto.
- **El documento se declara `<html lang="es">`**, fijo, en las pantallas del
  aplicativo (`Shell`), en la página pública (`EventLayout`) y en la línea del
  tiempo (`TimelineView`). No por los campos, que no cambian con ello, sino
  porque es verdad: las cadenas están escritas en castellano en el código, sea
  cual sea el idioma del WordPress, y el lector de pantalla elige la voz por
  ese atributo.

## Consecuencias

### Positivas

- Vuelven el calendario emergente y el selector de fechas del móvil.
- El navegador valida la fecha y la hora antes de enviar.
- Una pantalla en castellano se anuncia en castellano aunque el sitio esté
  configurado en otro idioma: voz del lector de pantalla, corrector
  ortográfico, y el navegador deja de ofrecer traducirla.

### Negativas

- **Con el navegador en inglés, los campos salen en inglés**: mes/día/año y
  «AM/PM» dentro de una pantalla en castellano. Está medido, y `lang="es"` no
  lo cambia en Chromium, Firefox ni WebKit. Es exactamente lo que se reportó, y
  esta decisión lo deja como estaba: quien lo sufra tiene que poner su
  navegador o su sistema en español. El aplicativo no puede hacerlo por nadie.
- Dos personas con navegadores en distinto idioma ven la misma fecha escrita
  de dos maneras. Dictada por teléfono, `02/06` es una fuente de errores.
- **`language_attributes()` deja de llamarse** en esos tres documentos: lo que
  otro código cuelgue de ese filtro —un prefijo de Open Graph, por ejemplo— ya
  no llega, y la dirección de escritura deja de salir del idioma del sitio.
- El idioma fijo es falso para un evento publicado en otro idioma. Hoy no hay
  tal cosa en el aplicativo; cuando la haya (ADR-0047), el `lang` de la página
  pública tendrá que salir del evento.

### Neutras

- Lo guardado no cambia, ni cambió con la opción 2: se puede ir de una a otra
  sin tocar los datos.

## Referencias

- `src/Evt/PublicFront/View/PanelParts.php` (`date_input()`, `time_input()`).
- `src/Evt/Domain/DateRange.php` (`iso()`), `src/Evt/Domain/ActivityInput.php`
  (`hour()`).
- `src/Evt/PublicFront/Shell.php`, `src/Evt/PublicFront/EventLayout.php` y
  `src/Evt/PublicFront/View/TimelineView.php` (`<html lang="es">`).
- `tests/unit/test-workspace-panels.php`
  (`test_dates_and_times_use_the_fields_of_the_browser`),
  `tests/unit/test-event-layout.php`
  (`test_the_page_is_a_whole_valid_document`), `tests/unit/test-date-range.php`
  y `tests/unit/test-programme.php`
  (`test_the_day_and_the_times_are_typed_the_spanish_way`).
