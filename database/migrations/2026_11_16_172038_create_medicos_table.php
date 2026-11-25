<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;

class MedicoController extends Controller
{
    // Mostrar listado de médicos
    public function index()
    {
        $medicos = Medico::orderBy('id', 'desc')->get();

        return view('medicos.index', compact('medicos'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('medicos.create');
    }

    // Guardar médico
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:medicos,identificacion',
            'especialidad' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:medicos,email',
            'telefono' => 'nullable|string|max:255',
        ]);

        Medico::create($request->only([
            'nombre',
            'apellido',
            'identificacion',
            'especialidad',
            'email',
            'telefono'
        ]));

        return redirect()
            ->route('medicos.index')
            ->with('success', 'Médico registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $medico = Medico::findOrFail($id);

        return view('medicos.edit', compact('medico'));
    }

    // Actualizar médico
    public function update(Request $request, $id)
    {
        $medico = Medico::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:medicos,identificacion,' . $id,
            'especialidad' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:medicos,email,' . $id,
            'telefono' => 'nullable|string|max:255',
        ]);

        $medico->update($request->only([
            'nombre',
            'apellido',
            'identificacion',
            'especialidad',
            'email',
            'telefono'
        ]));

        return redirect()
            ->route('medicos.index')
            ->with('success', 'Médico actualizado correctamente.');
    }

    // Eliminar médico
    public function destroy($id)
    {
        $medico = Medico::findOrFail($id);
        $medico->delete();

        return redirect()
            ->route('medicos.index')
            ->with('success', 'Médico eliminado correctamente.');
    }
}