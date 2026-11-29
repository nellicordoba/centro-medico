<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Medico;
use App\Models\Cita;
use App\Models\User;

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

    // ADMINISTRADOR: guardar médico y crear su usuario
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:medicos,identificacion',
            'especialidad' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:medicos,email|unique:users,email',
            'telefono' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request) {

            $usuario = User::create([
                'name' => $request->nombre . ' ' . $request->apellido,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => 'medico',
            ]);

            Medico::create([
                'usuario_id' => $usuario->id,
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'identificacion' => $request->identificacion,
                'especialidad' => $request->especialidad,
                'email' => $request->email,
                'telefono' => $request->telefono,
            ]);
        });

        return redirect()->route('medicos.index')
            ->with('success', 'Médico y cuenta de acceso registrados correctamente.');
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

        DB::transaction(function () use ($request, $medico) {

            $medico->update($request->only([
                'nombre',
                'apellido',
                'identificacion',
                'especialidad',
                'email',
                'telefono'
            ]));

            if ($medico->usuario_id) {
                $medico->usuario->update([
                    'name' => $request->nombre . ' ' . $request->apellido,
                    'email' => $request->email,
                ]);
            }
        });

        return redirect()->route('medicos.index')
            ->with('success', 'Médico actualizado correctamente.');
    }

    // ADMINISTRADOR: eliminar médico
    public function destroy($id)
    {
        $medico = Medico::findOrFail($id);

        DB::transaction(function () use ($medico) {
            if ($medico->usuario_id) {
                $medico->usuario->delete();
            }

            $medico->delete();
        });

        return redirect()->route('medicos.index')
            ->with('success', 'Médico eliminado correctamente.');
    }

    // MÉDICO: consultar sus propias citas (MI AGENDA)
    public function misCitas()
    {
        $medico = Medico::where('usuario_id', Auth::id())
            ->firstOrFail();

        $citas = Cita::with('paciente')
            ->where('medico_id', $medico->id)
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->get();

        return view('medico.mis-citas', compact('medico', 'citas'));
    }

    // MÉDICO: consultar sus pacientes
    public function misPacientes()
    {
        $medico = Medico::where('usuario_id', Auth::id())
            ->firstOrFail();

        $citas = Cita::with('paciente')
            ->where('medico_id', $medico->id)
            ->orderBy('fecha', 'desc')
            ->get();

        $pacientes = $citas
            ->filter(function ($cita) {
                return $cita->paciente !== null;
            })
            ->unique('paciente_id')
            ->values()
            ->map(function ($cita) {
                return $cita->paciente;
            });

        return view('medico.mis-pacientes', compact('medico', 'pacientes'));
    }
}
