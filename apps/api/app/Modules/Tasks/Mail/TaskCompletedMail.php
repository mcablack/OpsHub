<?php

namespace App\Modules\Tasks\Mail;

use App\Modules\Tasks\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TaskCompletedMail extends Mailable
{
    use Queueable;

    public function __construct(public Task $task) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Tarefa concluída: {$this->task->title}");
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.tasks.completed');
    }
}
