<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\ClientCreated;
use App\Listeners\ProcessClientWelcome;

class EventServiceProvider extends ServiceProvider
{
    /**
     * "Mapa" de eventos → listeners.
     *
     * Aquí le decimos a Laravel: 
     * "Cuando ocurra ClientCreated, ejecuta ProcessClientWelcome"
     */
    protected $listen = [
        ClientCreated::class => [
            ProcessClientWelcome::class,
        ],
    ];

    /**
     * Registra cualquier cosa adicional.
     * Por ahora no necesitamos nada más.
     */
    public function boot(): void
    {
        parent::boot();
    }
}
