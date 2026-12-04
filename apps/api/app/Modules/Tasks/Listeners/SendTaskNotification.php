<?php

namespace App\Modules\Tasks\Listeners;

use App\Modules\Tasks\Events\TaskCompleted;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Mail\TaskCompletedMail;
use App\Modules\Tasks\Mail\TaskCreatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

/**
 * Envia o e-mail fora da requisição (fila). Substitui o SendTaskEmailJob do
 * desafioTarefas: o controller não sabe mais que existe e-mail, só o evento.
 */
class SendTaskNotification implements ShouldQueue
{
    public int $tries = 3;

    /** @var array<int, int> segundos entre tentativas */
    public array $backoff = [10, 30, 60];

    public function handle(TaskCreated|TaskCompleted $event): void
    {
        $task = $event->task->loadMissing('author');

        if (! $task->author) {
            return;
        }

        $mail = $event instanceof TaskCreated
            ? new TaskCreatedMail($task)
            : new TaskCompletedMail($task);

        Mail::to($task->author->email)->send($mail);
    }
}
