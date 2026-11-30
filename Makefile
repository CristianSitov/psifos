# sitov.ro dev helpers. The app runs in the workspace mirror (../docker): this folder is
# /var/www/sitov.ro/current there (production's release symlink), served by production's vhost
# and the shared PHP 8.3 www pool.
# Usage: `make setup` once, then `make up`. App: https://sitov.ro.local
.DEFAULT_GOAL := help
MIRROR := $(MAKE) -C ../docker
# composer/artisan as the pool's user, in the mirror's PHP 8.3 container.
APP := docker exec -i -u www-data -w /var/www/sitov.ro/current heritage-php83
MYSQL := docker exec -i heritage-mysql mysql -uroot -psecret
NODE := docker run --rm -v "$(CURDIR)":/app -w /app node:22-alpine
PROD := ssh -p 2221 root@heritageoftimisoara.ro
DB := sitov_ro_alegeri2024
SITE := https://sitov.ro.local

.PHONY: help
help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | \
		awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-10s\033[0m %s\n", $$1, $$2}'

.PHONY: env
env: ## Create .env from .env.docker if missing
	@test -f .env || cp .env.docker .env

.PHONY: setup
setup: env up ## First-time setup: deps, key, production's DB, assets
	$(APP) composer install --no-interaction
	@grep -q '^APP_KEY=base64' .env || $(APP) php artisan key:generate
	$(MAKE) pull-db
	$(MAKE) assets
	@echo "\nSetup complete. App at $(SITE)"

.PHONY: assets
assets: ## Build the frontend (public/build is gitignored; production builds it in CI)
	$(NODE) sh -lc "npm ci --no-audit --no-fund && npm run build"

.PHONY: db-import
db-import: ## Load $(DB).sql (gitignored; refresh it with pull-db) into the mirror's MySQL
	$(MIRROR) up
	@# Same DB and user names as production; the password is local only (.env).
	echo "CREATE DATABASE IF NOT EXISTS $(DB); CREATE USER IF NOT EXISTS 'alegeri2024'@'%' IDENTIFIED BY 'local'; GRANT ALL ON $(DB).* TO 'alegeri2024'@'%';" | $(MYSQL)
	@# The tests refresh their own database (phpunit.xml), never this one.
	echo "CREATE DATABASE IF NOT EXISTS sitov_ro_testing; GRANT ALL ON sitov_ro_testing.* TO 'alegeri2024'@'%';" | $(MYSQL)
	$(MYSQL) $(DB) < $(DB).sql

.PHONY: pull-db
pull-db: ## Replace $(DB).sql with a fresh production dump (real user accounts: keep it local), then import it
	$(PROD) "mysqldump --single-transaction --no-tablespaces $(DB)" > $(DB).sql
	$(MAKE) db-import

.PHONY: up
up: ## Start the workspace mirror, which serves this folder
	$(MIRROR) up
	@echo "app: $(SITE)   inbox: http://localhost:8025"

.PHONY: test
test: ## Run the test suite (against sitov_ro_testing, not the app's database)
	$(APP) php artisan test

.PHONY: sh
sh: ## Shell into the mirror's PHP 8.3 container as www-data
	docker exec -it -u www-data -w /var/www/sitov.ro/current heritage-php83 bash
