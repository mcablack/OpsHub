# Atalhos do OpsHub. No Windows, rode pelo Git Bash ou WSL; ou use os comandos docker compose direto.
.DEFAULT_GOAL := help
DC = docker compose
API = $(DC) exec api

help: ## Lista os comandos
	@grep -E '^[a-z-]+:.*?## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  make %-10s %s\n", $$1, $$2}'

setup: ## Primeira vez: sobe tudo, instala dependências, migra e popula a demo
	$(DC) up -d --build
	@echo ""
	@echo "Pronto. Front: http://localhost:5173  API: http://localhost:8000/api/v1  Mailpit: http://localhost:8025"
	@echo "Login: admin@techsolutions.com / password"

up: ## Sobe os containers
	$(DC) up -d

down: ## Derruba os containers (mantém o banco)
	$(DC) down

reset: ## Recria o banco do zero com dados de demo
	$(API) php artisan migrate:fresh --seed --force

test: ## Roda todos os testes (API e front)
	$(API) php artisan test
	$(DC) exec web npm test

lint: ## Formata o PHP com Pint
	$(API) ./vendor/bin/pint

logs: ## Acompanha os logs
	$(DC) logs -f --tail=100

sh: ## Abre um shell na API
	$(API) sh
