<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Paciente;

class PacienteController extends Controller
{
    // ADMINISTRADOR: Mostrar pacientes
    public function index()
    {
        $pacientes = Paciente::orderBy('id', 'desc')->get();

        return view('pacientes.index', compact('pacientes'));
    }

    // ADMINISTRADOR: Formulario de registro
    public function create()
    {
        return view('pacientes.create');
    }

    // RECEPCIONISTA: Consultar pacientes
    public function indexRecepcionista()
    {
        $pacientes = Paciente::orderBy('id', 'desc')->get();

        return view('pacientes.recepcion', compact('pacientes'));
    }

    // RECEPCIONISTA: Formulario de registro
    public function createRecepcionista()
    {
        return view('pacientes.create-recepcion');
    }

    // ADMINISTRADOR Y RECEPCIONISTA: Guardar paciente
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:pacientes,identificacion',
            'email' => 'required|email|max:255|unique:pacientes,email',
            'telefono' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date|before_or_equal:today',
        ]);

        Paciente::create($request->only([
            'nombre',
            'apellido',
            'identificacion',
            'email',
            'telefono',
            'fecha_nacimiento'
        ]));

        $usuario = Auth::user();

        if ($usuario && $usuario->rol === 'recepcionista') {
            return redirect()
                ->route('recepcionista.pacientes.index')
                ->with('success', 'Paciente registrado correctamente.');
        }

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente registrado correctamente.');
    }

    // ADMINISTRADOR: Formulario de edición
    public function edit($id)
    {
        $paciente = Paciente::findOrFail($id);

        return view('pacientes.edit', compact('paciente'));
    }

    // ADMINISTRADOR: Actualizar paciente
    public function update(Request $request, $id)
    {
        $paciente = Paciente::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:pacientes,identificacion,' . $id,
            'email' => 'required|email|max:255|unique:pacientes,email,' . $id,
            'telefono' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date|before_or_equal:today',
        ]);

        $paciente->update($request->only([
            'nombre',
            'apellido',
            'identificacion',
            'email',
            'telefono',
            'fecha_nacimiento'
        ]));

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente actualizado correctamente.');
    }

    // ADMINISTRADOR: Eliminar paciente
    public function destroy($id)
    {
        $paciente = Paciente::findOrFail($id);

        $paciente->delete();

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente eliminado correctamente.');
    }
}