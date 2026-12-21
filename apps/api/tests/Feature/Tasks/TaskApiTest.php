<?php

use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskCompleted;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Mail\TaskCompletedMail;
use App\Modules\Tasks\Mail\TaskCreatedMail;
use App\Modules\Tasks\Models\Task;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->user = User::factory()->create();
    Sanctum::actingAs($this->user);
});

function payload(array $override = []): array
{
    return [
        'title' => 'Revisar contrato',
        'description' => 'Checar cláusulas de multa',
        'status' => 'pending',
        'priority' => 'high',
        'due_date' => now()->addWeek()->toDateString(),
        ...$override,
    ];
}

it('cria tarefa na empresa do usuário', function () {
    $this->postJson('/api/v1/tasks', payload())
        ->assertCreated()
        ->assertJsonPath('data.title', 'Revisar contrato')
        ->assertJsonPath('data.priority_label', 'Alta');

    $task = Task::first();
    expect($task->company_id)->toBe($this->user->company_id)
        ->and($task->user_id)->toBe($this->user->id);
});

it('valida status e prioridade', function () {
    $this->postJson('/api/v1/tasks', payload(['status' => 'x', 'priority' => 'urgente', 'title' => '']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status', 'priority', 'title']);
});

it('lista com paginação e filtros', function () {
    Task::factory()->count(3)->pending()->create(['user_id' => $this->user->id]);
    Task::factory()->count(2)->create(['user_id' => $this->user->id, 'status' => TaskStatus::Done]);

    $this->getJson('/api/v1/tasks?status=done')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 2);
});

it('atualiza e remove tarefa', function () {
    $task = Task::factory()->pending()->create(['user_id' => $this->user->id]);

    $this->putJson("/api/v1/tasks/{$task->id}", payload(['title' => 'Novo título']))
        ->assertOk()->assertJsonPath('data.title', 'Novo título');

    $this->deleteJson("/api/v1/tasks/{$task->id}")->assertNoContent();
    expect(Task::count())->toBe(0);
});

it('isola tarefas entre empresas', function () {
    $other = Task::factory()->create(); // outra empresa
    Task::factory()->create(['user_id' => $this->user->id]);

    $this->getJson('/api/v1/tasks')->assertOk()->assertJsonCount(1, 'data');
    $this->getJson("/api/v1/tasks/{$other->id}")->assertNotFound();
    $this->putJson("/api/v1/tasks/{$other->id}", payload())->assertNotFound();
    $this->deleteJson("/api/v1/tasks/{$other->id}")->assertNotFound();
});

it('dispara TaskCreated ao criar e TaskCompleted só na transição para concluída', function () {
    Event::fake([TaskCreated::class, TaskCompleted::class]);

    $id = $this->postJson('/api/v1/tasks', payload())->json('data.id');
    Event::assertDispatched(TaskCreated::class);

    $this->putJson("/api/v1/tasks/{$id}", payload(['title' => 'Só renomeando']));
    Event::assertNotDispatched(TaskCompleted::class);

    $this->putJson("/api/v1/tasks/{$id}", payload(['status' => 'done']));
    $this->putJson("/api/v1/tasks/{$id}", payload(['status' => 'done', 'title' => 'De novo']));
    Event::assertDispatchedTimes(TaskCompleted::class, 1);
});

it('envia e-mails de criação e conclusão para o autor', function () {
    Mail::fake();

    $id = $this->postJson('/api/v1/tasks', payload())->json('data.id');
    $this->putJson("/api/v1/tasks/{$id}", payload(['status' => 'done']));

    Mail::assertSent(TaskCreatedMail::class, fn ($m) => $m->hasTo($this->user->email));
    Mail::assertSent(TaskCompletedMail::class, fn ($m) => $m->hasTo($this->user->email));
});

it('exporta CSV apenas com tarefas da empresa', function () {
    Task::factory()->create(['user_id' => $this->user->id, 'title' => 'Minha tarefa']);
    Task::factory()->create(['title' => 'Tarefa de outra empresa']);

    $csv = $this->get('/api/v1/tasks/export')->assertOk()->streamedContent();

    expect($csv)->toContain('Minha tarefa')->not->toContain('Tarefa de outra empresa');
});
