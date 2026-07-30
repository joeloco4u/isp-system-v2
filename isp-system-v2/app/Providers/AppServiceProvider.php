<?php

namespace App\Providers;

use App\Models\Invoice;
use App\Models\Ticket;
use App\Policies\InvoicePolicy;
use App\Policies\TicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // ================================================================
        // REGISTRO DE POLICIES
        // ================================================================
        //
        // Aquí le decimos a Laravel: "Cada vez que trabajes con Ticket,
        // usa TicketPolicy para decidir quién puede hacer qué."
        //
        // Gate::policy(modelo, policy) vincula un modelo con su policy.
        //
        // ¿Por qué registrarlas aquí?
        // Porque Laravel necesita saber qué policy usar para cada modelo.
        // Sin este registro, $this->authorize() no sabría a qué policy llamar.
        //
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
    }
}
