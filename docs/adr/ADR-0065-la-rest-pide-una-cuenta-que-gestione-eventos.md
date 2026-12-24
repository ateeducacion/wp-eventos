---
id: ADR-0065
title: "Lo público lo enseña la web, y la REST pide una cuenta que gestione eventos"
status: Propuesta
date: 2026-12-24
related:
  issues: []
  prs: []
  sdds: []
  adrs: [ADR-0021, ADR-0032, ADR-0040]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-opus-5-6"
---

# ADR-0065: Lo público lo enseña la web, y la REST pide una cuenta que gestione eventos

## Estado

Propuesta

## Contexto

`evt_event`, `evt_speaker` y `evt_activity` se registran con `show_in_rest`
porque el editor de bloques lo necesita. Con eso WordPress da por
`/wp-json/wp/v2/…`, a cualquiera y sin sesión, todo lo que esté en estado
`publish`: no pregunta por `read_post`
(`WP_REST_Posts_Controller::check_read_permission()`).

En los eventos coincide con lo que enseña la web. En los ponentes y las
actividades no: `Programme::save_speaker()` y `save_activity()` los guardan
siempre como publicados, aunque su evento siga en borrador, porque quien decide
si se ven es la página del evento. Las secciones de un evento en borrador pueden
estar en el mismo caso. Las listas ya los quitaban
(`EventPostType::hide_unpublished_sections()`), pero la ficha suelta no pasa por
ahí: pidiendo `/wp/v2/evt_speaker/<id>` se leían el nombre y la biografía de un
ponente antes de anunciar el evento. Las metas y las inscripciones no salían
([ADR-0032](ADR-0032-la-inscripcion-es-un-contenido-del-evento.md)).

Nada del aplicativo lee esas rutas desde las páginas públicas.

## Problema

¿Cómo se deja la web a la vista de cualquiera y la REST solo para quien trabaja
con eventos, sin romper el editor de bloques?

## Alternativas consideradas

1. **Dejarlo como está.** Lo publicado ya se ve en la web. Pero la REST da más
   que la web y no pregunta a nadie: es una segunda puerta que hay que vigilar.
2. **`show_in_rest` a `false`.** Es lo más corto, y quita las rutas del todo.
   También quita el editor de bloques, que las usa, y cierra el paso a quien
   gestiona y quiera leer o corregir datos por REST con su sesión.
3. **Exigir sesión en toda la REST del sitio.** Rompería el captcha de la
   inscripción sin sesión
   ([ADR-0040](ADR-0040-captcha-altcha-para-la-inscripcion-sin-sesion.md)) y
   decidiría por el resto del sitio, que no es de este aplicativo.
4. **Un filtro sobre las rutas del aplicativo** que pida la capacidad de
   gestionar eventos. Las páginas no pasan por él.

## Decisión

La cuarta. `EventAccess::guard_rest_routes()` escucha
`rest_request_before_callbacks` y, en toda ruta que empiece por
`/wp/v2/evt_`, exige la capacidad de cada tipo (`scoped_types()`) y, en las
taxonomías, `edit_evt_events`; también vale `evt_manage_app`. Sin sesión
responde 401, y con una cuenta que no la tenga, 403. Vale para leer y para
escribir. Detrás siguen los acotados que ya había: este no abre nada, solo
cierra antes.

La ficha suelta de lo que cuelga de un evento sin publicar solo se da a quien
puede abrir ese evento. Es la regla que ya seguían las listas, y se pregunta a la
misma función.

El filtro corre también con las peticiones agrupadas de `/batch/v1` (comprobado
con WordPress 7.2). La ruta se compara sin distinguir mayúsculas, que es como la
empareja WordPress.

## Consecuencias

**A favor**

- La web decide qué se enseña de los eventos, los ponentes y las actividades.
- Un tipo o una taxonomía `evt_` que se añada mañana queda cerrado sin tocar nada.

**En contra**

- Una web de fuera que quisiera leer eventos por la REST ya no puede. Hoy no
  hay ninguna. Si aparece, se le hace una ruta propia con lo justo.
- La regla es por tipo de trabajo y no por ámbito: quien gestiona eventos
  sigue leyendo por aquí lo publicado de otros ámbitos, como hasta ahora.
- `OPTIONS` sigue respondiendo sin sesión en estas rutas: WordPress la contesta
  antes. Da los nombres de los campos y ningún contenido.
- Quedan rutas de WordPress que no son del aplicativo y siguen abiertas sin
  sesión: `/wp/v2/users` da el nombre y el identificador de quien tiene algo
  publicado; `/oembed/1.0/embed`, el título y quien firma un evento o una
  sección publicada, aunque su evento siga en borrador; `/wp/v2/search`, el
  título de los eventos publicados y los nombres de las áreas; y
  `/wp/v2/media`, los ficheros colgados de un contenido publicado. Son de todo
  el sitio, y cerrarlas es otra decisión.
