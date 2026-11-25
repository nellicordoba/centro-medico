<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisponibilidadMedico extends Model
{
    protected $table = 'disponibilidades_medicos';

    protected $fillable = [
        'medico_id',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'duracion_consulta',
        'activo'
    ];

    protected $casts = [
        'dia_semana' => 'integer',
        'duracion_consulta' => 'integer',
        'activo' => 'boolean'
    ];

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class, 'medico_id');
    }
}
