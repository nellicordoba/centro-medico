<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Medico extends Model
{
    protected $fillable = [
        'usuario_id',
        'nombre',
        'apellido',
        'identificacion',
        'especialidad',
        'email',
        'telefono'
    ];

    // Relación con el usuario que tiene acceso al sistema
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Citas asignadas al médico
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'medico_id');
    }

    // Disponibilidades del médico
    public function disponibilidades(): HasMany
    {
        return $this->hasMany(DisponibilidadMedico::class, 'medico_id');
    }

    // Excepciones del horario del médico
    public function excepciones(): HasMany
    {
        return $this->hasMany(ExcepcionMedico::class, 'medico_id');
    }
}
