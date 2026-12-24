---
id: ADR-0066
title: "Las rutas de WordPress no cuentan quién firma un evento ni cómo se clasifica"
status: Propuesta
date: 2026-12-24
related:
  issues: []
  prs: []
  sdds: []
  adrs: [ADR-0065]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-opus-5-6"
---

# ADR-0066: Las rutas de WordPress no cuentan quién firma un evento ni cómo se clasifica

## Estado

Propuesta

## Contexto

La [ADR-0065](ADR-0065-la-rest-pide-una-cuenta-que-gestione-eventos.md)
cerró las rutas del aplicativo y dejó anotadas las que son de WordPress y del
sitio entero. Sin sesión, y por haber publicado un evento, contaban esto:

- `/wp/v2/users`, el nombre y el identificador de la cuenta. WordPress enseña ahí
  a quien tenga algo publicado en un tipo con `show_in_rest`
  (`WP_REST_Users_Controller::get_items()` y `get_item_permissions_check()`).
- `/oembed/1.0/embed`, el nombre de la cuenta que firma
  (`get_oembed_response_data()`). Y la tarjeta
  entera de una sección publicada cuyo evento sigue en borrador.
- `/wp/v2/search?type=term`, los nombres de las áreas, también los que no
  clasifican nada publicado (`WP_REST_Term_Search_Handler`).

La web no enseña quién firma los eventos.

## Problema

¿Cómo se quita de esas rutas lo que es del aplicativo sin decidir por el resto
del sitio, que también las usa?

## Alternativas consideradas

1. **Dejarlo anotado.** El identificador suele parecerse al usuario con el que se
   entra, y nadie lo ha publicado a propósito.
2. **Cerrar las tres rutas a quien no tenga sesión.** Es lo más corto, pero
   quitaría también las cuentas, la búsqueda y las tarjetas de las noticias del
   sitio, que no son de este aplicativo.
3. **Quitar solo lo del aplicativo**, con los filtros que WordPress ofrece en cada
   una.

## Decisión

La tercera, en `Access/SiteRest`:

- **Cuentas:** lo publicado en el aplicativo no cuenta para salir en la lista ni
  para abrir la ficha. Quien además firme entradas o páginas del sitio sigue
  saliendo por ellas.
- **Tarjetas de oEmbed:** las firma el sitio, que es lo que hace WordPress cuando
  no hay autoría. La de una sección de un evento sin publicar solo se da a
  quien puede abrir ese evento.
- **Búsqueda de términos:** sin las taxonomías del aplicativo.

Quien trabaja con algún contenido del aplicativo, quien lo administra y quien puede listar usuarios lo siguen viendo entero, porque el editor
de bloques usa esas rutas.

## Consecuencias

**A favor**

- Publicar un evento no pone a nadie en la lista de cuentas del sitio.
- Un tipo o una taxonomía del aplicativo que se añada mañana queda fuera sin
  tocar nada: se mira el prefijo.

**En contra**

- **El identificador de la cuenta sigue saliendo fuera de la REST**: el mapa del
  sitio de usuarios (`wp-sitemap-users-1.xml`) y las páginas de autoría
  (`?author=N`) también cuentan lo publicado aquí. Comprobado en local. Cerrarlo
  es otra decisión.
- `/wp/v2/search` sigue dando el título de los eventos ya publicados, que
  están en la web.
- `/wp/v2/media` sigue abierta: los carteles, los logos y las fotos son adjuntos
  normales con dirección pública, y esconder la lista no cerraría el fichero.

## Adenda — 2026-12-24: el mapa del sitio de usuarios

Asistencia de IA: Claude Code, `claude-opus-5-6`.

El mapa del sitio de usuarios (`wp-sitemap-users-1.xml`), que arriba queda
anotado como pendiente, usa ya el mismo filtro que la lista de cuentas: publicar
un evento no pone a nadie en él, y quien firma entradas del sitio sigue
saliendo. WordPress hace en los dos sitios la misma consulta
(`WP_Sitemaps_Users::get_users_query_args()`).

Las páginas de autoría (`?author=N`) no se tocan: hay que saber el número de la
cuenta y no dan una lista.
