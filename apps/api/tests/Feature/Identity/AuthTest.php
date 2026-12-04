<?php

use App\Models\User;
use App\Modules\Identity\Models\Company;

it('registra empresa e primeiro usuário e devolve token', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'company' => ['name' => 'Acme Ltda'],
        'user' => ['name' => 'Murilo', 'email' => 'murilo@acme.test', 'password' => 'secret-123'],
    ]);

    $response->assertCreated()
        ->assertJsonStructure(['access_token', 'user' => ['id', 'email', 'company' => ['id', 'name']]])
        ->assertJsonPath('user.company.name', 'Acme Ltda');

    expect(Company::count())->toBe(1)
        ->and(User::first()->company_id)->toBe(Company::first()->id);
});

it('faz login com credenciais válidas', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password'])
        ->assertOk()
        ->assertJsonPath('user.email', $user->email);
});

it('recusa senha errada', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'errada'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

it('retorna o usuário autenticado e encerra a sessão', function () {
    $user = User::factory()->create(['password' => 'password']);
    $token = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password'])->json('access_token');

    $this->withToken($token)->getJson('/api/v1/auth/me')->assertOk()->assertJsonPath('data.id', $user->id);
    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();

    expect($user->tokens()->count())->toBe(0);
});

it('bloqueia rotas protegidas sem token', function () {
    $this->getJson('/api/v1/tasks')->assertUnauthorized();
});
