<?php

namespace App\Providers;

use App\Modules\Tasks\Events\TaskCompleted;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Listeners\SendTaskNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pega N+1 e atributos não preenchíveis cedo, fora de produção.
        Model::shouldBeStrict(! $this->app->isProduction());

        Event::listen([TaskCreated::class, TaskCompleted::class], SendTaskNotification::class);
    }
}
