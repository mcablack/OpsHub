# ◆ OpsHub

[![CI](https://github.com/mcablack/opshub/actions/workflows/ci.yml/badge.svg)](https://github.com/mcablack/opshub/actions/workflows/ci.yml)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Vue 3](https://img.shields.io/badge/Vue-3-42b883?logo=vue.js&logoColor=white)
![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)

**Plataforma de operações multiempresa** (tarefas, escalas, estoque e medições) que cresce por módulos.
É também o meu projeto central de aprendizado: cada tecnologia nova entra aqui resolvendo um problema
real do produto, com decisão registrada (ADR), testes e um case publicado no portfólio.

![Lista de tarefas](docs/screenshots/tarefas.png)

---

## Stack

| Camada | Tecnologias |
| --- | --- |
| Back-end | PHP 8.4, Laravel 13, Sanctum (tokens), Eloquent, filas com Redis, eventos de domínio |
| Front-end | Vue 3 (Composition API), TypeScript, Vite, Pinia, Vue Router, Axios |
| Dados | PostgreSQL 17, Redis 7 |
| Qualidade | Pest (feature + testes de arquitetura), Vitest + Vue Test Utils, Pint, vue-tsc |
| Infra | Docker (multi-stage), Docker Compose, Nginx, Mailpit, GitHub Actions |

## Como rodar

Requisitos: **Docker Desktop** e **Git**. Nada mais.

```bash
git clone https://github.com/mcablack/opshub.git
cd opshub
docker compose up -d --build      # ou: make setup
```

Na primeira subida o container da API instala as dependências, gera a chave, roda as migrations e
popula os dados de demonstração sozinho. Leva alguns minutos; acompanhe com `docker compose logs -f api`.

| Serviço | Endereço |
| --- | --- |
| Front-end | http://localhost:5173 |
| API | http://localhost:8000/api/v1 |
| Mailpit (e-mails enviados pela fila) | http://localhost:8025 |

### Usuários de demonstração (senha `password`)

| Empresa | E-mail |
| --- | --- |
| Tech Solutions | admin@techsolutions.com |
| Tech Solutions | maria@techsolutions.com |
| Digital Marketing | admin@digitalmarketing.com |
| Digital Marketing | ana@digitalmarketing.com |
| StartupX | admin@startupx.com |

Entre com usuários de empresas diferentes para ver o isolamento: cada um só enxerga as tarefas da própria empresa.

### Comandos úteis

```bash
make test     # testes da API (Pest) e do front (Vitest)
make reset    # recria o banco com dados de demo
make lint     # formata o PHP com Pint
make logs     # acompanha os logs
```

Sem `make` (Windows sem Git Bash): `docker compose exec api php artisan test`, `docker compose exec api php artisan migrate:fresh --seed`.

## Arquitetura

Monorepo com um **monolito modular**. Os módulos não se chamam direto: conversam por eventos e
contratos, para que qualquer um possa virar serviço separado sem reescrever regra de negócio.

```text
opshub/
├── apps/
│   ├── api/                      # Laravel 13
│   │   └── app/Modules/
│   │       ├── Identity/         # empresas, usuários, autenticação, isolamento multiempresa
│   │       └── Tasks/            # tarefas: enums, eventos, listener na fila, export CSV
│   └── web/                      # Vue 3 + TypeScript
├── infra/docker/                 # Dockerfile (dev e prod), Nginx
├── docs/
│   ├── adr/                      # decisões de arquitetura
│   └── cases/                    # cases do portfólio (formato STAR)
├── .github/workflows/ci.yml      # Pint, Pest, vue-tsc, Vitest, build, Docker + smoke test
└── compose.yaml
```

Fluxo de uma tarefa criada:

```text
POST /api/v1/tasks ──► Task::create ──► evento TaskCreated ──► fila (Redis) ──► SendTaskNotification ──► e-mail (Mailpit)
```

O controller não sabe que existe e-mail. Na fase de mensageria, o mesmo evento passa a ser publicado no Kafka.

### Decisões registradas

- [ADR 0001: monolito modular primeiro](docs/adr/0001-monolito-modular-primeiro.md)
- [ADR 0002: Sanctum em vez de JWT](docs/adr/0002-sanctum-em-vez-de-jwt.md)
- [ADR 0003: notificações por eventos de domínio](docs/adr/0003-notificacoes-por-eventos.md)

### Regras de arquitetura (testadas no CI)

`tests/Arch/ArchTest.php` falha o build se o módulo Identity depender de Tasks, se sobrar `dd()`/`dump()`
no código ou se funções inseguras do PHP forem usadas.

## API

Todas as rotas ficam sob `/api/v1` e, exceto login e cadastro, exigem `Authorization: Bearer <token>`.

| Método | Rota | Descrição |
| --- | --- | --- |
| POST | `/auth/register` | Cria empresa e primeiro usuário |
| POST | `/auth/login` | Devolve token |
| GET | `/auth/me` | Usuário logado e empresa |
| POST | `/auth/logout` | Revoga o token atual |
| GET | `/tasks?status=&priority=&search=&page=` | Lista paginada com filtros |
| POST | `/tasks` | Cria tarefa |
| GET / PUT / DELETE | `/tasks/{id}` | Detalha, atualiza, remove |
| GET | `/tasks/export` | CSV (streaming) com os mesmos filtros |

## Roadmap

| Versão | Fase | Status |
| --- | --- | --- |
| v0.1 | **Fundação**: core modular, Tarefas, testes, CI, Docker | ✅ entregue |
| v0.2 | Produto modular: Pessoas e Escalas, Estoque, Horizon | ⏳ próxima |
| v0.3 | Cloud: deploy na AWS com Terraform, demo pública | |
| v0.4 | IA no produto: Laravel AI SDK, RAG com pgvector, servidor MCP | |
| v0.5 | Distribuído: Kafka + outbox, serviço de notificações extraído | |
| v0.6 | Escala: busca, observabilidade, novas stacks como serviço | |

Histórico em [CHANGELOG.md](CHANGELOG.md). Cases em [docs/cases](docs/cases).

## Problemas comuns

- **Porta em uso (5173, 8000, 8025, 5432):** pare o serviço que usa a porta ou troque o mapeamento em `compose.yaml`.
- **E-mail não aparece no Mailpit:** confira se o container `queue` está de pé com `docker compose ps`.
- **Erro de permissão em `storage/`:** `docker compose exec api chown -R www-data:www-data storage bootstrap/cache`.

---

Feito por [Murilo Araújo](https://www.linkedin.com/in/murilo-coelho). A base veio do meu desafio técnico
[desafioTarefas](https://github.com/mcablack/desafioTarefas) (Laravel 8 + Vue 2), reescrito aqui em Laravel 13 + Vue 3.
