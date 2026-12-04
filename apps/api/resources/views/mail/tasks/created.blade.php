<x-mail::message>
# Nova tarefa criada

**{{ $task->title }}**

Prioridade: {{ $task->priority->label() }} · Status: {{ $task->status->label() }}
@if($task->due_date)
· Prazo: {{ $task->due_date->format('d/m/Y') }}
@endif

{{ $task->description }}

Obrigado,<br>
{{ config('app.name') }}
</x-mail::message>
