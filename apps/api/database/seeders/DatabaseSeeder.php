<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Identity\Models\Company;
use App\Modules\Tasks\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Event;

/**
 * Mesmos dados de demonstração do desafioTarefas: 3 empresas, 5 usuários,
 * senha "password". Serve para provar o isolamento entre empresas na demo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Tech Solutions' => ['admin@techsolutions.com' => 'Admin Tech', 'maria@techsolutions.com' => 'Maria Souza'],
            'Digital Marketing' => ['admin@digitalmarketing.com' => 'Admin Digital', 'ana@digitalmarketing.com' => 'Ana Lima'],
            'StartupX' => ['admin@startupx.com' => 'Admin StartupX'],
        ];

        // Sem e-mails disparados pelo seed.
        Event::fake();

        foreach ($data as $companyName => $users) {
            $company = Company::factory()->create(['name' => $companyName]);

            foreach ($users as $email => $name) {
                $user = User::factory()->for($company)->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => 'password',
                ]);

                Task::factory()->count(6)->create(['user_id' => $user->id, 'company_id' => $company->id]);
            }
        }
    }
}
