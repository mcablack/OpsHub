# ADR 0002: Sanctum em vez de JWT

- **Status:** aceito
- **Data:** 2026-12-04

## Contexto
O desafioTarefas usava `tymon/jwt-auth`. O pacote tem manutenção irregular e não acompanha as versões
novas do Laravel com a mesma rapidez. O front é uma SPA própria e o consumo da API é first-party.

## Opções consideradas
1. Manter JWT (`tymon/jwt-auth` ou fork).
2. Laravel Sanctum com tokens pessoais (Bearer).
3. Laravel Passport (OAuth2 completo).

## Decisão
Sanctum com tokens Bearer. É oficial, mantido junto com o framework, permite revogar um token
individualmente (logout real, coisa que JWT sem blacklist não faz) e não exige OAuth2, que seria
excessivo para clientes first-party.

## Consequências
- Logout revoga de fato o token no banco.
- Cada requisição consulta a tabela de tokens (custo baixo; cacheável se precisar).
- Se surgir integração de terceiros com OAuth, avaliar Passport num ADR novo.
