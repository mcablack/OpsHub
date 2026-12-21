---
title: Do desafio técnico a uma base com CI
version: v0.1.0
stack: [Laravel 13, Vue 3, TypeScript, PostgreSQL, Redis, Docker, GitHub Actions, Pest, Vitest]
---

# Do desafio técnico a uma base com CI

**Situação.** O ponto de partida era o desafioTarefas: um sistema multiempresa de tarefas em Laravel 8 e
Vue 2 que funcionava, mas exigia seis comandos manuais dentro de dois containers para rodar, não tinha
nenhum teste automatizado e misturava HTTP, regra de negócio e envio de e-mail no controller.

**Tarefa.** Transformar esse código na fundação de uma plataforma que vai receber novos módulos e
tecnologias por muito tempo, sem virar um emaranhado.

**Ação.**
- Reescrevi o domínio em Laravel 13 e Vue 3 + TypeScript, organizado em módulos (`Identity`, `Tasks`).
- Mudei o isolamento multiempresa de um middleware para um trait no model, que filtra e preenche
  `company_id` em qualquer consulta, não só nas rotas que lembram de usar o middleware.
- Troquei a chamada direta do job de e-mail por eventos de domínio com listener na fila.
- Escrevi testes de isolamento entre empresas, de eventos e de arquitetura, e coloquei tudo num CI que
  também sobe o ambiente Docker e faz um login de verdade.
- Automatizei o setup: `docker compose up` instala, migra e popula a demo.

**Resultado.**
- Setup de 6 passos manuais para 1 comando.
- 0 para 25 testes automatizados (18 na API, 7 no front), rodando a cada push.
- Regras de fronteira entre módulos verificadas pelo CI.
- Decisões documentadas em 3 ADRs.

Links: [README](../../README.md) · [ADRs](../adr) · [CHANGELOG](../../CHANGELOG.md)
