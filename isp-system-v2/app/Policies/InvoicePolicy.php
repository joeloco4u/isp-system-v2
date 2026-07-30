<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    /**
     * view(): Determina si un usuario puede VER una factura específica.
     *
     * Misma lógica que TicketPolicy:
     * - admin:  ve todo
     * - tecnico: ve todo (necesita ver facturas de los clientes que atiende) 
     * - cliente: solo sus propias facturas
     */
    public function view(User $user, Invoice $invoice): bool
    {
        // Admin y técnico pueden ver cualquier factura
        if (in_array($user->role, ['admin', 'tecnico'])) {
            return true;
        }

        // Cliente: solo ve facturas donde client_id coincide con su perfil
        if ($user->role === 'cliente') {
            $client = \App\Models\Client::where('email', $user->email)->first();

            // Si el cliente existe y esta factura le pertenece, permitimos
            if ($client && $invoice->client_id === $client->id) {
                return true;
            }
        }

        return false;
    }

    /**
     * create(): Solo admin puede crear facturas.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'tecnico']);
    }

    /**
     * update(): Solo admin puede editar facturas.
     */
    public function update(User $user, Invoice $invoice): bool
    {
        return $user->role === 'admin';
    }

    /**
     * delete(): Solo admin puede eliminar facturas.
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->role === 'admin';
    }
}
