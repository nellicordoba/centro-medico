<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medico extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'identificacion',
        'especialidad',
        'email',
        'telefono'
    ];

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'medico_id');
    }

    public function disponibilidades(): HasMany
    {
        return $this->hasMany(DisponibilidadMedico::class, 'medico_id');
    }

    public function excepciones(): HasMany
    {
        return $this->hasMany(ExcepcionMedico::class, 'medico_id');
    }
}
