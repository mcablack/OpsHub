<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Tasks\Enums\TaskPriority;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Task> */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /** Títulos realistas para a demo não parecer lorem ipsum. */
    private const TITLES = [
        'Revisar contrato do fornecedor', 'Atualizar escala de dezembro', 'Conferir estoque de insumos',
        'Enviar relatório mensal ao cliente', 'Corrigir bug no login do app', 'Planejar sprint 12',
        'Renovar certificado SSL', 'Reunião de alinhamento com o time', 'Migrar banco para Postgres 17',
        'Treinar novo colaborador', 'Fechar folha de ponto', 'Responder chamados em aberto',
        'Configurar backup diário', 'Revisar orçamento do trimestre', 'Documentar API de pedidos',
        'Testar integração com o ERP', 'Organizar inventário do depósito', 'Aprovar trocas de turno',
    ];

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_id' => fn (array $attrs) => User::find($attrs['user_id'])->company_id,
            'title' => fake()->randomElement(self::TITLES),
            'description' => fake()->optional()->randomElement([
                'Prioridade combinada na reunião de segunda.',
                'Depende do retorno do financeiro.',
                'Checar com o gestor antes de concluir.',
                'Anexar evidências no chamado.',
            ]),
            'status' => fake()->randomElement(TaskStatus::cases()),
            'priority' => fake()->randomElement(TaskPriority::cases()),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+30 days'),
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => TaskStatus::Pending]);
    }
}
