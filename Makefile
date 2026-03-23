# ═══════════════════════════════════════════════════════════
#  Laravel Starter — Makefile
# ═══════════════════════════════════════════════════════════
.PHONY: help install up fresh test coverage lint lint-check analyse clear optimize module docker-up docker-down

G  := \033[0;32m
Y  := \033[0;33m
C  := \033[0;36m
R  := \033[0m

help: ## Afficher cette aide
	@echo ""; echo "$(C)═══ Laravel Starter ═══$(R)"
	@grep -E '^[a-zA-Z_-]+:.*?## ' Makefile \
		| awk 'BEGIN {FS=":.*?## "}; {printf "  $(Y)%-16s$(R) %s\n", $$1, $$2}'
	@echo ""

install: ## Installation complète
	@echo "$(G)Installation...$(R)"
	composer install
	npm install
	@[ -f .env ] || cp .env.example .env
	php artisan key:generate
	php artisan migrate --seed
	php artisan storage:link
	@echo "$(G)✓ Prêt — lance : make up$(R)"

up: ## Démarrer PHP + Vite
	php artisan serve &
	npm run dev

docker-up: ## Démarrer Docker
	docker-compose up -d
	@echo "$(G)✓ App  : http://localhost:8000$(R)"
	@echo "$(G)✓ Mail : http://localhost:8025$(R)"

docker-down: ## Arrêter Docker
	docker-compose down

fresh: ## Reset DB + seeders
	php artisan migrate:fresh --seed
	@echo "$(G)✓ DB réinitialisée$(R)"

test: ## Lancer tous les tests
	php artisan test

test-api: ## Tests API uniquement
	php artisan test tests/Feature/Api

test-web: ## Tests Web uniquement
	php artisan test tests/Feature/Web

coverage: ## Tests + couverture de code
	php artisan test --coverage --min=80

lint: ## Formatter le code (Pint)
	./vendor/bin/pint
	@echo "$(G)✓ Code formaté$(R)"

lint-check: ## Vérifier le style sans modifier
	./vendor/bin/pint --test

analyse: ## Analyse statique (PHPStan)
	./vendor/bin/phpstan analyse

clear: ## Vider tous les caches
	php artisan optimize:clear
	@echo "$(G)✓ Caches vidés$(R)"

optimize: ## Optimiser pour la production
	php artisan optimize
	php artisan view:cache
	@echo "$(G)✓ Optimisé$(R)"

module: ## Générer un module complet
	@read -p "Nom du module (ex: Post) : " name; \
	php artisan make:module $$name

routes: ## Lister toutes les routes
	php artisan route:list --columns=method,uri,name,middleware

shell: ## Shell PHP dans Docker
	docker-compose exec app sh

tinker: ## Ouvrir Tinker
	php artisan tinker
