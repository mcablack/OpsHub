<?php

/*
| Regras de arquitetura: rodam no CI e falham o build se alguém quebrar a
| fronteira entre módulos. É o que impede o monolito modular de virar bagunça.
*/

arch('não deixa debug esquecido')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->not->toBeUsed();

arch('Identity não conhece Tasks')
    ->expect('App\Modules\Identity')
    ->not->toUse('App\Modules\Tasks');

arch('controllers de módulo não usam outros controllers de módulo')
    ->expect('App\Modules\Tasks\Http\Controllers')
    ->not->toUse('App\Modules\Identity\Http\Controllers');

arch('enums são enums')
    ->expect('App\Modules\Tasks\Enums')
    ->toBeEnums();

arch('preset de segurança do PHP')->preset()->security();
