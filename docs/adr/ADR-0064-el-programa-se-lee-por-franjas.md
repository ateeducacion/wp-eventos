---
id: ADR-0064
title: "El programa se lee por franjas: la hora delante y los talleres simultáneos, juntos"
status: Propuesta
date: 2026-12-09
related:
  issues: []
  prs: []
  sdds: []
  adrs: [ADR-0015, ADR-0024, ADR-0042, ADR-0044, ADR-0059, ADR-0060]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-fable-5-2"
---

# ADR-0064: El programa se lee por franjas: la hora delante y los talleres simultáneos, juntos

## Estado

Propuesta

## Contexto

La sección `programa` pinta la parrilla con los datos del evento
([ADR-0042](ADR-0042-los-eventos-conservan-sus-url-y-pintan-su-programa.md)):
un panel por día y sede
([ADR-0024](ADR-0024-un-dia-puede-tener-dos-sedes.md)), en pestañas o en
acordeón
([ADR-0044](ADR-0044-la-pagina-publica-se-parece-a-la-de-siempre.md)), y
dentro una fila por actividad con tres columnas: el tipo, qué es y, a la
derecha, la hora.

Eso se pensó para una jornada de una sala: seis u ocho filas. Al preparar un
evento con diez talleres a la vez en dos franjas y dos días, la misma parrilla
da veinte filas seguidas que dicen «Taller» con la misma hora al final de cada
una. Quien organiza lo dijo al verlo: agobia, y no se encuentra nada.

## Problema

¿Cómo se pinta un programa con muchas actividades simultáneas para que se lea
de arriba abajo como un horario, sin pedirle a la organización que lo
maquete a mano ni que lo suba en PDF
([ADR-0059](ADR-0059-el-programa-en-pdf-puede-verse-dentro-de-la-pagina.md))?

## Alternativas consideradas

1. **Dejar la parrilla como está y recomendar el PDF.** No cuesta nada, y el
   PDF ya se puede incrustar. Pero el PDF no enlaza a la ficha de cada
   actividad ni a sus ponentes, no se lee bien en un móvil y hay que rehacerlo
   con cada cambio. Es la salida para el programa ya maquetado, no para el que
   se da de alta en el aplicativo.
2. **Una opción más en «Diseño del programa»**, junto a pestañas y acordeón.
   Deja a cada evento con lo que tenía. Pero son dos parrillas que mantener y
   probar, y la de antes no tiene nada que la nueva no haga igual o mejor con
   un programa corto: es una preferencia sin caso de uso detrás.
3. **Un cuadrante de horas por salas**, como el de elegir taller
   ([ADR-0060](ADR-0060-los-talleres-se-eligen-en-lista-por-franjas-o-en-cuadrante.md)).
   Es lo que más se parece a un horario impreso. Pero diez talleres son diez
   columnas, que en un móvil no caben, y el programa lleva título, ponentes y
   descripción, que en una celda tampoco.
4. **Cambiar la parrilla para todos: la hora delante y lo simultáneo, junto.**
   Una sola forma de pintar, que con pocas actividades se queda como una lista
   limpia y con muchas las agrupa.

## Decisión

La cuarta. La parrilla la pinta una clase propia,
`PublicFront/Block/ProgrammeGrid`, que solo pinta —`ProgrammeBlock` le pasa la
sección `programa` y sigue con las demás—, y cambia así:

1. **La hora va delante**, en su columna a la izquierda y con el acento del
   evento: es por donde se busca en un horario. A la derecha, el tipo con su
   color y la sala, el título —que sigue enlazando a la ficha—, y quién. En un
   móvil la hora pasa a ir encima. El color del tipo se queda en su rótulo; la
   fila entera ya no se tiñe.
2. **Los talleres que empiezan y acaban a la vez son una sola franja**,
   «Talleres simultáneos», con su lista numerada dentro. Solo los talleres, y
   solo con hora: una ponencia y un taller a la misma hora siguen siendo dos
   filas, porque no se elige entre ellos del mismo modo. La sala se dice una
   vez arriba si es la misma para todos, y en cada uno si no.
3. **La descripción va plegada en «Info»**, un `<details>`: se abre sin guion,
   y lo que hay dentro lo sigue encontrando el buscador del navegador. Lleva
   el principio de la descripción y el enlace a la ficha completa.
4. **Cada día dice cuánto tiene**: «6 franjas horarias · 15 sesiones».
5. **Una barra encima**, que sale por piezas y solo si sirven: filtrar por
   tipo, si hay talleres y algo que no lo es; «Vista compacta» y «Mostrar todos
   los detalles», si alguna actividad tiene descripción; y un buscador por
   título o ponente, a partir de ocho sesiones. La barra necesita guion: nace
   oculta y la enseña él. Sin guion no hay barra y no falta nada.
6. Las pestañas de los días pasan a ser tarjetas que en un móvil se apilan.

No se añade ninguna librería
([ADR-0015](ADR-0015-librerias-de-terceros-desde-cdn-con-sri.md) no se toca):
el guion es el de las pestañas, `assets/js/evt-evento.js`, que crece.

Se conservan la clase `programa-estandar` —la que esconde el CSS a medida de
los eventos que escribieron su programa a mano—, las clases de la parrilla
(`evt-ev__dia-panel`, `evt-ev__hueco--<tipo>`, `evt-ev__hora`…), el acordeón y
el PDF en lugar de la parrilla.

## Consecuencias

**A favor**

- Un programa con veinte talleres en dos franjas pasa de veinte filas iguales
  a dos franjas con su lista; el resto del día se lee como una lista de horas.
- Vale igual para el programa corto: sin talleres simultáneos ni
  descripciones no hay grupo, ni «Info», ni barra.
- Todo lo que importa funciona sin JavaScript; lo que lo necesita —filtrar,
  buscar, desplegar todo— no se enseña sin él.

**En contra**

- **Cambia la página pública de todos los eventos**, también la de los ya
  publicados, y sin opción para volver. El CSS a medida que un evento hubiera
  escrito contra las tres columnas de antes —`.evt-ev__hueco` como rejilla de
  tipo, qué y hora— deja de casar. Las clases siguen, la disposición no.
- La descripción deja de verse entera en la parrilla… que nunca la enseñó: lo
  nuevo es que ahora hay un sitio donde asomarla, y un clic más para leerla.
- El guion de la página crece y ahora viaja también con el acordeón cuando hay
  barra. Sigue en línea dentro del bundle.
- El recuento de franjas y sesiones se escribe en dos sitios, en PHP al pintar
  y en el guion al filtrar, y tienen que decir lo mismo.
- El filtro solo distingue talleres de todo lo demás. Filtrar por cada tipo
  —ponencia, mesa, descanso— se dejó fuera: más botones que casos.

## Referencias

- `src/Evt/PublicFront/Block/ProgrammeGrid.php`: la parrilla.
- `src/Evt/PublicFront/Block/ProgrammeBlock.php`: quién la llama, y el PDF.
- `assets/js/evt-evento.js` y `assets/css/evt-evento.css`: la barra y el
  dibujo.
- `tests/unit/test-programme-block.php` y `tests/js/evt-evento.test.js`.
- Comprobado en un navegador a 1200 y a 390 px de ancho contra el entorno
  local, con dos días, cinco sesiones de mañana y veinte talleres por día.
