<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use App\Modules\Identity\Concerns\BelongsToCompany;
use App\Modules\Tasks\Enums\TaskPriority;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\TaskCompleted;
use App\Modules\Tasks\Events\TaskCreated;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'description', 'status', 'priority', 'due_date', 'company_id', 'user_id'])]
#[UseFactory(TaskFactory::class)]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use BelongsToCompany, HasFactory;

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'priority' => TaskPriority::class,
            'due_date' => 'date',
        ];
    }

    /**
     * Eventos de domínio. Hoje são eventos Laravel locais; na fase Distribuído
     * o mesmo evento passa a ser publicado no Kafka (outbox), sem mudar quem dispara.
     */
    protected static function booted(): void
    {
        static::created(fn (Task $task) => TaskCreated::dispatch($task));

        static::updated(function (Task $task): void {
            if ($task->wasChanged('status') && $task->status === TaskStatus::Done) {
                TaskCompleted::dispatch($task);
            }
        });
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @param Builder<Task> $query */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['priority'] ?? null, fn ($q, $v) => $q->where('priority', $v))
            ->when($filters['search'] ?? null, fn ($q, $v) => $q->where('title', 'like', "%{$v}%"));
    }
}
