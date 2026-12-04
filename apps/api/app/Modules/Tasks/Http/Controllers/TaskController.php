<?php

namespace App\Modules\Tasks\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tasks\Http\Requests\TaskRequest;
use App\Modules\Tasks\Http\Resources\TaskResource;
use App\Modules\Tasks\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaskController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $tasks = Task::query()
            ->with('author')
            ->filter($request->only('status', 'priority', 'search'))
            ->latest('id')
            ->paginate($request->integer('per_page', 10));

        return TaskResource::collection($tasks);
    }

    public function store(TaskRequest $request): JsonResponse
    {
        $task = Task::create([...$request->validated(), 'user_id' => $request->user()->id]);

        return (new TaskResource($task->load('author')))->response()->setStatusCode(201);
    }

    public function show(Task $task): TaskResource
    {
        return new TaskResource($task->load('author'));
    }

    public function update(TaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());

        return new TaskResource($task->load('author'));
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(status: 204);
    }

    /** CSV em streaming: não carrega tudo em memória, funciona com milhares de linhas. */
    public function export(Request $request): StreamedResponse
    {
        $query = Task::query()->filter($request->only('status', 'priority', 'search'));

        return response()->streamDownload(function () use ($query): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM para o Excel abrir acentos corretamente
            fputcsv($out, ['ID', 'Título', 'Descrição', 'Status', 'Prioridade', 'Prazo', 'Criada em'], ';');

            $query->lazyByIdDesc(500)->each(function (Task $task) use ($out): void {
                fputcsv($out, [
                    $task->id,
                    $task->title,
                    $task->description,
                    $task->status->label(),
                    $task->priority->label(),
                    $task->due_date?->format('d/m/Y'),
                    $task->created_at?->format('d/m/Y H:i'),
                ], ';');
            });

            fclose($out);
        }, 'tarefas_'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
