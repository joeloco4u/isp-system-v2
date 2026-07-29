<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    // Activamos el borrado lógico en este modelo
    // Ahora cuando se llame a $ticket->delete(), Laravel hará:
    // UPDATE tickets SET deleted_at = NOW() WHERE id = ...
    // El registro NO se elimina físicamente, solo se "esconde".
    use SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'client_id',
        'description',
        'employee_id',
        'report_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
