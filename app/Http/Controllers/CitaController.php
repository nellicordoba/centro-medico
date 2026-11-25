<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;

class CitaController extends Controller
{
    // COMPROBAR DISPONIBILIDAD DEL MÉDICO
    private function horarioOcupado($medicoId, $fecha, $hora, $ignorarCitaId = null)
    {
        $consulta = Cita::where('medico_id', $medicoId)
            ->whereDate('fecha', $fecha)
            ->whereTime('hora', $hora)
            ->whereIn('estado', ['pendiente', 'confirmada']);

        if ($ignorarCitaId !== null) {
            $consulta->where('id', '!=', $ignorarCitaId);
        }

        return $consulta->exists();
    }

    // LISTADO DE CITAS - ADMINISTRADOR
    public function index()
    {
        $citas = Cita::with(['paciente', 'medico'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return view('citas.index', compact('citas'));
    }

    // FORMULARIO CREAR CITA - ADMINISTRADOR
    public function create()
    {
        $pacientes = Paciente::orderBy('nombre')->get();
        $medicos = Medico::orderBy('nombre')->get();

        return view('citas.create', compact('pacientes', 'medicos'));
    }

    // REGISTRAR CITA - ADMINISTRADOR
    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
        ]);

        if ($this->horarioOcupado($request->medico_id, $request->fecha, $request->hora)) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene una cita en esa fecha y hora.'
            ]);
        }

        $citaPaciente = Cita::where('paciente_id', $request->paciente_id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($citaPaciente) {
            return back()->withInput()->withErrors([
                'hora' => 'El paciente ya tiene otra cita en esa fecha y hora.'
            ]);
        }

        Cita::create([
            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo' => $request->motivo,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.index')
            ->with('success', 'Cita médica registrada correctamente.');
    }

    // SOLICITAR CITA - PACIENTE
    public function solicitar()
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $medicos = Medico::orderBy('especialidad')
            ->orderBy('nombre')
            ->get();

        return view('paciente.solicitar-cita', compact('paciente', 'medicos'));
    }

    // GUARDAR SOLICITUD - PACIENTE
    public function guardarSolicitud(Request $request)
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $request->validate([
            'especialidad' => 'required|string',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
        ]);

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'No puedes solicitar una cita en una hora que ya pasó.'
            ]);
        }

        $medico = Medico::findOrFail($request->medico_id);

        if ($medico->especialidad !== $request->especialidad) {
            return back()->withInput()->withErrors([
                'medico_id' => 'El médico no pertenece a la especialidad seleccionada.'
            ]);
        }

        if ($this->horarioOcupado($request->medico_id, $request->fecha, $request->hora)) {
            return back()->withInput()->withErrors([
                'hora' => 'Este médico ya tiene una cita en esa fecha y hora.'
            ]);
        }

        $citaPaciente = Cita::where('paciente_id', $paciente->id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($citaPaciente) {
            return back()->withInput()->withErrors([
                'hora' => 'Ya tienes otra cita registrada en esa fecha y hora.'
            ]);
        }

        Cita::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo' => 'Solicitud de cita',
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.paciente')
            ->with('success', 'Tu solicitud de cita fue enviada correctamente.');
    }

    // MIS CITAS - PACIENTE
    public function misCitas()
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $citas = Cita::with('medico')
            ->where('paciente_id', $paciente->id)
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return view('paciente.mis-citas', compact('citas'));
    }

    // MOSTRAR FORMULARIO PARA REAGENDAR - PACIENTE
    public function formularioReagendar($id)
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $cita = Cita::where('id', $id)
            ->where('paciente_id', $paciente->id)
            ->with('medico')
            ->firstOrFail();

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return redirect()->route('citas.paciente')
                ->with('error', 'Esta cita ya no se puede reagendar.');
        }

        return view('paciente.reagendar-cita', compact('cita'));
    }

    // GUARDAR CAMBIOS DE FECHA Y HORA - PACIENTE
    public function reagendar(Request $request, $id)
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $cita = Cita::where('id', $id)
            ->where('paciente_id', $paciente->id)
            ->firstOrFail();

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return redirect()->route('citas.paciente')
                ->with('error', 'Esta cita ya no se puede reagendar.');
        }

        $request->validate([
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
        ]);

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'No puedes seleccionar una hora que ya pasó.'
            ]);
        }

        // Verificar disponibilidad del médico
        if ($this->horarioOcupado(
            $cita->medico_id,
            $request->fecha,
            $request->hora,
            $cita->id
        )) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene otra cita en esa fecha y hora.'
            ]);
        }

        // Verificar que el paciente no tenga otra cita en ese horario
        $citaPaciente = Cita::where('paciente_id', $paciente->id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->where('id', '!=', $cita->id)
            ->exists();

        if ($citaPaciente) {
            return back()->withInput()->withErrors([
                'hora' => 'Ya tienes otra cita en esa fecha y hora.'
            ]);
        }

        // Si estaba confirmada, debe volver a revisión de recepción
        $cita->update([
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.paciente')
            ->with('success', 'Tu cita fue reagendada correctamente. La nueva fecha quedó pendiente de confirmación.');
    }

    // CANCELAR CITA - PACIENTE
    public function cancelarPaciente($id)
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $cita = Cita::where('id', $id)
            ->where('paciente_id', $paciente->id)
            ->firstOrFail();

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return redirect()->route('citas.paciente')
                ->with('error', 'Esta cita ya no se puede cancelar.');
        }

        $cita->update([
            'estado' => 'cancelada'
        ]);

        return redirect()->route('citas.paciente')
            ->with('success', 'Tu cita fue cancelada correctamente.');
    }

    // GESTIÓN DE CITAS - RECEPCIONISTA
    public function gestionRecepcionista()
    {
        $citas = Cita::with(['paciente', 'medico'])
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 0 ELSE 1 END")
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->get();

        return view('recepcionista.citas', compact('citas'));
    }

    // CONFIRMAR CITA - RECEPCIONISTA
    public function confirmar($id)
    {
        $cita = Cita::findOrFail($id);

        if ($cita->estado !== 'pendiente') {
            return back()->with('error', 'Esta solicitud ya fue gestionada.');
        }

        if ($this->horarioOcupado(
            $cita->medico_id,
            $cita->fecha,
            $cita->hora,
            $cita->id
        )) {
            return back()->with('error', 'El médico ya tiene otra cita en ese horario.');
        }

        $citaPaciente = Cita::where('paciente_id', $cita->paciente_id)
            ->whereDate('fecha', $cita->fecha)
            ->whereTime('hora', $cita->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->where('id', '!=', $cita->id)
            ->exists();

        if ($citaPaciente) {
            return back()->with('error', 'El paciente tiene otra cita en ese horario.');
        }

        $cita->update([
            'estado' => 'confirmada'
        ]);

        return redirect()->route('recepcionista.citas')
            ->with('success', 'La cita fue confirmada correctamente.');
    }

    // CANCELAR CITA - RECEPCIONISTA
    public function cancelar($id)
    {
        $cita = Cita::findOrFail($id);

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->with('error', 'Esta cita no se puede cancelar.');
        }

        $cita->update([
            'estado' => 'cancelada'
        ]);

        return redirect()->route('recepcionista.citas')
            ->with('success', 'La cita fue cancelada correctamente.');
    }

    // EDITAR CITA - ADMINISTRADOR
    public function edit($id)
    {
        $cita = Cita::findOrFail($id);

        $pacientes = Paciente::orderBy('nombre')->get();
        $medicos = Medico::orderBy('nombre')->get();

        return view('citas.edit', compact('cita', 'pacientes', 'medicos'));
    }

    // ACTUALIZAR CITA - ADMINISTRADOR
    public function update(Request $request, $id)
    {
        $cita = Cita::findOrFail($id);

        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
            'estado' => 'required|in:pendiente,confirmada,cancelada,completada',
        ]);

        if (in_array($request->estado, ['pendiente', 'confirmada'])) {

            if ($this->horarioOcupado(
                $request->medico_id,
                $request->fecha,
                $request->hora,
                $cita->id
            )) {
                return back()->withInput()->withErrors([
                    'hora' => 'El médico ya tiene otra cita en esa fecha y hora.'
                ]);
            }

            $citaPaciente = Cita::where('paciente_id', $request->paciente_id)
                ->whereDate('fecha', $request->fecha)
                ->whereTime('hora', $request->hora)
                ->whereIn('estado', ['pendiente', 'confirmada'])
                ->where('id', '!=', $cita->id)
                ->exists();

            if ($citaPaciente) {
                return back()->withInput()->withErrors([
                    'hora' => 'El paciente ya tiene otra cita en esa fecha y hora.'
                ]);
            }
        }

        $cita->update($request->only([
            'paciente_id',
            'medico_id',
            'fecha',
            'hora',
            'motivo',
            'estado',
        ]));

        return redirect()->route('citas.index')
            ->with('success', 'Cita médica actualizada correctamente.');
    }

    // ELIMINAR CITA - ADMINISTRADOR
    public function destroy($id)
    {
        $cita = Cita::findOrFail($id);

        $cita->delete();

        return redirect()->route('citas.index')
            ->with('success', 'Cita médica eliminada correctamente.');
    }
}
