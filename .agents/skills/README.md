# Skills de agentes

`make skills-sync` copia las nueve skills compartidas desde
`vendor/ateeducacion/wp-snippet-app-kit/skills/`, con la procedencia y la
licencia de cada una. Se actualizan [con el kit](../../docs/arquitectura.md#actualizar-el-kit).
El repositorio de Eventos conserva en `.agents/skills/` las dos propias,
`changelog` y `profiler`, y la copia de terceros `wp-project-triage` de
[WordPress/agent-skills](https://github.com/WordPress/agent-skills).
Esta última conserva el identificador de su árbol en `SKILL.md` y la licencia
de WordPress en `LICENSE`. Para renovarla, revisa los cambios de ese directorio
en origen y actualiza aquí solo esa copia y su licencia.

Para añadir una skill propia, crea `.agents/skills/<nombre>/SKILL.md`.
Después de cada cambio ejecuta `make skills-sync` y `make check-skills`.
`.claude/skills/` recibe una copia compatible también con Windows.

## Las que hay

### Seguridad

| Skill | Léela antes de | Origen |
|---|---|---|
| `wp-plugin-security` | Entrada, salida, nonces, capacidades, formularios, ficheros | [`fernandotellado/ai-skills`](https://github.com/fernandotellado/ai-skills) |
| `github-actions-hardening` | Tocar `.github/workflows/*.yml`: permisos del `GITHUB_TOKEN`, acciones sin fijar, inyección por `pull_request_target` | [`github/awesome-copilot`](https://github.com/github/awesome-copilot) |

Estas dos se leen juntas con la política de permisos de la casa: toda decisión de
«puede o no puede» pasa por `Access/EventAccess`, y esconder algo con
`pre_get_posts` **no es protegerlo** —lo que protege es `map_meta_cap`—.

### WordPress

| Skill | Léela antes de | Origen |
|---|---|---|
| `wp-plugin-development` | Hooks, CPT, admin, shortcodes, capacidades, enqueue — **no** empaquetado | [`WordPress/agent-skills`](https://github.com/WordPress/agent-skills) |
| `wp-performance` | Perfilar consultas, listados y frontal | ídem |
| `wp-wpcli-and-ops` | Escribir o tocar algo de `scripts/`, que corre con `wp eval-file` | ídem |
| `wp-project-triage` | Inspeccionar el repositorio de arriba abajo antes de meterse en algo grande | ídem |
| `blueprint` / `wp-playground` | Editar `blueprint*.json` o usar `make playground` | ídem |

### Pruebas

| Skill | Léela antes de | Origen |
|---|---|---|
| `playwright-cli` | Tocar `tests/browser/` o `make test-browser` | [`microsoft/playwright-cli`](https://github.com/microsoft/playwright-cli) |

### Despliegue

| Skill | Léela antes de | Origen |
|---|---|---|
| `wp-code-snippets` | Leer, comparar o llevar un snippet al sitio de destino con `npm run snippets` | [`erseco/code-snippets-client`](https://github.com/erseco/code-snippets-client) |

### Propias

| Skill | Léela antes de |
|---|---|
| `changelog` | Abrir un bloque de versión en `CHANGELOG.md` y publicar con `make release` |
| `profiler` | Medir el rendimiento con `make profile` y comparar dos ramas con `make profile-compare` |

Ambas se mantienen en este repositorio.

Recuerda [ADR-0001](../../docs/adr/ADR-0001-repo-entorno-desarrollo-no-plugin.md):
la arquitectura de este repositorio prevalece sobre lo que recomiende una skill
genérica de WordPress. Aquí no se crea un fichero bootstrap de plugin, ni
cabeceras de plugin, ni `readme.txt`, ni hooks de activación, ni se asume que en
producción existan rutas relativas a un plugin.
