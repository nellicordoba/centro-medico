<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;
use App\Models\DisponibilidadMedico;

class DisponibilidadMedicoController extends Controller
{
    // LISTAR HORARIOS DE LOS MÉDICOS
    public function index()
    {
        $disponibilidades = DisponibilidadMedico::with('medico')
            ->orderBy('medico_id')
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        return view('disponibilidades-medicos.index', compact('disponibilidades'));
    }

    // FORMULARIO PARA REGISTRAR HORARIO
    public function create()
    {
        $medicos = Medico::orderBy('nombre')->get();

        return view('disponibilidades-medicos.create', compact('medicos'));
    }

    // GUARDAR HORARIO
    public function store(Request $request)
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'dia_semana' => 'required|integer|between:0,6',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'duracion_consulta' => 'required|integer|between:10,120',
        ], [
            'medico_id.required' => 'Debes seleccionar un médico.',
            'medico_id.exists' => 'El médico seleccionado no existe.',
            'dia_semana.required' => 'Debes seleccionar un día.',
            'hora_fin.after' => 'La hora de finalización debe ser posterior a la hora de inicio.',
            'duracion_consulta.between' => 'La duración debe estar entre 10 y 120 minutos.',
        ]);

        $existe = DisponibilidadMedico::where('medico_id', $request->medico_id)
            ->where('dia_semana', $request->dia_semana)
            ->where('activo', true)
            ->where('hora_inicio', '<', $request->hora_fin)
            ->where('hora_fin', '>', $request->hora_inicio)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'El horario se cruza con otra disponibilidad registrada para este médico.'
                ]);
        }

        DisponibilidadMedico::create([
            'medico_id' => $request->medico_id,
            'dia_semana' => $request->dia_semana,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'duracion_consulta' => $request->duracion_consulta,
            'activo' => true,
        ]);

        return redirect()->route('disponibilidades-medicos.index')
            ->with('success', 'Horario registrado correctamente.');
    }

    // CONSULTAR UN HORARIO
    public function show(string $id)
    {
        $disponibilidad = DisponibilidadMedico::with('medico')
            ->findOrFail($id);

        return view('disponibilidades-medicos.show', compact('disponibilidad'));
    }

    // FORMULARIO PARA EDITAR
    public function edit(string $id)
    {
        $disponibilidad = DisponibilidadMedico::findOrFail($id);
        $medicos = Medico::orderBy('nombre')->get();

        return view('disponibilidades-medicos.edit', compact(
            'disponibilidad',
            'medicos'
        ));
    }

    // ACTUALIZAR HORARIO
    public function update(Request $request, string $id)
    {
        $disponibilidad = DisponibilidadMedico::findOrFail($id);

        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'dia_semana' => 'required|integer|between:0,6',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'duracion_consulta' => 'required|integer|between:10,120',
            'activo' => 'nullable|boolean',
        ]);

        $existe = DisponibilidadMedico::where('medico_id', $request->medico_id)
            ->where('dia_semana', $request->dia_semana)
            ->where('activo', true)
            ->where('id', '!=', $disponibilidad->id)
            ->where('hora_inicio', '<', $request->hora_fin)
            ->where('hora_fin', '>', $request->hora_inicio)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'El horario se cruza con otra disponibilidad registrada para este médico.'
                ]);
        }

        $disponibilidad->update([
            'medico_id' => $request->medico_id,
            'dia_semana' => $request->dia_semana,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'duracion_consulta' => $request->duracion_consulta,
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('disponibilidades-medicos.index')
            ->with('success', 'Horario actualizado correctamente.');
    }

    // ELIMINAR HORARIO
    public function destroy(string $id)
    {
        $disponibilidad = DisponibilidadMedico::findOrFail($id);

        $disponibilidad->delete();

        return redirect()->route('disponibilidades-medicos.index')
            ->with('success', 'Horario eliminado correctamente.');
    }
}