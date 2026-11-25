<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExcepcionMedico extends Model
{
    protected $table = 'excepciones_medicos';

    protected $fillable = [
        'medico_id',
        'fecha',
        'tipo',
        'hora_inicio',
        'hora_fin',
        'motivo'
    ];

    protected $casts = [
        'fecha' => 'date'
    ];

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class, 'medico_id');
    }
}