<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\HistorialMedico;
use App\Models\Paciente;

class HistorialMedicoController extends Controller
{
    // Mostrar únicamente el historial del paciente autenticado
    public function index()
    {
        $paciente = Paciente::where(
            'usuario_id',
            Auth::id()
        )->firstOrFail();

        $historiales = HistorialMedico::with('medico')
            ->where('paciente_id', $paciente->id)
            ->orderBy('fecha_atencion', 'desc')
            ->get();

        return view('paciente.historial-medico', compact('historiales'));
    }
}