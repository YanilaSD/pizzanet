<?php

namespace App\Providers;

use App\Services\BitacoraService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Livewire\Volt\Volt;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->addNamespace('layouts', resource_path('views/components/layouts'));
        Volt::mount([
            resource_path('views/livewire'),
            resource_path('views/pages'),
        ]);

        Event::listen(Login::class, function (Login $event) {
            BitacoraService::registrar(
                'login',
                'Inició sesión',
                'auth',
                $event->user->id
            );
        });

        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                BitacoraService::registrar(
                    'logout',
                    'Cerró sesión',
                    'auth',
                    $event->user->id
                );
            }
        });
    }
}
