# ADR 0003: Notificações por eventos de domínio

- **Status:** aceito
- **Data:** 2026-12-04

## Contexto
No desafioTarefas o controller disparava o job de e-mail diretamente e decidia quando a tarefa
"virou concluída". Isso acopla HTTP, regra de negócio e notificação no mesmo lugar.

## Decisão
O model `Task` emite eventos de domínio (`TaskCreated`, `TaskCompleted`). `TaskCompleted` só é emitido na
transição real de status para `done`, venha a mudança da API, de um comando ou de um job.
O listener `SendTaskNotification` implementa `ShouldQueue` (3 tentativas, backoff 10/30/60 s) e envia o e-mail.

## Consequências
- O controller fica só com HTTP; novas reações a eventos (auditoria, IA, métricas) entram como novos listeners.
- É o ponto de extração previsto para a fase de mensageria: publicar o mesmo evento no Kafka via outbox.
- Coberto por testes: emissão única de `TaskCompleted` e envio dos dois e-mails.
