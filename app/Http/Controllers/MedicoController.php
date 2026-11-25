<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medico;
use App\Models\Cita;

class MedicoController extends Controller
{
    // ADMINISTRADOR: listar médicos
    public function index()
    {
        $medicos = Medico::orderBy('id', 'desc')->get();

        return view('medicos.index', compact('medicos'));
    }

    // RECEPCIONISTA: consultar médicos
    public function indexRecepcionista()
    {
        $medicos = Medico::orderBy('id', 'desc')->get();

        return view('medicos.recepcion', compact('medicos'));
    }

    // ADMINISTRADOR: formulario de registro
    public function create()
    {
        return view('medicos.create');
    }

    // ADMINISTRADOR: guardar médico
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

        return redirect()->route('medicos.index')
            ->with('success', 'Médico registrado correctamente.');
    }

    // ADMINISTRADOR: editar médico
    public function edit($id)
    {
        $medico = Medico::findOrFail($id);

        return view('medicos.edit', compact('medico'));
    }

    // ADMINISTRADOR: actualizar médico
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

        return redirect()->route('medicos.index')
            ->with('success', 'Médico actualizado correctamente.');
    }

    // ADMINISTRADOR: eliminar médico
    public function destroy($id)
    {
        $medico = Medico::findOrFail($id);

        $medico->delete();

        return redirect()->route('medicos.index')
            ->with('success', 'Médico eliminado correctamente.');
    }

    // MÉDICO: consultar sus propias citas
    public function misCitas()
    {
        $medico = Medico::where('email', Auth::user()->email)
            ->firstOrFail();

        $citas = Cita::with('paciente')
            ->where('medico_id', $medico->id)
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->get();

        return view('medico.mis-citas', compact('medico', 'citas'));
    }
}
