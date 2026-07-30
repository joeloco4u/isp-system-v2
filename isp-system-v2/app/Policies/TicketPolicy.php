<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * view(): Determina si un usuario puede VER un ticket específico.
     *
     * ¿Por qué necesitamos esto?
     * Porque si un cliente malicioso cambia el ID en la URL:
     *   /tickets/5  =>  /tickets/10
     * Sin esta policy, podría ver tickets de OTROS clientes.
     *
     * La política resuelve:
     * - admin:     siempre puede ver todo (rol dueño/supervisor)
     * - tecnico:   siempre puede ver todo (necesita ver tickets asignados)
     * - cliente:   SOLO puede ver sus propios tickets (client_id == su perfil)
     *
     * @param  User    $user    El usuario autenticado (Laravel lo pasa automáticamente)
     * @param  Ticket  $ticket  El ticket que se quiere ver
     * @return bool
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // ---------------------------------------------------------------
        // REGLA 1: admin y tecnico ven todo
        // ---------------------------------------------------------------
        // Si el usuario es admin o técnico, le permitimos ver cualquier ticket.
        // ¿Por qué? Porque necesitan dar soporte a todos los clientes.
        if ($user->role === 'admin' || $user->role === 'tecnico') {
            return true;
        }

        // ---------------------------------------------------------------
        // REGLA 2: cliente solo ve sus propios tickets
        // ---------------------------------------------------------------
        // Un "cliente" tiene un perfil vinculado a un Client.
        // Asumimos que cuando un User es 'cliente', su email coincide
        // con el email del Client, o que tenemos una relación User->Client.
        //
        // Para mantenerlo simple: verificamos que el client_id del ticket
        // coincida con el Client que tiene el MISMO email que el User.
        //
        // NOTA: Si tu sistema vincula User con Client de otra forma
        // (ej: user_id en clients), ajusta esta lógica.
        if ($user->role === 'cliente') {
            // Buscamos el cliente asociado a este usuario por su email
            $client = \App\Models\Client::where('email', $user->email)->first();

            // Si encontramos un cliente y su ID coincide con el del ticket:
            // el ticket es suyo => permitimos la vista
            if ($client && $ticket->client_id === $client->id) {
                return true;
            }
        }

        // Si ningún caso aplicó, denegamos el acceso
        return false;
    }

    /**
     * create(): ¿Puede el usuario crear tickets?
     * Cualquier usuario autenticado puede crear un ticket.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * update(): ¿Puede el usuario editar un ticket?
     * Solo admin y técnico pueden editar tickets.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        return in_array($user->role, ['admin', 'tecnico']);
    }

    /**
     * delete(): ¿Puede el usuario eliminar un ticket?
     * Solo admin puede eliminar tickets.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->role === 'admin';
    }
}
