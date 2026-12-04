# ADR 0001: Monolito modular primeiro

- **Status:** aceito
- **Data:** 2026-12-04

## Contexto
O OpsHub é ao mesmo tempo um produto e o lugar onde novas tecnologias (mensageria, IA, cloud) são
aprendidas. Começar com microsserviços adiaria por meses qualquer funcionalidade demonstrável e criaria
complexidade sem um problema que a justifique. Um monolito sem fronteiras, por outro lado, vira um
emaranhado onde extrair qualquer parte é caro.

## Opções consideradas
1. Monolito tradicional (tudo em `app/Models`, `app/Http`).
2. Microsserviços desde o início.
3. Monolito modular num monorepo, com serviços extraídos sob demanda.

## Decisão
Opção 3. O código de negócio vive em `app/Modules/<Módulo>`. Um módulo só fala com outro por eventos ou
interfaces, nunca importando controllers ou models alheios. Testes de arquitetura (Pest `arch()`) no CI
garantem a regra. Um módulo só vira serviço em `services/` com um ADR que justifique (escala, linguagem
diferente, deploy independente).

## Consequências
- Entrega rápida de valor com uma única aplicação para rodar e depurar.
- Extrair um serviço depois vira trocar o transporte (evento local para mensagem), não reescrever regra.
- Exige disciplina: a regra de fronteira precisa estar no CI, não só na cabeça.
