# Changelog

Formato baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/); versões seguem [SemVer](https://semver.org/lang/pt-BR/).

## [0.1.0] - 2026-12-04 · Fundação

### Adicionado
- Monorepo com API Laravel 13 (`apps/api`) e SPA Vue 3 + TypeScript (`apps/web`).
- Módulo **Identity**: empresas, usuários, cadastro de empresa, login e logout com Sanctum.
- Isolamento multiempresa por trait (`BelongsToCompany`) com global scope e preenchimento automático de `company_id`.
- Módulo **Tasks**: CRUD com filtros, busca e paginação, enums de status e prioridade, export CSV em streaming.
- Eventos de domínio `TaskCreated` e `TaskCompleted` com e-mail enviado pela fila (Redis).
- Docker Compose com Postgres 17, Redis 7, Nginx, Mailpit, worker de fila e Vite; setup automático na primeira subida.
- Dockerfile multi-stage com alvo de produção (opcache, sem dev-deps).
- 18 testes Pest (feature + arquitetura) e 7 testes Vitest.
- CI no GitHub Actions: Pint, Pest, vue-tsc, Vitest, build, imagem Docker e smoke test do ambiente.

### Mudado em relação ao desafioTarefas
- Laravel 8 → 13, Vue 2 (vue-cli) → Vue 3 (Vite + TS), MySQL → PostgreSQL, JWT → Sanctum.
- Setup manual em 6 passos dentro do container → `docker compose up`.
