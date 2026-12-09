---
id: ADR-0059
title: "El programa en PDF se sube en «Programa» y puede verse dentro de la página"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: [SDD-0002]
  adrs: [ADR-0015, ADR-0036, ADR-0042]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0059: El programa en PDF se sube en «Programa» y puede verse dentro de la página

## Estado

Propuesta

## Contexto

La página del programa pinta una parrilla con las actividades del evento: por
día y, dentro de cada día, por sede (ADR-0042). Además, el evento puede llevar
un PDF con el programa, que sale como botón «Descargar programa».

Dos cosas no encajaban:

- **El PDF se subía en «Apariencia»**, junto a los logos. Quien quería poner
  el programa lo buscaba en «Programa» y no lo encontraba.
- **Hay eventos que no quieren enseñar la parrilla.** Cuando hay muchos
  talleres en paralelo, la organización ya tiene el programa maquetado en un
  documento —un cuadrante por franjas— y la lista de todas las actividades una
  debajo de otra dice lo mismo, peor. Las actividades siguen teniendo que estar
  cargadas, porque de ellas salen los talleres de la inscripción y la página de
  actividades.

## Problema

¿Dónde se sube el programa en PDF, y cómo puede un evento enseñar ese
documento en la página del programa en vez de la parrilla?

## Factores de decisión

- Que se encuentre: cada cosa, en la pestaña de su nombre.
- La página del programa se abre mucho en el móvil.
- Sin librerías nuevas si no hacen falta (ADR-0015).
- El PDF del programa es un adjunto editorial público, como el cartel; no es
  un documento de una inscripción (ADR-0036).

## Alternativas consideradas

### Opción 1: dejarlo como está y explicar dónde se sube

Descartada: no resuelve que la parrilla sobre.

### Opción 2: un interruptor «no enseñar la parrilla» y nada más

La página quedaría con un botón de descarga y un hueco. En el móvil un PDF
descargado se abre en otra aplicación y se pierde la página del evento.

### Opción 3: el visor del propio navegador, con la primera página como reserva (elegida)

Un `<object type="application/pdf">` con el PDF. Donde el navegador sabe
pintarlo, se ve entero, con su zoom y sus páginas. Donde no, `<object>` pinta
lo que lleva dentro: la imagen de la primera página, que WordPress genera al
subir un PDF, enlazada al documento.

### Opción 4: PDF.js

Pinta el documento igual en todos los navegadores, móviles incluidos. Es una
librería y su *worker* por CDN con SRI, cientos de kilobytes en una página
pública, y un visor que mantener. Descartada mientras la opción 3 baste; es el
siguiente paso si la reserva se queda corta.

### Opción 5: convertir el PDF en imágenes, una por página

Se vería igual en todas partes, pero hace falta convertir cada página en el
servidor, guardar los resultados y rehacerlos cuando cambie el PDF. Descartada.

## Decisión

Haremos la opción 3, y el PDF cambia de pestaña.

- **El PDF se sube en «Programa»**, en una tarjeta plegable propia, «Programa
  en PDF», con su formulario y su operación (`programme_file`). De
  «Apariencia» desaparece, y allí queda una línea que dice dónde está. La meta
  es la misma, `evt_programme_file_id`: nada que migrar.
- **Una casilla nueva**, «Mostrar el PDF dentro de la página del programa, en
  lugar de la parrilla», guarda `evt_programme_embed`.
- **Con la casilla marcada y un PDF puesto**, `Block/ProgrammeBlock` pinta el
  visor donde iba la parrilla. El botón «Descargar programa» se queda encima.
  Marcada sin PDF, la página sigue enseñando la parrilla: nunca se queda vacía.
- **Las actividades no cambian.** Siguen alimentando la inscripción a talleres
  y la página de actividades.

Se comprobó con un navegador con visor de PDF y con otro sin él
(`navigator.pdfViewerEnabled`): el primero pinta el documento y el segundo, la
imagen de la primera página con su enlace.

## Consecuencias

### Positivas

- El programa se sube donde se busca.
- Un evento con el programa ya maquetado lo enseña tal cual, sin copiar cada
  franja a mano para que la parrilla se parezca.
- Ni una dependencia ni una línea de JavaScript nuevas.

### Negativas

- **En el móvil no se ve el documento entero dentro de la página.** Los
  navegadores móviles no traen visor incrustado, o pintan solo la primera
  página: lo que se ve es esa primera página, y pulsarla abre el PDF. No se ha
  probado en teléfonos de verdad, solo con un navegador sin visor.
- **Depende de cómo sirva el servidor los PDF.** Si los manda como descarga
  (`Content-Disposition: attachment`) o prohíbe incrustarlos incluso desde el
  mismo sitio, el visor no pinta y queda la reserva. En el destino se comprobó
  que no es el caso.
- **La imagen de reserva depende de que WordPress pueda generarla** (Imagick
  con Ghostscript). Si no puede, la reserva es una frase con el enlace.
- **Un PDF no es accesible por estar incrustado.** La parrilla es HTML con sus
  encabezados; el PDF vale lo que valga el documento que se suba. Quien marca
  la casilla cambia una cosa por la otra.
- Con el PDF incrustado, la parrilla y el PDF pueden decir cosas distintas sin
  que nadie lo vea: la página enseña el PDF y la inscripción, las actividades.

### Neutras

- El cartel en PDF (ADR-0042) sigue como estaba: se descarga, no se incrusta.

## Referencias

- `src/Evt/PublicFront/Block/ProgrammeBlock.php` (`viewer()`),
  `src/Evt/PublicFront/View/EventProgrammePanel.php` (`file()`),
  `src/Evt/PublicFront/EventWorkspace.php` (`save_programme_file()`).
- `src/Evt/Meta/EventMetaKeys.php` (`PROGRAMME_EMBED`).
- `tests/unit/test-programme-block.php`
  (`test_the_embedded_pdf_takes_the_place_of_the_grid`),
  `tests/unit/test-event-workspace.php`
  (`test_the_programme_pdf_is_saved_from_the_programme_tab`).
- `<object>` y su contenido de reserva:
  <https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/object>.
