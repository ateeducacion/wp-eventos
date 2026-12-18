# Use the local wp-env pinned in package-lock.json and keep EVT_URL working.
WP_ENV = npx @wordpress/env
APP_URL ?= $(EVT_URL)
SNIPPET_APP_CHECK = check-public check-provision test-js test-plugin-check test-gallery

include vendor/ateeducacion/wp-snippet-app-kit/make/common.mk

# Bootstrap a clean clone before GNU Make reads the shared targets again.
vendor/ateeducacion/wp-snippet-app-kit/make/common.mk:
	composer install

up-info::
	@echo "  Aplicativo:       http://localhost:$(APP_PORT)/eventos-gestion/"
	@echo "  Eventos:          http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=evt_event"
	@echo "  Ponentes:         http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=evt_speaker"
	@echo "  Actividades:      http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=evt_activity"
	@echo "  Demo:             organizacion | organizacion2 | organizacion3  (password)"

# wp-env v11 replaced "clean" with "reset".
clean: check-docker ## Resetea los entornos (desarrollo y tests) y los vuelve a provisionar
	$(WP_ENV) reset development
	$(WP_ENV) reset tests
	@$(MAKE) provision

destroy: ## Destruye por completo los entornos de wp-env
	$(WP_ENV) destroy

logs: ## Muestra los logs del entorno
	$(WP_ENV) logs

shell: ## Abre una shell bash en el contenedor CLI
	$(WP_ENV) run cli bash

seed-demo: start-if-not-running ## Rehace los datos de demostración: usuarios y eventos
	@$(WP_ENV) run cli wp $(WP_URL) eval-file $(APP_MOUNT)/scripts/seed-demo.php

# Compatibility with existing local workflows.
snippet-check: check-snippets

# Version comes from the CHANGELOG heading, never from the tag: the bundle is
# committed before tagging, so a tag-derived version could never match it.
# The '#' must be escaped: in a variable assignment make would treat it as a
# comment and swallow the rest of the $(shell ...) call.
EVT_VERSION = $(shell grep -m1 -o '^\#\# \[[0-9.]*\]' CHANGELOG.md | sed 's/[^0-9.]//g')

release: ## Etiqueta la versión del CHANGELOG y publica la release en GitHub
	@test -n "$(EVT_VERSION)" || { echo "Sin cabecera '## [X.Y.Z]' en CHANGELOG.md"; exit 1; }
	@git diff --quiet && git diff --cached --quiet || { echo "Árbol sucio: haz commit antes de publicar."; exit 1; }
	@$(MAKE) --no-print-directory bundle
	@git diff --quiet -- snippets/ || { echo "El bundle no estaba regenerado: haz commit de snippets/ y repite."; exit 1; }
	@grep -q "@version $(EVT_VERSION)" snippets/evt-eventos-app.bundle.php \
		|| { echo "El bundle no lleva la versión $(EVT_VERSION)."; exit 1; }
	@git rev-parse -q --verify "refs/tags/v$(EVT_VERSION)" >/dev/null \
		&& { echo "El tag v$(EVT_VERSION) ya existe: sube la versión en CHANGELOG.md."; exit 1; } || true
	@echo "Publicando v$(EVT_VERSION)..."
	@awk '/^## \[/{if (n++) exit} n' CHANGELOG.md | tail -n +2 > /tmp/evt-release-notes.md
	git tag -a "v$(EVT_VERSION)" -m "v$(EVT_VERSION)"
	git push origin "v$(EVT_VERSION)"
	gh release create "v$(EVT_VERSION)" --title "v$(EVT_VERSION)" --notes-file /tmp/evt-release-notes.md
	@echo "Publicada v$(EVT_VERSION). Los snippets se despliegan después en el subsitio eventos."

# Browser fixtures need Chromium but do not use wp-env.
test-browser: ## Comprueba en un navegador real los tres escalones de la confirmación
	npm run test:browser

test-js: ## Ejecuta los tests unitarios de los guiones de assets/js (Vitest)
	npm run test:js

profile: check-docker bundle ## Perfil de rendimiento con SPX (admite LABEL=... y RUNS=...)
	@$(WP_ENV) start --spx > /dev/null
	@$(MAKE) --no-print-directory sync-snippets > /dev/null
	@RUNS="$(RUNS)" node scripts/profile.mjs $(LABEL)

profile-compare: ## Compara dos perfiles guardados (A=... B=...)
	@node scripts/profile.mjs compare $(A) $(B)

check-public: ## Comprueba que no se filtra nada que no pueda ir a un repositorio público
	node scripts/check-public.mjs

check-provision: ## Comprueba que la provisión propaga los fallos obligatorios
	node scripts/check-provision.mjs

test-gallery: ## Comprueba la galería y su limpieza en un repositorio efímero
	node --test tests/scripts/gallery.test.cjs

test-plugin-check: ## Prueba el veredicto de Plugin Check sin arrancar wp-env
	sh tests/shell/test-check-plugin-report.sh

# The v1.0.0 reusable workflow runs coverage immediately after provisioning.
# Attach Plugin Check to that environment until the kit provides this step.
ifeq ($(GITHUB_ACTIONS),true)
coverage: check-plugin
endif

# Keep the plugin wrapper local until the kit owns Plugin Check.
PLUGIN_CHECK_SLUG = evt-eventos
PLUGIN_CHECK_DIR = .evt-plugin-check

# Tokenizing the complete app exceeds the CLI container's 256 MiB budget.
# Raise the limit only for the WP-CLI process running Plugin Check.
check-plugin: start-if-not-running bundle ## Pasa WordPress Plugin Check sobre el código de los snippets
	@$(WP_ENV) run cli wp plugin is-installed plugin-check || $(WP_ENV) run cli wp plugin install plugin-check
	@$(WP_ENV) run cli wp plugin is-active plugin-check || $(WP_ENV) run cli wp plugin activate plugin-check
	@set -e; \
	report=$$(mktemp); \
	trap 'rm -f "$$report"; rm -rf "$(PLUGIN_CHECK_DIR)"' EXIT; \
	mkdir -p "$(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)"; \
	cp snippets/*.php "$(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)/"; \
	php build/plugin-check-wrapper.php "$(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)/$(PLUGIN_CHECK_SLUG).php"; \
	$(WP_ENV) run cli sh -ec 'test ! -e wp-content/plugins/$(PLUGIN_CHECK_SLUG) && cp -R "$(APP_MOUNT)/$(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)" wp-content/plugins/'; \
	trap 'rm -f "$$report"; rm -rf "$(PLUGIN_CHECK_DIR)"; $(WP_ENV) run cli rm -rf wp-content/plugins/$(PLUGIN_CHECK_SLUG)' EXIT; \
	status=0; \
	$(WP_ENV) run cli sh -ec 'exec php -d memory_limit=1024M "$$(command -v wp)" "$$@"' wp \
		plugin check $(PLUGIN_CHECK_SLUG) --exclude-checks=plugin_readme,offloading_files --format=ctrf > "$$report" || status=$$?; \
	php scripts/check-plugin-report.php "$$status" "$$report"

capturas: start-if-not-running ## Captura las pantallas en capturas/informe.html
	@npx playwright install chromium > /dev/null
	@ONLY="$(ONLY)" node scripts/capturas.mjs
	@echo "Informe: capturas/informe.html"

.PHONY: clean destroy logs shell seed-demo snippet-check release test-js test-browser profile profile-compare check-public check-provision test-plugin-check test-gallery check-plugin capturas
